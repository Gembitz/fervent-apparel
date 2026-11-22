<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Tampilkan katalog produk dengan multi-fitur filter dan pencarian.
     * Filter yang didukung: Kategori, Trend Style, Bahan, dan Rentang Harga.
     */
    public function index(Request $request, $category = null)
    {
        // Redirect jika kategori men
        $catParam = strtolower($category ?? $request->query('category') ?? '');
        if ($catParam === 'men' || $request->segment(2) === 'men') {
            return view('layout.age.men');
        }

        // Query builder produk aktif
        $query = Produk::with(['kategori', 'varianSkus'])
            ->where('status', 'active');

        // 1. Pencarian keyword (Nama produk, deskripsi, atau brand)
        if ($request->filled('q')) {
            $keyword = trim($request->query('q'));
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('nama_produk', 'ILIKE', "%{$keyword}%")
                  ->orWhere('deskripsi', 'ILIKE', "%{$keyword}%")
                  ->orWhere('brand', 'ILIKE', "%{$keyword}%")
                  ->orWhereHas('kategori', function (Builder $kq) use ($keyword) {
                      $kq->where('nama_kategori', 'ILIKE', "%{$keyword}%")
                         ->orWhere('trend_style', 'ILIKE', "%{$keyword}%")
                         ->orWhere('bahan', 'ILIKE', "%{$keyword}%");
                  });
            });
        }

        // 2. Filter Kategori (Bisa berupa single slug/string atau array kategori)
        $selectedCategories = [];
        if ($request->has('categories')) {
            $selectedCategories = (array) $request->query('categories');
        } elseif ($category) {
            $selectedCategories = [Str::title(str_replace('-', ' ', $category))];
        } elseif ($request->filled('category')) {
            $selectedCategories = [Str::title(str_replace('-', ' ', $request->query('category')))];
        }

        if (!empty($selectedCategories)) {
            $query->whereHas('kategori', function (Builder $q) use ($selectedCategories) {
                $q->where(function (Builder $subQ) use ($selectedCategories) {
                    foreach ($selectedCategories as $cat) {
                        $subQ->orWhere('nama_kategori', 'ILIKE', "%{$cat}%");
                    }
                });
            });
        }

        // 3. Filter Trend Style
        $selectedTrends = [];
        if ($request->filled('trend_style')) {
            $selectedTrends = (array) $request->query('trend_style');
            $query->whereHas('kategori', function (Builder $q) use ($selectedTrends) {
                $q->where(function (Builder $subQ) use ($selectedTrends) {
                    foreach ($selectedTrends as $trend) {
                        $subQ->orWhere('trend_style', 'ILIKE', "%{$trend}%");
                    }
                });
            });
        }

        // 4. Filter Bahan
        $selectedBahan = [];
        if ($request->filled('bahan')) {
            $selectedBahan = (array) $request->query('bahan');
            $query->whereHas('kategori', function (Builder $q) use ($selectedBahan) {
                $q->where(function (Builder $subQ) use ($selectedBahan) {
                    foreach ($selectedBahan as $b) {
                        $subQ->orWhere('bahan', 'ILIKE', "%{$b}%");
                    }
                });
            });
        }

        // 5. Filter Rentang Harga (harga_dasar)
        $priceMin = $request->query('price_min');
        $priceMax = $request->query('price_max');

        if (is_numeric($priceMin) && $priceMin > 0) {
            $query->where('harga_dasar', '>=', (float) $priceMin);
        }

        if (is_numeric($priceMax) && $priceMax > 0) {
            $query->where('harga_dasar', '<=', (float) $priceMax);
        }

        // 6. Filter Quick Filter (badge/status/sale)
        if ($request->filled('badge')) {
            $badge = strtoupper($request->query('badge'));
            if ($badge === 'SALE') {
                // Menu SALE HANYA menampilkan produk yang aktif memiliki diskon (diskon > 0 atau ada harga_coret)
                $query->where(function (Builder $q) {
                    $q->where('diskon', '>', 0)
                      ->orWhere(function (Builder $sub) {
                          $sub->whereNotNull('harga_coret')
                              ->whereColumn('harga_coret', '>', 'harga_dasar');
                      });
                });
            } else {
                $query->where('badge', $badge);
            }
        }

        // 7. Pengurutan (Sorting)
        $sortBy = $request->query('sort', 'newest');
        switch ($sortBy) {
            case 'price-low':
                $query->orderBy('harga_dasar', 'asc');
                break;
            case 'price-high':
                $query->orderBy('harga_dasar', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'popular':
                $query->orderBy('rating', 'desc')->orderBy('id_produk', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('id_produk', 'desc');
                break;
        }

        // Ambil hasil produk
        $produkCollection = $query->get();

        // Transformasikan model Produk ke format array yang diharapkan oleh view & komponen
        $products = $produkCollection->map(function ($p) {
            $colors = $p->varianSkus->pluck('warna')->filter()->unique()->values()->all();
            $sizes = $p->varianSkus->pluck('ukuran')->filter()->unique()->values()->all();

            return [
                'id' => $p->id_produk,
                'name' => $p->nama_produk,
                'slug' => Str::slug($p->nama_produk) . '-' . $p->id_produk,
                'brand' => $p->brand ?? 'FERVENT ATELIER',
                'price' => (float) $p->harga_dasar,
                'originalPrice' => $p->harga_coret ? (float) $p->harga_coret : null,
                'discount' => $p->diskon ? (int) $p->diskon : null,
                'rating' => (float) $p->rating,
                'reviews' => rand(40, 250),
                'colors' => !empty($colors) ? $colors : ['#1B2A4A'],
                'badge' => $p->badge,
                'category' => $p->kategori?->nama_kategori ?? 'Koleksi',
                'sizes' => !empty($sizes) ? $sizes : ['S', 'M', 'L'],
                'image' => $p->gambar ?: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80',
                'description' => $p->deskripsi,
            ];
        })->all();

        // Dapatkan data Master Filter untuk Sidebar
        $kategoriList = Kategori::withCount('produks')->get();

        $categories = $kategoriList->map(function ($k) {
            return [
                'name' => $k->nama_kategori,
                'count' => $k->produks_count,
            ];
        })->all();

        // Trend Styles unik dari Kategori
        $trendStyles = $kategoriList->pluck('trend_style')
            ->filter()
            ->flatMap(function ($item) {
                return array_map('trim', explode('/', $item));
            })
            ->unique()
            ->values()
            ->all();

        // Bahan / Material unik dari Kategori
        $materialList = $kategoriList->pluck('bahan')
            ->filter()
            ->flatMap(function ($item) {
                return array_map('trim', explode('/', $item));
            })
            ->unique()
            ->values()
            ->all();

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

        $colorPalette = [
            ['name' => 'Black', 'hex' => '#111827'],
            ['name' => 'Navy', 'hex' => '#1B2A4A'],
            ['name' => 'Gray', 'hex' => '#6B7280'],
            ['name' => 'White', 'hex' => '#FFFFFF'],
            ['name' => 'Red', 'hex' => '#DC2626'],
            ['name' => 'Pink', 'hex' => '#EC4899'],
            ['name' => 'Blue', 'hex' => '#2563EB'],
            ['name' => 'Teal', 'hex' => '#0D9488'],
        ];

        return view('products.index', compact(
            'products',
            'categories',
            'trendStyles',
            'materialList',
            'sizes',
            'colorPalette',
            'selectedCategories',
            'selectedTrends',
            'selectedBahan',
            'priceMin',
            'priceMax',
            'sortBy'
        ));
    }

    /**
     * Tampilkan detail produk.
     */
    public function show($slug)
    {
        // Ekstrak ID di akhir slug jika ada (format: nama-produk-ID)
        $id = null;
        if (preg_match('/-(\d+)$/', $slug, $matches)) {
            $id = $matches[1];
        }

        $p = null;
        if ($id) {
            $p = Produk::with(['kategori', 'varianSkus'])->find($id);
        }

        if (!$p) {
            $p = Produk::with(['kategori', 'varianSkus'])->first();
        }

        if (!$p) {
            abort(404, 'Produk tidak ditemukan');
        }

        $colors = $p->varianSkus->pluck('warna')->filter()->unique()->values()->all();
        $sizes = $p->varianSkus->pluck('ukuran')->filter()->unique()->values()->all();

        $product = [
            'id' => $p->id_produk,
            'name' => $p->nama_produk,
            'slug' => Str::slug($p->nama_produk) . '-' . $p->id_produk,
            'brand' => $p->brand ?? 'FERVENT ATELIER',
            'price' => (float) $p->harga_dasar,
            'originalPrice' => $p->harga_coret ? (float) $p->harga_coret : null,
            'discount' => $p->diskon ? (int) $p->diskon : null,
            'rating' => (float) $p->rating,
            'reviews' => 128,
            'colors' => !empty($colors) ? $colors : ['#1B2A4A'],
            'badge' => $p->badge,
            'category' => $p->kategori?->nama_kategori ?? 'Dresses',
            'sizes' => !empty($sizes) ? $sizes : ['S', 'M', 'L'],
            'image' => $p->gambar ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80',
            'description' => $p->deskripsi,
        ];

        // Related products
        $relatedDb = Produk::where('id_produk', '!=', $p->id_produk)->take(4)->get();
        $relatedProducts = $relatedDb->map(function ($rel) {
            return [
                'id' => $rel->id_produk,
                'name' => $rel->nama_produk,
                'slug' => Str::slug($rel->nama_produk) . '-' . $rel->id_produk,
                'brand' => $rel->brand ?? 'FERVENT ATELIER',
                'price' => (float) $rel->harga_dasar,
                'originalPrice' => $rel->harga_coret ? (float) $rel->harga_coret : null,
                'discount' => $rel->diskon ? (int) $rel->diskon : null,
                'rating' => (float) $rel->rating,
                'reviews' => 95,
                'colors' => ['#1B2A4A'],
                'badge' => $rel->badge,
                'image' => $rel->gambar ?: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
            ];
        })->all();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
