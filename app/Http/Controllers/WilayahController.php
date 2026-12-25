<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class WilayahController extends Controller
{
    /**
     * Mengambil daftar seluruh provinsi Indonesia (38 Provinsi).
     * Di-cache di memory agar respon super cepat (< 1ms).
     */
    public function provinces(): JsonResponse
    {
        $data = Cache::rememberForever('wilayah_provinces', function () {
            $path = public_path('data/wilayah/provinces.json');
            if (File::exists($path)) {
                return json_decode(File::get($path), true);
            }
            return [];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    /**
     * Mengambil daftar Kota/Kabupaten berdasarkan kode provinsi.
     */
    public function regencies(Request $request): JsonResponse
    {
        $provKode = $request->query('prov_kode');

        $regencies = Cache::rememberForever('wilayah_regencies', function () {
            $path = public_path('data/wilayah/regencies.json');
            if (File::exists($path)) {
                return json_decode(File::get($path), true);
            }
            return [];
        });

        if ($provKode) {
            $regencies = array_values(array_filter($regencies, function ($item) use ($provKode) {
                return $item['provKode'] === (string) $provKode;
            }));
        }

        return response()->json([
            'status' => 'success',
            'data' => $regencies,
        ]);
    }

    /**
     * Mengambil daftar Kecamatan berdasarkan kode kota/kabupaten.
     */
    public function districts(Request $request): JsonResponse
    {
        $regKode = $request->query('reg_kode');

        $districts = Cache::rememberForever('wilayah_districts', function () {
            $path = public_path('data/wilayah/districts.json');
            if (File::exists($path)) {
                return json_decode(File::get($path), true);
            }
            return [];
        });

        if ($regKode) {
            $districts = array_values(array_filter($districts, function ($item) use ($regKode) {
                return $item['regKode'] === (string) $regKode;
            }));
        }

        return response()->json([
            'status' => 'success',
            'data' => $districts,
        ]);
    }

    /**
     * Mengambil daftar pilihan kode pos berdasarkan kode kecamatan.
     */
    public function postalCode(Request $request): JsonResponse
    {
        $distKode = $request->query('dist_kode');

        $postalOptions = Cache::rememberForever('wilayah_postal_options', function () {
            $path = public_path('data/wilayah/postal_options.json');
            if (File::exists($path)) {
                return json_decode(File::get($path), true);
            }
            return [];
        });

        $options = $postalOptions[$distKode] ?? [];
        $firstCode = !empty($options) ? $options[0]['code'] : '50135';

        return response()->json([
            'status' => 'success',
            'data' => $options,
            'default_code' => $firstCode,
        ]);
    }
}

