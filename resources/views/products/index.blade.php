@extends('layout.app')

@section('title', 'Koleksi Busana — FERVENT APPAREL')

@section('content')
<div class="bg-[#FBFBFB]">

    {{-- ===== BREADCRUMB & HERO / COLLECTION HEADER ===== --}}
    @php
        $isNewReleasePage = !empty($isNewRelease);
        $isWomenPage = ($activeGender ?? '') === 'women';
        $isMenPage = ($activeGender ?? '') === 'men';
        $filterBaseUrl = $isWomenPage
            ? url('/collections/women')
            : ($isNewReleasePage ? route('new-release.index') : route('products.index'));

        $heroTitle = $isNewReleasePage
            ? 'New Release — 10 Produk Terbaru'
            : ($isWomenPage
                ? 'Koleksi Busana Wanita (Women)'
                : ($isMenPage ? 'Koleksi Busana Pria (Men)' : 'Koleksi Katalog Busana'));

        $heroSubtitle = $isNewReleasePage
            ? 'Menampilkan 10 produk paling baru yang ditambahkan ke katalog resmi FERVENT APPAREL.'
            : ($isWomenPage
                ? 'Kurasi eksklusif busana khusus wanita — kemeja, blouse, dress, rok, blazer, dan outerwear pilihan FERVENT APPAREL.'
                : 'Busana kontemporer pilihan dengan siluet presisi, material premium, dan detail editorial yang dirancang untuk wanita dan pria modern.');

        $heroTag = $isNewReleasePage
            ? 'JUST DROPPED • 10 PRODUK TERBARU'
            : ($isWomenPage ? "WOMEN'S EXCLUSIVE EDITION" : 'CURATED CAPSULE 2025');

        $heroBreadcrumb = $isNewReleasePage
            ? 'New Release (10 Produk Terbaru)'
            : ($isWomenPage ? 'Koleksi Wanita (Women)' : 'Katalog Produk');
    @endphp
    <x-hero-section
        :title="$heroTitle"
        :subtitle="$heroSubtitle"
        :tag="$heroTag"
        :count="count($products)"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => url('/')],
            ['label' => $heroBreadcrumb, 'url' => null]
        ]"
    >
        {{-- Quick Filters --}}
        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ $filterBaseUrl }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300 {{ !request('badge') && !request('q') && empty($selectedCategories) ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md' : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]' }}"
            >
                {{ $isWomenPage ? 'Semua Women' : 'Semua Produk' }}
            </a>
            @if(!$isWomenPage && !$isNewReleasePage)
                <a
                    href="{{ url('/collections/women') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300 bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]"
                >
                    Khusus Wanita
                </a>
                <a
                    href="{{ route('men.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300 bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]"
                >
                    Khusus Pria
                </a>
            @endif
            <a
                href="{{ $filterBaseUrl . '?' . http_build_query(array_merge(request()->query(), ['badge' => 'SALE'])) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300 {{ request('badge') === 'SALE' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md' : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]' }}"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                On Sale
            </a>
            <a
                href="{{ $filterBaseUrl . '?' . http_build_query(array_merge(request()->query(), ['badge' => 'NEW'])) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300 {{ request('badge') === 'NEW' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md' : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]' }}"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                New Arrival
            </a>
            <a
                href="{{ $filterBaseUrl . '?' . http_build_query(array_merge(request()->query(), ['badge' => 'TRENDING'])) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300 {{ request('badge') === 'TRENDING' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md' : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]' }}"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Trending
            </a>
            <a
                href="{{ $filterBaseUrl . '?' . http_build_query(array_merge(request()->query(), ['price_max' => 350000])) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold tracking-wide uppercase px-4 py-2 rounded-full border transition-all duration-300 {{ request('price_max') == 350000 ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md' : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]' }}"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Under Rp350k
            </a>
        </div>
    </x-hero-section>

    {{-- ===== MAIN CONTENT AREA (Sidebar + Product Grid) ===== --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="instantCatalogFilter()">
        <div class="flex flex-col lg:flex-row gap-8">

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
                        Filter & Sortir
                    </span>
                    <svg class="w-4 h-4 transition-transform" :class="drawerOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                {{-- [PRESENTASI - AUTO FILTER WOMEN] Tiap checkbox & input langsung memanggil applyFilter() tanpa tombol Terapkan --}}
                <form
                    id="filterForm"
                    x-ref="filterForm"
                    action="{{ $filterBaseUrl }}"
                    method="GET"
                    @submit.prevent="applyFilter()"
                    class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden transition-all duration-500"
                    :class="drawerOpen ? 'max-h-[3000px] opacity-100' : 'max-h-0 opacity-0 lg:max-h-[3000px] lg:opacity-100'"
                >
                    {{-- Pertahankan parameter badge jika ada --}}
                    @if(request('badge'))
                        <input type="hidden" name="badge" value="{{ request('badge') }}">
                    @endif

                    <div class="p-5 space-y-6">

                        {{-- Filter Header --}}
                        <div class="flex items-center justify-between">
                            <h3 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A]">Filter Produk</h3>
                            <a
                                href="{{ $filterBaseUrl }}"
                                class="text-[10px] text-[#2563EB] hover:text-blue-700 font-semibold uppercase tracking-wider transition"
                            >
                                Reset Semua
                            </a>
                        </div>

                        {{-- ── Search Query Input ── --}}
                        <div>
                            <label class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-2 block">Pencarian</label>
                            <div class="relative">
                                <input
                                    type="text"
                                    name="q"
                                    value="{{ request('q') }}"
                                    @input.debounce.350ms="applyFilter()"
                                    placeholder="Cari pakaian, blazer..."
                                    class="w-full text-xs pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-[#1B2A4A]/20 focus:outline-none"
                                >
                                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- ── 1. Kategori Filter (Multi-checkbox) ── --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Kategori</h4>
                            <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                @foreach($categories as $cat)
                                    @php
                                        $isChecked = in_array($cat['name'], (array) $selectedCategories);
                                    @endphp
                                    <label class="flex items-center justify-between cursor-pointer group py-0.5">
                                        <span class="flex items-center gap-2.5">
                                            <input
                                                type="checkbox"
                                                name="categories[]"
                                                value="{{ $cat['name'] }}"
                                                {{ $isChecked ? 'checked' : '' }}
                                                @change="applyFilter()"
                                                class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB] focus:ring-offset-0 transition"
                                            >
                                            <span class="text-xs text-slate-700 group-hover:text-[#1B2A4A] transition {{ $isChecked ? 'font-bold text-[#1B2A4A]' : '' }}">{{ $cat['name'] }}</span>
                                        </span>
                                        <span class="text-[10px] text-slate-400 bg-slate-50 px-2 py-0.5 rounded-full font-medium">{{ $cat['count'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- ── 2. Tren Gaya (Trend Style) Filter ── --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Tren Gaya (Style)</h4>
                            <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                @foreach($trendStyles as $trend)
                                    @php
                                        $isTrendChecked = in_array($trend, (array) $selectedTrends);
                                    @endphp
                                    <label class="flex items-center justify-between cursor-pointer group py-0.5">
                                        <span class="flex items-center gap-2.5">
                                            <input
                                                type="checkbox"
                                                name="trend_style[]"
                                                value="{{ $trend }}"
                                                {{ $isTrendChecked ? 'checked' : '' }}
                                                @change="applyFilter()"
                                                class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB] focus:ring-offset-0 transition"
                                            >
                                            <span class="text-xs text-slate-700 group-hover:text-[#1B2A4A] transition {{ $isTrendChecked ? 'font-bold text-[#1B2A4A]' : '' }}">{{ $trend }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- ── 3. Bahan (Material) Filter ── --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Bahan Material</h4>
                            <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                @foreach($materialList as $mat)
                                    @php
                                        $isMatChecked = in_array($mat, (array) $selectedBahan);
                                    @endphp
                                    <label class="flex items-center justify-between cursor-pointer group py-0.5">
                                        <span class="flex items-center gap-2.5">
                                            <input
                                                type="checkbox"
                                                name="bahan[]"
                                                value="{{ $mat }}"
                                                {{ $isMatChecked ? 'checked' : '' }}
                                                @change="applyFilter()"
                                                class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#2563EB] focus:ring-offset-0 transition"
                                            >
                                            <span class="text-xs text-slate-700 group-hover:text-[#1B2A4A] transition {{ $isMatChecked ? 'font-bold text-[#1B2A4A]' : '' }}">{{ $mat }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        {{-- ── 4. Rentang Harga (Price Filter) ── --}}
                        <div>
                            <h4 class="text-[11px] font-bold tracking-wider uppercase text-slate-600 mb-3">Rentang Harga (Rp)</h4>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-[10px] text-slate-400 uppercase tracking-wide block mb-1">Min (Rp)</label>
                                    <input
                                        type="number"
                                        name="price_min"
                                        value="{{ $priceMin ?? '' }}"
                                        @input.debounce.400ms="applyFilter()"
                                        @change="applyFilter()"
                                        placeholder="0"
                                        step="10000"
                                        min="0"
                                        class="w-full text-xs px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-[#1B2A4A]/20 focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-400 uppercase tracking-wide block mb-1">Maks (Rp)</label>
                                    <input
                                        type="number"
                                        name="price_max"
                                        value="{{ $priceMax ?? '' }}"
                                        @input.debounce.400ms="applyFilter()"
                                        @change="applyFilter()"
                                        placeholder="2.000.000"
                                        step="50000"
                                        min="0"
                                        class="w-full text-xs px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-[#1B2A4A]/20 focus:outline-none"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- Mobile Drawer Close Button (Filter langsung aktif tanpa klik tombol) --}}
                        <button
                            type="button"
                            @click="drawerOpen = false"
                            class="lg:hidden w-full bg-[#1B2A4A] text-white text-xs font-bold uppercase tracking-wider py-3 rounded-xl hover:bg-[#243B66] transition shadow-md"
                        >
                            Lihat Hasil
                        </button>
                    </div>
                </form>
            </aside>

            {{-- ===== PRODUCT GRID & RESULTS ===== --}}
            <div class="flex-1 min-w-0" id="catalog-results-area" :class="isLoading ? 'opacity-60 transition-opacity' : ''">
                {{-- Sort Bar --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 bg-white rounded-xl border border-slate-200/80 px-4 py-3 shadow-sm">
                    <div class="flex items-center gap-2">
                        <p class="text-sm text-slate-600">
                            Menampilkan <span class="font-bold text-[#1B2A4A]">{{ count($products) }}</span> produk pakaian
                        </p>
                        @if(request('q') || !empty($selectedCategories) || !empty($selectedTrends) || !empty($selectedBahan) || $priceMin || $priceMax)
                            <span class="text-xs bg-blue-50 text-[#2563EB] px-2.5 py-0.5 rounded-full font-medium">Filter Aktif</span>
                        @endif
                    </div>
                    
                    <div class="flex items-center gap-2 self-end sm:self-auto">
                        <label for="sortSelect" class="text-xs text-slate-400 uppercase tracking-wide font-medium">Urutkan:</label>
                        <select
                            id="sortSelect"
                            onchange="updateSort(this.value)"
                            class="text-xs text-[#1B2A4A] font-semibold bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 focus:ring-0 cursor-pointer"
                        >
                            <option value="newest" {{ $sortBy === 'newest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price-low" {{ $sortBy === 'price-low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price-high" {{ $sortBy === 'price-high' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="popular" {{ $sortBy === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                            <option value="rating" {{ $sortBy === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                        </select>
                    </div>
                </div>

                {{-- Kriteria 3: Pesan Produk Tidak Ditemukan Jika Tidak Cocok --}}
                @if(empty($products))
                    <div class="bg-white rounded-2xl border border-slate-200/90 p-12 text-center shadow-xs">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-[#1B2A4A] mb-1">Produk tidak ditemukan</h3>
                        <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                            Maaf, tidak ada produk pakaian yang cocok dengan kriteria pencarian dan filter yang Anda pilih. Coba sesuaikan rentang harga, tren gaya, atau kata kunci Anda.
                        </p>
                        <a
                            href="{{ route('products.index') }}"
                            class="inline-flex items-center gap-2 bg-[#1B2A4A] text-white text-xs font-bold uppercase tracking-wider px-6 py-2.5 rounded-xl hover:bg-[#243B66] transition shadow-md"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Reset Kriteria Filter
                        </a>
                    </div>
                @else
                    {{-- Kriteria 1: Menampilkan Grid Katalog Produk beserta Harga Dasarnya --}}
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5 sm:gap-5">
                        @foreach($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // [PRESENTASI & LIVE CODING - INSTANT FILTER AJAX] Ambil form filter -> fetch HTML -> ganti isi #catalog-results-area tanpa reload
    function instantCatalogFilter() {
        return {
            drawerOpen: false,
            isLoading: false,
            async applyFilter() {
                const form = this.$refs.filterForm;
                if (!form) return;

                const url = new URL(form.action, window.location.origin);
                const formData = new FormData(form);
                url.search = '';

                for (const [key, value] of formData.entries()) {
                    if (String(value).trim() !== '') {
                        url.searchParams.append(key, String(value));
                    }
                }

                const sortEl = document.getElementById('sortSelect');
                if (sortEl && sortEl.value) {
                    url.searchParams.set('sort', sortEl.value);
                }

                this.isLoading = true;
                try {
                    const res = await fetch(url.toString(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) {
                        window.location.href = url.toString();
                        return;
                    }
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextResults = doc.getElementById('catalog-results-area');
                    const currentResults = document.getElementById('catalog-results-area');
                    if (nextResults && currentResults) {
                        currentResults.innerHTML = nextResults.innerHTML;
                        window.history.replaceState({}, '', url.toString());
                    } else {
                        window.location.href = url.toString();
                    }
                } catch (e) {
                    window.location.href = url.toString();
                } finally {
                    this.isLoading = false;
                }
            }
        };
    }

    function updateSort(val) {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', val);
        const form = document.getElementById('filterForm');
        if (form) {
            const input = form.closest('[x-data]');
            if (input && input._x_dataStack && input._x_dataStack[0]?.applyFilter) {
                input._x_dataStack[0].applyFilter();
                return;
            }
        }
        window.location.href = url.toString();
    }
</script>
@endpush
