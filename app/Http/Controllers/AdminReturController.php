<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ReturPesanan;
use App\Models\VarianSku;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminReturController extends Controller
{
    /**
     * Daftar pengajuan retur barang & pengembalian dana pelanggan.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = ReturPesanan::with(['pesanan.pembayaran', 'user'])
            ->latest('id_retur');

        if ($request->filled('status') && $request->query('status') !== 'all') {
            $query->where('status_retur', $request->query('status'));
        }

        if ($request->filled('metode') && in_array($request->query('metode'), ['bank', 'ewallet', 'poin'], true)) {
            $query->where('metode_refund', $request->query('metode'));
        }

        if ($request->filled('search')) {
            $search = trim($request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('kode_retur', 'LIKE', "%{$search}%")
                  ->orWhere('tujuan_penyedia', 'LIKE', "%{$search}%")
                  ->orWhere('tujuan_nomor', 'LIKE', "%{$search}%")
                  ->orWhereHas('pesanan', fn ($pq) => $pq->where('kode_pesanan', 'LIKE', "%{$search}%"))
                  ->orWhereHas('user', fn ($uq) => $uq->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%"));
            });
        }

        $returs = $query->paginate(15)->withQueryString();

        $stats = [
            'menunggu'             => ReturPesanan::where('status_retur', 'menunggu_konfirmasi')->count(),
            'diproses'             => ReturPesanan::whereIn('status_retur', ['disetujui', 'barang_dikirim'])->count(),
            'selesai'              => ReturPesanan::where('status_retur', 'refund_selesai')->count(),
            'total_nominal_refund' => (float) ReturPesanan::where('status_retur', 'refund_selesai')->sum('nominal_refund'),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data'    => $returs,
                'stats'   => $stats,
            ]);
        }

        return view('admin.returns.index', compact('returs', 'stats'));
    }

    /**
     * Detail lengkap pengajuan retur & pengembalian dana untuk verifikasi Admin.
     */
    public function show(Request $request, int $id): View|JsonResponse
    {
        $retur = ReturPesanan::with([
            'user',
            'pesanan.detailPesanan.varianSku.produk',
            'pesanan.pembayaran',
            'pesanan.pengiriman',
            'pesanan.alamatPengiriman',
        ])->findOrFail($id);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data'    => $retur,
            ]);
        }

        return view('admin.returns.show', compact('retur'));
    }

    /**
     * Proses persetujuan retur, pengembalian stok, dan pencairan dana (Bank / E-Wallet / Poin).
     */
    public function updateStatus(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status_retur'     => ['required', 'string', 'in:disetujui,refund_selesai,ditolak'],
            'referensi_refund' => ['nullable', 'string', 'max:120'],
            'catatan_admin'    => ['nullable', 'string', 'max:500'],
            'restore_stock'    => ['nullable', 'boolean'],
        ]);

        try {
            $retur = DB::transaction(function () use ($id, $validated, $request) {
                $lockedRetur = ReturPesanan::where('id_retur', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedOrder = Pesanan::with(['pembayaran', 'user'])
                    ->where('id_pesanan', $lockedRetur->pesanan_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $targetStatus = $validated['status_retur'];

                if ($lockedRetur->status_retur === 'refund_selesai' && $targetStatus === 'ditolak') {
                    throw new \RuntimeException('Pengajuan retur yang dananya sudah dikembalikan tidak dapat ditolak.');
                }

                if ($targetStatus === 'disetujui') {
                    $lockedRetur->status_retur = 'disetujui';
                    $lockedRetur->disetujui_at = $lockedRetur->disetujui_at ?? now();
                    if (! empty($validated['catatan_admin'])) {
                        $lockedRetur->catatan_admin = trim($validated['catatan_admin']);
                    }
                    $lockedRetur->save();

                    $lockedOrder->update(['status_pesanan' => 'pengembalian']);
                } elseif ($targetStatus === 'refund_selesai') {
                    $alreadyRefunded = ($lockedRetur->dana_dikembalikan_at !== null);

                    $lockedRetur->status_retur = 'refund_selesai';
                    $lockedRetur->disetujui_at = $lockedRetur->disetujui_at ?? now();
                    $lockedRetur->dana_dikembalikan_at = $lockedRetur->dana_dikembalikan_at ?? now();
                    if (! empty($validated['referensi_refund'])) {
                        $lockedRetur->referensi_refund = trim($validated['referensi_refund']);
                    }
                    if (! empty($validated['catatan_admin'])) {
                        $lockedRetur->catatan_admin = trim($validated['catatan_admin']);
                    }

                    // Kembalikan stok fisik barang retur jika opsi restore_stock aktif & belum pernah dikembalikan
                    if ($request->boolean('restore_stock', true) && ! $lockedRetur->stok_dikembalikan) {
                        foreach ((array) $lockedRetur->items_retur as $item) {
                            $varianId = $item['varian_sku_id'] ?? null;
                            $qty = max(1, (int) ($item['qty'] ?? 1));
                            if ($varianId) {
                                VarianSku::where('id_varian', $varianId)->increment('stok_fisik', $qty);
                            }
                        }
                        $lockedRetur->stok_dikembalikan = true;
                    }

                    // Tarik kembali bonus poin loyalitas pesanan asal agar tidak double-reward
                    $rewardService = app(RewardPointService::class);
                    $rewardService->revokeForOrder($lockedOrder);

                    // Jika metode pengembalian dana = Poin Belanja, kreditkan saldo poin akun secara atomik
                    if (! $alreadyRefunded && $lockedRetur->metode_refund === 'poin' && $lockedOrder->user) {
                        $pointsToCredit = (int) ($lockedRetur->poin_refund > 0
                            ? $lockedRetur->poin_refund
                            : round((float) $lockedRetur->nominal_refund));

                        $rewardService->creditRefundPoints(
                            $lockedOrder->user,
                            $lockedOrder,
                            $pointsToCredit,
                            $lockedRetur->kode_retur
                        );

                        $lockedRetur->poin_refund = $pointsToCredit;
                        $lockedRetur->referensi_refund = $lockedRetur->referensi_refund ?: ('POINT-CREDIT-' . $lockedRetur->kode_retur);
                    }

                    $lockedRetur->save();

                    $lockedOrder->update(['status_pesanan' => 'pengembalian']);
                    if ($lockedOrder->pembayaran) {
                        $lockedOrder->pembayaran->update(['status_bayar' => 'refunded']);
                    }
                } elseif ($targetStatus === 'ditolak') {
                    $lockedRetur->status_retur = 'ditolak';
                    if (! empty($validated['catatan_admin'])) {
                        $lockedRetur->catatan_admin = trim($validated['catatan_admin']);
                    }
                    $lockedRetur->save();

                    // Kembalikan status pesanan ke kondisi sebelum diajukan retur
                    $lockedOrder->update([
                        'status_pesanan' => $lockedRetur->status_pesanan_sebelumnya ?: 'selesai',
                    ]);
                }

                return $lockedRetur->fresh(['pesanan', 'user']);
            });
        } catch (\RuntimeException $e) {
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $e->getMessage()], 422)
                : back()->with('error', $e->getMessage());
        }

        $msg = "Status retur #{$retur->kode_retur} berhasil diperbarui menjadi: {$retur->status_label}.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'data'    => $retur,
            ]);
        }

        return back()->with('success', $msg);
    }
}
