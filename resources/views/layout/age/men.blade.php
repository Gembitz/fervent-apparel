@extends('layout.app')

@section('title', "Koleksi Pria Terbaru — FERVENT APPAREL")

@section('content')

@php
<<<<<<< HEAD
$menProducts = $menProducts ?? [];
$menCategories = $menCategories ?? [];
$menSizes = $menSizes ?? [];
$menColorPalette = $menColorPalette ?? [];
=======
// ===== AMBIL PRODUK PRIA DARI DATABASE (Hanya Kategori Khusus Men: gender = 'men') =====
$dbMenList = \App\Models\Produk::with(['kategori', 'varianSkus'])
    ->whereHas('kategori', function ($q) {
        $q->where('gender', 'men');
    })
    ->where('status', 'active')
    ->orderByDesc('created_at')
    ->orderByDesc('id_produk')
    ->get();

if ($dbMenList->isNotEmpty()) {
    $menProducts = $dbMenList->map(function ($p) {
        $colors = $p->varianSkus->pluck('warna')->filter()->unique()->values()->all();
        $sizes = $p->varianSkus->pluck('ukuran')->filter()->unique()->values()->all();
        $orig = ($p->harga_coret && $p->harga_coret > 0) ? (int) round($p->harga_coret) : null;
        $disc = ($p->diskon && $p->diskon > 0) ? (int) $p->diskon : null;

        return [
            'id'            => $p->id_produk,
            'name'          => $p->nama_produk,
            'slug'          => \Illuminate\Support\Str::slug($p->nama_produk) . '-' . $p->id_produk,
            'brand'         => $p->brand ?: 'FERVENT MEN',
            'category'      => $p->kategori?->nama_kategori ?? 'Kemeja Men',
            'price'         => (int) round($p->harga_dasar),
            'originalPrice' => $orig,
            'discount'      => $disc,
            'rating'        => $p->rating > 0 ? round($p->rating, 1) : 4.8,
            'reviews'       => 150 + ($p->id_produk * 13),
            'colors'        => !empty($colors) ? $colors : ['#1B2A4A', '#1E1E1E'],
            'badge'         => $p->badge,
            'sizes'         => !empty($sizes) ? $sizes : ['S', 'M', 'L', 'XL'],
            'image'         => $p->gambar_url ?: $p->gambar,
        ];
    })->all();
} else {
    // Fallback jika belum ada data di database
    $menProducts = [
        [
            'id'            => 11,
            'name'          => 'Kemeja Oxford Premium Slim Fit',
            'slug'          => 'kemeja-oxford-premium-slim-fit-11',
            'brand'         => 'FERVENT MEN',
            'price'         => 349000,
            'originalPrice' => 499000,
            'discount'      => 30,
            'rating'        => 4.8,
            'reviews'       => 312,
            'colors'        => ['#1B2A4A', '#FFFFFF', '#94A3B8', '#374151'],
            'badge'         => 'SALE',
            'sizes'         => ['S', 'M', 'L', 'XL', 'XXL'],
            'image'         => 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id'            => 12,
            'name'          => 'Blazer Structured Modern Fit',
            'slug'          => 'blazer-structured-modern-fit-12',
            'brand'         => 'FERVENT MEN',
            'price'         => 879000,
            'originalPrice' => 1299000,
            'discount'      => 32,
            'rating'        => 4.9,
            'reviews'       => 187,
            'colors'        => ['#1E1E1E', '#1B2A4A', '#4B5563'],
            'badge'         => 'TRENDING',
            'sizes'         => ['S', 'M', 'L', 'XL'],
            'image'         => 'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id'            => 13,
            'name'          => 'Celana Chino Tapered Fit',
            'slug'          => 'celana-chino-tapered-fit-13',
            'brand'         => 'FERVENT MEN',
            'price'         => 429000,
            'originalPrice' => null,
            'discount'      => null,
            'rating'        => 4.7,
            'reviews'       => 254,
            'colors'        => ['#78716C', '#1E1E1E', '#F5F5DC', '#374151'],
            'badge'         => 'NEW',
            'sizes'         => ['28', '30', '32', '34', '36'],
            'image'         => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id'            => 14,
            'name'          => 'Polo Shirt Pique Essential',
            'slug'          => 'polo-shirt-pique-essential-14',
            'brand'         => 'FERVENT SPORT',
            'price'         => 259000,
            'originalPrice' => 329000,
            'discount'      => 21,
            'rating'        => 4.6,
            'reviews'       => 421,
            'colors'        => ['#1B2A4A', '#DC2626', '#059669', '#FFFFFF'],
            'badge'         => 'SALE',
            'sizes'         => ['S', 'M', 'L', 'XL', 'XXL'],
            'image'         => 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id'            => 15,
            'name'          => 'Jaket Bomber Utility Reversible',
            'slug'          => 'jaket-bomber-utility-reversible-15',
            'brand'         => 'FERVENT OUTERWEAR',
            'price'         => 749000,
            'originalPrice' => null,
            'discount'      => null,
            'rating'        => 4.8,
            'reviews'       => 98,
            'colors'        => ['#1E1E1E', '#78350F', '#1B2A4A'],
            'badge'         => 'NEW',
            'sizes'         => ['S', 'M', 'L', 'XL'],
            'image'         => 'https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id'            => 16,
            'name'          => 'Kaos Oversize Editorial Print',
            'slug'          => 'kaos-oversize-editorial-print-16',
            'brand'         => 'FERVENT STUDIO',
            'price'         => 199000,
            'originalPrice' => null,
            'discount'      => null,
            'rating'        => 4.5,
            'reviews'       => 567,
            'colors'        => ['#FFFFFF', '#1E1E1E', '#94A3B8'],
            'badge'         => 'FAST DELIVERY',
            'sizes'         => ['S', 'M', 'L', 'XL', 'XXL'],
            'image'         => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id'            => 17,
            'name'          => 'Kemeja Flannel Lumber Premium',
            'slug'          => 'kemeja-flannel-lumber-premium-17',
            'brand'         => 'FERVENT MEN',
            'price'         => 389000,
            'originalPrice' => 519000,
            'discount'      => 25,
            'rating'        => 4.7,
            'reviews'          => 143,
            'colors'        => ['#DC2626', '#1B2A4A', '#78350F'],
            'badge'         => 'SALE',
            'sizes'         => ['S', 'M', 'L', 'XL', 'XXL'],
            'image'         => 'https://images.unsplash.com/photo-1608234807905-4466023792f5?auto=format&fit=crop&w=600&q=80',
        ],
        [
            'id'            => 18,
            'name'          => 'Celana Denim Slim Raw Edge',
            'slug'          => 'celana-denim-slim-raw-edge-18',
            'brand'         => 'FERVENT DENIM',
            'price'         => 499000,
            'originalPrice' => null,
            'discount'      => null,
            'rating'        => 4.9,
            'reviews'       => 332,
            'colors'        => ['#1B2A4A', '#374151', '#9CA3AF'],
            'badge'         => 'TRENDING',
            'sizes'         => ['28', '30', '32', '34', '36', '38'],
            'image'         => 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=600&q=80',
        ],
    ];
}

$dbMenCategories = \App\Models\Kategori::where('gender', 'men')
    ->withCount(['produks' => fn ($q) => $q->where('status', 'active')])
    ->orderBy('nama_kategori')
    ->get();

$menCategories = $dbMenCategories->isNotEmpty()
    ? $dbMenCategories->map(fn ($k) => [
        'name'  => $k->nama_kategori,
        'count' => $k->produks_count,
    ])->all()
    : [
        ['name' => 'Kemeja Men',      'count' => 2],
        ['name' => 'Blazer Men',      'count' => 1],
        ['name' => 'Celana Men',      'count' => 2],
        ['name' => 'Kaos & Polo Men', 'count' => 2],
        ['name' => 'Outerwear Men',   'count' => 1],
    ];

$menSizes = ['S', 'M', 'L', 'XL', 'XXL', '28', '30', '32', '34', '36'];

$menColorPalette = [
    ['name' => 'Navy Deep',   'hex' => '#1B2A4A'],
    ['name' => 'Charcoal',    'hex' => '#1E1E1E'],
    ['name' => 'Slate',       'hex' => '#374151'],
    ['name' => 'Stone',       'hex' => '#78716C'],
    ['name' => 'Putih',       'hex' => '#FFFFFF'],
    ['name' => 'Abu-abu',     'hex' => '#94A3B8'],
    ['name' => 'Khaki',       'hex' => '#F5F5DC'],
    ['name' => 'Merah',       'hex' => '#DC2626'],
    ['name' => 'Cokelat Tua', 'hex' => '#78350F'],
    ['name' => 'Hijau',       'hex' => '#059669'],
];
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e

$badgeColors = [
    'TRENDING'      => 'bg-[#1B2A4A] text-white',
    'NEW'           => 'bg-[#2563EB] text-white',
    'SALE'          => 'bg-[#DC2626] text-white',
    'FAST DELIVERY' => 'bg-[#059669] text-white',
];
@endphp

<div class="bg-[#FBFBFB]">

    {{-- ===== BREADCRUMB & HERO / COLLECTION HEADER ===== --}}
    <section class="border-b border-slate-200/70 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8">
            {{-- Breadcrumb --}}
            <nav class="flex items-center text-[11px] text-slate-400 font-medium tracking-wide uppercase mb-4" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
                <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-[#1B2A4A] font-semibold">Koleksi Pria</span>
            </nav>

            {{-- Collection Tag & Count --}}
            <div class="flex items-center gap-3 mb-3">
                <span class="inline-flex items-center bg-[#1B2A4A] text-white text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">
                    CURATED CAPSULE 2025: MEN'S EDITION
                </span>
                <span class="hidden sm:inline text-[10px] text-slate-400 tracking-wide uppercase font-medium">
                    {{ count($menProducts) }} Produk Ditemukan
                </span>
            </div>

            {{-- Title & Subtitle --}}
            <h1 class="font-serif text-2xl md:text-3xl font-bold text-[#1B2A4A] tracking-tight mb-1">
                Koleksi Terbaru Pria
            </h1>
            <p class="text-sm text-slate-500 max-w-2xl leading-relaxed">
                Busana maskulin pilihan dengan potongan presisi, material premium, dan detail editorial yang dirancang untuk pria urban modern.
            </p>

            {{-- Quick Filters --}}
            <div class="mt-5 flex flex-wrap items-center gap-2" x-data="{ active: null }">
                @php
                    $quickFilters = [
                        ['label' => 'In Stock',      'icon' => 'M5 13l4 4L19 7'],
                        ['label' => 'On Sale',        'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z'],
                        ['label' => 'Fast Delivery',  'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                        ['label' => 'Under Rp350k',   'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];
                @endphp
                @foreach($quickFilters as $idx => $filter)
                    <button
                        type="button"
                        @click="active = active === {{ $idx }} ? null : {{ $idx }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300"
                        :class="active === {{ $idx }}
                            ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md'
                            : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]'"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $filter['icon'] }}"/>
                        </svg>
                        {{ $filter['label'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== MAIN CONTENT AREA (Sidebar + Product Grid) ===== --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8" x-data="catalogFiltersMen()">

            {{-- ===== SIDEBAR FILTER ===== --}}
            <aside class="w-full lg:w-72 flex-shrink-0">
                {{-- Mobile Filter Toggle --}}
                <button
                    type="button"
                    @click="drawerOpen = !drawerOpen"
                    class="lg:hidden w-full flex items-center justify-between bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm font-semibold text-[#1B2A4A] mb-4 shadow-sm"
                >
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filter &amp; Sortir
                    </span>
                    <svg class="w-4 h-4 transition-transform" :class="drawerOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                {{-- Filter Panel --}}
                <div
                    class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all duration-500"
                    :class="drawerOpen ? 'max-h-[2000px] opacity-100' : 'max-h-0 opacity-0 lg:max-h-[2000px] lg:opacity-100'"
                >
                    <div class="p-5 space-y-6">

                        {{-- Filter Header --}}
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A]">Filter Produk</h3>
                            <button
                                type="button"
                                @click="resetAll()"
                                class="text-[10px] text-[#2563EB] hover:text-blue-700 font-semibold uppercase tracking-wider transition"
                            >
                                Reset Semua
                            </button>
                        </div>

                        <hr class="border-slate-100">

                        {{-- Category Filter --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Kategori</h4>
                            <div class="space-y-2">
                                @foreach($menCategories as $category)
                                    <label class="flex items-center justify-between cursor-pointer group py-0.5">
                                        <span class="flex items-center gap-2.5">
                                            <input
                                                type="checkbox"
                                                value="{{ $category['name'] }}"
                                                x-model="selectedCategories"
                                                class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB] focus:ring-offset-0 transition"
                                            >
                                            <span class="text-sm text-slate-700 group-hover:text-[#1B2A4A] transition">{{ $category['name'] }}</span>
                                        </span>
                                        <span class="text-[10px] text-slate-400 bg-slate-50 px-2 py-0.5 rounded-full font-medium">{{ $category['count'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- Price Range Slider --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Rentang Harga</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-[10px] text-slate-400 uppercase tracking-wide">Minimum</label>
                                    <input
                                        type="range"
                                        min="0" max="2000000" step="50000"
                                        x-model.number="priceMin"
                                        class="w-full h-1.5 bg-slate-200 rounded-full appearance-none cursor-pointer accent-[#1B2A4A]"
                                    >
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-400 uppercase tracking-wide">Maksimum</label>
                                    <input
                                        type="range"
                                        min="0" max="2000000" step="50000"
                                        x-model.number="priceMax"
                                        class="w-full h-1.5 bg-slate-200 rounded-full appearance-none cursor-pointer accent-[#1B2A4A]"
                                    >
                                </div>
                                <div class="flex items-center justify-between text-xs font-semibold text-[#1B2A4A]">
                                    <span class="bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100" x-text="'Rp' + priceMin.toLocaleString('id-ID')"></span>
                                    <span class="text-slate-300 text-[10px]">—</span>
                                    <span class="bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100" x-text="'Rp' + priceMax.toLocaleString('id-ID')"></span>
                                </div>
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- Size Filter --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Ukuran</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($menSizes as $size)
                                    <button
                                        type="button"
                                        @click="toggleSize('{{ $size }}')"
                                        class="min-w-[2.5rem] h-9 flex items-center justify-center text-xs font-semibold rounded-lg border transition-all duration-200"
                                        :class="selectedSizes.includes('{{ $size }}')
                                            ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md'
                                            : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]'"
                                    >
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- Color Palette --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Warna</h4>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($menColorPalette as $color)
                                    <button
                                        type="button"
                                        @click="toggleColor('{{ $color['hex'] }}')"
                                        class="w-8 h-8 rounded-full border-2 transition-all duration-200 relative flex items-center justify-center hover:scale-110"
                                        :class="selectedColors.includes('{{ $color['hex'] }}')
                                            ? 'ring-2 ring-offset-2 ring-[#2563EB] scale-110'
                                            : ''"
                                        style="background-color: {{ $color['hex'] }}; border-color: {{ in_array($color['hex'], ['#FFFFFF', '#F5F5DC']) ? '#d1d5db' : $color['hex'] }};"
                                        title="{{ $color['name'] }}"
                                    >
                                        <svg
                                            x-show="selectedColors.includes('{{ $color['hex'] }}')"
                                            x-cloak
                                            class="w-4 h-4"
                                            :class="'{{ $color['hex'] }}' === '#FFFFFF' || '{{ $color['hex'] }}' === '#F5F5DC' ? 'text-slate-700' : 'text-white'"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Apply Button (mobile) --}}
                        <button
                            type="button"
                            @click="drawerOpen = false"
                            class="lg:hidden w-full bg-[#1B2A4A] text-white text-sm font-bold uppercase tracking-wider py-3 rounded-xl hover:bg-[#243B66] transition shadow-md"
                        >
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </aside>

            {{-- ===== PRODUCT GRID ===== --}}
            <div class="flex-1 min-w-0">
                {{-- Sort Bar --}}
                <div class="flex items-center justify-between mb-6 bg-white rounded-xl border border-slate-200/80 px-4 py-3 shadow-sm">
                    <p class="text-sm text-slate-500 hidden sm:block">
                        Menampilkan <span class="font-semibold text-[#1B2A4A]">{{ count($menProducts) }}</span> produk
                    </p>
                    <div class="flex items-center gap-3 ml-auto">
                        <label class="text-xs text-slate-400 uppercase tracking-wide font-medium">Urutkan:</label>
                        <select
                            x-model="sortBy"
                            class="text-sm text-[#1B2A4A] font-semibold bg-transparent border-none focus:ring-0 pr-8 cursor-pointer"
                        >
                            <option value="newest">Terbaru</option>
                            <option value="price-low">Harga Terendah</option>
                            <option value="price-high">Harga Tertinggi</option>
                            <option value="popular">Terpopuler</option>
                            <option value="rating">Rating Tertinggi</option>
                        </select>
                    </div>
                </div>

                {{-- Grid Produk --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                    @foreach($menProducts as $product)
                        @php $badgeClass = $badgeColors[$product['badge']] ?? 'bg-slate-700 text-white'; @endphp

                        <div
                            x-data="{ hovered: false, wishlisted: false }"
                            x-show="matchesFilter(@js($product['category'] ?? ''), {{ (int) ($product['price'] ?? 0) }}, @js($product['sizes'] ?? []), @js($product['colors'] ?? []))"
                            @mouseenter="hovered = true"
                            @mouseleave="hovered = false"
                            class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col border border-slate-100 hover:border-slate-200"
                        >
                            {{-- Image Container --}}
                            <div class="relative block overflow-hidden aspect-[3/4] bg-slate-50">
                                <a href="{{ route('products.show', $product['slug']) }}" class="absolute inset-0 block">
                                    <img
                                        src="{{ $product['image'] }}"
                                        alt="{{ $product['name'] }}"
                                        loading="lazy"
                                        class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 ease-out"
                                        :class="hovered ? 'scale-110' : 'scale-100'"
                                    >
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent transition-opacity duration-500"
                                        :class="hovered ? 'opacity-100' : 'opacity-0'"
                                    ></div>
                                </a>

                                {{-- + Virtual Try-On Button (Persis Video Anywear) --}}
                                <button
                                    type="button"
                                    @click.prevent.stop="$dispatch('anywear-tryon', {
                                        id: {{ $product['id'] }},
                                        name: '{{ addslashes($product['name']) }}',
                                        image: '{{ $product['image'] }}',
                                        brand: '{{ addslashes($product['brand']) }}',
                                        price: '{{ number_format($product['price'], 0, ',', '.') }}',
                                        url: '{{ route('products.show', $product['slug']) }}'
                                    })"
                                    class="absolute top-3 left-3 z-20 bg-white/95 hover:bg-white text-slate-900 px-2.5 py-1 rounded-full text-[10px] font-bold tracking-tight shadow-md border border-slate-200/90 flex items-center gap-1 transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-xs group"
                                    title="Coba Baju di Kamera Real-Time"
                                >
                                    <span class="text-xs font-bold leading-none text-slate-800 group-hover:rotate-90 transition-transform duration-200">+</span>
                                    <span>Virtual Try-On</span>
                                </button>

                                {{-- Badge --}}
                                @if(!empty($product['badge']))
                                    <span class="absolute top-11 left-3 {{ $badgeClass }} text-[9px] font-bold tracking-widest uppercase px-2.5 py-0.5 rounded-full shadow-md z-10">
                                        {{ $product['badge'] }}
                                    </span>
                                @endif

                                {{-- Discount --}}
                                @if(!empty($product['discount']))
                                    <span class="absolute top-3 right-3 bg-[#DC2626] text-white text-[10px] font-extrabold w-10 h-10 rounded-full flex items-center justify-center shadow-lg z-10">
                                        -{{ $product['discount'] }}%
                                    </span>
                                @endif

                                {{-- Wishlist Button --}}
                                <button
                                    type="button"
                                    @click.prevent.stop="wishlisted = !wishlisted"
                                    class="absolute right-3 top-3 z-20 p-2 rounded-full backdrop-blur-sm transition-all duration-300 focus:outline-none"
                                    :class="wishlisted ? 'bg-red-50 text-[#DC2626] shadow-md' : 'bg-white/80 text-slate-400 hover:text-[#DC2626] hover:bg-white shadow-sm'"
                                    style="{{ !empty($product['discount']) ? 'top: 3.5rem;' : '' }}"
                                    title="Tambah ke Favorit"
                                >
                                    <svg class="w-5 h-5 transition-transform duration-300" :class="wishlisted ? 'scale-110' : 'scale-100'" :fill="wishlisted ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>

                                {{-- Quick Actions Overlay --}}
                                <div
                                    class="absolute bottom-[calc(35%)] left-0 right-0 px-4 flex flex-col items-center gap-2 transition-all duration-500 z-10"
                                    :class="hovered ? 'opacity-100 translate-y-0 pointer-events-auto' : 'opacity-0 translate-y-4 pointer-events-none'"
                                >
                                    <a href="{{ route('products.show', $product['slug']) }}" class="w-full bg-white/95 backdrop-blur-sm text-[#1B2A4A] text-xs font-bold uppercase tracking-wider text-center py-2.5 rounded-lg hover:bg-[#1B2A4A] hover:text-white transition-all duration-300 shadow-lg">
                                        Lihat Detail
                                    </a>
                                    <button type="button" @click="addToCartMen({{ json_encode($product) }}, false)" class="w-full bg-[#1B2A4A]/90 backdrop-blur-sm text-white text-xs font-bold uppercase tracking-wider text-center py-2.5 rounded-lg hover:bg-[#2563EB] transition-all duration-300 shadow-lg cursor-pointer">
                                        + Tambah ke Keranjang
                                    </button>
                                </div>
                            </div>

                            {{-- Card Info Body --}}
                            <div class="p-4 flex flex-col flex-grow">
                                <span class="text-[10px] font-semibold tracking-widest uppercase text-slate-400 mb-1">
                                    {{ $product['brand'] }}
                                </span>

                                <a href="{{ route('products.show', $product['slug']) }}" class="text-sm font-semibold text-[#1B2A4A] leading-snug hover:text-[#2563EB] transition line-clamp-2 mb-2">
                                    {{ $product['name'] }}
                                </a>

                                {{-- Color Swatches --}}
                                @if(!empty($product['colors']))
                                    <div class="flex items-center gap-1.5 mb-3">
                                        @foreach(array_slice($product['colors'], 0, 3) as $color)
                                            <span
                                                class="w-4 h-4 rounded-full border-2 transition-transform hover:scale-125 cursor-pointer"
                                                style="background-color: {{ $color }}; border-color: {{ in_array($color, ['#FFFFFF', '#F9FAFB', '#F3F4F6', '#F5F5DC']) ? '#d1d5db' : $color }};"
                                                title="{{ $color }}"
                                            ></span>
                                        @endforeach
                                        @if(count($product['colors']) > 3)
                                            <span class="text-[10px] text-slate-400 font-medium ml-0.5">+{{ count($product['colors']) - 3 }}</span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Rating --}}
                                <div class="flex items-center gap-1.5 mb-3">
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= floor($product['rating']) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-[11px] font-semibold text-slate-700">{{ $product['rating'] }}</span>
                                    <span class="text-[10px] text-slate-400">({{ $product['reviews'] }})</span>
                                </div>

                                {{-- Price --}}
                                <div class="mt-auto flex items-end gap-2">
                                    <span class="text-base font-bold text-[#1B2A4A]">
                                        Rp{{ number_format($product['price'], 0, ',', '.') }}
                                    </span>
                                    @if(!empty($product['originalPrice']))
                                        <span class="text-xs text-slate-400 line-through">
                                            Rp{{ number_format($product['originalPrice'], 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-10 flex items-center justify-center gap-2">
                    <button class="w-10 h-10 rounded-lg bg-[#1B2A4A] text-white text-sm font-bold shadow-md">1</button>
                    <button class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm font-medium hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition">2</button>
                    <button class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm font-medium hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition">3</button>
                    <span class="text-slate-400 px-1">...</span>
                    <button class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm font-medium hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition">8</button>
                    <button class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-slate-500 text-sm hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== EDITORIAL PROMO BANNER (Men's Edition) ===== --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#1B2A4A] via-[#243B66] to-[#101B30] text-white shadow-2xl">
            {{-- Decorative Elements --}}
            <div class="absolute top-0 right-0 w-80 h-80 bg-[#2563EB]/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#2563EB]/8 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3"></div>
            <div class="absolute top-1/2 left-1/2 w-96 h-96 bg-white/3 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>

            <div class="relative flex flex-col md:flex-row items-center gap-8 p-8 md:p-12 lg:p-16">
                {{-- Text Content --}}
                <div class="flex-1 text-center md:text-left">
                    <span class="inline-block text-[10px] font-bold tracking-[0.3em] uppercase text-[#93C5FD] bg-white/10 backdrop-blur-sm px-4 py-1.5 rounded-full mb-5">
                        Men's Capsule Eksklusif — Edisi Terbatas
                    </span>
                    <h2 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold leading-tight tracking-tight mb-4">
                        Curated Capsule<br>
                        <span class="text-[#93C5FD]">Men's Edition 2025</span>
                    </h2>
                    <p class="text-sm md:text-base text-slate-300 leading-relaxed max-w-lg mb-8">
                        10 silhouette maskulin istimewa yang didefinisikan melalui tailoring presisi dan palet warna netral — dirancang untuk transisi mulus dari kantor ke after-work.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center gap-3 justify-center md:justify-start">
                        <a
                            href="#"
                            class="inline-flex items-center gap-2 bg-white text-[#1B2A4A] text-sm font-bold uppercase tracking-wider px-8 py-3.5 rounded-xl hover:bg-[#93C5FD] hover:text-[#1B2A4A] transition-all duration-300 shadow-lg hover:shadow-xl"
                        >
                            Jelajahi Koleksi Pria
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <span class="text-xs text-slate-400 uppercase tracking-wider">Hanya 150 set tersedia</span>
                    </div>
                </div>

                {{-- Promo Visual --}}
                <div class="relative w-56 h-72 md:w-64 md:h-80 flex-shrink-0">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#2563EB]/30 to-transparent rounded-2xl"></div>
                    <img
                        src="https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=600&q=80"
                        alt="Men's Curated Capsule 2025"
                        class="w-full h-full object-cover rounded-2xl shadow-2xl"
                    >
                    <div class="absolute -bottom-3 -right-3 bg-[#DC2626] text-white text-xs font-extrabold px-4 py-2 rounded-xl shadow-lg uppercase tracking-wider">
                        Diskon s.d 35%
                    </div>
                </div>
            </div>
        </div>
        <div
            x-show="showToast"
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            class="fixed bottom-20 md:bottom-8 right-4 md:right-8 z-50 bg-[#1B2A4A] text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700 max-w-md"
        >
            <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xs shrink-0">✓</span>
            <span class="text-xs md:text-sm font-semibold tracking-wide flex-1" x-text="toastMessage"></span>
            <button type="button" @click="showToast = false" class="text-slate-400 hover:text-white ml-2 text-xs">&times;</button>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function catalogFiltersMen() {
        return {
            drawerOpen: false,
            selectedCategories: [],
            priceMin: 0,
            priceMax: 2000000,
            selectedSizes: [],
            selectedColors: [],
            sortBy: 'newest',
            showToast: false,
            toastMessage: '',

            async addToCartMen(product, redirect = false) {
                try {
                    const res = await fetch('{{ route('cart.add') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            produk_id: product.id || 1,
                            quantity: 1
                        })
                    });

                    if (res.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }

                    const json = await res.json();

                    if (res.ok && json.status === 'success') {
                        window.dispatchEvent(new CustomEvent('cart-updated'));
                        if (redirect) {
                            window.location.href = '{{ route('cart.index') }}';
                        } else {
                            this.toastMessage = '✓ ' + (json.message || `'${product.name}' berhasil ditambahkan ke keranjang belanja!`);
                            this.showToast = true;
                            setTimeout(() => { this.showToast = false; }, 3500);
                            const badge = document.querySelector('header [x-text="cartCount"]');
                            if (badge && json.cart_count) {
                                badge.textContent = json.cart_count;
                                badge.style.display = 'flex';
                            }
                        }
                    } else {
                        this.toastMessage = json.message || 'Gagal menambahkan produk ke keranjang.';
                        this.showToast = true;
                        setTimeout(() => { this.showToast = false; }, 3500);
                    }
                } catch (err) {
                    if (redirect) {
                        window.location.href = '{{ route('cart.index') }}';
                    } else {
                        this.toastMessage = 'Terjadi kendala jaringan.';
                        this.showToast = true;
                        setTimeout(() => { this.showToast = false; }, 3500);
                    }
                }
            },

            matchesFilter(category, price, sizes, colors) {
                if (this.selectedCategories.length > 0 && !this.selectedCategories.includes(category)) {
                    return false;
                }
                if (price < this.priceMin || price > this.priceMax) {
                    return false;
                }
                if (this.selectedSizes.length > 0 && !sizes.some(s => this.selectedSizes.includes(s))) {
                    return false;
                }
                if (this.selectedColors.length > 0 && !colors.some(c => this.selectedColors.includes(c))) {
                    return false;
                }
                return true;
            },
            toggleSize(size) {
                const idx = this.selectedSizes.indexOf(size);
                if (idx > -1) {
                    this.selectedSizes.splice(idx, 1);
                } else {
                    this.selectedSizes.push(size);
                }
            },
            toggleColor(hex) {
                const idx = this.selectedColors.indexOf(hex);
                if (idx > -1) {
                    this.selectedColors.splice(idx, 1);
                } else {
                    this.selectedColors.push(hex);
                }
            },
            resetAll() {
                this.selectedCategories = [];
                this.priceMin = 0;
                this.priceMax = 2000000;
                this.selectedSizes = [];
                this.selectedColors = [];
                this.sortBy = 'newest';
            },
        }
    }
</script>
@endpush
