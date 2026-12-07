<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman Beranda utama beserta 10 produk paling baru (New Release).
     */
    public function index(): View
    {
        $newReleaseProducts = $this->getLatestTenProducts();

        return view('layout.age.home', compact('newReleaseProducts'));
    }

    /**
     * Ambil maksimal 10 produk aktif paling baru yang ditambahkan ke database.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getLatestTenProducts(): array
    {
        try {
            $latestProduks = Produk::with(['kategori', 'varianSkus'])
                ->where('status', 'active')
                ->orderByDesc('created_at')
                ->orderByDesc('id_produk')
                ->limit(10)
                ->get();

            return $latestProduks->map(function (Produk $product): array {
                $colors = $product->varianSkus
                    ->pluck('warna')
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                $hasDiscount = $product->harga_coret
                    && (float) $product->harga_coret > (float) $product->harga_dasar;

                return [
                    'id'            => $product->id_produk,
                    'name'          => $product->nama_produk,
                    'slug'          => Str::slug($product->nama_produk) . '-' . $product->id_produk,
                    'brand'         => $product->brand ?: 'FERVENT ATELIER',
                    'category'      => $product->kategori?->nama_kategori ?? 'New Arrival',
                    'price'         => (float) $product->harga_dasar,
                    'originalPrice' => $hasDiscount ? (float) $product->harga_coret : null,
                    'discount'      => ($product->diskon && (int) $product->diskon > 0) ? (int) $product->diskon : null,
                    'badge'         => $product->badge ?: 'NEW',
                    'colors'        => ! empty($colors) ? $colors : ['#1B2A4A', '#111827'],
                    'image'         => $product->gambar_url ?: ($product->gambar ?: asset('images/products/blazer-navy.jpg')),
                ];
            })->all();
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Menampilkan halaman katalog collections statis.
     */
    public function collectionsPage()
    {
        return view('layout.age.collections');
    }
}
