@extends('layout.app')

@section('title', 'Keranjang Belanja & Combine Fashion — FERVENT APPAREL')

@section('content')
<div
    class="bg-[#F4F6FB] py-8 sm:py-12 min-h-screen"
    x-data="cartCombineStudio()"
    x-init="initStudio()"
>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- ================= 1. TOP BREADCRUMB & STATUS BAR ================= --}}
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-slate-500 font-medium">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-[#1B2A4A] font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali ke Katalog Busana</span>
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-[#1B2A4A] font-bold">Keranjang Belanja ({{ count($cartItems) }})</span>
            </div>

            <div
                class="inline-flex items-center gap-1.5 text-[11px] font-bold tracking-wider uppercase px-3 py-1 rounded-full border transition-all"
                :class="useCombine
                    ? 'text-[#2563EB] bg-blue-50 border-blue-200/80'
                    : 'text-slate-500 bg-white border-slate-200'"
            >
                <span x-text="useCombine ? '✦' : '○'"></span>
                <span x-text="useCombine ? `Fitur Combine Outfit Aktif (${activeSlotCount}/3 Slot)` : 'Mode Keranjang Normal (Tanpa Combine)'"></span>
            </div>
        </div>

        {{-- ================= 2. HEADER KERANJANG & IKLAN PROMO "MAU COBA FITUR COMBINE?" ================= --}}
        <div class="bg-white border border-slate-200/90 rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xs">
            <div class="space-y-1">
                <p class="text-[10px] font-extrabold tracking-[0.2em] uppercase text-slate-400">
                    SHOPPING BAG • FERVENT APPAREL
                </p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#1B2A4A] tracking-tight">
                    Keranjang Belanja (<span x-text="items.length">{{ count($cartItems) }}</span>)
                </h1>
                <p class="text-xs text-slate-500">
                    Periksa kembali pilihan pakaian Anda sebelum melanjutkan ke proses pembayaran.
                </p>
            </div>

            <div class="bg-[#F4F6FB] rounded-2xl px-4 py-3 border border-slate-200/80 flex items-center gap-3.5 shrink-0 self-start sm:self-center">
                <div class="text-right">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">TOTAL ITEM</span>
                    <span class="text-base font-extrabold text-[#1B2A4A]" x-text="totalQuantity + ' Produk'">{{ collect($cartItems)->sum('quantity') }} Produk</span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Banner Iklan Promo: "Mau Coba Fitur Combine?" (Tampil saat Mode Belanja Normal) --}}
        <div
            x-show="!useCombine"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            @click="activateCombineFromAd()"
            class="group relative overflow-hidden bg-gradient-to-r from-[#1B2A4A] via-[#243B66] to-[#1E3A8A] text-white rounded-3xl p-5 sm:p-6 shadow-md hover:shadow-xl transition-all duration-300 cursor-pointer border border-blue-400/30"
        >
            <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-blue-400/15 blur-2xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-xs border border-white/25 flex items-center justify-center text-2xl shrink-0 group-hover:scale-105 transition-transform">
                        🧥
                    </div>
                    <div class="space-y-1">
                        <div class="inline-flex items-center gap-1.5 bg-amber-400 text-[#1B2A4A] text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full">
                            <span>✦ PROMO SPESIAL</span>
                            <span>•</span>
                            <span>EKSTRA DISKON BUNDLE 5%</span>
                        </div>
                        <h2 class="text-base sm:text-lg font-extrabold tracking-tight text-white">
                            Mau Coba Fitur Combine Fashion?
                        </h2>
                        <p class="text-xs text-blue-100/90 leading-relaxed max-w-xl">
                            Klik iklan ini untuk mengaktifkan studio <strong>Mix &amp; Match Outfit</strong>! Padukan atasan, bawahan, dan pelengkap yang tersedia di keranjang Anda secara visual &amp; hemat 5%.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    @click.stop="activateCombineFromAd()"
                    class="px-5 py-3 rounded-2xl bg-white text-[#1B2A4A] group-hover:bg-amber-300 font-extrabold text-xs uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer"
                >
                    <span>✦ Mau Coba Combine</span>
                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Banner Aktif Saat Pengguna Mengklik Iklan Combine --}}
        <div
            x-show="useCombine"
            x-transition
            class="bg-[#E8EEFF]/90 border border-blue-300 rounded-3xl p-4 sm:px-6 sm:py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
        >
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center text-sm font-bold shrink-0">✦</span>
                <div>
                    <span class="text-xs sm:text-sm font-extrabold text-[#1B2A4A] block">
                        Mode Combine Fashion Aktif — Pilih Produk yang Tersedia di Keranjang
                    </span>
                    <span class="text-[11px] text-slate-600">
                        Klik tombol <strong>+ Combine</strong> pada item yang tersedia di bawah ini untuk memasukkannya ke studio Lookbook.
                    </span>
                </div>
            </div>
            <button
                type="button"
                @click="setCombineMode(false)"
                class="px-3.5 py-2 rounded-xl bg-white hover:bg-red-50 text-slate-700 hover:text-red-600 border border-slate-200/90 text-xs font-bold transition cursor-pointer self-start sm:self-auto shrink-0"
            >
                ✕ Kembali ke Belanja Normal
            </button>
        </div>

        {{-- ================= 3. DAFTAR ITEM KERANJANG (DIKELOMPOKKAN PER KATEGORI PAKAIAN) ================= --}}
        @if(empty($cartItems))
            <div class="bg-white rounded-3xl p-10 sm:p-12 text-center shadow-xs border border-slate-200/90">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#1B2A4A] mb-2">Keranjang Anda Kosong</h3>
                <p class="text-sm text-slate-500 mb-6 max-w-md mx-auto">
                    Belum ada produk yang tersedia di keranjang Anda. Silakan tambahkan pakaian yang tersedia dari katalog untuk mulai berbelanja atau menggunakan fitur <strong>Combine Fashion</strong>.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('products.index') }}" class="inline-flex bg-[#1B2A4A] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-xl hover:bg-[#243B66] transition shadow-sm">
                        Jelajahi Koleksi
                    </a>
                </div>
            </div>
        @endif

        {{-- Group 1: Atasan & Luaran (Upper Wear & Outerwear) --}}
        <div x-show="upperItems.length > 0" class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-slate-100 text-[#1B2A4A] flex items-center justify-center text-sm font-bold">👔</span>
                    <h2 class="text-sm sm:text-base font-extrabold text-[#1B2A4A] tracking-tight">
                        Atasan &amp; Luaran <span class="text-slate-400 font-medium text-xs">(Upper Wear &amp; Outerwear)</span>
                    </h2>
                </div>
                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full" x-text="availableUpperItems.length + ' dari ' + upperItems.length + ' Item Tersedia'"></span>
            </div>

            <div class="space-y-3.5">
                <template x-for="item in upperItems" :key="item.cart_key">
                    <div
                        class="rounded-2xl p-4 sm:p-5 border transition-all duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                        :class="!isItemAvailable(item)
                            ? 'bg-slate-100/70 border-slate-200 opacity-75'
                            : (useCombine && isItemInCombine(item)
                                ? 'bg-[#F4F7FF] border-blue-300/90 shadow-xs'
                                : 'bg-[#F9FAFC] border-slate-200/80 hover:border-slate-300')"
                    >
                        <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                            <input
                                type="checkbox"
                                :checked="item.selected !== false && isItemAvailable(item)"
                                :disabled="!isItemAvailable(item)"
                                @change="item.selected = $event.target.checked"
                                class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#1B2A4A] cursor-pointer shrink-0 disabled:opacity-40"
                            >

                            <div class="relative w-18 h-22 sm:w-20 sm:h-24 rounded-xl overflow-hidden bg-slate-200 border border-slate-200 shrink-0">
                                <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                <span
                                    x-show="useCombine && isItemInCombine(item)"
                                    class="absolute top-1.5 left-1.5 bg-[#1B2A4A]/90 backdrop-blur-2xs text-white text-[8px] font-extrabold uppercase tracking-wider px-1.5 py-0.5 rounded"
                                >
                                    IN COMBINE
                                </span>
                                <span
                                    x-show="!isItemAvailable(item)"
                                    class="absolute inset-0 bg-black/60 text-white text-[9px] font-extrabold uppercase flex items-center justify-center text-center p-1"
                                >
                                    Stok Habis
                                </span>
                            </div>

                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2563EB]" x-text="item.brand || 'FERVENT ATELIER'"></span>
                                    <template x-if="isItemAvailable(item)">
                                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.2 rounded-full" x-text="'● Tersedia (Stok: ' + item.stock + ')'"></span>
                                    </template>
                                    <template x-if="!isItemAvailable(item)">
                                        <span class="text-[10px] font-bold text-red-700 bg-red-50 border border-red-200 px-2 py-0.2 rounded-full">✕ Tidak Tersedia (Stok Habis)</span>
                                    </template>
                                </div>
                                <h3 class="text-sm sm:text-base font-extrabold text-[#1B2A4A] truncate" x-text="item.name"></h3>
                                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                    <span class="inline-flex items-center gap-1 bg-white border border-slate-200/90 rounded-lg px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-2xs">
                                        <span>Ukuran:</span>
                                        <strong class="text-[#1B2A4A]" x-text="item.size || 'M'"></strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 bg-white border border-slate-200/90 rounded-lg px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-2xs">
                                        <span class="w-2.5 h-2.5 rounded-full border border-slate-300" :style="`background-color: ${item.color || '#1B2A4A'}`"></span>
                                        <span x-text="item.color_name || 'Navy Blue'"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-200/60 shrink-0">
                            <div class="text-left sm:text-right">
                                <div class="text-base sm:text-lg font-black text-[#1B2A4A]" x-text="formatRupiah(item.price * item.quantity)"></div>
                                <div class="text-[10px] text-slate-400 font-medium" x-text="formatRupiah(item.price) + ' x ' + item.quantity"></div>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="inline-flex items-center bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
                                    <button
                                        type="button"
                                        @click="changeQty(item, 'decrement')"
                                        class="w-7 h-7 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer transition"
                                    >−</button>
                                    <span class="px-2.5 text-xs font-bold text-[#1B2A4A]" x-text="item.quantity"></span>
                                    <button
                                        type="button"
                                        @click="changeQty(item, 'increment')"
                                        class="w-7 h-7 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer transition"
                                    >+</button>
                                </div>

                                <form action="{{ route('cart.remove') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="item_key" :value="item.cart_key">
                                    <button
                                        type="submit"
                                        class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-red-300 hover:bg-red-50 text-slate-400 hover:text-red-600 flex items-center justify-center transition cursor-pointer"
                                        title="Hapus dari Keranjang"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>

                                {{-- Tombol Combine (Hanya muncul saat Fitur Combine digunakan & hanya aktif jika produk tersedia) --}}
                                <button
                                    type="button"
                                    x-show="useCombine"
                                    :disabled="!isItemAvailable(item)"
                                    @click="toggleCombineItem(item, 'upper')"
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold tracking-wide transition-all flex items-center gap-1.5 shadow-2xs"
                                    :class="!isItemAvailable(item)
                                        ? 'bg-slate-200 text-slate-400 cursor-not-allowed'
                                        : (isItemInCombine(item)
                                            ? 'bg-[#1B2A4A] text-white shadow-sm cursor-pointer'
                                            : 'bg-[#E8EEFF] text-[#1B2A4A] hover:bg-[#1B2A4A] hover:text-white border border-blue-200 cursor-pointer')"
                                >
                                    <span x-text="!isItemAvailable(item) ? 'Stok Habis' : (isItemInCombine(item) ? '✓ In Combine' : '+ Combine')"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Group 2: Bawahan & Celana (Lower Wear & Bottoms) --}}
        <div x-show="lowerItems.length > 0" class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-slate-100 text-[#1B2A4A] flex items-center justify-center text-sm font-bold">👖</span>
                    <h2 class="text-sm sm:text-base font-extrabold text-[#1B2A4A] tracking-tight">
                        Bawahan &amp; Celana <span class="text-slate-400 font-medium text-xs">(Lower Wear &amp; Bottoms)</span>
                    </h2>
                </div>
                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full" x-text="availableLowerItems.length + ' dari ' + lowerItems.length + ' Item Tersedia'"></span>
            </div>

            <div class="space-y-3.5">
                <template x-for="item in lowerItems" :key="item.cart_key">
                    <div
                        class="rounded-2xl p-4 sm:p-5 border transition-all duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                        :class="!isItemAvailable(item)
                            ? 'bg-slate-100/70 border-slate-200 opacity-75'
                            : (useCombine && isItemInCombine(item)
                                ? 'bg-[#F4F7FF] border-blue-300/90 shadow-xs'
                                : 'bg-[#F9FAFC] border-slate-200/80 hover:border-slate-300')"
                    >
                        <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                            <input
                                type="checkbox"
                                :checked="item.selected !== false && isItemAvailable(item)"
                                :disabled="!isItemAvailable(item)"
                                @change="item.selected = $event.target.checked"
                                class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#1B2A4A] cursor-pointer shrink-0 disabled:opacity-40"
                            >

                            <div class="relative w-18 h-22 sm:w-20 sm:h-24 rounded-xl overflow-hidden bg-slate-200 border border-slate-200 shrink-0">
                                <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                <span
                                    x-show="useCombine && isItemInCombine(item)"
                                    class="absolute top-1.5 left-1.5 bg-[#1B2A4A]/90 backdrop-blur-2xs text-white text-[8px] font-extrabold uppercase tracking-wider px-1.5 py-0.5 rounded"
                                >
                                    IN COMBINE
                                </span>
                                <span
                                    x-show="!isItemAvailable(item)"
                                    class="absolute inset-0 bg-black/60 text-white text-[9px] font-extrabold uppercase flex items-center justify-center text-center p-1"
                                >
                                    Stok Habis
                                </span>
                            </div>

                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2563EB]" x-text="item.brand || 'FERVENT BASICS'"></span>
                                    <template x-if="isItemAvailable(item)">
                                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.2 rounded-full" x-text="'● Tersedia (Stok: ' + item.stock + ')'"></span>
                                    </template>
                                    <template x-if="!isItemAvailable(item)">
                                        <span class="text-[10px] font-bold text-red-700 bg-red-50 border border-red-200 px-2 py-0.2 rounded-full">✕ Tidak Tersedia (Stok Habis)</span>
                                    </template>
                                </div>
                                <h3 class="text-sm sm:text-base font-extrabold text-[#1B2A4A] truncate" x-text="item.name"></h3>
                                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                    <span class="inline-flex items-center gap-1 bg-white border border-slate-200/90 rounded-lg px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-2xs">
                                        <span>Ukuran:</span>
                                        <strong class="text-[#1B2A4A]" x-text="item.size || 'M'"></strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 bg-white border border-slate-200/90 rounded-lg px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-2xs">
                                        <span class="w-2.5 h-2.5 rounded-full border border-slate-300" :style="`background-color: ${item.color || '#111827'}`"></span>
                                        <span x-text="item.color_name || 'Jet Black'"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-200/60 shrink-0">
                            <div class="text-left sm:text-right">
                                <div class="text-base sm:text-lg font-black text-[#1B2A4A]" x-text="formatRupiah(item.price * item.quantity)"></div>
                                <div class="text-[10px] text-slate-400 font-medium" x-text="formatRupiah(item.price) + ' x ' + item.quantity"></div>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="inline-flex items-center bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
                                    <button
                                        type="button"
                                        @click="changeQty(item, 'decrement')"
                                        class="w-7 h-7 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer transition"
                                    >−</button>
                                    <span class="px-2.5 text-xs font-bold text-[#1B2A4A]" x-text="item.quantity"></span>
                                    <button
                                        type="button"
                                        @click="changeQty(item, 'increment')"
                                        class="w-7 h-7 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer transition"
                                    >+</button>
                                </div>

                                <form action="{{ route('cart.remove') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="item_key" :value="item.cart_key">
                                    <button
                                        type="submit"
                                        class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-red-300 hover:bg-red-50 text-slate-400 hover:text-red-600 flex items-center justify-center transition cursor-pointer"
                                        title="Hapus dari Keranjang"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>

                                <button
                                    type="button"
                                    x-show="useCombine"
                                    :disabled="!isItemAvailable(item)"
                                    @click="toggleCombineItem(item, 'lower')"
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold tracking-wide transition-all flex items-center gap-1.5 shadow-2xs"
                                    :class="!isItemAvailable(item)
                                        ? 'bg-slate-200 text-slate-400 cursor-not-allowed'
                                        : (isItemInCombine(item)
                                            ? 'bg-[#1B2A4A] text-white shadow-sm cursor-pointer'
                                            : 'bg-[#E8EEFF] text-[#1B2A4A] hover:bg-[#1B2A4A] hover:text-white border border-blue-200 cursor-pointer')"
                                >
                                    <span x-text="!isItemAvailable(item) ? 'Stok Habis' : (isItemInCombine(item) ? '✓ In Combine' : '+ Combine')"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Group 3: Alas Kaki & Aksesoris (Jika Ada di Keranjang) --}}
        <div x-show="accessoryItems.length > 0" class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-slate-100 text-[#1B2A4A] flex items-center justify-center text-sm font-bold">👠</span>
                    <h2 class="text-sm sm:text-base font-extrabold text-[#1B2A4A] tracking-tight">
                        Alas Kaki &amp; Aksesoris <span class="text-slate-400 font-medium text-xs">(Footwear &amp; Accessories)</span>
                    </h2>
                </div>
                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full" x-text="availableAccessoryItems.length + ' dari ' + accessoryItems.length + ' Item Tersedia'"></span>
            </div>

            <div class="space-y-3.5">
                <template x-for="item in accessoryItems" :key="item.cart_key">
                    <div
                        class="rounded-2xl p-4 sm:p-5 border transition-all duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                        :class="!isItemAvailable(item)
                            ? 'bg-slate-100/70 border-slate-200 opacity-75'
                            : (useCombine && isItemInCombine(item)
                                ? 'bg-[#F4F7FF] border-blue-300/90 shadow-xs'
                                : 'bg-[#F9FAFC] border-slate-200/80 hover:border-slate-300')"
                    >
                        <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                            <input
                                type="checkbox"
                                :checked="item.selected !== false && isItemAvailable(item)"
                                :disabled="!isItemAvailable(item)"
                                @change="item.selected = $event.target.checked"
                                class="w-4 h-4 rounded border-slate-300 text-[#1B2A4A] focus:ring-[#1B2A4A] cursor-pointer shrink-0 disabled:opacity-40"
                            >

                            <div class="relative w-18 h-22 sm:w-20 sm:h-24 rounded-xl overflow-hidden bg-slate-200 border border-slate-200 shrink-0">
                                <img :src="item.image" :alt="item.name" class="w-full h-full object-cover">
                                <span
                                    x-show="useCombine && isItemInCombine(item)"
                                    class="absolute top-1.5 left-1.5 bg-[#1B2A4A]/90 backdrop-blur-2xs text-white text-[8px] font-extrabold uppercase tracking-wider px-1.5 py-0.5 rounded"
                                >
                                    IN COMBINE
                                </span>
                            </div>

                            <div class="min-w-0 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2563EB]" x-text="item.brand || 'FERVENT LUXE'"></span>
                                    <template x-if="isItemAvailable(item)">
                                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.2 rounded-full" x-text="'● Tersedia (Stok: ' + item.stock + ')'"></span>
                                    </template>
                                    <template x-if="!isItemAvailable(item)">
                                        <span class="text-[10px] font-bold text-red-700 bg-red-50 border border-red-200 px-2 py-0.2 rounded-full">✕ Tidak Tersedia (Stok Habis)</span>
                                    </template>
                                </div>
                                <h3 class="text-sm sm:text-base font-extrabold text-[#1B2A4A] truncate" x-text="item.name"></h3>
                                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                    <span class="inline-flex items-center gap-1 bg-white border border-slate-200/90 rounded-lg px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-2xs">
                                        <span>Ukuran:</span>
                                        <strong class="text-[#1B2A4A]" x-text="item.size || 'All Size'"></strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 bg-white border border-slate-200/90 rounded-lg px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-2xs">
                                        <span class="w-2.5 h-2.5 rounded-full border border-slate-300" :style="`background-color: ${item.color || '#111827'}`"></span>
                                        <span x-text="item.color_name || 'Noir Leather'"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-200/60 shrink-0">
                            <div class="text-left sm:text-right">
                                <div class="text-base sm:text-lg font-black text-[#1B2A4A]" x-text="formatRupiah(item.price * item.quantity)"></div>
                                <div class="text-[10px] text-slate-400 font-medium" x-text="formatRupiah(item.price) + ' x ' + item.quantity"></div>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="inline-flex items-center bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
                                    <button
                                        type="button"
                                        @click="changeQty(item, 'decrement')"
                                        class="w-7 h-7 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer transition"
                                    >−</button>
                                    <span class="px-2.5 text-xs font-bold text-[#1B2A4A]" x-text="item.quantity"></span>
                                    <button
                                        type="button"
                                        @click="changeQty(item, 'increment')"
                                        class="w-7 h-7 flex items-center justify-center text-slate-600 hover:bg-slate-100 text-xs font-bold cursor-pointer transition"
                                    >+</button>
                                </div>

                                <form action="{{ route('cart.remove') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="item_key" :value="item.cart_key">
                                    <button
                                        type="submit"
                                        class="w-8 h-8 rounded-xl bg-white border border-slate-200 hover:border-red-300 hover:bg-red-50 text-slate-400 hover:text-red-600 flex items-center justify-center transition cursor-pointer"
                                        title="Hapus dari Keranjang"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>

                                <button
                                    type="button"
                                    x-show="useCombine"
                                    :disabled="!isItemAvailable(item)"
                                    @click="toggleCombineItem(item, 'accessory')"
                                    class="px-3.5 py-2 rounded-xl text-xs font-bold tracking-wide transition-all flex items-center gap-1.5 shadow-2xs"
                                    :class="!isItemAvailable(item)
                                        ? 'bg-slate-200 text-slate-400 cursor-not-allowed'
                                        : (isItemInCombine(item)
                                            ? 'bg-[#1B2A4A] text-white shadow-sm cursor-pointer'
                                            : 'bg-[#E8EEFF] text-[#1B2A4A] hover:bg-[#1B2A4A] hover:text-white border border-blue-200 cursor-pointer')"
                                >
                                    <span x-text="!isItemAvailable(item) ? 'Stok Habis' : (isItemInCombine(item) ? '✓ In Combine' : '+ Combine')"></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ================= 4. INFO BAR MIX & MATCH LOOKBOOK (HANYA TAMPIL JIKA FITUR COMBINE DIAKTIFKAN) ================= --}}
        <div
            id="combine-fashion-studio"
            x-show="useCombine"
            x-transition
            class="bg-[#E8EEFF]/90 border border-blue-200/80 rounded-2xl px-5 py-3.5 flex flex-wrap items-center justify-between gap-3"
        >
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-white text-[#1B2A4A] border border-blue-100 shadow-2xs flex items-center justify-center font-bold text-base shrink-0">
                    🧥
                </div>
                <div>
                    <h3 class="text-xs sm:text-sm font-extrabold text-[#1B2A4A]">
                        Mix &amp; Match Lookbook Preview (Khusus Produk Tersedia di Keranjang)
                    </h3>
                    <p class="text-[11px] text-slate-600">
                        Hanya produk yang sudah masuk ke keranjang Anda dan memiliki stok tersedia yang ditampilkan pada slot di bawah ini.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="resetCombineDefault()"
                    class="text-[11px] font-bold text-[#2563EB] hover:text-[#1B2A4A] bg-white/80 hover:bg-white px-3 py-1.5 rounded-xl border border-blue-200/70 transition cursor-pointer"
                >
                    ↺ Muat Ulang Slot Tersedia
                </button>
                <button
                    type="button"
                    @click="setCombineMode(false)"
                    class="text-[11px] font-bold text-slate-600 hover:text-red-600 bg-white/80 hover:bg-white px-3 py-1.5 rounded-xl border border-slate-200 transition cursor-pointer"
                >
                    ✕ Matikan Combine
                </button>
            </div>
        </div>

        {{-- ================= 5. FITUR UTAMA: COMBINE FASHION (HANYA TAMPIL JIKA DIAKTIFKAN & HANYA PRODUK TERSEDIA) ================= --}}
        <section
            x-show="useCombine"
            x-transition
            class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-8"
        >
            {{-- Section Header --}}
            <div class="text-center max-w-xl mx-auto mb-7">
                <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-400 mb-2">
                    <span>VIRTUAL STYLING STUDIO</span>
                    <span>•</span>
                    <span class="bg-blue-50 text-[#2563EB] border border-blue-200/80 px-2.5 py-0.5 rounded-md">PRODUK TERSEDIA DI KERANJANG</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#1B2A4A] tracking-tight uppercase">
                    COMBINE FASHION
                </h2>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Padukan atasan, bawahan, dan pelengkap dari produk yang <strong>tersedia di keranjang Anda</strong> dalam satu tampilan vertikal sebelum melakukan pembayaran.
                </p>
            </div>

            {{-- Inner Soft Blue-Gray Studio Stage --}}
            <div class="bg-[#F2F5FC] rounded-3xl p-4 sm:p-8 border border-slate-200/70">
                <div class="max-w-md mx-auto flex flex-col items-center">

                    {{-- ===== SLOT 1: ATASAN (UPPER WEAR) ===== --}}
                    <div class="w-full bg-white rounded-2xl p-3.5 sm:p-4 shadow-sm border border-slate-200/90 transition-all duration-300">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2563EB] flex items-center gap-1.5">
                                <span>👔</span>
                                <span>SLOT 1 • ATASAN (UPPER WEAR)</span>
                            </span>
                            <template x-if="combineSlots.upper">
                                <span class="text-[11px] font-extrabold text-[#1B2A4A] bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-md" x-text="formatRupiah(combineSlots.upper.price)"></span>
                            </template>
                            <template x-if="!combineSlots.upper">
                                <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2.5 py-0.5 rounded-md">Kosong</span>
                            </template>
                        </div>

                        <template x-if="combineSlots.upper">
                            <div>
                                <div class="relative w-full h-64 sm:h-72 rounded-xl overflow-hidden bg-slate-100 border border-slate-100">
                                    <img
                                        :src="combineSlots.upper.image"
                                        :alt="combineSlots.upper.name"
                                        class="w-full h-full object-cover object-top transition-all duration-500"
                                    >
                                    <span class="absolute top-2.5 left-2.5 bg-emerald-600/95 text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-md shadow-xs" x-text="'✓ Tersedia • Stok ' + combineSlots.upper.stock"></span>
                                    <div class="absolute bottom-2.5 left-2.5 right-2.5 bg-black/65 backdrop-blur-xs text-white px-3 py-1.5 rounded-xl flex items-center justify-between text-xs">
                                        <span class="font-bold truncate" x-text="combineSlots.upper.name"></span>
                                        <span class="text-[10px] text-amber-300 font-semibold shrink-0 ml-2" x-text="'Size ' + (combineSlots.upper.size || 'M')"></span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-3 pt-2 border-t border-slate-100 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] text-slate-400 font-medium">Warna:</span>
                                        <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-2.5 py-0.5 rounded-full text-[11px] font-bold text-[#1B2A4A]">
                                            <span class="w-2.5 h-2.5 rounded-full" :style="`background-color: ${combineSlots.upper.color || '#1B2A4A'}`"></span>
                                            <span x-text="combineSlots.upper.color_name || 'Navy Blue'"></span>
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            x-show="availableUpperItems.length > 1"
                                            @click="cycleSlot('upper')"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-[#1B2A4A] hover:text-[#2563EB] bg-slate-100 hover:bg-blue-50 px-2.5 py-1 rounded-lg transition cursor-pointer"
                                        >
                                            <span>⇄</span>
                                            <span>Ganti (<span x-text="availableUpperItems.length"></span>)</span>
                                        </button>
                                        <button
                                            type="button"
                                            @click="clearSlot('upper')"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-red-600 bg-slate-100 hover:bg-red-50 px-2 py-1 rounded-lg transition cursor-pointer"
                                            title="Lepas dari Slot Atasan"
                                        >
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="!combineSlots.upper">
                            <div class="w-full py-10 px-4 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/70 text-center space-y-2.5">
                                <div class="w-10 h-10 rounded-full bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto text-base">👔</div>
                                <p class="text-xs font-bold text-[#1B2A4A]">Slot Atasan Belum Dipilih</p>
                                <template x-if="availableUpperItems.length > 0">
                                    <div class="space-y-2">
                                        <p class="text-[11px] text-slate-500">Pilih dari atasan yang tersedia di keranjang Anda:</p>
                                        <div class="flex flex-wrap justify-center gap-1.5">
                                            <template x-for="u in availableUpperItems" :key="u.cart_key">
                                                <button
                                                    type="button"
                                                    @click="assignToCombine(u, 'upper')"
                                                    class="px-3 py-1.5 rounded-lg bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-[11px] font-bold transition cursor-pointer"
                                                    x-text="'+ ' + u.name"
                                                ></button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="availableUpperItems.length === 0">
                                    <div class="space-y-2">
                                        <p class="text-[11px] text-slate-500">Belum ada produk kategori Atasan/Luaran yang tersedia di keranjang Anda.</p>
                                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#2563EB] hover:underline">
                                            + Cari Atasan Tersedia di Katalog &rarr;
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    {{-- Connector (+) --}}
                    <div class="my-2.5 flex flex-col items-center">
                        <div class="w-7 h-7 rounded-full bg-white border border-slate-200 shadow-xs flex items-center justify-center text-[#2563EB] font-black text-sm">
                            +
                        </div>
                    </div>

                    {{-- ===== SLOT 2: BAWAHAN (LOWER WEAR) ===== --}}
                    <div class="w-full bg-white rounded-2xl p-3.5 sm:p-4 shadow-sm border border-slate-200/90 transition-all duration-300">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2563EB] flex items-center gap-1.5">
                                <span>👖</span>
                                <span>SLOT 2 • BAWAHAN (LOWER WEAR)</span>
                            </span>
                            <template x-if="combineSlots.lower">
                                <span class="text-[11px] font-extrabold text-[#1B2A4A] bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-md" x-text="formatRupiah(combineSlots.lower.price)"></span>
                            </template>
                            <template x-if="!combineSlots.lower">
                                <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2.5 py-0.5 rounded-md">Kosong</span>
                            </template>
                        </div>

                        <template x-if="combineSlots.lower">
                            <div>
                                <div class="relative w-full h-64 sm:h-72 rounded-xl overflow-hidden bg-slate-100 border border-slate-100">
                                    <img
                                        :src="combineSlots.lower.image"
                                        :alt="combineSlots.lower.name"
                                        class="w-full h-full object-cover object-center transition-all duration-500"
                                    >
                                    <span class="absolute top-2.5 left-2.5 bg-emerald-600/95 text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-md shadow-xs" x-text="'✓ Tersedia • Stok ' + combineSlots.lower.stock"></span>
                                    <div class="absolute bottom-2.5 left-2.5 right-2.5 bg-black/65 backdrop-blur-xs text-white px-3 py-1.5 rounded-xl flex items-center justify-between text-xs">
                                        <span class="font-bold truncate" x-text="combineSlots.lower.name"></span>
                                        <span class="text-[10px] text-amber-300 font-semibold shrink-0 ml-2" x-text="'Size ' + (combineSlots.lower.size || 'M')"></span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-3 pt-2 border-t border-slate-100 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] text-slate-400 font-medium">Warna:</span>
                                        <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-2.5 py-0.5 rounded-full text-[11px] font-bold text-[#1B2A4A]">
                                            <span class="w-2.5 h-2.5 rounded-full" :style="`background-color: ${combineSlots.lower.color || '#111827'}`"></span>
                                            <span x-text="combineSlots.lower.color_name || 'Jet Black'"></span>
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            x-show="availableLowerItems.length > 1"
                                            @click="cycleSlot('lower')"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-[#1B2A4A] hover:text-[#2563EB] bg-slate-100 hover:bg-blue-50 px-2.5 py-1 rounded-lg transition cursor-pointer"
                                        >
                                            <span>⇄</span>
                                            <span>Ganti (<span x-text="availableLowerItems.length"></span>)</span>
                                        </button>
                                        <button
                                            type="button"
                                            @click="clearSlot('lower')"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-red-600 bg-slate-100 hover:bg-red-50 px-2 py-1 rounded-lg transition cursor-pointer"
                                            title="Lepas dari Slot Bawahan"
                                        >
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="!combineSlots.lower">
                            <div class="w-full py-10 px-4 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/70 text-center space-y-2.5">
                                <div class="w-10 h-10 rounded-full bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto text-base">👖</div>
                                <p class="text-xs font-bold text-[#1B2A4A]">Slot Bawahan Belum Dipilih</p>
                                <template x-if="availableLowerItems.length > 0">
                                    <div class="space-y-2">
                                        <p class="text-[11px] text-slate-500">Pilih dari bawahan yang tersedia di keranjang Anda:</p>
                                        <div class="flex flex-wrap justify-center gap-1.5">
                                            <template x-for="l in availableLowerItems" :key="l.cart_key">
                                                <button
                                                    type="button"
                                                    @click="assignToCombine(l, 'lower')"
                                                    class="px-3 py-1.5 rounded-lg bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-[11px] font-bold transition cursor-pointer"
                                                    x-text="'+ ' + l.name"
                                                ></button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="availableLowerItems.length === 0">
                                    <div class="space-y-2">
                                        <p class="text-[11px] text-slate-500">Belum ada produk kategori Bawahan/Celana yang tersedia di keranjang Anda.</p>
                                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#2563EB] hover:underline">
                                            + Cari Bawahan Tersedia di Katalog &rarr;
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    {{-- Connector (+) --}}
                    <div class="my-2.5 flex flex-col items-center">
                        <div class="w-7 h-7 rounded-full bg-white border border-slate-200 shadow-xs flex items-center justify-center text-[#2563EB] font-black text-sm">
                            +
                        </div>
                    </div>

                    {{-- ===== SLOT 3: ALAS KAKI & AKSESORIS (FOOTWEAR & ACCESSORIES) ===== --}}
                    <div class="w-full bg-white rounded-2xl p-3.5 sm:p-4 shadow-sm border border-slate-200/90 transition-all duration-300">
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#2563EB] flex items-center gap-1.5">
                                <span>👠</span>
                                <span>SLOT 3 • ALAS KAKI &amp; AKSESORIS</span>
                            </span>
                            <template x-if="combineSlots.accessory">
                                <span class="text-[11px] font-extrabold text-[#1B2A4A] bg-blue-50 border border-blue-100 px-2.5 py-0.5 rounded-md" x-text="formatRupiah(combineSlots.accessory.price)"></span>
                            </template>
                            <template x-if="!combineSlots.accessory">
                                <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2.5 py-0.5 rounded-md">Kosong</span>
                            </template>
                        </div>

                        <template x-if="combineSlots.accessory">
                            <div>
                                <div class="relative w-full h-56 sm:h-64 rounded-xl overflow-hidden bg-slate-100 border border-slate-100">
                                    <img
                                        :src="combineSlots.accessory.image"
                                        :alt="combineSlots.accessory.name"
                                        class="w-full h-full object-cover object-center transition-all duration-500"
                                    >
                                    <span class="absolute top-2.5 left-2.5 bg-emerald-600/95 text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-md shadow-xs" x-text="'✓ Tersedia • Stok ' + combineSlots.accessory.stock"></span>
                                    <div class="absolute bottom-2.5 left-2.5 right-2.5 bg-black/65 backdrop-blur-xs text-white px-3 py-1.5 rounded-xl flex items-center justify-between text-xs">
                                        <span class="font-bold truncate" x-text="combineSlots.accessory.name"></span>
                                        <span class="text-[10px] text-amber-300 font-semibold shrink-0 ml-2" x-text="'Size ' + (combineSlots.accessory.size || 'All Size')"></span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between mt-3 pt-2 border-t border-slate-100 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] text-slate-400 font-medium">Warna:</span>
                                        <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-2.5 py-0.5 rounded-full text-[11px] font-bold text-[#1B2A4A]">
                                            <span class="w-2.5 h-2.5 rounded-full" :style="`background-color: ${combineSlots.accessory.color || '#111827'}`"></span>
                                            <span x-text="combineSlots.accessory.color_name || 'Noir Leather'"></span>
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            x-show="availableAccessoryItems.length > 1"
                                            @click="cycleSlot('accessory')"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-[#1B2A4A] hover:text-[#2563EB] bg-slate-100 hover:bg-blue-50 px-2.5 py-1 rounded-lg transition cursor-pointer"
                                        >
                                            <span>⇄</span>
                                            <span>Ganti (<span x-text="availableAccessoryItems.length"></span>)</span>
                                        </button>
                                        <button
                                            type="button"
                                            @click="clearSlot('accessory')"
                                            class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-red-600 bg-slate-100 hover:bg-red-50 px-2 py-1 rounded-lg transition cursor-pointer"
                                            title="Lepas dari Slot Pelengkap"
                                        >
                                            ✕
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="!combineSlots.accessory">
                            <div class="w-full py-10 px-4 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/70 text-center space-y-2.5">
                                <div class="w-10 h-10 rounded-full bg-white border border-slate-200 text-slate-400 flex items-center justify-center mx-auto text-base">👠</div>
                                <p class="text-xs font-bold text-[#1B2A4A]">Slot Alas Kaki &amp; Aksesoris Belum Dipilih</p>
                                <template x-if="availableAccessoryItems.length > 0">
                                    <div class="space-y-2">
                                        <p class="text-[11px] text-slate-500">Pilih dari pelengkap yang tersedia di keranjang Anda:</p>
                                        <div class="flex flex-wrap justify-center gap-1.5">
                                            <template x-for="a in availableAccessoryItems" :key="a.cart_key">
                                                <button
                                                    type="button"
                                                    @click="assignToCombine(a, 'accessory')"
                                                    class="px-3 py-1.5 rounded-lg bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-[11px] font-bold transition cursor-pointer"
                                                    x-text="'+ ' + a.name"
                                                ></button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="availableAccessoryItems.length === 0">
                                    <div class="space-y-2">
                                        <p class="text-[11px] text-slate-500">Belum ada produk kategori Aksesoris/Alas Kaki yang tersedia di keranjang Anda.</p>
                                        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#2563EB] hover:underline">
                                            + Cari Pelengkap Tersedia di Katalog &rarr;
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                </div>

                {{-- Color Harmony Analysis Footer Inside Studio --}}
                <div class="mt-6 bg-[#E0E8FF] border border-blue-200/90 rounded-2xl px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs text-[#1B2A4A]">
                    <div class="flex items-center gap-2">
                        <span class="text-base">✨</span>
                        <template x-if="activeSlotCount >= 2">
                            <span>
                                <strong>Kombinasi Produk Tersedia (<span x-text="activeSlotCount"></span>/3 Slot):</strong>
                                Perpaduan busana dari keranjang Anda sudah siap dan mendapatkan <strong>Diskon Bundle Combine 5%</strong>!
                            </span>
                        </template>
                        <template x-if="activeSlotCount < 2">
                            <span>
                                <strong>Tips Combine Outfit:</strong>
                                Masukkan minimal <strong>2 produk tersedia</strong> dari kategori berbeda ke slot Combine untuk mengaktifkan <strong>Diskon Bundle 5%</strong>.
                            </span>
                        </template>
                    </div>
                    <span
                        class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full"
                        :class="activeSlotCount >= 2 ? 'text-emerald-700 bg-emerald-100' : 'text-amber-800 bg-amber-100'"
                        x-text="activeSlotCount >= 2 ? 'Diskon Combine 5% Aktif' : (activeSlotCount + '/2 Slot Minimal')"
                    ></span>
                </div>
            </div>
        </section>

        {{-- ================= 6. RINGKASAN PESANAN & VOUCHER BUNDLE ================= --}}
        <section class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-7 space-y-6">
            {{-- Top Header & Voucher Input --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-[#2563EB] flex items-center justify-center font-bold shrink-0 mt-0.5">
                        🧾
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-[#1B2A4A]">Ringkasan Pesanan</h3>
                        <p class="text-xs text-slate-500">
                            Nikmati potongan harga khusus kombinasi <em>Combine Outfit</em> serta kode promo eksklusif (<span class="font-bold text-[#1B2A4A]">FERVENTVIP</span> / <span class="font-bold text-emerald-700">GRATISONGKIR</span>).
                        </p>
                    </div>
                </div>

                {{-- Voucher Input Form --}}
                <div class="flex items-center gap-2 self-stretch md:self-auto">
                    <div class="relative flex-1 md:w-56">
                        <input
                            type="text"
                            x-model="voucherInput"
                            placeholder="Kode voucher (FERVENTVIP)"
                            class="w-full bg-[#F4F6FB] border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider text-[#1B2A4A] focus:outline-none focus:border-[#2563EB]"
                        >
                        <button
                            type="button"
                            x-show="voucherInput"
                            @click="clearVoucher()"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 text-xs cursor-pointer"
                            title="Hapus Voucher"
                        >&times;</button>
                    </div>
                    <button
                        type="button"
                        @click="applyVoucher()"
                        class="px-4 py-2.5 rounded-xl bg-[#E8EEFF] hover:bg-[#1B2A4A] text-[#1B2A4A] hover:text-white text-xs font-extrabold uppercase tracking-wider transition cursor-pointer shrink-0"
                    >
                        Pakai
                    </button>
                </div>
            </div>

            {{-- Middle 2-Column Breakdown & Final Total Box --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                {{-- Left Column: Price Breakdown --}}
                <div class="lg:col-span-7 space-y-3 text-xs sm:text-sm">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Subtotal Produk Tersedia (<span x-text="totalQuantity"></span> item)</span>
                        <span class="font-bold text-slate-800" x-text="formatRupiah(activeSubtotal)"></span>
                    </div>

                    <div
                        x-show="useCombine"
                        class="flex items-center justify-between font-semibold"
                        :class="combineDiscount > 0 ? 'text-[#2563EB]' : 'text-slate-400'"
                    >
                        <span class="flex items-center gap-1.5">
                            <span>🏷️</span>
                            <span x-text="combineDiscount > 0 ? 'Diskon Bundle Combine Outfit (5%)' : 'Diskon Bundle Combine (Minimal 2 Slot Tersedia)'"></span>
                        </span>
                        <span x-text="'-' + formatRupiah(combineDiscount)"></span>
                    </div>

                    <div class="flex items-center justify-between text-emerald-700 font-semibold">
                        <span class="flex items-center gap-1.5">
                            <span>🎫</span>
                            <span>Potongan Voucher (<span x-text="appliedVoucher || 'FERVENTVIP'"></span>)</span>
                        </span>
                        <span x-text="'-' + formatRupiah(voucherDiscount)"></span>
                    </div>

                    <div class="flex items-center justify-between text-slate-600 pt-1">
                        <span>Estimasi Pengiriman (Reguler • Semarang)</span>
                        <span class="font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md text-xs">Gratis Ongkir (GRATISONGKIR)</span>
                    </div>
                </div>

                {{-- Right Column: Total Box & Checkout CTA --}}
                <div class="lg:col-span-5 bg-[#F4F6FB] border border-slate-200/90 rounded-2xl p-5 space-y-4">
                    <div class="flex items-baseline justify-between gap-2">
                        <div>
                            <span class="block text-xs font-extrabold uppercase tracking-wider text-[#1B2A4A]">TOTAL AKHIR</span>
                            <span class="text-[10px] text-slate-400">Termasuk PPN 11%</span>
                        </div>
                        <div class="text-right">
                            <span class="block text-xl sm:text-2xl font-black text-[#1B2A4A]" x-text="formatRupiah(grandTotal)"></span>
                            <span class="text-[11px] font-bold text-[#2563EB]" x-text="'Hemat ' + formatRupiah(combineDiscount + voucherDiscount)"></span>
                        </div>
                    </div>

                    <a
                        href="{{ route('checkout') }}"
                        class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-bold py-3.5 px-5 rounded-xl text-xs uppercase tracking-widest text-center flex items-center justify-center gap-2 transition duration-200 shadow-md shadow-[#1B2A4A]/20"
                    >
                        <span>Lanjut ke Pembayaran</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Bottom 3 Trust Badges --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                <div class="bg-[#F8FAFC] border border-slate-200/70 rounded-xl px-4 py-2.5 flex items-center justify-center gap-2 text-xs font-semibold text-slate-600">
                    <span class="text-blue-600">🛡️</span>
                    <span>Jaminan 100% Produk Original</span>
                </div>
                <div class="bg-[#F8FAFC] border border-slate-200/70 rounded-xl px-4 py-2.5 flex items-center justify-center gap-2 text-xs font-semibold text-slate-600">
                    <span class="text-blue-600">🔄</span>
                    <span>Gratis Tukar Ukuran 14 Hari</span>
                </div>
                <div class="bg-[#F8FAFC] border border-slate-200/70 rounded-xl px-4 py-2.5 flex items-center justify-center gap-2 text-xs font-semibold text-slate-600">
                    <span class="text-blue-600">💳</span>
                    <span>Pembayaran Aman &amp; Terenkripsi</span>
                </div>
            </div>
        </section>

        {{-- ================= 7. REKOMENDASI PRODUK TERSEDIA UNTUK DITAMBAHKAN KE KERANJANG & COMBINE ================= --}}
        <section x-show="useCombine && recommendations.length > 0" x-transition class="bg-white rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-7 space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#2563EB] mb-1">
                        PRODUK TERSEDIA DI TOKO • SIAP DI-COMBINE
                    </p>
                    <h3 class="text-lg sm:text-xl font-black text-[#1B2A4A] tracking-tight">
                        Pelengkap Combine yang Tersedia untuk Anda
                    </h3>
                </div>
                <a href="{{ route('products.index') }}" class="text-xs font-bold text-slate-500 hover:text-[#1B2A4A] transition">
                    Lihat Semua Koleksi &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <template x-for="rec in recommendations" :key="rec.id">
                    <div class="group bg-[#F9FAFC] rounded-2xl border border-slate-200/80 hover:border-blue-300 overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                        <div>
                            <div class="relative aspect-[4/4] bg-slate-100 overflow-hidden">
                                <img
                                    :src="rec.image"
                                    :alt="rec.name"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                                <span
                                    class="absolute top-2.5 left-2.5 text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md shadow-2xs bg-emerald-600 text-white"
                                    x-text="rec.badge || ('STOK: ' + rec.stock)"
                                ></span>
                            </div>

                            <div class="p-3.5 space-y-1">
                                <h4 class="text-xs sm:text-sm font-extrabold text-[#1B2A4A] line-clamp-1" x-text="rec.name"></h4>
                                <p class="text-[11px] text-slate-500" x-text="rec.category"></p>
                            </div>
                        </div>

                        <div class="px-3.5 pb-3.5 pt-1 flex items-center justify-between gap-2">
                            <span class="text-xs sm:text-sm font-black text-[#1B2A4A]" x-text="formatRupiah(rec.price)"></span>
                            <button
                                type="button"
                                @click="addAvailableProductToCart(rec)"
                                class="px-2.5 py-1.5 rounded-xl border bg-white text-[#1B2A4A] border-slate-200 hover:bg-[#1B2A4A] hover:text-white flex items-center justify-center font-bold text-[11px] transition cursor-pointer"
                                title="Tambahkan Produk Tersedia Ini ke Keranjang"
                            >
                                + Keranjang
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </section>

    </div>

    {{-- Floating Toast Feedback --}}
    <div
        x-show="toastMessage"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-3"
        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 bg-[#1B2A4A] text-white text-xs font-bold px-5 py-3 rounded-2xl shadow-2xl border border-white/15 flex items-center gap-2.5"
        x-cloak
    >
        <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-xs">✓</span>
        <span x-text="toastMessage"></span>
    </div>
</div>

@push('scripts')
<script>
function cartCombineStudio() {
    const serverItems = @js($cartItems);
    const serverRecommendations = @js($recommendedProducts ?? []);

    return {
        // Default awal: Belanja Normal (Combine tidak aktif sampai pengguna mengklik iklan "Mau Coba Fitur Combine?")
        useCombine: false,
        items: (Array.isArray(serverItems) ? serverItems : []).map(i => ({
            ...i,
            selected: (i.is_available !== false && Number(i.stock ?? 1) > 0)
        })),
        recommendations: Array.isArray(serverRecommendations) ? serverRecommendations : [],
        voucherInput: 'FERVENTVIP',
        appliedVoucher: 'FERVENTVIP',
        toastMessage: '',
        toastTimer: null,

        // Slot Combine HANYA diisi dari produk yang tersedia di keranjang pengguna (bukan produk dummy)
        combineSlots: {
            upper: null,
            lower: null,
            accessory: null
        },

        initStudio() {
            // Untuk pertama kali dibuka, selalu mulai dengan mode Belanja Normal (useCombine = false)
            this.useCombine = false;
            this.syncAvailableSlots();
        },

        activateCombineFromAd() {
            this.setCombineMode(true);
            setTimeout(() => this.scrollToCombine(), 120);
        },

        setCombineMode(enabled) {
            this.useCombine = !!enabled;
            if (this.useCombine) {
                this.syncAvailableSlots();
                this.showToast('✦ Fitur Combine Fashion aktif! Silakan padukan produk yang tersedia di keranjang Anda.');
            } else {
                this.showToast('Kembali ke Mode Belanja Normal.');
            }
        },

        isItemAvailable(item) {
            if (!item) return false;
            return item.is_available !== false && Number(item.stock ?? 0) > 0;
        },

        syncAvailableSlots() {
            // Pastikan slot yang terisi masih valid dan tersedia di keranjang
            if (this.combineSlots.upper && !this.availableUpperItems.some(i => i.cart_key === this.combineSlots.upper.cart_key)) {
                this.combineSlots.upper = null;
            }
            if (this.combineSlots.lower && !this.availableLowerItems.some(i => i.cart_key === this.combineSlots.lower.cart_key)) {
                this.combineSlots.lower = null;
            }
            if (this.combineSlots.accessory && !this.availableAccessoryItems.some(i => i.cart_key === this.combineSlots.accessory.cart_key)) {
                this.combineSlots.accessory = null;
            }

            // Isi otomatis dari item keranjang yang tersedia jika slot masih kosong
            if (!this.combineSlots.upper && this.availableUpperItems.length > 0) {
                this.combineSlots.upper = { ...this.availableUpperItems[0] };
            }
            if (!this.combineSlots.lower && this.availableLowerItems.length > 0) {
                this.combineSlots.lower = { ...this.availableLowerItems[0] };
            }
            if (!this.combineSlots.accessory && this.availableAccessoryItems.length > 0) {
                this.combineSlots.accessory = { ...this.availableAccessoryItems[0] };
            }
        },

        get upperItems() {
            return this.items.filter(i => (i.slot || 'upper') === 'upper');
        },

        get lowerItems() {
            return this.items.filter(i => i.slot === 'lower');
        },

        get accessoryItems() {
            return this.items.filter(i => i.slot === 'accessory');
        },

        // Hanya item di keranjang yang stoknya tersedia (stock > 0 & status active)
        get availableUpperItems() {
            return this.upperItems.filter(i => this.isItemAvailable(i));
        },

        get availableLowerItems() {
            return this.lowerItems.filter(i => this.isItemAvailable(i));
        },

        get availableAccessoryItems() {
            return this.accessoryItems.filter(i => this.isItemAvailable(i));
        },

        get totalQuantity() {
            if (this.items.length === 0) return 0;
            return this.items
                .filter(i => i.selected !== false && this.isItemAvailable(i))
                .reduce((sum, i) => sum + (parseInt(i.quantity) || 1), 0);
        },

        get activeSlotCount() {
            if (!this.useCombine) return 0;
            let count = 0;
            if (this.combineSlots.upper && this.isItemAvailable(this.combineSlots.upper)) count++;
            if (this.combineSlots.lower && this.isItemAvailable(this.combineSlots.lower)) count++;
            if (this.combineSlots.accessory && this.isItemAvailable(this.combineSlots.accessory)) count++;
            return count;
        },

        get activeSubtotal() {
            return this.items
                .filter(i => i.selected !== false && this.isItemAvailable(i))
                .reduce((sum, i) => sum + (Number(i.price) * (parseInt(i.quantity) || 1)), 0);
        },

        get combineDiscount() {
            // Diskon Combine 5% hanya berlaku jika pengguna mengaktifkan fitur Combine & minimal 2 slot terisi produk tersedia
            if (!this.useCombine || this.activeSlotCount < 2 || this.activeSubtotal <= 0) {
                return 0;
            }
            return Math.round(this.activeSubtotal * 0.05);
        },

        get voucherDiscount() {
            const code = (this.appliedVoucher || '').toUpperCase().trim();
            if (!code || this.activeSubtotal <= 0) return 0;
            if (code === 'FERVENTVIP') return Math.min(100000, Math.round(this.activeSubtotal * 0.15));
            if (code === 'ATELIER60') return Math.min(150000, Math.round(this.activeSubtotal * 0.60));
            if (code === 'STUDIO50') return Math.min(200000, Math.round(this.activeSubtotal * 0.50));
            if (code === 'BASICS40') return Math.min(100000, Math.round(this.activeSubtotal * 0.40));
            if (code === 'GRATISONGKIR') return 25000;
            return 50000;
        },

        get grandTotal() {
            return Math.max(0, this.activeSubtotal - this.combineDiscount - this.voucherDiscount);
        },

        isItemInCombine(item) {
            if (!this.useCombine || !item) return false;
            return this.combineSlots.upper?.cart_key === item.cart_key
                || this.combineSlots.lower?.cart_key === item.cart_key
                || this.combineSlots.accessory?.cart_key === item.cart_key;
        },

        toggleCombineItem(item, slotType) {
            if (!this.isItemAvailable(item)) {
                this.showToast(`Maaf, '${item.name}' sedang tidak tersedia (stok habis) dan tidak dapat di-combine.`);
                return;
            }
            const targetSlot = slotType || item.slot || 'upper';
            if (this.combineSlots[targetSlot]?.cart_key === item.cart_key) {
                this.combineSlots[targetSlot] = null;
                this.showToast(`'${item.name}' dilepas dari Slot Combine.`);
            } else {
                this.useCombine = true;
                this.combineSlots[targetSlot] = { ...item };
                this.showToast(`'${item.name}' dipasang ke Slot Combine Fashion!`);
                this.scrollToCombine();
            }
        },

        assignToCombine(item, slotType) {
            if (!this.isItemAvailable(item)) {
                this.showToast(`Maaf, '${item.name}' sedang tidak tersedia (stok habis).`);
                return;
            }
            const targetSlot = slotType || item.slot || 'upper';
            this.useCombine = true;
            this.combineSlots[targetSlot] = { ...item };
            this.showToast(`'${item.name}' dipasang ke Slot Combine Fashion!`);
        },

        clearSlot(slotType) {
            this.combineSlots[slotType] = null;
            this.showToast('Produk dilepas dari slot Combine.');
        },

        cycleSlot(slotType) {
            let pool = [];
            if (slotType === 'upper') {
                pool = this.availableUpperItems;
            } else if (slotType === 'lower') {
                pool = this.availableLowerItems;
            } else {
                pool = this.availableAccessoryItems;
            }

            if (pool.length <= 1) {
                this.showToast('Hanya ada 1 produk tersedia untuk kategori ini di keranjang Anda.');
                return;
            }
            const currentKey = this.combineSlots[slotType]?.cart_key;
            const idx = pool.findIndex(p => p.cart_key === currentKey);
            const nextItem = pool[(idx + 1) % pool.length];
            this.combineSlots[slotType] = { ...nextItem };
            this.showToast(`Slot diubah ke produk tersedia: ${nextItem.name}`);
        },

        async addAvailableProductToCart(rec) {
            try {
                const res = await fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        produk_id: rec.id,
                        quantity: 1
                    })
                });
                if (res.status === 401) {
                    window.location.href = '{{ route("login") }}';
                    return;
                }
                const json = await res.json();
                if (res.ok && json.status === 'success') {
                    this.showToast(`'${rec.name}' ditambahkan ke keranjang! Memuat ulang...`);
                    setTimeout(() => window.location.reload(), 600);
                } else {
                    this.showToast(json.message || 'Gagal menambahkan produk.');
                }
            } catch (e) {
                this.showToast('Terjadi kendala jaringan.');
            }
        },

        resetCombineDefault() {
            this.combineSlots.upper = this.availableUpperItems[0] ? { ...this.availableUpperItems[0] } : null;
            this.combineSlots.lower = this.availableLowerItems[0] ? { ...this.availableLowerItems[0] } : null;
            this.combineSlots.accessory = this.availableAccessoryItems[0] ? { ...this.availableAccessoryItems[0] } : null;
            this.showToast('Slot Combine dimuat ulang dari produk yang tersedia di keranjang Anda.');
        },

        scrollToCombine() {
            const el = document.getElementById('combine-fashion-studio');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        },

        applyVoucher() {
            const code = (this.voucherInput || '').toUpperCase().trim();
            if (!code) {
                this.showToast('Masukkan kode voucher terlebih dahulu.');
                return;
            }
            this.appliedVoucher = code;
            this.voucherInput = code;
            this.showToast(`Kode voucher ${code} berhasil diterapkan!`);
        },

        clearVoucher() {
            this.voucherInput = '';
            this.appliedVoucher = '';
            this.showToast('Kode voucher dilepas.');
        },

        async changeQty(item, action) {
            if (action === 'decrement' && item.quantity <= 1) {
                this.showToast('Jumlah minimal adalah 1 produk.');
                return;
            }
            try {
                const res = await fetch('{{ route("cart.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        item_key: item.cart_key,
                        action: action
                    })
                });
                const json = await res.json();
                if (res.ok && json.status === 'success' && json.item) {
                    item.quantity = json.item.quantity;
                    window.dispatchEvent(new CustomEvent('cart-updated', {
                        detail: { count: this.totalQuantity }
                    }));
                } else if (json.message) {
                    this.showToast(json.message);
                }
            } catch (e) {
                if (action === 'increment') item.quantity++;
                else if (action === 'decrement' && item.quantity > 1) item.quantity--;
            }
        },

        formatRupiah(num) {
            return 'Rp' + Number(num || 0).toLocaleString('id-ID');
        },

        showToast(msg) {
            this.toastMessage = msg;
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => {
                this.toastMessage = '';
            }, 3200);
        }
    };
}
</script>
@endpush
@endsection
