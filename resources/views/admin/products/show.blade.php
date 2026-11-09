@extends('admin.layouts.app')

@section('title', 'Detail Produk — Admin FERVENT APPAREL')

@section('breadcrumb')
    <a href="{{ url('/admin/products') }}" class="hover:text-[#1B2A4A] transition">Data Produk</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">Detail Produk</span>
@endsection

@section('content')
@php
    $product = [
        'id' => 1,
        'name' => 'Structured Azure Wrap Blazer',
        'sku' => 'FA-BLZ-001',
        'brand' => 'FERVENT ATELIER',
        'price' => 489000,
        'originalPrice' => 699000,
        'discount' => 30,
        'rating' => 4.9,
        'reviews' => 128,
        'category' => 'Dresses',
        'status' => 'active',
        'stock' => 45,
        'badge' => 'TRENDING',
        'sizes' => ['S', 'M', 'L'],
        'colors' => ['#1B2A4A', '#2563EB'],
        'description' => 'A beautifully structured blazer in azure blue with wrap-front detailing. Perfect for office-to-evening transitions. Crafted from premium Italian wool blend fabric with meticulous stitching for a flawless drape.',
        'created_at' => '2025-09-15',
        'updated_at' => '2025-10-02',
    ];
@endphp

<div>
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">{{ $product['name'] }}</h1>
            <p class="text-sm text-slate-500 mt-0.5 font-mono">{{ $product['sku'] }} &middot; {{ $product['brand'] }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ url('/admin/products/' . $product['id'] . '/edit') }}"
                class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-xl transition shadow-md"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Produk
            </a>
            <a href="{{ url('/admin/products') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-[#1B2A4A] px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ========== LEFT: Product Detail ========== --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Gambar & Info Utama --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                    {{-- Image Placeholder --}}
                    <div class="aspect-[3/4] md:aspect-auto bg-slate-100 flex items-center justify-center border-b md:border-b-0 md:border-r border-slate-200/80">
                        <div class="text-center p-8">
                            <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-xs text-slate-400">Pratinjau Gambar Produk</p>
                        </div>
                    </div>

                    {{-- Product Details --}}
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            {{-- Badge & Status --}}
                            <div class="flex items-center gap-2 mb-3">
                                @if($product['badge'])
                                    <span class="bg-[#1B2A4A] text-white text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">
                                        {{ $product['badge'] }}
                                    </span>
                                @endif
                                @if($product['status'] === 'active')
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                        Aktif
                                    </span>
                                @endif
                            </div>

                            {{-- Name --}}
                            <h2 class="text-xl font-bold text-[#1B2A4A] mb-1">{{ $product['name'] }}</h2>
                            <p class="text-xs text-slate-400 font-mono mb-4">{{ $product['sku'] }}</p>

                            {{-- Rating --}}
                            <div class="flex items-center gap-2 mb-4">
                                <div class="flex items-center text-amber-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= floor($product['rating']) ? 'fill-current' : 'text-slate-200' }}" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-xs font-bold text-slate-700">{{ $product['rating'] }}</span>
                                <span class="text-[11px] text-slate-400">({{ $product['reviews'] }} ulasan)</span>
                            </div>

                            {{-- Price --}}
                            <div class="flex items-baseline gap-3 pb-4 border-b border-slate-100">
                                <span class="text-2xl font-bold text-[#1B2A4A]">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
                                @if($product['originalPrice'])
                                    <span class="text-sm text-slate-400 line-through">Rp{{ number_format($product['originalPrice'], 0, ',', '.') }}</span>
                                    <span class="text-[11px] font-bold text-[#DC2626] bg-red-50 px-2 py-0.5 rounded-full">-{{ $product['discount'] }}%</span>
                                @endif
                            </div>

                            {{-- Description --}}
                            <div class="py-4 border-b border-slate-100">
                                <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Deskripsi</h3>
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $product['description'] }}</p>
                            </div>

                            {{-- Sizes --}}
                            <div class="py-4 border-b border-slate-100">
                                <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Ukuran Tersedia</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($product['sizes'] as $size)
                                        <span class="min-w-[2.25rem] h-8 flex items-center justify-center text-xs font-bold rounded-lg border border-slate-200 bg-slate-50 text-slate-700">{{ $size }}</span>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Colors --}}
                            <div class="pt-4">
                                <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Warna Tersedia</h3>
                                <div class="flex items-center gap-2">
                                    @foreach($product['colors'] as $color)
                                        <span class="w-7 h-7 rounded-full border-2" style="background-color: {{ $color }}; border-color: {{ $color }};"></span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== RIGHT: Sidebar Info ========== --}}
        <div class="space-y-6">

            {{-- Informasi Stok --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-4">Informasi Stok</h2>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">Stok Saat Ini</span>
                        <span class="text-sm font-bold text-[#1B2A4A]">{{ $product['stock'] }} pcs</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">Status</span>
                        @if($product['stock'] > 10)
                            <span class="text-xs font-semibold text-emerald-600">Tersedia</span>
                        @elseif($product['stock'] > 0)
                            <span class="text-xs font-semibold text-amber-500">Stok Menipis</span>
                        @else
                            <span class="text-xs font-semibold text-rose-500">Habis</span>
                        @endif
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 mt-2">
                        <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ min(($product['stock'] / 200) * 100, 100) }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Detail Tambahan --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-4">Detail Lainnya</h2>
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">Brand</span>
                        <span class="font-semibold text-slate-700">{{ $product['brand'] }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">Kategori</span>
                        <span class="font-semibold text-slate-700">{{ $product['category'] }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">Dibuat</span>
                        <span class="font-semibold text-slate-700">{{ $product['created_at'] }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="text-slate-500">Terakhir Diubah</span>
                        <span class="font-semibold text-slate-700">{{ $product['updated_at'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-4">Aksi Cepat</h2>
                <div class="space-y-2">
                    <a href="{{ url('/admin/variants') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-blue-50 hover:text-[#2563EB] transition font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                        Kelola Stok & Varian
                    </a>
                    <a href="{{ url('/admin/products/' . $product['id'] . '/edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-blue-50 hover:text-[#2563EB] transition font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Produk
                    </a>
                    <a href="{{ url('/products/structured-azure-wrap-blazer') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-700 hover:bg-blue-50 hover:text-[#2563EB] transition font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat di Toko
                    </a>
                    <button class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-rose-500 hover:bg-rose-50 transition font-medium w-full text-left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Produk
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

