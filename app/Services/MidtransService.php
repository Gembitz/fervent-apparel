<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        $this->initConfiguration();
    }

    /**
     * Inisialisasi konfigurasi Midtrans SDK.
     */
    protected function initConfiguration(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    /**
     * Buat Snap Token dan Redirect URL untuk transaksi pesanan.
     *
     * @param array $transactionDetails ['order_id' => ..., 'gross_amount' => ...]
     * @param array $customerDetails    ['first_name' => ..., 'email' => ..., 'phone' => ...]
     * @param array $itemDetails        [['id' => ..., 'price' => ..., 'quantity' => ..., 'name' => ...]]
     * @return array ['token' => string, 'redirect_url' => string]
     * @throws Exception
     */
    public function createSnapTransaction(array $transactionDetails, array $customerDetails, array $itemDetails = [], ?array $customEnabledPayments = null): array
    {
        $enabled = $customEnabledPayments ?: config('midtrans.enabled_payments', [
            'qris', 'gopay', 'shopeepay',
            'bca_va', 'bni_va', 'bri_va', 'permata_va', 'echannel', 'other_va',
            'credit_card'
        ]);

        $payload = [
            'transaction_details' => $transactionDetails,
            'customer_details'    => $customerDetails,
            'enabled_payments'    => $enabled,
            'callbacks' => [
                'finish' => route('checkout.success'),
            ],
        ];

        if (!empty($itemDetails)) {
            $payload['item_details'] = $itemDetails;
        }

        try {
            $transaction = Snap::createTransaction($payload);

            return [
                'token' => $transaction->token,
                'redirect_url' => $transaction->redirect_url,
            ];
        } catch (Exception $e) {
            Log::error('Gagal membuat Midtrans Snap Token: ' . $e->getMessage(), [
                'order_id' => $transactionDetails['order_id'] ?? null,
                'payload'  => $payload,
            ]);
            throw $e;
        }
    }

    /**
     * Buat Transaksi Langsung via Core API (Tanpa Pop-up Snap).
     *
     * @param string $paymentType 'qris' atau 'bank_transfer'
     * @param array $transactionDetails
     * @param array $customerDetails
     * @param array $itemDetails
     * @param string|null $bank 'bca', 'bni', 'bri', 'permata', 'echannel'
     * @return object Respons charge Core API dari Midtrans
     * @throws Exception
     */
    public function chargeCoreApi(string $paymentType, array $transactionDetails, array $customerDetails, array $itemDetails = [], ?string $bank = null): object
    {
        $payload = [
            'transaction_details' => $transactionDetails,
            'customer_details'    => $customerDetails,
        ];

        if (!empty($itemDetails)) {
            $payload['item_details'] = $itemDetails;
        }

        if ($paymentType === 'qris') {
            $payload['payment_type'] = 'qris';
            $payload['qris'] = [
                'acquirer' => 'gopay',
            ];
        } elseif ($paymentType === 'bank_transfer') {
            if ($bank === 'mandiri' || $bank === 'echannel') {
                $payload['payment_type'] = 'echannel';
                $payload['echannel'] = [
                    'bill_info1' => 'Payment For:',
                    'bill_info2' => 'Fervent Apparel',
                ];
            } elseif ($bank === 'permata') {
                $payload['payment_type'] = 'permata';
            } else {
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = [
                    'bank' => $bank ?: 'bca',
                ];
            }
        } else {
            $payload['payment_type'] = $paymentType;
        }

        try {
            return CoreApi::charge($payload);
        } catch (Exception $e) {
            Log::error('Gagal melakukan CoreApi charge: ' . $e->getMessage(), [
                'order_id' => $transactionDetails['order_id'] ?? null,
                'payload'  => $payload,
            ]);
            throw $e;
        }
    }

    /**
     * Verifikasi integritas webhook signature key (Anti-tampering / Anti-spoofing).
     * Rumus resmi Midtrans: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expectedSignature, $signatureKey);
    }

    /**
     * Dapatkan status transaksi langsung dari Midtrans API.
     */
    public function getTransactionStatus(string $orderId): ?object
    {
        try {
            return Transaction::status($orderId);
        } catch (Exception $e) {
            Log::warning("Gagal mengambil status transaksi Midtrans [{$orderId}]: " . $e->getMessage());
            return null;
        }
    }
}

