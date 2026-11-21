<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected ?string $apiKey;
    protected string $baseUrl;
    protected int $originCity;
    protected int $timeout;

    public function __construct()
    {
        $this->apiKey = config('rajaongkir.api_key');
        $this->baseUrl = rtrim(config('rajaongkir.base_url', 'https://api.rajaongkir.com/starter'), '/');
        $this->originCity = (int) config('rajaongkir.origin_city', 399);
        $this->timeout = (int) config('rajaongkir.timeout', 10);
    }

    /**
     * Dapatkan daftar semua provinsi (di-cache 7 hari untuk optimasi beban API).
     */
    public function getProvinces(): array
    {
        return Cache::remember('rajaongkir_provinces', 60 * 60 * 24 * 7, function () {
            try {
                if ($this->apiKey) {
                    $response = Http::timeout($this->timeout)
                        ->withHeaders(['key' => $this->apiKey])
                        ->get("{$this->baseUrl}/province");

                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['rajaongkir']['results'])) {
                            return $data['rajaongkir']['results'];
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning('RajaOngkir getProvinces fallback triggered: ' . $e->getMessage());
            }

            return $this->getFallbackProvinces();
        });
    }

    /**
     * Dapatkan daftar kota berdasarkan ID Provinsi.
     */
    public function getCities(int $provinceId): array
    {
        $cacheKey = "rajaongkir_cities_prov_{$provinceId}";

        return Cache::remember($cacheKey, 60 * 60 * 24 * 7, function () use ($provinceId) {
            try {
                if ($this->apiKey) {
                    $response = Http::timeout($this->timeout)
                        ->withHeaders(['key' => $this->apiKey])
                        ->get("{$this->baseUrl}/city", [
                            'province' => $provinceId,
                        ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['rajaongkir']['results'])) {
                            return $data['rajaongkir']['results'];
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning("RajaOngkir getCities prov {$provinceId} fallback: " . $e->getMessage());
            }

            return $this->getFallbackCities($provinceId);
        });
    }

    /**
     * Hitung ongkos kirim dari Kota Semarang ke Kota Tujuan.
     *
     * @param int $destinationCity ID Kota Tujuan
     * @param int $weight Berat dalam gram (misal 1000 = 1kg)
     * @param string $courier 'jne', 'pos', atau 'tiki'
     * @param string|null $provinsi Nama Provinsi tujuan
     * @param string|null $kota Nama Kota tujuan
     */
    public function calculateCost(int $destinationCity, int $weight = 1000, string $courier = 'jne', ?string $provinsi = null, ?string $kota = null): array
    {
        $weight = max(100, $weight); // minimal 100 gram
        $courier = strtolower(trim($courier));
        $cacheKey = "rajaongkir_cost_{$this->originCity}_{$destinationCity}_{$weight}_{$courier}_" . md5(($provinsi ?? '') . ($kota ?? ''));

        return Cache::remember($cacheKey, 60 * 60 * 12, function () use ($destinationCity, $weight, $courier, $provinsi, $kota) {
            try {
                if ($this->apiKey) {
                    $response = Http::timeout($this->timeout)
                        ->withHeaders(['key' => $this->apiKey])
                        ->post("{$this->baseUrl}/cost", [
                            'origin' => $this->originCity,
                            'destination' => $destinationCity,
                            'weight' => $weight,
                            'courier' => $courier,
                        ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['rajaongkir']['results'][0]['costs']) && !empty($data['rajaongkir']['results'][0]['costs'])) {
                            return $this->formatCostResults($data['rajaongkir']['results'][0], $courier);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning("RajaOngkir calculateCost fallback triggered: " . $e->getMessage());
            }

            return $this->getFallbackCost($destinationCity, $weight, $courier, $provinsi, $kota);
        });
    }

    /**
     * Format struktur hasil ongkir agar seragam dan rapi untuk frontend.
     */
    protected function formatCostResults(array $result, string $courier): array
    {
        $costs = [];
        $courierName = strtoupper($result['code'] ?? $courier);

        foreach ($result['costs'] as $item) {
            $service = $item['service'];
            $description = $item['description'];
            $costVal = $item['cost'][0]['value'] ?? 0;
            $etd = $item['cost'][0]['etd'] ?? '-';

            // Bersihkan format estimasi hari
            if (!empty($etd) && !str_contains(strtolower($etd), 'hari')) {
                $etd = "{$etd} Hari";
            }

            $costs[] = [
                'courier_code' => strtolower($courier),
                'courier_name' => $courierName,
                'service' => $service,
                'description' => $description,
                'cost' => (int) $costVal,
                'formatted_cost' => 'Rp' . number_format($costVal, 0, ',', '.'),
                'etd' => $etd,
            ];
        }

        return $costs;
    }

    /**
     * Fallback data provinsi jika jaringan RajaOngkir sedang timeout/unreachable.
     */
    protected function getFallbackProvinces(): array
    {
        return [
            ['province_id' => '10', 'province' => 'Jawa Tengah'],
            ['province_id' => '6', 'province' => 'DKI Jakarta'],
            ['province_id' => '9', 'province' => 'Jawa Barat'],
            ['province_id' => '11', 'province' => 'Jawa Timur'],
            ['province_id' => '5', 'province' => 'DI Yogyakarta'],
            ['province_id' => '3', 'province' => 'Banten'],
            ['province_id' => '1', 'province' => 'Bali'],
            ['province_id' => '34', 'province' => 'Sumatera Utara'],
            ['province_id' => '24', 'province' => 'Riau'],
            ['province_id' => '32', 'province' => 'Sumatera Barat'],
        ];
    }

    /**
     * Fallback data kota jika jaringan RajaOngkir sedang timeout/unreachable.
     */
    protected function getFallbackCities(int $provinceId): array
    {
        $data = [
            // Jawa Tengah (Prov 10)
            10 => [
                ['city_id' => '399', 'type' => 'Kota', 'city_name' => 'Semarang', 'postal_code' => '50135'],
                ['city_id' => '398', 'type' => 'Kabupaten', 'city_name' => 'Semarang', 'postal_code' => '50511'],
                ['city_id' => '427', 'type' => 'Kota', 'city_name' => 'Surakarta (Solo)', 'postal_code' => '57113'],
                ['city_id' => '249', 'type' => 'Kota', 'city_name' => 'Magelang', 'postal_code' => '56133'],
                ['city_id' => '349', 'type' => 'Kota', 'city_name' => 'Pekalongan', 'postal_code' => '51122'],
                ['city_id' => '449', 'type' => 'Kota', 'city_name' => 'Tegal', 'postal_code' => '52114'],
                ['city_id' => '74', 'type' => 'Kabupaten', 'city_name' => 'Banyumas (Purwokerto)', 'postal_code' => '53114'],
                ['city_id' => '209', 'type' => 'Kabupaten', 'city_name' => 'Kudus', 'postal_code' => '59311'],
            ],
            // DKI Jakarta (Prov 6)
            6 => [
                ['city_id' => '151', 'type' => 'Kota', 'city_name' => 'Jakarta Barat', 'postal_code' => '11220'],
                ['city_id' => '152', 'type' => 'Kota', 'city_name' => 'Jakarta Pusat', 'postal_code' => '10540'],
                ['city_id' => '153', 'type' => 'Kota', 'city_name' => 'Jakarta Selatan', 'postal_code' => '12240'],
                ['city_id' => '154', 'type' => 'Kota', 'city_name' => 'Jakarta Timur', 'postal_code' => '13330'],
                ['city_id' => '155', 'type' => 'Kota', 'city_name' => 'Jakarta Utara', 'postal_code' => '14140'],
            ],
            // Jawa Barat (Prov 9)
            9 => [
                ['city_id' => '23', 'type' => 'Kota', 'city_name' => 'Bandung', 'postal_code' => '40111'],
                ['city_id' => '78', 'type' => 'Kota', 'city_name' => 'Bekasi', 'postal_code' => '17121'],
                ['city_id' => '79', 'type' => 'Kota', 'city_name' => 'Bogor', 'postal_code' => '16119'],
                ['city_id' => '115', 'type' => 'Kota', 'city_name' => 'Depok', 'postal_code' => '16416'],
                ['city_id' => '108', 'type' => 'Kota', 'city_name' => 'Cirebon', 'postal_code' => '45116'],
            ],
            // Jawa Timur (Prov 11)
            11 => [
                ['city_id' => '444', 'type' => 'Kota', 'city_name' => 'Surabaya', 'postal_code' => '60119'],
                ['city_id' => '255', 'type' => 'Kota', 'city_name' => 'Malang', 'postal_code' => '65112'],
                ['city_id' => '409', 'type' => 'Kabupaten', 'city_name' => 'Sidoarjo', 'postal_code' => '61219'],
            ],
            // DI Yogyakarta (Prov 5)
            5 => [
                ['city_id' => '501', 'type' => 'Kota', 'city_name' => 'Yogyakarta', 'postal_code' => '55111'],
                ['city_id' => '419', 'type' => 'Kabupaten', 'city_name' => 'Sleman', 'postal_code' => '55511'],
                ['city_id' => '39', 'type' => 'Kabupaten', 'city_name' => 'Bantul', 'postal_code' => '55711'],
            ],
        ];

        return $data[$provinceId] ?? [
            ['city_id' => (string) $provinceId, 'type' => 'Kota', 'city_name' => 'Ibukota Provinsi ' . $provinceId, 'postal_code' => '00000']
        ];
    }

    /**
     * Fallback estimasi ongkir berdasarkan estimasi zona jarak dari Gudang Pusat Semarang (City ID 399).
     */
    protected function getFallbackCost(int $destinationCity, int $weight, string $courier, ?string $provinsi = null, ?string $kota = null): array
    {
        $weightInKg = ceil($weight / 1000);
        $prov = strtolower($provinsi ?? '');
        $city = strtolower($kota ?? '');

        // 1. Zona Papua (cek sebelum kota/id default agar tidak tertimpa jika ID belum terpetakan)
        if (str_contains($prov, 'papua') || in_array($destinationCity, [160, 431, 269])) {
            $baseRate = 89000;
            $etd = '4-7 Hari';
        }
        // 2. Zona Maluku & Maluku Utara
        elseif (str_contains($prov, 'maluku') || in_array($destinationCity, [19, 477])) {
            $baseRate = 65000;
            $etd = '4-6 Hari';
        }
        // 3. Zona Sulawesi & Gorontalo
        elseif (str_contains($prov, 'sulawesi') || str_contains($prov, 'gorontalo') || in_array($destinationCity, [254, 267, 334, 128])) {
            $baseRate = 44000;
            $etd = '3-5 Hari';
        }
        // 4. Zona Kalimantan
        elseif (str_contains($prov, 'kalimantan') || in_array($destinationCity, [365, 366, 38, 403])) {
            $baseRate = 38000;
            $etd = '3-5 Hari';
        }
        // 5. Zona Sumatera & Kepulauan
        elseif (str_contains($prov, 'sumatera') || str_contains($prov, 'riau') || str_contains($prov, 'aceh') || str_contains($prov, 'lampung') || str_contains($prov, 'jambi') || str_contains($prov, 'bengkulu') || str_contains($prov, 'bangka') || in_array($destinationCity, [278, 327, 340, 62])) {
            $baseRate = 32000;
            $etd = '3-4 Hari';
        }
        // 6. Zona Bali & Nusa Tenggara
        elseif (str_contains($prov, 'bali') || str_contains($prov, 'nusa tenggara') || in_array($destinationCity, [114, 281, 213])) {
            $baseRate = 27000;
            $etd = '2-4 Hari';
        }
        // 7. Zona Semarang Intra-Kota
        elseif ($destinationCity == 399 || $destinationCity == 398 || str_contains($city, 'semarang')) {
            $baseRate = 9000;
            $etd = '1-2 Hari';
        }
        // 8. Zona Jawa Tengah & DIY
        elseif (str_contains($prov, 'jawa tengah') || str_contains($prov, 'yogyakarta') || in_array($destinationCity, [427, 249, 349, 449, 74, 209, 501, 419, 39])) {
            $baseRate = 13000;
            $etd = '1-2 Hari';
        }
        // 9. Zona Pulau Jawa Lainnya (Jabodetabek, Jawa Barat, Jawa Timur, Banten)
        elseif (str_contains($prov, 'jakarta') || str_contains($prov, 'jawa barat') || str_contains($prov, 'jawa timur') || str_contains($prov, 'banten') || in_array($destinationCity, [151, 152, 153, 154, 155, 23, 78, 115, 444, 255])) {
            $baseRate = 19000;
            $etd = '2-3 Hari';
        }
        // Default nasional
        else {
            $baseRate = 28000;
            $etd = '3-5 Hari';
        }

        $courierName = strtoupper($courier);

        return [
            [
                'courier_code' => $courier,
                'courier_name' => $courierName,
                'service' => 'REG',
                'description' => "Layanan Reguler {$courierName}",
                'cost' => $baseRate * $weightInKg,
                'formatted_cost' => 'Rp' . number_format($baseRate * $weightInKg, 0, ',', '.'),
                'etd' => $etd,
            ],
            [
                'courier_code' => $courier,
                'courier_name' => $courierName,
                'service' => 'YES',
                'description' => "Layanan Kilat Esok Sampai {$courierName}",
                'cost' => ($baseRate + 22000) * $weightInKg,
                'formatted_cost' => 'Rp' . number_format(($baseRate + 22000) * $weightInKg, 0, ',', '.'),
                'etd' => str_contains($prov, 'papua') || str_contains($prov, 'maluku') ? '2-3 Hari' : '1-2 Hari',
            ],
            [
                'courier_code' => $courier,
                'courier_name' => $courierName,
                'service' => 'OKE',
                'description' => "Layanan Ekonomis {$courierName}",
                'cost' => max(9000, ($baseRate - 6000)) * $weightInKg,
                'formatted_cost' => 'Rp' . number_format(max(9000, ($baseRate - 6000)) * $weightInKg, 0, ',', '.'),
                'etd' => '4-8 Hari',
            ],
        ];
    }
}

