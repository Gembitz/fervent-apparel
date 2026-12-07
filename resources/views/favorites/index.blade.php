@extends('layout.app')

@section('title', 'Produk Favorit Saya — FERVENT APPAREL')

@section('content')
<div class="bg-[#FBFBFB] min-h-screen py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        {{-- Breadcrumb & Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-400 uppercase tracking-wider mb-2">
                    <a href="{{ route('home') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
                    <span>/</span>
                    <span class="text-[#1B2A4A] font-semibold">Favorit Saya</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B2A4A] tracking-tight">
                    Produk Favorit Saya
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Simpan koleksi pilihan Anda dan pindahkan ke keranjang belanja kapan saja.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-[#1B2A4A] shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-[#DC2626]"></span>
                    <span x-text="favoriteCount + ' Produk Tersimpan'">{{ count($favoriteProducts) }} Produk Tersimpan</span>
                </span>
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold uppercase tracking-wider transition">
                    Jelajahi Katalog
                </a>
            </div>
        </div>

        {{-- Daftar Produk Favorit --}}
        @if(count($favoriteProducts) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach($favoriteProducts as $product)
                    <div
                        class="flex flex-col"
                        x-show="favoriteIds.includes({{ (int) $product['id'] }})"
                        x-transition
                    >
                        <x-product-card :product="$product" />
                        <div class="mt-2 flex items-center justify-between gap-2 px-1">
                            <span class="text-[11px] text-slate-400">
                                Disimpan {{ $product['favorited_at'] ?? 'baru saja' }}
                            </span>
                            <button
                                type="button"
                                @click="toggleFavorite({{ (int) $product['id'] }})"
                                class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 hover:underline cursor-pointer"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Empty state muncul dinamis jika semua item dihapus via AJAX --}}
            <div
                x-show="favoriteCount === 0"
                x-cloak
                class="bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-xl mx-auto"
            >
                <h2 class="text-lg font-bold text-[#1B2A4A]">Daftar favorit Anda kosong</h2>
                <p class="text-sm text-slate-500 mt-1 mb-6">Jelajahi koleksi kami dan klik ikon hati pada produk yang Anda sukai.</p>
                <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 rounded-xl bg-[#1B2A4A] text-white text-xs font-bold uppercase tracking-widest hover:bg-[#243B66] transition">
                    Lihat Koleksi Produk
                </a>
            </div>
        @else
            <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 sm:p-16 text-center max-w-xl mx-auto">
                <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-[#1B2A4A]">Belum Ada Produk Favorit</h2>
                <p class="text-sm text-slate-500 mt-2 mb-6 leading-relaxed">
                    Klik ikon hati pada kartu produk atau halaman detail produk untuk menyimpannya di sini.
                </p>
                <a href="{{ route('products.index') }}" class="inline-block px-7 py-3.5 rounded-xl bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold uppercase tracking-widest transition shadow-md">
                    Mulai Jelajahi Produk
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
