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
            'destination_city_id' => 'nullable|integer',
            'provinsi' => 'nullable|string',
            'kota' => 'nullable|string',
            'weight' => 'nullable|integer|min:1',
            'courier' => 'nullable|string|in:jne,pos,tiki',
        ]);

        $destinationCity = (int) ($validated['destination_city_id'] ?? 399);
        $weight = (int) ($validated['weight'] ?? 1000);
        $courier = $validated['courier'] ?? 'jne';
        $provinsi = $validated['provinsi'] ?? null;
        $kota = $validated['kota'] ?? null;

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

