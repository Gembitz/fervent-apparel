<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use App\Services\PaymentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    protected MidtransService $midtransService;
    protected PaymentService $paymentService;

    public function __construct(MidtransService $midtransService, PaymentService $paymentService)
    {
        $this->midtransService = $midtransService;
        $this->paymentService = $paymentService;
    }

    /**
     * Endpoint Webhook Callback Notifikasi Pembayaran Midtrans.
     * Route: POST /api/payment/webhook
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();

        Log::info('Midtrans Webhook Callback Received:', [
            'order_id'           => $payload['order_id'] ?? null,
            'transaction_status' => $payload['transaction_status'] ?? null,
            'payment_type'       => $payload['payment_type'] ?? null,
        ]);

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            Log::warning('Midtrans Webhook ditolak: Payload tidak lengkap.', $payload);
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid or incomplete payload parameters',
            ], 400);
        }

        // 1. Verifikasi Keamanan Signature Key (SHA-512)
        $isValidSignature = $this->midtransService->verifySignature(
            (string) $orderId,
            (string) $statusCode,
            (string) $grossAmount,
            (string) $signatureKey
        );

        if (!$isValidSignature) {
            Log::critical("FRAUD DETECTED: Signature key webhook tidak cocok untuk order {$orderId}!");
            return response()->json([
                'status'  => 'error',
                'message' => 'Unauthorized: Invalid signature key',
            ], 403);
        }

        // 2. Proses Notifikasi secara Idempoten & Transaksional
        try {
            $result = $this->paymentService->handleNotification($payload);
            $httpStatus = $result['http_status'] ?? ($result['success'] ? 200 : 422);

            return response()->json([
                'status'  => $result['success'] ? 'success' : 'error',
                'message' => $result['message'],
            ], $httpStatus);
        } catch (Exception $e) {
            Log::error("Error memproses webhook Midtrans [{$orderId}]: " . $e->getMessage(), [
                'exception' => $e,
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Internal server error processing payment status',
            ], 500);
        }
    }
}

