<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\UlasanProduk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private function getDummyProducts(): array
    {
        return [
            ['id' => 1, 'name' => 'Structured Azure Wrap Blazer', 'slug' => 'structured-azure-wrap-blazer', 'brand' => 'FERVENT ATELIER', 'price' => 489000, 'originalPrice' => 699000, 'discount' => 30, 'rating' => 4.9, 'reviews' => 128, 'colors' => ['#1B2A4A', '#2563EB'], 'badge' => 'TRENDING', 'category' => 'Dresses', 'sizes' => ['S', 'M', 'L'], 'image' => 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80', 'description' => 'A beautifully structured blazer in azure blue with wrap-front detailing. Perfect for office-to-evening transitions.'],
            ['id' => 2, 'name' => 'Draped Poplin Midi Dress', 'slug' => 'draped-poplin-midi-dress', 'brand' => 'STUDIO 94', 'price' => 349000, 'originalPrice' => null, 'discount' => null, 'rating' => 4.8, 'reviews' => 94, 'colors' => ['#1B2A4A'], 'badge' => 'NEW', 'category' => 'Dresses', 'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80', 'description' => 'Effortlessly elegant midi dress in crisp poplin fabric with draped front detail.'],
            ['id' => 3, 'name' => 'Bias-Cut Terracotta Silk Skirt', 'slug' => 'bias-cut-terracotta-silk-skirt', 'brand' => 'FERVENT ATELIER', 'price' => 545000, 'originalPrice' => 780000, 'discount' => 30, 'rating' => 5.0, 'reviews' => 62, 'colors' => ['#1B2A4A', '#DC2626'], 'badge' => 'SALE', 'category' => 'Skirts', 'sizes' => ['S', 'M'], 'image' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=800&q=80', 'description' => 'Luxurious silk skirt with a flattering bias cut in warm terracotta.'],
            ['id' => 4, 'name' => 'Sage Relaxed Linen Jumpsuit', 'slug' => 'sage-relaxed-linen-jumpsuit', 'brand' => 'FERVENT BASICS', 'price' => 299000, 'originalPrice' => null, 'discount' => null, 'rating' => 4.7, 'reviews' => 215, 'colors' => ['#1B2A4A', '#6B7280'], 'badge' => null, 'category' => 'Tops & Blouses', 'sizes' => ['M', 'L', 'XL'], 'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80', 'description' => 'Relaxed-fit linen jumpsuit in calming sage green. Weekend-ready comfort.'],
            ['id' => 5, 'name' => 'Midnight Velvet Evening Gown', 'slug' => 'midnight-velvet-evening-gown', 'brand' => 'FERVENT ATELIER', 'price' => 1250000, 'originalPrice' => null, 'discount' => null, 'rating' => 4.9, 'reviews' => 43, 'colors' => ['#111827'], 'badge' => 'NEW', 'category' => 'Dresses', 'sizes' => ['XS', 'S', 'M'], 'image' => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=800&q=80', 'description' => 'Show-stopping velvet gown in deepest midnight. Floor-length with subtle train.'],
            ['id' => 6, 'name' => 'Coastal Breeze Knit Top', 'slug' => 'coastal-breeze-knit-top', 'brand' => 'FERVENT BASICS', 'price' => 199000, 'originalPrice' => 299000, 'discount' => 33, 'rating' => 4.5, 'reviews' => 189, 'colors' => ['#FFFFFF', '#F3F4F6', '#BFDBFE'], 'badge' => 'SALE', 'category' => 'Tops & Blouses', 'sizes' => ['S', 'M', 'L', 'XL'], 'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80', 'description' => 'Lightweight knit top in soft cotton blend. Perfect for coastal getaways.'],
            ['id' => 7, 'name' => 'Tailored Wool Trench Coat', 'slug' => 'tailored-wool-trench-coat', 'brand' => 'STUDIO 94', 'price' => 899000, 'originalPrice' => null, 'discount' => null, 'rating' => 4.8, 'reviews' => 56, 'colors' => ['#78716C', '#1B2A4A'], 'badge' => 'TRENDING', 'category' => 'Outerwear', 'sizes' => ['S', 'M', 'L'], 'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=800&q=80', 'description' => 'Impeccably tailored trench coat in premium wool blend.'],
            ['id' => 8, 'name' => 'Wide Leg Palazzo Pants', 'slug' => 'wide-leg-palazzo-pants', 'brand' => 'FERVENT BASICS', 'price' => 329000, 'originalPrice' => null, 'discount' => null, 'rating' => 4.6, 'reviews' => 134, 'colors' => ['#1B2A4A', '#F5F5DC'], 'badge' => 'FAST DELIVERY', 'category' => 'Pants & Trousers', 'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'], 'image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80', 'description' => 'Flowy palazzo pants with a flattering wide-leg silhouette.'],
        ];
    }

    /**
     * Ambil daftar produk aktif dari database dan petakan ke format kartu produk etalase.
     */
    private function getCatalogProducts(): array
    {
        try {
            $dbProduks = Produk::with(['kategori', 'varianSkus'])
                ->where('status', 'active')
                ->orderBy('id_produk')
                ->get();

            if ($dbProduks->isEmpty()) {
                return $this->getDummyProducts();
            }

            return $dbProduks->map(function (Produk $produk) {
                $colors = $produk->varianSkus->pluck('warna')->filter()->unique()->values()->all();
                $sizes = $produk->varianSkus->pluck('ukuran')->filter()->unique()->values()->all();
                $originalPrice = ($produk->harga_coret !== null && (float) $produk->harga_coret > 0)
                    ? (int) round($produk->harga_coret)
                    : null;
                $discount = ($produk->diskon !== null && (int) $produk->diskon > 0)
                    ? (int) $produk->diskon
                    : null;

                return [
                    'id' => $produk->id_produk,
                    'name' => $produk->nama_produk,
                    'slug' => Str::slug($produk->nama_produk) . '-' . $produk->id_produk,
                    'base_slug' => Str::slug($produk->nama_produk),
                    'brand' => $produk->brand ?: 'FERVENT ATELIER',
                    'price' => (int) round($produk->harga_dasar),
                    'originalPrice' => $originalPrice,
                    'discount' => $discount,
                    'rating' => $produk->rating > 0 ? round($produk->rating, 1) : 4.8,
                    'reviews' => 24 + ($produk->id_produk * 11),
                    'colors' => ! empty($colors) ? $colors : ['#1B2A4A'],
                    'badge' => $produk->badge,
                    'category' => $produk->kategori?->nama_kategori ?? 'Collections',
                    'sizes' => ! empty($sizes) ? $sizes : ['S', 'M', 'L'],
                    'image' => $produk->gambar_url ?? 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80',
                    'description' => $produk->deskripsi ?? 'Koleksi pilihan FERVENT APPAREL.',
                ];
            })->all();
        } catch (\Throwable $e) {
            return $this->getDummyProducts();
        }
    }

    public function index(Request $request, $category = null)
    {
        // Redirect jika kategori men atau sale
        $catParam = strtolower($category ?? $request->query('category') ?? '');
        if ($catParam === 'men' || $request->segment(2) === 'men') {
            return view('layout.age.men');
        }
        if ($catParam === 'sale' || $request->segment(2) === 'sale') {
            return redirect()->route('sale.index');
        }

        // Query builder produk aktif
        $query = Produk::with(['kategori', 'varianSkus'])
            ->where('status', 'active');

        // 1. Pencarian keyword (Nama produk, deskripsi, atau brand)
        if ($request->filled('q')) {
            $keyword = trim($request->query('q'));
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('nama_produk', 'LIKE', "%{$keyword}%")
                  ->orWhere('deskripsi', 'LIKE', "%{$keyword}%")
                  ->orWhere('brand', 'LIKE', "%{$keyword}%")
                  ->orWhereHas('kategori', function (Builder $kq) use ($keyword) {
                      $kq->where('nama_kategori', 'LIKE', "%{$keyword}%")
                         ->orWhere('trend_style', 'LIKE', "%{$keyword}%")
                         ->orWhere('bahan', 'LIKE', "%{$keyword}%");
                  });
            });
        }

        // 2. Filter Gender & Kategori (Bisa berupa single slug/string atau array kategori)
        $selectedCategories = [];
        $isNewRelease = ($catParam === 'new-release' || $catParam === 'new release' || $request->routeIs('new-release.*'));
        $activeGender = strtolower((string) $request->query('gender', ''));

        if ($catParam === 'women' || $catParam === 'wanita') {
            $activeGender = 'women';
        }

        if ($isNewRelease) {
            // New Release: hanya ambil maksimal 10 produk paling baru yang ditambahkan
            $latestTenIds = Produk::where('status', 'active')
                ->orderByDesc('created_at')
                ->orderByDesc('id_produk')
                ->limit(10)
                ->pluck('id_produk')
                ->all();

            $query->whereIn('id_produk', $latestTenIds);
        } elseif ($activeGender === 'women') {
            // Women: HANYA tampilkan produk dari kategori khusus wanita (gender = 'women')
            $query->whereHas('kategori', function (Builder $q) {
                $q->where('gender', 'women');
            });
        } elseif ($activeGender === 'men') {
            // Men: HANYA tampilkan produk dari kategori khusus pria (gender = 'men')
            $query->whereHas('kategori', function (Builder $q) {
                $q->where('gender', 'men');
            });
        }

        if ($request->has('categories')) {
            $selectedCategories = array_filter((array) $request->query('categories'));
        } elseif ($category && ! in_array($catParam, ['women', 'wanita', 'men', 'new-release', 'new release'], true)) {
            $selectedCategories = [Str::title(str_replace('-', ' ', $category))];
        } elseif ($request->filled('category') && ! in_array($catParam, ['women', 'wanita', 'men', 'new-release', 'new release'], true)) {
            $selectedCategories = [Str::title(str_replace('-', ' ', $request->query('category')))];
        }

        if (!empty($selectedCategories)) {
            $query->whereHas('kategori', function (Builder $q) use ($selectedCategories) {
                $q->where(function (Builder $subQ) use ($selectedCategories) {
                    foreach ($selectedCategories as $cat) {
                        $subQ->orWhere('nama_kategori', '=', $cat)
                             ->orWhere('nama_kategori', 'LIKE', "%{$cat}%");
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
                        $subQ->orWhere('trend_style', 'LIKE', "%{$trend}%");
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
                        $subQ->orWhere('bahan', 'LIKE', "%{$b}%");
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
                $query->orderByDesc('created_at')->orderByDesc('id_produk');
                break;
        }

        // Batasi maksimal 10 produk terbaru untuk halaman New Release
        if ($isNewRelease) {
            $query->limit(10);
        }

        // Ambil hasil produk
        $produkCollection = $query->get();

        // Transformasikan model Produk ke format array yang diharapkan oleh view & komponen
        $products = $produkCollection->map(function ($p) use ($isNewRelease) {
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
                'badge' => $isNewRelease ? ($p->badge ?: 'NEW') : $p->badge,
                'category' => $p->kategori?->nama_kategori ?? 'Koleksi',
                'sizes' => !empty($sizes) ? $sizes : ['S', 'M', 'L'],
                'image' => $p->gambar_url ?: ($p->gambar ?: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80'),
                'description' => $p->deskripsi,
            ];
        })->all();

        // Dapatkan data Master Filter untuk Sidebar (sesuaikan dengan gender aktif bila ada)
        $kategoriQuery = Kategori::withCount(['produks' => fn (Builder $q) => $q->where('status', 'active')]);
        if (in_array($activeGender, ['women', 'men'], true)) {
            $kategoriQuery->where('gender', $activeGender);
        }
        $kategoriList = $kategoriQuery->orderBy('gender')->orderBy('nama_kategori')->get();

        $categories = $kategoriList->map(function ($k) {
            return [
                'name'   => $k->nama_kategori,
                'gender' => $k->gender ?? 'women',
                'count'  => $k->produks_count,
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
            'sortBy',
            'isNewRelease',
            'activeGender'
        ));
    }

    /**
     * Tampilkan detail produk.
     */
    public function show($slug)
    {
        $produk = null;

        // 1. Cek jika parameter adalah ID produk numerik langsung (misal: /products/9)
        if (is_numeric($slug)) {
            $produk = Produk::with(['kategori', 'varianSkus'])->find((int) $slug);
        }

        // 2. Cek jika terdapat suffix angka di ujung slug (misal: "...-4239575" atau "...-9")
        if (! $produk && preg_match('/-(\d+)$/', $slug, $matches)) {
            $candidateNum = (int) $matches[1];
            // Coba temukan berdasarkan ID langsung
            $produk = Produk::with(['kategori', 'varianSkus'])->find($candidateNum);

            // Atau cocokkan dengan nomor SKU (misal: MCM-STK-4239575)
            if (! $produk) {
                $produk = Produk::with(['kategori', 'varianSkus'])
                    ->where('sku', 'LIKE', '%' . $candidateNum . '%')
                    ->first();
            }
        }

        // 3. Cek pencocokan SKU produk secara eksak
        if (! $produk) {
            $cleanSku = strtoupper(str_replace(['-', ' '], ['', ''], $slug));
            $produk = Produk::with(['kategori', 'varianSkus'])
                ->whereRaw("UPPER(REPLACE(REPLACE(sku, '-', ''), ' ', '')) = ?", [$cleanSku])
                ->orWhere('sku', strtoupper($slug))
                ->first();
        }

        // 4. Cek pencocokan slug nama produk dari database
        if (! $produk) {
            $targetSlug = Str::slug($slug);
            $allActive = Produk::with(['kategori', 'varianSkus'])->where('status', 'active')->get();

            $produk = $allActive->first(function (Produk $p) use ($targetSlug) {
                $pSlug = Str::slug($p->nama_produk);
                $pFullSlug = Str::slug($p->nama_produk . '-' . $p->id_produk);
                return $pSlug === $targetSlug
                    || $pFullSlug === $targetSlug
                    || Str::startsWith($targetSlug, $pSlug)
                    || Str::startsWith($pSlug, $targetSlug)
                    || (Str::contains($targetSlug, 'mcm') && Str::contains(strtolower($p->nama_produk), 'mcm'));
            });
        }

        // 5. Fallback cerdas: jika slug mengindikasikan produk pria, fallback ke produk pria pertama
        if (! $produk) {
            $targetSlug = Str::slug($slug);
            if (Str::contains($targetSlug, ['men', 'kemeja', 'chino', 'polo', 'bomber', 'flannel', 'denim', 'pria', 'suit', 'oxford'])) {
                $produk = Produk::with(['kategori', 'varianSkus'])
                    ->whereHas('kategori', fn ($q) => $q->where('gender', 'men'))
                    ->where('status', 'active')
                    ->first();
            }
        }

        // 6. Fallback final ke produk aktif pertama jika tidak ditemukan
        if (! $produk) {
            $produk = Produk::with(['kategori', 'varianSkus'])->where('status', 'active')->first();
        }

        // Ambil produk rekomendasi terkait dari database (prioritaskan kategori & gender yang sama)
        $currentGender = $produk?->kategori?->gender;

        $relatedDb = Produk::with(['kategori', 'varianSkus'])
            ->where('status', 'active')
            ->where('id_produk', '!=', $produk?->id_produk ?? 0)
            ->when($produk?->kategori_id, fn ($q) => $q->where('kategori_id', $produk->kategori_id))
            ->take(4)
            ->get();

        if ($relatedDb->count() < 4 && $currentGender) {
            $sameGenderMore = Produk::with(['kategori', 'varianSkus'])
                ->where('status', 'active')
                ->where('id_produk', '!=', $produk?->id_produk ?? 0)
                ->whereNotIn('id_produk', $relatedDb->pluck('id_produk'))
                ->whereHas('kategori', fn ($q) => $q->where('gender', $currentGender))
                ->take(4 - $relatedDb->count())
                ->get();
            $relatedDb = $relatedDb->merge($sameGenderMore);
        }

        // Format $relatedProducts untuk kompatibilitas <x-product-card>
        $relatedProducts = $relatedDb->map(function (Produk $p) {
            $colors = $p->varianSkus->pluck('warna')->filter()->unique()->values()->all();
            $sizes = $p->varianSkus->pluck('ukuran')->filter()->unique()->values()->all();

            return [
                'id' => $p->id_produk,
                'name' => $p->nama_produk,
                'slug' => Str::slug($p->nama_produk) . '-' . $p->id_produk,
                'brand' => $p->brand ?: 'FERVENT ATELIER',
                'price' => (int) round($p->harga_dasar),
                'originalPrice' => ($p->harga_coret && $p->harga_coret > 0) ? (int) round($p->harga_coret) : null,
                'discount' => ($p->diskon && $p->diskon > 0) ? (int) $p->diskon : null,
                'rating' => $p->rating > 0 ? round($p->rating, 1) : 4.9,
                'reviews' => 48 + ($p->id_produk * 19),
                'colors' => ! empty($colors) ? $colors : ['#1B2A4A'],
                'badge' => $p->badge,
                'category' => $p->kategori?->nama_kategori ?? 'Collections',
                'sizes' => ! empty($sizes) ? $sizes : ['S', 'M', 'L'],
                'image' => $p->gambar_url ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80',
                'description' => $p->deskripsi ?? 'Koleksi busana kontemporer premium.',
            ];
        })->all();

        // Ambil ulasan asli dari database beserta statistik rating
        $dbReviews = $produk
            ? UlasanProduk::with('user')
                ->where('produk_id', $produk->id_produk)
                ->latest('id_ulasan')
                ->get()
            : collect();

        $totalReviews = $dbReviews->count();
        $averageRating = $totalReviews > 0
            ? round((float) $dbReviews->avg('rating'), 1)
            : ($produk && $produk->rating > 0 ? round((float) $produk->rating, 1) : 0.0);

        // Siapkan struktur array $product untuk kompatibilitas
        $colors = $produk ? $produk->varianSkus->pluck('warna')->filter()->unique()->values()->all() : ['#1B2A4A'];
        $sizes = $produk ? $produk->varianSkus->pluck('ukuran')->filter()->unique()->values()->all() : ['S', 'M', 'L'];
        $product = [
            'id' => $produk?->id_produk ?? 1,
            'name' => $produk?->nama_produk ?? 'Koleksi Busana',
            'slug' => $produk ? $produk->slug : 'koleksi-busana',
            'brand' => $produk?->brand ?? 'FERVENT ATELIER',
            'sku' => $produk?->sku ?? 'FA-PRD-001',
            'price' => $produk ? (int) round($produk->harga_dasar) : 489000,
            'originalPrice' => ($produk?->harga_coret && $produk->harga_coret > 0) ? (int) round($produk->harga_coret) : null,
            'discount' => ($produk?->diskon && $produk->diskon > 0) ? (int) $produk->diskon : null,
            'rating' => $averageRating,
            'reviews' => $totalReviews,
            'colors' => ! empty($colors) ? $colors : ['#1B2A4A'],
            'badge' => $produk?->badge ?? 'EXCLUSIVE',
            'category' => $produk?->kategori?->nama_kategori ?? 'Accessories',
            'sizes' => ! empty($sizes) ? $sizes : ['Small', 'Medium', 'Large'],
            'image' => $produk?->gambar_url ?: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1000&q=80',
            'gallery' => $produk?->gallery_images ?? [],
            'description' => $produk?->deskripsi ?? '',
            'total_stok' => $produk?->total_stok ?? 10,
        ];

        $reviews = $dbReviews->map(function (UlasanProduk $rev) {
            return [
                'id' => $rev->id_ulasan,
                'author' => $rev->user?->name ?? 'Pembeli FERVENT',
                'badge' => 'Pembeli Terverifikasi',
                'rating' => (int) $rev->rating,
                'date' => $rev->created_at ? $rev->created_at->diffForHumans() : 'Baru saja',
                'title' => match ((int) $rev->rating) {
                    5 => 'Sangat Memuaskan',
                    4 => 'Kualitas Bagus',
                    3 => 'Cukup Baik',
                    2 => 'Kurang Sesuai Ekspektasi',
                    default => 'Perlu Perbaikan',
                },
                'comment' => $rev->komentar,
            ];
        })->all();

        $starBreakdown = [];
        foreach ([5, 4, 3, 2, 1] as $star) {
            $count = $dbReviews->where('rating', $star)->count();
            $starBreakdown[$star] = $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0;
        }

        $positiveCount = $dbReviews->where('rating', '>=', 4)->count();
        $satisfactionPct = $totalReviews > 0 ? (int) round(($positiveCount / $totalReviews) * 100) : 0;

        $ratingStats = [
            'average' => $averageRating,
            'total' => $totalReviews,
            'satisfaction' => $totalReviews > 0 ? $satisfactionPct . '% Pembeli Puas' : 'Belum Ada Ulasan',
            'stars' => $starBreakdown,
        ];

        $currentUser = Auth::user();
        $hasPurchased = false;
        $userReview = null;
        if ($currentUser && $produk) {
            $hasPurchased = Pesanan::where('user_id', $currentUser->id)
                ->whereIn('status_pesanan', UlasanController::ELIGIBLE_ORDER_STATUSES)
                ->whereHas('detailPesanan.varianSku', function ($query) use ($produk) {
                    $query->where('produk_id', $produk->id_produk);
                })
                ->exists();

            $userReview = $dbReviews->firstWhere('user_id', $currentUser->id);
        }
        $canWriteReview = $currentUser && $hasPurchased && ! $userReview;

        return view('products.show', compact(
            'produk',
            'product',
            'relatedProducts',
            'reviews',
            'ratingStats',
            'hasPurchased',
            'userReview',
            'canWriteReview'
        ));
    }
}
