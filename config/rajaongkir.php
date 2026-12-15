<?php

return [
    /*
    |--------------------------------------------------------------------------
    | RajaOngkir API Configuration
    |--------------------------------------------------------------------------
    | Kredensial dan endpoint RajaOngkir. Semua nilai diambil dari .env demi keamanan.
    */

    'api_key' => env('RAJAONGKIR_API_KEY'),
    'base_url' => env('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter'),
    
    // Asal Pengiriman Toko (Semarang Kota = 399)
    'origin_city' => env('RAJAONGKIR_ORIGIN_CITY', 399),
    'origin_type' => env('RAJAONGKIR_ORIGIN_TYPE', 'city'),
    
    // Timeout request HTTP dalam detik
    'timeout' => env('RAJAONGKIR_TIMEOUT', 10),

    // Kurir default yang didukung (Starter: jne, pos, tiki)
    'couriers' => ['jne', 'pos', 'tiki'],
];

