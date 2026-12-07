<?php

namespace App\Http\Controllers;

use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RajaOngkirController extends Controller
{
    protected RajaOngkirService $rajaOngkir;

    public function __construct(RajaOngkirService $rajaOngkir)
    {
        $this->rajaOngkir = $rajaOngkir;
    }

    /**
     * Dapatkan daftar provinsi.
     */
    public function getProvinces(): JsonResponse
    {
        $provinces = $this->rajaOngkir->getProvinces();

        return response()->json([
            'status' => 'success',
            'data' => $provinces,
        ]);
    }

    /**
     * Dapatkan daftar kota berdasarkan ID Provinsi.
     */
    public function getCities(int $provinceId): JsonResponse
    {
        $cities = $this->rajaOngkir->getCities($provinceId);

        return response()->json([
            'status' => 'success',
            'data' => $cities,
        ]);
    }

    /**
     * Cek ongkos kirim dari Semarang ke kota tujuan.
     */
    public function checkCost(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'destination_city_id' => 'nullable|required_without_all:provinsi,kota|integer|min:1',
            'provinsi'            => 'nullable|required_without_all:destination_city_id,kota|string|max:100',
            'kota'                => 'nullable|required_without_all:destination_city_id,provinsi|string|max:100',
            'weight'              => 'nullable|integer|min:1',
            'courier'             => 'nullable|string|in:jne,pos,tiki',
        ], [
            'destination_city_id.required_without_all' => 'Lokasi tujuan wajib diisi (minimal salah satu dari destination_city_id, provinsi, atau kota).',
            'provinsi.required_without_all'            => 'Lokasi tujuan wajib diisi (minimal salah satu dari destination_city_id, provinsi, atau kota).',
            'kota.required_without_all'                => 'Lokasi tujuan wajib diisi (minimal salah satu dari destination_city_id, provinsi, atau kota).',
        ]);

        $destinationCity = isset($validated['destination_city_id']) ? (int) $validated['destination_city_id'] : 0;
        $weight = (int) ($validated['weight'] ?? 1000);
        $courier = $validated['courier'] ?? 'jne';
        $provinsi = isset($validated['provinsi']) ? trim($validated['provinsi']) : null;
        $kota = isset($validated['kota']) ? trim($validated['kota']) : null;

        // Guard tambahan jika string kosong/spasi saja dikirim
        if ($destinationCity <= 0 && empty($provinsi) && empty($kota)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Lokasi tujuan wajib diisi (destination_city_id, provinsi, atau kota tidak boleh kosong).',
                'errors'  => [
                    'destination_city_id' => ['Lokasi tujuan pengiriman wajib diisi.'],
                ],
            ], 422);
        }

        $costs = $this->rajaOngkir->calculateCost($destinationCity, $weight, $courier, $provinsi, $kota);

        return response()->json([
            'status' => 'success',
            'origin' => [
                'city_id' => config('rajaongkir.origin_city', 399),
                'city_name' => 'Semarang',
                'province' => 'Jawa Tengah',
            ],
            'destination_city_id' => $destinationCity,
            'weight_gram' => $weight,
            'courier' => strtoupper($courier),
            'services' => $costs,
        ]);
    }
}

