<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 10 produk paling baru yang ditambahkan untuk bagian New Release di Beranda
        $newReleaseProducts = [];
        try {
            $latestProduks = Produk::with(['kategori', 'varianSkus'])
                ->where('status', 'active')
                ->orderByDesc('created_at')
                ->orderByDesc('id_produk')
                ->limit(10)
                ->get();

            $newReleaseProducts = $latestProduks->map(function (Produk $p) {
                $colors = $p->varianSkus->pluck('warna')->filter()->unique()->values()->all();

                return [
                    'id'            => $p->id_produk,
                    'name'          => $p->nama_produk,
                    'slug'          => Str::slug($p->nama_produk) . '-' . $p->id_produk,
                    'brand'         => $p->brand ?: 'FERVENT ATELIER',
                    'category'      => $p->kategori?->nama_kategori ?? 'New Arrival',
                    'price'         => (float) $p->harga_dasar,
                    'originalPrice' => ($p->harga_coret && (float) $p->harga_coret > (float) $p->harga_dasar) ? (float) $p->harga_coret : null,
                    'discount'      => ($p->diskon && (int) $p->diskon > 0) ? (int) $p->diskon : null,
                    'badge'         => $p->badge ?: 'NEW',
                    'colors'        => !empty($colors) ? $colors : ['#1B2A4A', '#111827'],
                    'image'         => $p->gambar_url ?: ($p->gambar ?: asset('images/products/blazer-navy.jpg')),
                ];
            })->all();
        } catch (\Throwable $e) {
            $newReleaseProducts = [];
        }

        return view('layout.age.home', compact('newReleaseProducts'));
    }
}
