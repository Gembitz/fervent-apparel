<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\VarianSku;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function __construct(
        protected ?RewardPointService $rewardPointService = null
    ) {
        $this->rewardPointService = $rewardPointService ?? app(RewardPointService::class);
    }
    /**
     * Memproses notifikasi callback dari Webhook Midtrans secara aman dan idempoten.
     *
     * @param array $payload Payload JSON dari Midtrans
     * @return array [success => bool, message => string]
     */
    public function handleNotification(array $payload): array
    {
        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? 0;
        $transactionId = $payload['transaction_id'] ?? null;
        $settlementTime = $payload['settlement_time'] ?? null;

        if (!$orderId) {
            return ['success' => false, 'message' => 'Missing order_id'];
        }

        return DB::transaction(function () use ($orderId, $transactionStatus, $fraudStatus, $paymentType, $grossAmount, $transactionId, $settlementTime, $payload) {
            // Lock record pesanan untuk mencegah race-condition saat ada webhook retry berulang
            $pesanan = Pesanan::where('kode_pesanan', $orderId)->lockForUpdate()->first();

            if (!$pesanan) {
                Log::warning("Pesanan dengan kode {$orderId} tidak ditemukan pada callback webhook.");
                return ['success' => false, 'http_status' => 404, 'message' => "Order {$orderId} not found"];
            }

            // Validasi kecocokan nominal pembayaran (Anti Webhook Amount Mismatch)
            $expectedAmount = (int) round((float) $pesanan->total_tagihan);
            $receivedAmount = is_numeric($grossAmount) ? (int) round((float) $grossAmount) : -1;

            if ($receivedAmount <= 0 || $receivedAmount !== $expectedAmount) {
                Log::critical("FRAUD / AMOUNT MISMATCH: Webhook Midtrans untuk order {$orderId} ditolak. Tagihan DB: {$expectedAmount}, gross_amount diterima: {$grossAmount}");
                return [
                    'success'     => false,
                    'http_status' => 422,
                    'message'     => "Payment amount mismatch for order {$orderId}. Expected {$expectedAmount}, got {$receivedAmount}.",
                ];
            }

            // Ambil atau buat record pembayaran
            $pembayaran = Pembayaran::firstOrNew(['pesanan_id' => $pesanan->id_pesanan]);

            // Ekstrak detail spesifik pembayaran (VA, Permata, Mandiri Bill, QRIS)
            $bank = null;
            $vaNumber = null;
            $billKey = $payload['bill_key'] ?? null;
            $billerCode = $payload['biller_code'] ?? null;

            if (isset($payload['va_numbers'][0])) {
                $bank = $payload['va_numbers'][0]['bank'] ?? null;
                $vaNumber = $payload['va_numbers'][0]['va_number'] ?? null;
            } elseif (isset($payload['permata_va_number'])) {
                $bank = 'permata';
                $vaNumber = $payload['permata_va_number'];
            } elseif ($paymentType === 'echannel') {
                $bank = 'mandiri';
            } elseif ($paymentType === 'qris') {
                $bank = 'qris';
            }

            // Simpan informasi dasar pembayaran
            $pembayaran->kode_pesanan = $orderId;
            $pembayaran->transaction_id = $transactionId ?? $pembayaran->transaction_id;
            $pembayaran->metode_bayar = $paymentType ?? $pembayaran->metode_bayar;
            $pembayaran->bank = $bank ?? $pembayaran->bank;
            $pembayaran->va_number = $vaNumber ?? $pembayaran->va_number;
            $pembayaran->bill_key = $billKey ?? $pembayaran->bill_key;
            $pembayaran->biller_code = $billerCode ?? $pembayaran->biller_code;
            $pembayaran->jumlah_bayar = $grossAmount;
            $pembayaran->payload_notifikasi = $payload;

            // Logika State Machine Status Pembayaran
            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'accept') {
                    $this->markAsPaid($pesanan, $pembayaran, $settlementTime);
                } elseif ($fraudStatus === 'challenge') {
                    $pesanan->status_pesanan = 'pending';
                    $pembayaran->status_bayar = 'challenge';
                }
            } elseif ($transactionStatus === 'settlement') {
                $this->markAsPaid($pesanan, $pembayaran, $settlementTime);
            } elseif ($transactionStatus === 'pending') {
                $pesanan->status_pesanan = 'pending';
                $pembayaran->status_bayar = 'pending';
            } elseif (in_array($transactionStatus, ['deny', 'cancel'])) {
                $this->markAsCancelled($pesanan, $pembayaran, 'dibatalkan');
            } elseif ($transactionStatus === 'expire') {
                $this->markAsCancelled($pesanan, $pembayaran, 'kadaluarsa');
            }

            $pembayaran->save();
            $pesanan->save();

            Log::info("Webhook status order {$orderId} berhasil diproses: {$pesanan->status_pesanan} ({$pembayaran->status_bayar})");

            return ['success' => true, 'message' => "Order {$orderId} updated to {$pesanan->status_pesanan}"];
        });
    }

    /**
     * Set status menjadi lunas (Paid/Settlement).
     */
    protected function markAsPaid(Pesanan $pesanan, Pembayaran $pembayaran, ?string $settlementTime): void
    {
        // Hindari eksekusi ganda jika sudah berstatus diproses/selesai
        if ($pembayaran->status_bayar === 'paid') {
            return;
        }

        $pembayaran->status_bayar = 'paid';
        $pembayaran->tgl_bayar = $settlementTime ? Carbon::parse($settlementTime) : now();

        $pesanan->status_pesanan = 'diproses';
        // Catatan: Poin reward diberikan saat pesanan berstatus 'selesai' (diterima pelanggan)
        // untuk menghindari clawback jika pesanan dibatalkan sebelum pengiriman selesai.
    }

    /**
     * Batalkan pesanan dan kembalikan stok produk jika pesanan expired atau cancelled.
     */
    protected function markAsCancelled(Pesanan $pesanan, Pembayaran $pembayaran, string $reason): void
    {
        if (in_array($pesanan->status_pesanan, ['dibatalkan', 'kadaluarsa'])) {
            return;
        }

        $pembayaran->status_bayar = $reason;
        $pesanan->status_pesanan = 'dibatalkan';

        // Tarik kembali poin reward jika sebelumnya sempat diberikan
        $this->rewardPointService->revokeForOrder($pesanan);

        // Kembalikan Poin Belanja yang sempat digunakan saat checkout jika dibatalkan sebelum diproses
        $this->rewardPointService->refundRedeemedPointsForOrder($pesanan);

        // Kembalikan kuantiti stok produk ke varian_skus
        $detailPesanans = DetailPesanan::where('pesanan_id', $pesanan->id_pesanan)->get();
        foreach ($detailPesanans as $item) {
            if ($item->varian_sku_id) {
                VarianSku::where('id_varian', $item->varian_sku_id)->increment('stok_fisik', $item->kuantitas ?? 1);
            }
        }
    }
}

