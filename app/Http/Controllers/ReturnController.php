<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\ReturPesanan;
use App\Services\RewardPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReturnController extends Controller
{
    /**
     * Pelanggan mengonfirmasi paket sudah diterima ('dikirim' -> 'selesai').
     */
    public function confirmReceived(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $pesanan = Pesanan::with('pengiriman')
            ->where('id_pesanan', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (strtolower((string) $pesanan->status_pesanan) !== 'dikirim') {
            $msg = 'Hanya pesanan yang sedang dikirim yang dapat dikonfirmasi penerimaannya.';
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->status_pesanan = 'selesai';
            $pesanan->save();

            if ($pesanan->pengiriman) {
                $pesanan->pengiriman->update(['status_pengiriman' => 'terkirim']);
            }

            if ($pesanan->pembayaran && strtolower((string) $pesanan->pembayaran->status_bayar) === 'pending_cod') {
                $pesanan->pembayaran->update([
                    'status_bayar' => 'paid',
                    'tgl_bayar'    => now(),
                ]);
            }

            app(RewardPointService::class)->awardForOrder($pesanan);
        });

        $msg = "Pesanan #{$pesanan->kode_pesanan} telah dikonfirmasi diterima!";

        return $request->wantsJson()
            ? response()->json(['success' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }

    /**
     * Mengajukan permintaan retur barang & pengembalian dana (Bank, E-Wallet, atau Poin Belanja).
     */
    public function store(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $pesanan = Pesanan::with(['detailPesanan.varianSku.produk', 'pengiriman', 'pembayaran'])
            ->where('id_pesanan', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $currentOrderStatus = strtolower((string) $pesanan->status_pesanan);
        if (! in_array($currentOrderStatus, ['dikirim', 'selesai'], true)) {
            $msg = 'Pengajuan retur hanya tersedia untuk pesanan berstatus Sedang Dikirim atau Selesai.';
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $hasActiveReturn = ReturPesanan::where('pesanan_id', $pesanan->id_pesanan)
            ->whereIn('status_retur', ['menunggu_konfirmasi', 'disetujui', 'barang_dikirim', 'refund_selesai'])
            ->exists();

        if ($hasActiveReturn) {
            $msg = 'Pesanan ini sudah memiliki pengajuan retur yang sedang diproses atau telah selesai.';
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $validated = $request->validate([
            'alasan'          => ['required', 'string', 'max:150'],
            'deskripsi'       => ['nullable', 'string', 'max:1000'],
            'bukti_foto'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'item_ids'        => ['nullable', 'array'],
            'item_ids.*'      => ['integer'],
            'metode_refund'   => ['required', 'string', 'in:bank,ewallet,poin'],
            'tujuan_penyedia' => ['required_if:metode_refund,bank,ewallet', 'nullable', 'string', 'max:60'],
            'tujuan_nomor'    => ['required_if:metode_refund,bank,ewallet', 'nullable', 'string', 'max:60'],
            'tujuan_nama'     => ['required_if:metode_refund,bank,ewallet', 'nullable', 'string', 'max:120'],
        ], [
            'alasan.required'             => 'Alasan retur wajib dipilih.',
            'metode_refund.required'      => 'Metode pengembalian dana wajib dipilih (Bank, E-Wallet, atau Poin).',
            'tujuan_penyedia.required_if' => 'Nama Bank atau E-Wallet wajib dipilih.',
            'tujuan_nomor.required_if'    => 'Nomor rekening atau nomor HP E-Wallet wajib diisi.',
            'tujuan_nama.required_if'     => 'Nama pemilik rekening / akun E-Wallet wajib diisi.',
        ]);

        // Tentukan item yang diretur (jika tidak dipilih spesifik, seluruh item pesanan diretur)
        $allDetails = $pesanan->detailPesanan;
        $requestedIds = collect($validated['item_ids'] ?? [])->map(fn ($v) => (int) $v)->filter()->all();

        $selectedDetails = ! empty($requestedIds)
            ? $allDetails->whereIn('id_detail_pesanan', $requestedIds)->values()
            : $allDetails;

        if ($selectedDetails->isEmpty()) {
            $selectedDetails = $allDetails;
        }

        // Hitung nominal pengembalian dana secara akurat (net produk yang dibayar pembeli)
        $allItemsSubtotal = (float) $allDetails->sum('subtotal_harga');
        $selectedSubtotal = (float) $selectedDetails->sum('subtotal_harga');
        $shippingCost = (float) ($pesanan->pengiriman?->ongkos_kirim ?? 0);
        $paidTotalWithPoints = (float) $pesanan->total_tagihan + (float) ($pesanan->potongan_poin ?? 0);
        $netProductPaid = max(0, $paidTotalWithPoints - $shippingCost);

        if ($netProductPaid <= 0 && $paidTotalWithPoints > 0) {
            $netProductPaid = $paidTotalWithPoints;
        }

        if ($allItemsSubtotal > 0) {
            $ratio = min(1, max(0, $selectedSubtotal / $allItemsSubtotal));
            $nominalRefund = (int) round($netProductPaid * $ratio);
        } else {
            $nominalRefund = (int) round($netProductPaid);
        }

        $poinRefund = ($validated['metode_refund'] === 'poin') ? $nominalRefund : 0;

        $itemsPayload = $selectedDetails->map(function ($detail) {
            $varian = $detail->varianSku;
            $produk = $varian?->produk;

            return [
                'detail_pesanan_id' => $detail->id_detail_pesanan,
                'varian_sku_id'     => $detail->varian_sku_id,
                'nama_produk'       => $produk?->nama_produk ?? 'Produk Busana FERVENT',
                'ukuran'            => $varian?->ukuran ?? 'All Size',
                'warna'             => $varian?->warna ?? '-',
                'qty'               => (int) $detail->kuantitas,
                'subtotal'          => (float) $detail->subtotal_harga,
                'gambar'            => $produk?->gambar_url ?? null,
            ];
        })->values()->all();

        $buktiPath = null;
        if ($request->hasFile('bukti_foto')) {
            $buktiPath = $request->file('bukti_foto')->store('returns', [
                'disk'       => \App\Services\ImageService::mediaDisk(),
                'visibility' => 'public',
            ]);
        }

        $kodeRetur = 'RTR-' . date('YmdHis') . '-' . strtoupper(Str::random(4));

        $retur = DB::transaction(function () use (
            $pesanan,
            $user,
            $kodeRetur,
            $currentOrderStatus,
            $validated,
            $buktiPath,
            $itemsPayload,
            $nominalRefund,
            $poinRefund
        ) {
            $returRecord = ReturPesanan::create([
                'pesanan_id'                => $pesanan->id_pesanan,
                'user_id'                   => $user->id,
                'kode_retur'                => $kodeRetur,
                'status_pesanan_sebelumnya' => $currentOrderStatus,
                'alasan'                    => trim($validated['alasan']),
                'deskripsi'                 => ! empty($validated['deskripsi']) ? trim((string) $validated['deskripsi']) : null,
                'bukti_foto'                => $buktiPath,
                'items_retur'               => $itemsPayload,
                'metode_refund'             => $validated['metode_refund'],
                'tujuan_penyedia'           => $validated['metode_refund'] === 'poin'
                    ? 'FERVENT Poin Belanja'
                    : trim((string) ($validated['tujuan_penyedia'] ?? '')),
                'tujuan_nomor'              => $validated['metode_refund'] === 'poin'
                    ? ($user->email)
                    : trim((string) ($validated['tujuan_nomor'] ?? '')),
                'tujuan_nama'               => $validated['metode_refund'] === 'poin'
                    ? $user->name
                    : trim((string) ($validated['tujuan_nama'] ?? '')),
                'nominal_refund'            => $nominalRefund,
                'poin_refund'               => $poinRefund,
                'status_retur'              => 'menunggu_konfirmasi',
            ]);

            $pesanan->update(['status_pesanan' => 'pengembalian']);

            return $returRecord;
        });

        $msg = "Pengajuan retur #{$retur->kode_retur} berhasil dikirim! Menunggu konfirmasi Admin.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'data'    => $retur,
            ], 201);
        }

        return redirect()->route('profile', ['tab' => 'orders'])->with('success', $msg);
    }

    /**
     * Pelanggan menginput nomor resi pengiriman balik barang retur (setelah disetujui Admin).
     */
    public function updateTracking(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $retur = ReturPesanan::where('id_retur', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (! in_array($retur->status_retur, ['disetujui', 'barang_dikirim'], true)) {
            $msg = 'Resi pengembalian hanya dapat diisi setelah pengajuan retur disetujui Admin.';
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $validated = $request->validate([
            'kurir_retur' => ['required', 'string', 'max:60'],
            'resi_retur'  => ['required', 'string', 'max:100'],
        ]);

        $retur->update([
            'kurir_retur'  => trim($validated['kurir_retur']),
            'resi_retur'   => trim($validated['resi_retur']),
            'status_retur' => 'barang_dikirim',
        ]);

        $msg = "Resi pengembalian barang #{$retur->kode_retur} berhasil disimpan.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'data'    => $retur->fresh(),
            ]);
        }

        return back()->with('success', $msg);
    }
}
