<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Menerbitkan token klien Decart berumur pendek agar browser bisa terhubung
 * ke model Lucy V-TON (virtual try-on real-time) TANPA membocorkan API key
 * permanen yang tersimpan di .env.
 */
class DecartTryOnController extends Controller
{
    public function status(): JsonResponse
    {
        return response()->json([
            'enabled' => filled(config('services.decart.key')),
            'model'   => config('services.decart.model'),
        ]);
    }

    public function token(): JsonResponse
    {
        $apiKey = config('services.decart.key');

        if (blank($apiKey)) {
            return response()->json([
                'enabled' => false,
                'message' => 'DECART_API_KEY belum diisi di file .env.',
            ], 503);
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['X-API-KEY' => $apiKey])
                ->post(rtrim(config('services.decart.base_url'), '/') . '/v1/client/tokens', [
                    'expiresIn' => 300,
                ]);
        } catch (\Throwable $e) {
            Log::warning('Decart token request gagal: ' . $e->getMessage());

            return response()->json([
                'enabled' => true,
                'message' => 'Tidak dapat menghubungi server Decart AI.',
            ], 502);
        }

        if (! $response->successful()) {
            Log::warning('Decart token ditolak', ['status' => $response->status(), 'body' => $response->body()]);

            return response()->json([
                'enabled' => true,
                'message' => 'Server Decart menolak permintaan token (status ' . $response->status() . '). Periksa API key / kredit Anda.',
            ], 502);
        }

        return response()->json([
            'enabled' => true,
            'apiKey'  => $response->json('apiKey'),
            'model'   => config('services.decart.model'),
        ]);
    }
}
