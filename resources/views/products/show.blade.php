@extends('layout.app')

@section('title', ($produk->nama_produk ?? $product['name']) . ' — FERVENT APPAREL')

@section('content')
{{-- Schema.org Product JSON-LD (SEO) --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org/",
  "@@type": "Product",
  "name": "{{ $product['name'] }}",
  "image": "{{ $product['image'] }}",
  "description": "{{ $product['description'] }}",
  "brand": {
    "@@type": "Brand",
    "name": "{{ $product['brand'] }}"
  },
  "sku": "{{ $produk->sku ?? $product['sku'] }}",
  "offers": {
    "@@type": "Offer",
    "priceCurrency": "IDR",
    "price": "{{ (int) round($produk->harga_dasar ?? $product['price']) }}",
    "availability": "{{ ($produk->total_stok ?? 10) > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}"
  }
}
</script>

@php
    $gallery = $produk->gallery_images ?? $product['gallery'] ?? [$product['image']];
    $variantData = ($produk && $produk->varianSkus) ? $produk->varianSkus->map(function($v) {
        return [
            'id' => $v->id_varian,
            'ukuran' => $v->ukuran,
            'warna' => $v->warna,
            'stok' => (int) $v->stok_fisik,
        ];
    })->values()->all() : [];

    $colors = !empty($product['colors']) ? $product['colors'] : ($produk ? $produk->daftar_warna : ['#111827']);
    $sizes = !empty($product['sizes']) ? $product['sizes'] : ($produk ? $produk->daftar_ukuran : ['Small', 'Medium', 'Large']);
    $defaultSize = $sizes[0] ?? 'Medium';
    $defaultColor = $colors[0] ?? '#111827';
@endphp

<div
    class="bg-[#F8F9FA] text-slate-800 min-h-screen py-4 md:py-8"
    x-data="productDetail()"
>
    {{-- Floating Toast Notification --}}
    <div
        x-show="showToast"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-20 md:bottom-8 right-4 md:right-8 z-50 bg-[#1B2A4A] text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700"
    >
        <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xs">✓</span>
        <span class="text-xs md:text-sm font-semibold tracking-wide" x-text="toastMessage"></span>
        <button type="button" @click="showToast = false" class="text-slate-400 hover:text-white ml-2 text-xs">&times;</button>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Top Service & Trust Banner --}}
        <div class="hidden md:flex items-center justify-between bg-white border border-slate-200/90 rounded-2xl px-6 py-2.5 mb-5 text-[11px] font-medium text-slate-600 shadow-xs">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span><strong>100% Produk Original</strong> &amp; Terverifikasi dari Brand Resmi</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span><strong>Gratis Pengembalian 30 Hari</strong> Tanpa Biaya</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span><strong>Cicilan 0%</strong> &amp; Bayar di Tempat (COD)</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Pengiriman Cepat Seluruh Indonesia</span>
            </div>
        </div>

        {{-- Breadcrumb Navigation --}}
        <nav class="flex items-center flex-wrap gap-2 text-[11px] sm:text-xs text-slate-500 font-medium tracking-wide uppercase mb-5" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-[#1B2A4A] transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('products.index') }}" class="hover:text-[#1B2A4A] transition-colors">
                {{ $produk->kategori?->nama_kategori ?? $product['category'] ?? 'Koleksi' }}
            </a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('products.index', ['brand' => $produk->brand ?? $product['brand']]) }}" class="hover:text-[#1B2A4A] transition-colors">
                {{ $produk->brand ?? $product['brand'] }}
            </a>
            <span class="text-slate-300">/</span>
            <span class="text-[#1B2A4A] font-bold truncate max-w-xs sm:max-w-md">
                {{ $produk->nama_produk ?? $product['name'] }}
            </span>
        </nav>

        {{-- ================= MAIN PRODUCT CARD ================= --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 lg:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

                {{-- LEFT COLUMN: Multi-Angle Gallery (5 Cols) --}}
                <div class="lg:col-span-5 flex flex-col-reverse md:flex-row gap-4">
                    {{-- Desktop Vertical Thumbnails --}}
                    <div class="hidden md:flex flex-col gap-3 shrink-0 w-20">
                        {{-- [PRESENTASI - VIDEO AUTOPLAY LOOP] Wajib muted + playsinline agar browser izinkan autoplay, plus fallback @ended --}}
                        @if(!empty($produk?->video_url))
                            <button
                                type="button"
                                @click="selectVideo()"
                                class="relative aspect-[3/4] w-full rounded-xl overflow-hidden border-2 transition-all duration-200 bg-[#1B2A4A] text-white flex flex-col items-center justify-center gap-1 cursor-pointer"
                                :class="activeImageIndex === 'video' ? 'border-[#2563EB] shadow-md ring-2 ring-[#2563EB]/30' : 'border-slate-200 opacity-85 hover:opacity-100'"
                                title="Putar Video Produk (Autoplay & Loop)"
                            >
                                <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-xs">▶</span>
                                <span class="text-[9px] font-extrabold uppercase tracking-wider">Video</span>
                            </button>
                        @endif
                        <template x-for="(img, idx) in images" :key="idx">
                            <button
                                type="button"
                                @click="selectImage(idx)"
                                class="relative aspect-[3/4] w-full rounded-xl overflow-hidden border-2 transition-all duration-200 bg-slate-50 cursor-pointer"
                                :class="activeImageIndex === idx ? 'border-[#1B2A4A] shadow-md ring-2 ring-[#1B2A4A]/20' : 'border-slate-200 hover:border-slate-400 opacity-70 hover:opacity-100'"
                            >
                                <img :src="img" :alt="'Thumbnail ' + (idx + 1)" class="w-full h-full object-cover object-center">
                            </button>
                        </template>
                    </div>

                    {{-- Main Picture Display with In-Frame Smooth Cursor Zoom & Lightbox --}}
                    <div
                        class="relative flex-1 aspect-[3/4] rounded-2xl overflow-hidden bg-slate-50 border border-slate-100 group select-none"
                        :class="activeImageIndex === 'video' ? 'cursor-default bg-black' : 'cursor-crosshair'"
                        @mouseenter="if (activeImageIndex !== 'video') isZooming = true"
                        @mouseleave="isZooming = false; zoomX = 50; zoomY = 50;"
                        @mousemove="if (activeImageIndex !== 'video') handleZoom($event)"
                    >
                        {{-- Active Main Image with Cursor-Following Magnification Zoom --}}
                        <img
                            x-show="activeImageIndex !== 'video'"
                            :src="images[activeImageIndex] || '{{ $produk->gambar_url ?? $product['image'] }}'"
                            alt="{{ $produk->nama_produk ?? $product['name'] }}"
                            @click="lightboxOpen = true; resetModalZoom();"
                            class="w-full h-full object-cover object-center pointer-events-auto will-change-transform"
                            :style="isZooming
                                ? `transform: scale(2.4); transform-origin: ${zoomX}% ${zoomY}%; transition: transform 0.08s ease-out;`
                                : 'transform: scale(1); transform-origin: center center; transition: transform 0.3s ease-out;'"
                        >

                        {{-- [PRESENTASI - VIDEO AUTOPLAY LOOP] Wajib muted + playsinline agar browser izinkan autoplay, plus fallback @ended --}}
                        @if(!empty($produk?->video_url))
                            <video
                                x-ref="productVideo"
                                x-show="activeImageIndex === 'video'"
                                src="{{ $produk->video_url }}"
                                controls
                                autoplay
                                muted
                                loop
                                playsinline
                                preload="auto"
                                disablePictureInPicture
                                @canplay="if (activeImageIndex === 'video') playProductVideo()"
                                @ended="if (activeImageIndex === 'video') { $el.currentTime = 0; $el.play().catch(() => {}); }"
                                class="w-full h-full object-cover bg-black pointer-events-auto"
                            ></video>
                        @endif

                        {{-- Top Floating + Virtual Try-On Button (Persis Video Anywear) --}}
                        <div class="absolute top-4 left-4 z-20">
                            <button
                                type="button"
                                @click.stop="$dispatch('anywear-tryon', {
                                    name: '{{ addslashes($produk->nama_produk ?? $product['name'] ?? 'FERVENT Product') }}',
                                    image: '{{ $product['image'] ?? ($produk?->foto_utama_url ?? '') }}',
                                    brand: '{{ addslashes($produk->brand ?? $product['brand'] ?? 'FERVENT') }}',
                                    price: '{{ number_format($produk->harga_dasar ?? $product['price'] ?? 0, 0, ',', '.') }}',
                                    url: window.location.href
                                })"
                                class="bg-white/95 hover:bg-white text-slate-900 px-3.5 py-1.5 rounded-full text-xs font-bold tracking-tight shadow-md hover:shadow-lg border border-slate-200/90 flex items-center gap-1.5 transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer backdrop-blur-xs group"
                            >
                                <span class="text-xs font-bold leading-none text-slate-800 group-hover:rotate-90 transition-transform duration-200">+</span>
                                <span>Virtual Try-On</span>
                            </button>
                        </div>

                        {{-- Floating Badges --}}
                        <div class="absolute top-14 left-4 flex flex-col gap-2 pointer-events-none z-10">
                            {{-- 100% Original Badge --}}
                            <span class="inline-flex items-center gap-1.5 bg-[#0F172A]/90 backdrop-blur-md text-amber-300 border border-amber-400/40 text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full shadow-lg">
                                <svg class="w-3.5 h-3.5 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                100% ORIGINAL
                            </span>

                            @if(!empty($produk->badge ?? $product['badge']))
                                <span class="inline-block bg-[#1B2A4A] text-white text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full shadow-md">
                                    {{ $produk->badge ?? $product['badge'] }}
                                </span>
                            @endif
                        </div>

                        {{-- Discount Badge (Top Right) --}}
                        @if(($produk->diskon ?? $product['discount']) > 0)
                            <span class="absolute top-4 right-4 bg-[#DC2626] text-white text-xs font-black px-2.5 py-1.5 rounded-xl shadow-lg z-10 flex flex-col items-center leading-none" :class="isZooming ? 'opacity-0' : 'opacity-100 transition-opacity'">
                                <span>-{{ $produk->diskon ?? $product['discount'] }}%</span>
                                <span class="text-[8px] font-medium tracking-tighter uppercase mt-0.5">OFF</span>
                            </span>
                        @endif

                        {{-- Zoom Status Badge (Appears when hovering image) --}}
                        <div
                            x-show="isZooming && activeImageIndex !== 'video'"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="absolute top-4 right-4 bg-black/75 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1.5 rounded-full z-20 flex items-center gap-1.5 pointer-events-none shadow-lg border border-white/20"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                            <span>ZOOM 2.4X AKTIF</span>
                        </div>

                        {{-- Bottom Floating Elements (Counter & Expand Button — hanya saat menampilkan foto) --}}
                        <div x-show="activeImageIndex !== 'video'" class="absolute bottom-4 inset-x-4 flex items-center justify-between z-10 pointer-events-none">
                            <div class="bg-black/60 backdrop-blur-md text-white text-[10px] font-semibold px-2.5 py-1 rounded-full">
                                <span x-text="(typeof activeImageIndex === 'number' ? activeImageIndex + 1 : 1)"></span> / <span x-text="images.length"></span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="hidden sm:inline-flex items-center gap-1 bg-black/60 backdrop-blur-md text-white text-[10px] font-medium px-2.5 py-1 rounded-full transition-opacity duration-200" :class="isZooming ? 'opacity-0' : 'opacity-100'">
                                    <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    Arahkan kursor untuk zoom
                                </span>
                                <button
                                    type="button"
                                    @click="lightboxOpen = true; resetModalZoom();"
                                    class="pointer-events-auto bg-white/90 hover:bg-white text-slate-800 p-2 rounded-full shadow-md backdrop-blur-xs transition hover:scale-110 active:scale-95"
                                    title="Buka Layar Penuh"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Mobile Horizontal Thumbnails Strip --}}
                    <div class="flex md:hidden gap-2 overflow-x-auto pb-2 scrollbar-none">
                        {{-- [PRESENTASI - VIDEO AUTOPLAY LOOP] Wajib muted + playsinline agar browser izinkan autoplay, plus fallback @ended --}}
                        @if(!empty($produk?->video_url))
                            <button
                                type="button"
                                @click="selectVideo()"
                                class="relative aspect-[3/4] w-14 shrink-0 rounded-lg overflow-hidden border-2 transition flex flex-col items-center justify-center bg-[#1B2A4A] text-white"
                                :class="activeImageIndex === 'video' ? 'border-[#2563EB] ring-2 ring-[#2563EB]/30' : 'border-slate-700 opacity-90'"
                            >
                                <span class="text-xs">▶</span>
                                <span class="text-[8px] font-bold uppercase tracking-wider mt-0.5">Video</span>
                            </button>
                        @endif
                        <template x-for="(img, idx) in images" :key="idx">
                            <button
                                type="button"
                                @click="selectImage(idx)"
                                class="relative aspect-[3/4] w-14 shrink-0 rounded-lg overflow-hidden border-2 transition"
                                :class="activeImageIndex === idx ? 'border-[#1B2A4A] ring-2 ring-[#1B2A4A]/20' : 'border-slate-200 opacity-60'"
                            >
                                <img :src="img" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </div>

                {{-- RIGHT COLUMN: Buying Panel (7 Cols) --}}
                <div class="lg:col-span-7 flex flex-col justify-between">
                    <div>
                        {{-- Brand Header with Official Store Badge --}}
                        <div class="flex items-center justify-between pb-1 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('products.index', ['brand' => $produk->brand ?? $product['brand']]) }}" class="text-sm md:text-base font-extrabold tracking-[0.2em] text-[#1B2A4A] uppercase hover:underline">
                                    {{ $produk->brand ?? $product['brand'] }}
                                </a>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">
                                    <svg class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    Official Store
                                </span>
                            </div>

                            {{-- Wishlist & Share Quick Icons --}}
                            <div class="flex items-center gap-1.5">
                                <button
                                    type="button"
                                    @click="toggleFavorite({{ (int) ($product['id'] ?? 0) }}).then(state => { if (state !== null) { wishlisted = state; triggerToast(state ? 'Ditambahkan ke Favorit' : 'Dihapus dari Favorit'); } })"
                                    class="p-2 rounded-full text-slate-500 hover:text-red-500 hover:bg-slate-100 transition cursor-pointer"
                                    title="Simpan ke Favorit"
                                >
                                    <svg class="w-5 h-5 transition-transform duration-200" :class="wishlisted ? 'fill-red-500 text-red-500 scale-110' : 'fill-none'" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                                <button
                                    type="button"
                                    @click="shareProduct()"
                                    class="p-2 rounded-full text-slate-500 hover:text-[#1B2A4A] hover:bg-slate-100 transition"
                                    title="Bagikan Tautan Produk"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Product Name Title --}}
                        <h1 class="text-xl sm:text-2xl lg:text-3xl font-serif font-bold text-[#1B2A4A] tracking-tight mt-2 mb-2 leading-snug">
                            {{ $produk->nama_produk ?? $product['name'] }}
                        </h1>

                        {{-- SKU & Ratings Row --}}
                        <div class="flex items-center flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500 mb-4 pb-3 border-b border-slate-100">
                            <span class="font-mono text-slate-400">SKU: <strong class="text-slate-600">{{ $produk->sku ?? $product['sku'] }}</strong></span>
                            <span>•</span>
                            <div class="flex items-center gap-1.5">
                                <div class="flex items-center text-amber-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="font-bold text-slate-800">{{ $produk->rating > 0 ? number_format($produk->rating, 1) : '4.9' }}</span>
                                <a href="#customer-reviews" @click="activeTab = 'reviews'" class="text-[#2563EB] hover:underline">
                                    ({{ $product['reviews'] }} Ulasan)
                                </a>
                            </div>
                            <span>•</span>
                            <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">98% Pembeli Puas</span>
                            <span>•</span>
                            <span class="text-slate-500">Terjual 350+</span>
                        </div>

                        {{-- Price Section --}}
                        <div class="bg-slate-50/80 rounded-2xl p-4 sm:p-5 mb-5 border border-slate-100">
                            <div class="flex items-baseline flex-wrap gap-3 mb-2">
                                {{-- Current Discounted Price --}}
                                <span class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#1B2A4A]">
                                    Rp{{ number_format($produk->harga_dasar ?? $product['price'], 0, ',', '.') }}
                                </span>

                                {{-- Slashed Original Price --}}
                                @if(($produk->harga_coret ?? $product['originalPrice']) > 0)
                                    <span class="text-sm sm:text-base text-slate-400 line-through">
                                        Rp{{ number_format($produk->harga_coret ?? $product['originalPrice'], 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs font-bold text-[#DC2626] bg-red-100 px-2.5 py-0.5 rounded-full">
                                        Hemat {{ $produk->diskon ?? $product['discount'] }}%
                                    </span>
                                @endif
                            </div>

                            {{-- Voucher Coupon & Installment Pills --}}
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 pt-2 border-t border-slate-200/60 text-xs">
                                <div class="inline-flex items-center gap-1.5 text-amber-900 bg-amber-100/80 border border-amber-300/80 px-2.5 py-1 rounded-lg font-semibold">
                                    <svg class="w-3.5 h-3.5 text-amber-700" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 100 4v2a2 2 0 01-2 2H4a2 2 0 01-2-2v-2a2 2 0 100-4V6z"/></svg>
                                    <span>Voucher: <strong>FERVENTVIP</strong> (Ekstra 10%)</span>
                                </div>
                                <div class="text-slate-500 text-[11px]">
                                    Cicilan 0% mulai <strong>Rp{{ number_format(($produk->harga_dasar ?? $product['price']) / 12, 0, ',', '.') }}</strong> /bln (hingga 12x)
                                </div>
                            </div>
                        </div>

                        {{-- Color Swatches (Variasi Warna dari Database) --}}
                        <div class="mb-5 pb-5 border-b border-slate-100">
                            <div class="flex items-center justify-between mb-2.5">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Pilihan Warna: <span class="text-[#1B2A4A] font-extrabold normal-case ml-1" x-text="getColorName(selectedColor)"></span>
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                @foreach($colors as $col)
                                    <button
                                        type="button"
                                        @click="selectedColor = '{{ $col }}'"
                                        class="w-8 h-8 rounded-full border-2 transition-all duration-200 flex items-center justify-center relative p-0.5"
                                        :class="selectedColor === '{{ $col }}' ? 'ring-2 ring-[#1B2A4A] ring-offset-2 scale-110 border-[#1B2A4A]' : 'border-slate-300 hover:scale-105'"
                                        style="background-color: {{ $col }};"
                                        title="{{ $col }}"
                                    >
                                        <template x-if="selectedColor === '{{ $col }}'">
                                            <svg class="w-3.5 h-3.5 text-white drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        </template>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Size Selector (Variasi Ukuran dari Database) --}}
                        <div class="mb-5 pb-5 border-b border-slate-100">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Pilih Ukuran
                                </span>
                                {{-- Size Guide Trigger Modal --}}
                                <button
                                    type="button"
                                    @click="sizeGuideOpen = true"
                                    class="text-xs text-[#2563EB] hover:text-[#1D4ED8] font-semibold flex items-center gap-1 transition"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                                    <span>Panduan Ukuran (Size Guide)</span>
                                </button>
                            </div>

                            {{-- Size Buttons --}}
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($sizes as $sz)
                                    <button
                                        type="button"
                                        @click="selectedSize = '{{ $sz }}'; quantity = 1;"
                                        class="min-w-14 px-4 py-2.5 rounded-xl border text-xs font-bold tracking-wider uppercase transition-all duration-200"
                                        :class="selectedSize === '{{ $sz }}'
                                            ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md ring-2 ring-[#1B2A4A]/20'
                                            : 'bg-white text-slate-700 border-slate-200 hover:border-slate-400 hover:bg-slate-50'"
                                    >
                                        {{ $sz }}
                                    </button>
                                @endforeach
                            </div>

                            {{-- Dynamic Stock Status from Database --}}
                            <div class="mt-3 text-xs flex items-center gap-2">
                                <template x-if="currentStock > 5">
                                    <span class="text-emerald-700 font-semibold flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Stok Tersedia (<span x-text="currentStock"></span> unit di gudang)
                                    </span>
                                </template>
                                <template x-if="currentStock <= 5 && currentStock > 0">
                                    <span class="text-amber-700 font-bold bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200 flex items-center gap-1.5">
                                        🔥 Segera habis! Tersisa <span x-text="currentStock"></span> item lagi
                                    </span>
                                </template>
                                <template x-if="currentStock <= 0">
                                    <span class="text-red-600 font-bold bg-red-50 px-2.5 py-1 rounded-lg border border-red-200">
                                        Stok Habis untuk varian ini
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Quantity Selector --}}
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Jumlah:</span>
                            <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-white shadow-2xs">
                                <button
                                    type="button"
                                    @click="decreaseQty()"
                                    class="w-9 h-9 flex items-center justify-center text-slate-600 hover:bg-slate-100 transition disabled:opacity-30"
                                    :disabled="quantity <= 1"
                                >
                                    -
                                </button>
                                <span class="w-12 text-center text-xs font-bold text-slate-800" x-text="quantity"></span>
                                <button
                                    type="button"
                                    @click="increaseQty()"
                                    class="w-9 h-9 flex items-center justify-center text-slate-600 hover:bg-slate-100 transition disabled:opacity-30"
                                    :disabled="quantity >= currentStock"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        {{-- ACTION BUTTONS: Add to Bag, Buy Now & AI Try-On --}}
                        <div class="space-y-3 mb-6">
                            {{-- AI Virtual Try-On Button --}}
                            <div>
                                <button
                                    type="button"
                                    @click="$dispatch('open-ai-tryon', {
                                        name: '{{ addslashes($produk->nama_produk ?? $product['name'] ?? 'FERVENT Product') }}',
                                        image: '{{ $product['image'] ?? ($produk?->foto_utama_url ?? '') }}',
                                        brand: '{{ addslashes($produk->brand ?? $product['brand'] ?? 'FERVENT') }}',
                                        price: '{{ number_format($produk->harga_dasar ?? $product['price'] ?? 0, 0, ',', '.') }}',
                                        url: window.location.href
                                    })"
                                    class="w-full py-3.5 px-6 rounded-2xl text-xs font-black uppercase tracking-wider transition-all duration-300 flex items-center justify-center gap-2.5 cursor-pointer shadow-lg border border-indigo-400/50 bg-gradient-to-r from-[#0F172A] via-[#1B2A4A] to-blue-900 text-white hover:from-indigo-900 hover:to-blue-800 hover:scale-[1.01] active:scale-[0.99]"
                                >
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-gradient-to-tr from-amber-400 to-rose-400 text-slate-900 font-black text-[11px] animate-pulse shadow-sm">
                                        ✨
                                    </span>
                                    <span>Coba Baju Real-Time (AI Fitting Room)</span>
                                    <span class="text-[10px] bg-white/10 text-cyan-300 px-2 py-0.5 rounded-full border border-white/20 hidden sm:inline font-mono">
                                        Live Webcam
                                    </span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                {{-- Primary CTA: Tambah ke Bag --}}
                                <a
                                    href="{{ route('cart.index') }}"
                                    @click.prevent="addToBag()"
                                    class="w-full bg-[#1B2A4A] hover:bg-[#2563EB] text-white font-bold py-3.5 px-6 rounded-2xl text-xs tracking-widest uppercase transition-all duration-300 shadow-lg shadow-[#1B2A4A]/20 flex items-center justify-center gap-2 text-center cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    <span>Tambah ke Bag</span>
                                </a>

                                {{-- Secondary CTA: Beli Sekarang --}}
                                <a
                                    href="{{ route('cart.index') }}"
                                    @click.prevent="addToBag(true)"
                                    class="w-full bg-slate-900 hover:bg-black text-white font-bold py-3.5 px-6 rounded-2xl text-xs tracking-widest uppercase transition-all duration-300 shadow-md flex items-center justify-center gap-2 text-center cursor-pointer"
                                >
                                    <span>Beli Sekarang</span>
                                </a>
                            </div>
                        </div>

                        {{-- Delivery & Logistics Box --}}
                        <div class="bg-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200/80 text-xs text-slate-600 space-y-3">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                                <span class="font-bold text-slate-800 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Kirim Ke:
                                </span>
                                <select x-model="selectedCity" class="bg-white border border-slate-200 text-xs font-semibold rounded-lg px-2.5 py-1 text-slate-800 focus:outline-hidden focus:ring-1 focus:ring-[#1B2A4A]">
                                    <option value="Jakarta Selatan">Jakarta Selatan</option>
                                    <option value="Jakarta Pusat">Jakarta Pusat</option>
                                    <option value="Bandung">Bandung</option>
                                    <option value="Surabaya">Surabaya</option>
                                    <option value="Semarang">Semarang</option>
                                    <option value="Yogyakarta">Yogyakarta</option>
                                    <option value="Bali">Bali (Denpasar)</option>
                                    <option value="Medan">Medan</option>
                                    <option value="Makassar">Makassar</option>
                                </select>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    🚚
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-slate-800">Standar Express Courier</span>
                                        <span class="text-emerald-700 font-bold uppercase text-[11px]">GRATIS</span>
                                    </div>
                                    <p class="text-slate-500 text-[11px] mt-0.5" x-text="deliveryEstimates[selectedCity] || 'Tiba 2-3 hari kerja'"></p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3 pt-2 border-t border-slate-200/60">
                                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                    🔄
                                </div>
                                <div class="flex-1">
                                    <span class="font-bold text-slate-800">Garansi Pengembalian 30 Hari</span>
                                    <p class="text-slate-500 text-[11px] mt-0.5">Gratis pengembalian mudah via drop off Alfamart, Indomaret, &amp; Kurir Jemput.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        {{-- ================= TABS SECTION: Rincian Produk, Panduan Ukuran, Pengiriman ================= --}}
        <div class="mt-8 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            {{-- Tabs Navigation Bar --}}
            <div class="flex border-b border-slate-200 bg-slate-50/70 overflow-x-auto scrollbar-none">
                <button
                    type="button"
                    @click="activeTab = 'details'"
                    class="py-4 px-6 sm:px-8 text-xs sm:text-sm font-bold tracking-wider uppercase transition-colors shrink-0 border-b-2"
                    :class="activeTab === 'details' ? 'border-[#1B2A4A] text-[#1B2A4A] bg-white' : 'border-transparent text-slate-500 hover:text-slate-800'"
                >
                    Rincian Produk
                </button>
                <button
                    type="button"
                    @click="activeTab = 'specifications'"
                    class="py-4 px-6 sm:px-8 text-xs sm:text-sm font-bold tracking-wider uppercase transition-colors shrink-0 border-b-2"
                    :class="activeTab === 'specifications' ? 'border-[#1B2A4A] text-[#1B2A4A] bg-white' : 'border-transparent text-slate-500 hover:text-slate-800'"
                >
                    Spesifikasi &amp; Bahan
                </button>
                <button
                    type="button"
                    @click="activeTab = 'shipping'"
                    class="py-4 px-6 sm:px-8 text-xs sm:text-sm font-bold tracking-wider uppercase transition-colors shrink-0 border-b-2"
                    :class="activeTab === 'shipping' ? 'border-[#1B2A4A] text-[#1B2A4A] bg-white' : 'border-transparent text-slate-500 hover:text-slate-800'"
                >
                    Pengiriman &amp; Pengembalian
                </button>
                <button
                    type="button"
                    @click="activeTab = 'reviews'"
                    class="py-4 px-6 sm:px-8 text-xs sm:text-sm font-bold tracking-wider uppercase transition-colors shrink-0 border-b-2 flex items-center gap-1.5"
                    :class="activeTab === 'reviews' ? 'border-[#1B2A4A] text-[#1B2A4A] bg-white' : 'border-transparent text-slate-500 hover:text-slate-800'"
                >
                    <span>Ulasan Pembeli</span>
                    <span class="bg-slate-200 text-slate-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $product['reviews'] }}</span>
                </button>
            </div>

                        {{-- Add to Cart Form (Memerlukan Login) --}}
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $product['id'] }}">
                            <button
                                type="submit"
                                class="w-full bg-[#2563EB] hover:bg-[#1D4ED8] text-white font-bold py-3.5 px-6 rounded-2xl text-xs tracking-widest uppercase transition-all duration-300 shadow-lg shadow-[#2563EB]/25 flex items-center justify-center gap-2 text-center"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>Tambah ke Keranjang Belanja</span>
                            </button>
                        </form>

                {{-- Tab 4: Ulasan & Penilaian Pembeli --}}
                <div x-show="activeTab === 'reviews'" id="customer-reviews" class="space-y-8">
                    {{-- Flash & Validation Alerts --}}
                    @if(session('success'))
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-xs sm:text-sm text-emerald-800 font-medium">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-xs sm:text-sm text-red-700 font-medium">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($errors->has('rating') || $errors->has('komentar'))
                        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-xs sm:text-sm text-red-700 space-y-1">
                            @foreach($errors->only(['rating', 'komentar']) as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    {{-- Review Score Breakdown Header --}}
                    <div class="bg-slate-50 rounded-2xl p-4 sm:p-8 border border-slate-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                            {{-- Score Big --}}
                            <div class="text-center md:border-r border-slate-200 md:pr-4 pb-4 md:pb-0 border-b md:border-b-0">
                                <div class="text-4xl sm:text-5xl font-extrabold text-[#1B2A4A] mb-1">
                                    {{ number_format($product['rating'], 1) }}
                                </div>
                                <div class="flex items-center justify-center text-amber-400 gap-1 mb-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= round($product['rating']) ? 'fill-current text-amber-400' : 'fill-current text-slate-300' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                                <span class="text-xs text-slate-500">Berdasarkan {{ $product['reviews'] }} ulasan pembeli</span>
                            </div>

                            {{-- Star Progress Bars --}}
                            <div class="space-y-1.5 text-xs text-slate-600">
                                @foreach($ratingStats['stars'] as $star => $pct)
                                    <div class="flex items-center gap-2">
                                        <span class="w-14 text-slate-500 font-semibold">{{ $star }} Bintang</span>
                                        <div class="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-amber-400 rounded-full" style="width: {{ $pct }}%;"></div>
                                        </div>
                                        <span class="w-9 text-right text-slate-500 font-mono">{{ $pct }}%</span>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Verified Purchase Policy Summary --}}
                            <div class="space-y-2 md:border-l border-slate-200 md:pl-4 pt-4 md:pt-0 border-t md:border-t-0 text-xs">
                                <span class="font-bold text-slate-800 uppercase tracking-wider block">Ulasan Terverifikasi</span>
                                <p class="text-slate-600 leading-relaxed">
                                    {{ $ratingStats['satisfaction'] }}. Setiap ulasan hanya dapat dikirim oleh pengguna yang telah login dan membeli produk ini (maksimal 1 ulasan per produk).
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Form Tulis Ulasan Produk --}}
                    <div class="border border-slate-200 rounded-2xl p-6 bg-white">
                        <h3 class="text-sm sm:text-base font-bold text-[#1B2A4A] mb-3">Tulis Ulasan Anda</h3>

                        @guest
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50 border border-slate-200 rounded-xl p-4">
                                <p class="text-xs sm:text-sm text-slate-600">
                                    Silakan login terlebih dahulu dan pastikan Anda telah membeli produk ini untuk memberikan ulasan.
                                </p>
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center bg-[#1B2A4A] hover:bg-[#111C33] text-white text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl shrink-0 transition-colors">
                                    Login untuk Mengulas
                                </a>
                            </div>
                        @else
                            @if($userReview)
                                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-emerald-800">Anda sudah mengulas produk ini (1 ulasan per produk)</span>
                                        <span class="text-xs font-bold text-amber-600">{{ $userReview->rating }} / 5 Bintang</span>
                                    </div>
                                    @if($userReview->komentar)
                                        <p class="text-xs text-slate-700">"{{ $userReview->komentar }}"</p>
                                    @endif
                                </div>
                            @elseif(!$hasPurchased)
                                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs sm:text-sm text-amber-800">
                                    Ulasan hanya tersedia untuk pembeli yang sudah melakukan pembelian dan pembayaran produk ini.
                                </div>
                            @elseif($produk)
                                <form action="{{ route('products.reviews.store', $produk->id_produk) }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                            Rating Bintang <span class="text-red-500">*</span>
                                        </label>
                                        <input type="hidden" name="rating" :value="reviewRating">
                                        <div class="flex items-center gap-2">
                                            @for($star = 1; $star <= 5; $star++)
                                                <button
                                                    type="button"
                                                    @click="reviewRating = {{ $star }}"
                                                    class="p-1.5 rounded-lg border transition-colors"
                                                    :class="reviewRating >= {{ $star }} ? 'border-amber-300 bg-amber-50 text-amber-400' : 'border-slate-200 bg-white text-slate-300 hover:text-amber-300'"
                                                    aria-label="Beri {{ $star }} bintang"
                                                >
                                                    <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                </button>
                                            @endfor
                                            <span class="text-xs font-semibold text-slate-600 ml-2" x-text="reviewRating + ' dari 5 Bintang'"></span>
                                        </div>
                                    </div>

                                    <div>
                                        {{-- [PRESENTASI & LIVE CODING - VALIDASI ULASAN] Rating 1-5 & komentar opsional maks 500 karakter (+ counter real-time) --}}
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label for="komentar" class="text-xs font-bold uppercase tracking-wider text-slate-700">
                                                Komentar (Opsional)
                                            </label>
                                            <span class="text-[11px] font-mono text-slate-400">
                                                <span x-text="(reviewComment || '').length"></span>/500 karakter
                                            </span>
                                        </div>
                                        <textarea
                                            id="komentar"
                                            name="komentar"
                                            rows="3"
                                            maxlength="500"
                                            x-model="reviewComment"
                                            placeholder="Bagikan pengalaman Anda mengenai bahan, ukuran, atau kenyamanan produk ini (maksimal 500 karakter)..."
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 focus:border-[#1B2A4A] focus:ring-[#1B2A4A]"
                                        >{{ old('komentar') }}</textarea>
                                    </div>

                                    <div class="flex justify-end">
                                        <button
                                            type="submit"
                                            class="bg-[#1B2A4A] hover:bg-[#111C33] text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-xl transition-colors"
                                        >
                                            Kirim Ulasan
                                        </button>
                                    </div>
                                </form>
                            @endif
                        @endguest
                    </div>

                    {{-- Reviews List --}}
                    <div class="space-y-4">
                        @forelse($reviews as $rev)
                            <div class="border border-slate-200 rounded-2xl p-5 bg-white space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-[#1B2A4A] text-white font-bold text-xs flex items-center justify-center">
                                            {{ strtoupper(substr($rev['author'], 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 text-xs sm:text-sm block">{{ $rev['author'] }}</span>
                                            <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">
                                                ✓ {{ $rev['badge'] }}
                                            </span>
                                        </div>
                                    </div>
                                    <span class="text-xs text-slate-400">{{ $rev['date'] }}</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <div class="flex items-center text-amber-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 fill-current {{ $i <= $rev['rating'] ? 'text-amber-400' : 'text-slate-300' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $rev['title'] }}</span>
                                </div>

                                {{-- [PRESENTASI - ANTI XSS] Pakai {{ $rev['comment'] }} (bukan {!! !!}) supaya skrip HTML berbahaya otomatis ter-escape --}}
                                @if(!empty($rev['comment']))
                                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $rev['comment'] }}</p>
                                @else
                                    <p class="text-xs italic text-slate-400">Pembeli memberikan penilaian bintang tanpa komentar tertulis.</p>
                                @endif
                            </div>
                        @empty
                            <div class="border border-dashed border-slate-300 rounded-2xl p-8 text-center bg-slate-50/70">
                                <p class="text-sm font-semibold text-slate-700">Belum ada ulasan untuk produk ini.</p>
                                <p class="text-xs text-slate-500 mt-1">Jadilah pembeli pertama yang membagikan pengalaman Anda!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        {{-- ================= RELATED PRODUCTS (Kamu Mungkin Juga Menyukai) ================= --}}
        @if(!empty($relatedProducts))
            <div class="mt-14">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase text-slate-400">Rekomendasi Terkait</span>
                        <h2 class="text-xl sm:text-2xl font-serif font-bold text-[#1B2A4A] mt-1">Kamu Mungkin Juga Menyukai</h2>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-xs font-bold text-[#1B2A4A] hover:text-[#2563EB] transition uppercase tracking-wider flex items-center gap-1">
                        <span>Lihat Semua</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- ================= MODAL: SIZE GUIDE ================= --}}
    <div
        x-show="sizeGuideOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
        @keydown.escape.window="sizeGuideOpen = false"
    >
        <div
            @click.away="sizeGuideOpen = false"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-200 relative max-h-[90vh] overflow-y-auto"
        >
            <button
                type="button"
                @click="sizeGuideOpen = false"
                class="absolute top-5 right-5 p-2 text-slate-400 hover:text-slate-800 rounded-full hover:bg-slate-100 transition"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <h3 class="text-lg sm:text-xl font-serif font-bold text-[#1B2A4A] mb-1">Panduan Ukuran (Size Guide)</h3>
            <p class="text-xs text-slate-500 mb-6">Tabel ukuran standar internasional untuk koleksi busana dan aksesoris FERVENT APPAREL.</p>

            <div class="overflow-x-auto border border-slate-200 rounded-2xl mb-6">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="p-3">Ukuran</th>
                            <th class="p-3">Tinggi (cm)</th>
                            <th class="p-3">Lebar (cm)</th>
                            <th class="p-3">Kedalaman / Tebal (cm)</th>
                            <th class="p-3">Kapasitas Laptop</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-600">
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-bold text-slate-800">Small (33cm)</td>
                            <td class="p-3">33 cm</td>
                            <td class="p-3">26 cm</td>
                            <td class="p-3">13 cm</td>
                            <td class="p-3">Tablet / iPad 11"</td>
                        </tr>
                        <tr class="hover:bg-slate-50 bg-slate-50/50">
                            <td class="p-3 font-bold text-slate-800">Medium (40cm)</td>
                            <td class="p-3">40 cm</td>
                            <td class="p-3">32 cm</td>
                            <td class="p-3">16 cm</td>
                            <td class="p-3">Laptop hingga 13-14"</td>
                        </tr>
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-bold text-slate-800">Large (45cm)</td>
                            <td class="p-3">45 cm</td>
                            <td class="p-3">36 cm</td>
                            <td class="p-3">18 cm</td>
                            <td class="p-3">Laptop hingga 15-16"</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs text-slate-600 space-y-1">
                <span class="font-bold text-slate-800 block">💡 Tips Memilih Ukuran:</span>
                <p>• Model ransel Medium (40cm) adalah ukuran paling populer dan ideal untuk kebutuhan kerja maupun bepergian.</p>
                <p>• Jika ukuran tidak sesuai saat diterima, Anda bebas melakukan retur gratis dalam 30 hari.</p>
            </div>
        </div>
    </div>

    {{-- ================= MODAL: FULL LIGHTBOX IMAGE WITH ZOOM & NAVIGATION ================= --}}
    <div
        x-show="lightboxOpen"
        x-cloak
        class="fixed inset-0 z-50 flex flex-col items-center justify-between p-4 sm:p-6 bg-black/95 backdrop-blur-lg select-none"
        @keydown.escape.window="lightboxOpen = false; resetModalZoom();"
        @keydown.arrow-left.window="if (lightboxOpen) prevImage();"
        @keydown.arrow-right.window="if (lightboxOpen) nextImage();"
    >
        {{-- Top Bar: Brand, Title, Counter, Zoom Controls, Close Button --}}
        <div class="w-full max-w-6xl flex items-center justify-between text-white py-2 z-10 border-b border-white/10 shrink-0">
            <div class="flex items-center gap-3">
                <span class="text-xs sm:text-sm font-bold tracking-wider uppercase text-amber-300">
                    {{ $produk->brand ?? $product['brand'] }}
                </span>
                <span class="text-slate-400 text-xs hidden sm:inline">•</span>
                <span class="text-xs sm:text-sm text-slate-300 truncate max-w-xs sm:max-w-md hidden sm:inline">
                    {{ $produk->nama_produk ?? $product['name'] }}
                </span>
                <span class="text-xs bg-white/10 px-2.5 py-0.5 rounded-full text-slate-200 font-mono">
                    <span x-text="activeImageIndex + 1"></span> / <span x-text="images.length"></span>
                </span>
            </div>

            <div class="flex items-center gap-2">
                {{-- Lightbox Zoom Controls --}}
                <div class="flex items-center bg-white/10 rounded-xl p-1 gap-1 border border-white/10 text-xs font-semibold">
                    <button
                        type="button"
                        @click="zoomOutModal()"
                        :disabled="modalZoom <= 1"
                        class="p-1.5 rounded-lg hover:bg-white/20 disabled:opacity-30 disabled:hover:bg-transparent transition text-white"
                        title="Perkecil (-)"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                    </button>
                    <span class="px-2 font-mono text-slate-200 text-xs" x-text="Math.round(modalZoom * 100) + '%'"></span>
                    <button
                        type="button"
                        @click="zoomInModal()"
                        :disabled="modalZoom >= 3"
                        class="p-1.5 rounded-lg hover:bg-white/20 disabled:opacity-30 disabled:hover:bg-transparent transition text-white"
                        title="Perbesar (+)"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <button
                        type="button"
                        @click="resetModalZoom()"
                        x-show="modalZoom > 1"
                        class="px-2 py-1 text-[11px] rounded-lg bg-white/20 hover:bg-white/30 text-white transition ml-1"
                        title="Reset Zoom"
                    >
                        Reset
                    </button>
                </div>

                {{-- Close Button --}}
                <button
                    type="button"
                    @click="lightboxOpen = false; resetModalZoom();"
                    class="p-2 text-slate-300 hover:text-white rounded-xl hover:bg-white/10 transition"
                    title="Tutup (Esc)"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Center Image Area with Navigation Buttons --}}
        <div class="relative w-full max-w-5xl flex-1 flex items-center justify-center overflow-hidden my-4">
            {{-- Prev Arrow Button --}}
            <button
                type="button"
                @click="prevImage()"
                class="absolute left-2 sm:left-4 z-20 p-3 rounded-full bg-black/60 hover:bg-black/90 text-white border border-white/20 transition hover:scale-110 active:scale-95 backdrop-blur-md"
                title="Foto Sebelumnya (Panah Kiri)"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            {{-- Zoomable Image Display --}}
            <div class="w-full h-full flex items-center justify-center overflow-auto p-4 cursor-zoom-in" @click="modalZoom = modalZoom === 1 ? 2 : (modalZoom === 2 ? 3 : 1)">
                <img
                    :src="images[activeImageIndex]"
                    alt="{{ $produk->nama_produk ?? $product['name'] }}"
                    class="max-h-[72vh] max-w-full object-contain rounded-2xl shadow-2xl transition-transform duration-200 ease-out select-none pointer-events-auto"
                    :style="`transform: scale(${modalZoom});`"
                >
            </div>

            {{-- Next Arrow Button --}}
            <button
                type="button"
                @click="nextImage()"
                class="absolute right-2 sm:right-4 z-20 p-3 rounded-full bg-black/60 hover:bg-black/90 text-white border border-white/20 transition hover:scale-110 active:scale-95 backdrop-blur-md"
                title="Foto Berikutnya (Panah Kanan)"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        {{-- Bottom Filmstrip Thumbnails --}}
        <div class="flex items-center justify-center gap-3 py-2 z-10 max-w-full overflow-x-auto shrink-0">
            <template x-for="(img, idx) in images" :key="idx">
                <button
                    type="button"
                    @click="activeImageIndex = idx; resetModalZoom();"
                    class="relative aspect-[3/4] w-12 sm:w-16 rounded-xl overflow-hidden border-2 transition-all duration-200"
                    :class="activeImageIndex === idx ? 'border-amber-400 ring-2 ring-amber-400/40 scale-105 opacity-100' : 'border-white/30 opacity-50 hover:opacity-100'"
                >
                    <img :src="img" class="w-full h-full object-cover">
                </button>
            </template>
        </div>
    </div>

    {{-- ================= MOBILE STICKY BUY BAR ================= --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-slate-200 px-4 py-3 z-40 shadow-xl flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 overflow-hidden">
            <img :src="images[0]" class="w-10 h-12 object-cover rounded-lg shrink-0 border border-slate-200">
            <div class="truncate">
                <span class="text-xs font-bold text-[#1B2A4A] block truncate">
                    {{ $produk->nama_produk ?? $product['name'] }}
                </span>
                <span class="text-sm font-extrabold text-[#1B2A4A]">
                    Rp{{ number_format($produk->harga_dasar ?? $product['price'], 0, ',', '.') }}
                </span>
            </div>
        </div>
        <button
            type="button"
            @click="addToBag()"
            class="bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-xs font-bold uppercase tracking-wider py-3 px-5 rounded-xl shrink-0 shadow-md flex items-center gap-1.5"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <span>Tambah</span>
        </button>
    </div>

</div>

@push('scripts')
<script>
function productDetail() {
    return {
        hasVideo: @js(!empty($produk?->video_url)),
        activeImageIndex: @js(!empty($produk?->video_url) ? 'video' : 0),
        images: @js($gallery),
        variants: @js($variantData),
        selectedSize: '{{ $defaultSize }}',
        selectedColor: '{{ $defaultColor }}',
        quantity: 1,
        activeTab: @js(($errors->has('rating') || $errors->has('komentar') || session('success') || session('error')) ? 'reviews' : 'details'),
        reviewRating: {{ (int) old('rating', 5) }},
        reviewComment: @js(old('komentar', '')),
        sizeGuideOpen: false,
        lightboxOpen: false,
        wishlisted: @js(auth()->check() && \App\Models\Favorit::where('user_id', auth()->id())->where('produk_id', (int) ($product['id'] ?? 0))->exists()),
        toastMessage: '',
        showToast: false,
        init() {
            if (window.location.hash === '#customer-reviews') {
                this.activeTab = 'reviews';
            }
            if (this.hasVideo && this.activeImageIndex === 'video') {
                this.$nextTick(() => this.playProductVideo());
            }
        },
        playProductVideo() {
            const vid = this.$refs.productVideo;
            if (!vid) return;
            vid.muted = true;
            vid.defaultMuted = true;
            vid.loop = true;
            vid.playsInline = true;
            if (!vid.paused) return;
            const playPromise = vid.play();
            if (playPromise && typeof playPromise.catch === 'function') {
                playPromise.catch(() => {
                    setTimeout(() => {
                        vid.muted = true;
                        vid.play().catch(() => {});
                    }, 200);
                });
            }
        },
        selectVideo() {
            this.activeImageIndex = 'video';
            this.isZooming = false;
            this.$nextTick(() => this.playProductVideo());
        },
        selectImage(idx) {
            this.activeImageIndex = idx;
            const vid = this.$refs.productVideo;
            if (vid && !vid.paused) {
                vid.pause();
            }
        },
        selectedCity: 'Jakarta Selatan',
        deliveryEstimates: {
            'Jakarta Selatan': 'Tiba Besok - Lusa (1-2 hari kerja)',
            'Jakarta Pusat': 'Tiba Besok - Lusa (1-2 hari kerja)',
            'Surabaya': 'Tiba 2-3 hari kerja',
            'Bandung': 'Tiba 1-2 hari kerja',
            'Medan': 'Tiba 3-4 hari kerja',
            'Bali': 'Tiba 2-3 hari kerja',
            'Semarang': 'Tiba 2-3 hari kerja',
            'Makassar': 'Tiba 3-5 hari kerja',
            'Yogyakarta': 'Tiba 2-3 hari kerja',
        },
        get currentStock() {
            if (this.variants.length > 0) {
                const exact = this.variants.find(v => v.ukuran === this.selectedSize && v.warna === this.selectedColor);
                if (exact) return exact.stok;
                const bySize = this.variants.find(v => v.ukuran === this.selectedSize);
                if (bySize) return bySize.stok;
            }
            return {{ $produk->total_stok ?? 10 }};
        },
        getColorName(hex) {
            const hexClean = (hex || '').toUpperCase();
            if (hexClean === '#111827' || hexClean === '#000000') return 'Black / Noir';
            if (hexClean === '#1B2A4A') return 'Midnight Navy';
            if (hexClean === '#2563EB') return 'Azure Blue';
            if (hexClean === '#8B5A2B') return 'Cognac Visetos';
            if (hexClean === '#DC2626') return 'Crimson Red';
            if (hexClean === '#6B7280') return 'Slate Gray';
            if (hexClean === '#F9FAFB' || hexClean === '#FFFFFF') return 'Ivory White';
            return hex || 'Standar';
        },
        increaseQty() {
            if (this.quantity < this.currentStock) {
                this.quantity++;
            }
        },
        decreaseQty() {
            if (this.quantity > 1) {
                this.quantity--;
            }
        },
        triggerToast(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => { this.showToast = false; }, 3500);
        },
        async addToBag(redirect = false) {
            let matchedVariantId = null;
            if (this.variants.length > 0) {
                const exact = this.variants.find(v => v.ukuran === this.selectedSize && v.warna === this.selectedColor);
                if (exact) matchedVariantId = exact.id;
                else {
                    const bySize = this.variants.find(v => v.ukuran === this.selectedSize);
                    if (bySize) matchedVariantId = bySize.id;
                }
            }

            try {
                const res = await fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        produk_id: {{ $produk?->id_produk ?? $product['id'] ?? 1 }},
                        variant_id: matchedVariantId,
                        quantity: this.quantity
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
                        this.triggerToast('✓ ' + (json.message || 'Berhasil ditambahkan ke Keranjang Belanja!'));
                        const badge = document.querySelector('header [x-text="cartCount"]');
                        if (badge && json.cart_count) {
                            badge.textContent = json.cart_count;
                            badge.style.display = 'flex';
                        }
                    }
                } else {
                    this.triggerToast(json.message || 'Gagal menambahkan ke keranjang');
                }
            } catch (err) {
                if (redirect) {
                    window.location.href = '{{ route('cart.index') }}';
                } else {
                    this.triggerToast('Terjadi kesalahan jaringan.');
                }
            }
        },
        shareProduct() {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href);
                this.triggerToast('✓ Tautan produk berhasil disalin!');
            } else {
                this.triggerToast('Tautan siap dibagikan');
            }
        },
        isZooming: false,
        zoomX: 50,
        zoomY: 50,
        handleZoom(e) {
            const rect = e.currentTarget.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            this.zoomX = Math.max(0, Math.min(100, x));
            this.zoomY = Math.max(0, Math.min(100, y));
        },
        modalZoom: 1,
        zoomInModal() {
            if (this.modalZoom < 3) this.modalZoom = +(this.modalZoom + 0.5).toFixed(1);
        },
        zoomOutModal() {
            if (this.modalZoom > 1) this.modalZoom = +(this.modalZoom - 0.5).toFixed(1);
        },
        resetModalZoom() {
            this.modalZoom = 1;
        },
        prevImage() {
            this.activeImageIndex = (this.activeImageIndex - 1 + this.images.length) % this.images.length;
            this.resetModalZoom();
        },
        nextImage() {
            this.activeImageIndex = (this.activeImageIndex + 1) % this.images.length;
            this.resetModalZoom();
        }
    };
}
</script>
@endpush
@endsection
