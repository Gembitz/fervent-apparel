<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminPesananController extends Controller
{
    /**
     * Menampilkan daftar pesanan di dashboard admin dengan filter status & pencarian.
     * Default menampilkan pesanan dengan status 'dibayar' / 'diproses'.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Pesanan::with([
            'user',
            'alamatPengiriman',
            'pembayaran',
            'pengiriman',
            'detailPesanan.varianSku.produk',
        ])->latest('id_pesanan');

        // Filter status tab: all, dibayar, diproses, dikirim, selesai, dibatalkan
        $status = $request->query('status');
        if ($status && $status !== 'all') {
            if ($status === 'dibayar') {
                // Pesanan yang status_pesanannya 'dibayar' atau 'diproses' ATAU status_bayar 'paid'/'settlement'
                $query->where(function ($q) {
                    $q->whereIn('status_pesanan', ['dibayar', 'diproses'])
                      ->orWhereHas('pembayaran', function ($pq) {
                          $pq->whereIn('status_bayar', ['paid', 'settlement']);
                      });
                });
            } else {
                $query->where('status_pesanan', $status);
            }
        }

        // Pencarian berdasarkan kode_pesanan, nama pelanggan, atau nomor resi (cross-DB: PostgreSQL, MySQL, SQLite)
        if ($request->filled('search')) {
            $searchLike = '%' . strtolower(trim($request->query('search'))) . '%';
            $query->where(function ($q) use ($searchLike) {
                $q->whereRaw('LOWER(kode_pesanan) LIKE ?', [$searchLike])
                  ->orWhereHas('user', function ($uq) use ($searchLike) {
                      $uq->whereRaw('LOWER(name) LIKE ?', [$searchLike])
                         ->orWhereRaw('LOWER(email) LIKE ?', [$searchLike]);
                  })
                  ->orWhereHas('pengiriman', function ($pq) use ($searchLike) {
                      $pq->whereRaw('LOWER(nomor_resi) LIKE ?', [$searchLike]);
                  });
            });
        }

        $pesanans = $query->paginate(15)->withQueryString();

        // Hitung statistik untuk badge ringkasan
        $countDibayar = Pesanan::where(function ($q) {
            $q->whereIn('status_pesanan', ['dibayar', 'diproses'])
              ->orWhereHas('pembayaran', function ($pq) {
                  $pq->whereIn('status_bayar', ['paid', 'settlement']);
              });
        })->whereNotIn('status_pesanan', ['dikirim', 'selesai', 'dibatalkan'])->count();

        $countDiproses = Pesanan::where('status_pesanan', 'diproses')->count();
        $countDikirim = Pesanan::where('status_pesanan', 'dikirim')->count();
        $countSelesai = Pesanan::where('status_pesanan', 'selesai')->count();
        $totalPesanan = Pesanan::count();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $pesanans,
                'counts' => compact('countDibayar', 'countDiproses', 'countDikirim', 'countSelesai', 'totalPesanan'),
            ]);
        }

        return view('admin.orders.index', compact(
            'pesanans',
            'countDibayar',
            'countDiproses',
            'countDikirim',
            'countSelesai',
            'totalPesanan'
        ));
    }

    /**
     * Menampilkan detail satu pesanan untuk diverifikasi oleh admin / tim gudang.
     */
    public function show(Request $request, $id): View|JsonResponse
    {
        $pesanan = Pesanan::with([
            'user',
            'alamatPengiriman',
            'pembayaran',
            'pengiriman',
            'detailPesanan.varianSku.produk',
            'returAktif',
        ])->findOrFail($id);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $pesanan,
            ]);
        }

        return view('admin.orders.show', compact('pesanan'));
    }

    /**
     * Memperbarui status pesanan:
     * - "Dibayar" -> "Diproses"
     * - "Diproses" -> "Dikirim" (+ Input Nomor Resi & Kurir)
     * - "Dikirim" -> "Selesai"
     */
    public function updateStatus(Request $request, $id): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status_pesanan' => 'required|string|in:dibayar,diproses,dikirim,selesai,dibatalkan',
            'nomor_resi'     => 'nullable|required_if:status_pesanan,dikirim|string|max:100',
            'nama_kurir'     => 'nullable|string|max:100',
            'catatan'        => 'nullable|string|max:255',
        ], [
            'nomor_resi.required_if' => 'Nomor resi wajib diisi jika status pesanan diubah menjadi Dikirim.',
        ]);

        $pesanan = Pesanan::with(['pengiriman', 'pembayaran'])->findOrFail($id);

        DB::transaction(function () use ($pesanan, $validated) {
            $pesanan->status_pesanan = $validated['status_pesanan'];
            $pesanan->save();

            // Jika status pesanan berubah menjadi Dikirim, update / create record pengiriman
            if ($validated['status_pesanan'] === 'dikirim' || !empty($validated['nomor_resi'])) {
                $pengiriman = $pesanan->pengiriman ?: new Pengiriman(['id_pesanan' => $pesanan->id_pesanan]);
                
                if (!empty($validated['nama_kurir'])) {
                    $pengiriman->nama_kurir = $validated['nama_kurir'];
                } elseif (empty($pengiriman->nama_kurir)) {
                    $pengiriman->nama_kurir = 'JNE Reguler';
                }

                if (!empty($validated['nomor_resi'])) {
                    $pengiriman->nomor_resi = trim($validated['nomor_resi']);
                }

                $pengiriman->status_pengiriman = ($validated['status_pesanan'] === 'dikirim') ? 'dikirim' : $pengiriman->status_pengiriman;
                $pengiriman->save();
            } elseif ($validated['status_pesanan'] === 'selesai') {
                if ($pesanan->pengiriman) {
                    $pesanan->pengiriman->update(['status_pengiriman' => 'terkirim']);
                }
                // Pastikan pesanan COD / penyelesaian manual tetap mendapat poin (idempoten)
                app(RewardPointService::class)->awardForOrder($pesanan);
            } elseif ($validated['status_pesanan'] === 'dibatalkan') {
                // Tarik kembali poin jika pesanan yang sudah mendapat poin dibatalkan
                app(RewardPointService::class)->revokeForOrder($pesanan);
            }
        });

        $message = "Status pesanan #{$pesanan->kode_pesanan} berhasil diperbarui menjadi " . strtoupper($validated['status_pesanan']) . ".";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $pesanan->fresh(['pengiriman', 'pembayaran']),
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}
