@extends('layout.app')

@section('title', 'Flash Sale Eksklusif Diskon 20%, 40%, 50%, 60% — FERVENT APPAREL')

@section('content')
<div
    class="bg-[#F8F9FA] text-slate-800 min-h-screen py-6 md:py-10"
    x-data="salePage()"
    x-init="initPage()"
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
        class="fixed bottom-20 md:bottom-8 right-4 md:right-8 z-50 bg-[#1B2A4A] text-white px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3 border border-slate-700 max-w-md"
    >
        <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-xs shrink-0">✓</span>
        <span class="text-xs md:text-sm font-semibold tracking-wide flex-1" x-text="toastMessage"></span>
        <button type="button" @click="showToast = false" class="text-slate-400 hover:text-white ml-2 text-xs">&times;</button>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        {{-- ================= HERO & REAL-TIME FLASH SALE BANNER ================= --}}
        <div
            class="relative overflow-hidden rounded-3xl text-white p-6 sm:p-10 shadow-2xl border border-slate-700/60"
            style="background: linear-gradient(135deg, #070D18 0%, #0F1D36 45%, #1B2A4A 80%, #1A365D 100%) !important; color: #FFFFFF !important;"
        >
            {{-- Background decorative elements --}}
            <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-blue-500/15 blur-3xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-red-500/15 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                {{-- Left Content --}}
                <div class="text-center lg:text-left space-y-3 max-w-2xl">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-white text-xs font-black tracking-widest uppercase shadow-md"
                        :class="{
                            'bg-red-600 animate-pulse': saleStatus === 'active',
                            'bg-amber-600': saleStatus === 'upcoming',
                            'bg-slate-700': saleStatus === 'ended' || saleStatus === 'inactive'
                        }"
                    >
                        <svg class="w-4 h-4 fill-current text-white" viewBox="0 0 20 20">
                            <path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"/>
                        </svg>
                        <span x-text="statusBadgeLabel">{{ ($flashSaleSession['status'] ?? 'active') === 'upcoming' ? 'SEGERA DIMULAI • FLASH SALE' : (($flashSaleSession['status'] ?? 'active') === 'ended' ? 'SESI BERAKHIR • FLASH SALE' : (($flashSaleSession['status'] ?? 'active') === 'inactive' ? 'DIJEDA ADMIN • FLASH SALE' : 'SEDANG BERLANGSUNG • FLASH SALE')) }}</span>
                    </div>

                    <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight uppercase font-serif text-white">
                        {{ $flashSaleSession['title'] ?? 'SUPER FLASH SALE' }} <br class="hidden sm:inline">
                        <span class="block mt-1 font-black text-amber-300" style="color: #FCD34D !important; text-shadow: 0 2px 10px rgba(0,0,0,0.6);">
                            DISKON HINGGA 60%
                        </span>
                    </h1>

                    <p class="text-slate-200 text-xs sm:text-sm leading-relaxed font-medium" style="color: #E2E8F0 !important;">
                        Penawaran terbatas produk fashion mewah &amp; kontemporer FERVENT. Stok sangat terbatas dengan potongan harga resmi mulai dari 20%, 40%, 50%, hingga 60% saja!
                    </p>

                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2.5 pt-2 text-xs font-semibold text-white">
                        <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-xs">
                            ✨ 100% Produk Original &amp; Terkurasi
                        </span>
                        <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-xs">
                            🚚 Garansi Pengembalian 30 Hari
                        </span>
                        <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-xs">
                            ⚡ Pengiriman Cepat Seluruh Indonesia
                        </span>
                    </div>

                    {{-- AI Try-on Banner CTA Button --}}
                    <div class="pt-3 flex items-center justify-center lg:justify-start">
                        <button
                            type="button"
                            @click="$dispatch('open-ai-tryon', {
                                name: 'Structured Azure Wrap Blazer Haute Edition',
                                image: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=700&h=933&q=85',
                                brand: 'FERVENT ATELIER Official',
                                price: '519.600',
                                url: '{{ route('products.show', 'structured-azure-wrap-blazer-1') }}'
                            })"
                            class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-amber-400 via-rose-500 to-indigo-500 text-white font-black text-xs uppercase tracking-wider shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all flex items-center gap-2 cursor-pointer border border-white/20"
                        >
                            <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                            <span>✨ Coba Baju Real-Time (AI Fitting Room)</span>
                        </button>
                    </div>
                </div>

                {{-- Right: REAL-TIME COUNTDOWN TIMER (Hari, Jam, Menit, Detik) --}}
                <div
                    class="w-full lg:w-auto border border-white/20 rounded-2xl p-5 sm:p-6 text-center shadow-2xl"
                    style="background: rgba(11, 20, 42, 0.95) !important;"
                >
                    <p class="text-[11px] font-extrabold uppercase tracking-widest text-amber-300 mb-3 flex items-center justify-center gap-1.5" style="color: #FCD34D !important;">
                        <svg class="w-4 h-4 text-amber-300" :class="saleStatus === 'active' || saleStatus === 'upcoming' ? 'animate-spin' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span x-text="countdownHeading">{{ ($flashSaleSession['status'] ?? 'active') === 'upcoming' ? 'DIMULAI DALAM WAKTU REAL-TIME:' : (($flashSaleSession['status'] ?? 'active') === 'ended' ? 'SESI FLASH SALE TELAH BERAKHIR' : (($flashSaleSession['status'] ?? 'active') === 'inactive' ? 'FLASH SALE SEDANG DIJEDA' : 'BERAKHIR DALAM WAKTU REAL-TIME:')) }}</span>
                    </p>

                    <div class="flex items-center justify-center gap-2 sm:gap-3">
                        {{-- Days (ditampilkan otomatis jika durasi >= 24 jam) --}}
                        <template x-if="Number(days) > 0">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 sm:w-16 h-12 sm:h-16 rounded-xl bg-black/70 border border-slate-700/80 flex items-center justify-center text-lg sm:text-2xl font-black text-white shadow-inner font-mono" x-text="days">
                                        00
                                    </div>
                                    <span class="text-[9px] uppercase tracking-wider text-slate-300 mt-1 font-bold">Hari</span>
                                </div>
                                <span class="text-xl sm:text-2xl font-bold text-amber-400 -mt-4">:</span>
                            </div>
                        </template>

                        {{-- Hours --}}
                        <div class="flex flex-col items-center">
                            <div class="w-12 sm:w-16 h-12 sm:h-16 rounded-xl bg-black/70 border border-slate-700/80 flex items-center justify-center text-lg sm:text-2xl font-black text-white shadow-inner font-mono" x-text="hours">
                                06
                            </div>
                            <span class="text-[9px] uppercase tracking-wider text-slate-300 mt-1 font-bold">Jam</span>
                        </div>

                        <span class="text-xl sm:text-2xl font-bold text-amber-400 -mt-4">:</span>

                        {{-- Minutes --}}
                        <div class="flex flex-col items-center">
                            <div class="w-12 sm:w-16 h-12 sm:h-16 rounded-xl bg-black/70 border border-slate-700/80 flex items-center justify-center text-lg sm:text-2xl font-black text-white shadow-inner font-mono" x-text="minutes">
                                42
                            </div>
                            <span class="text-[9px] uppercase tracking-wider text-slate-300 mt-1 font-bold">Menit</span>
                        </div>

                        <span class="text-xl sm:text-2xl font-bold text-amber-400 -mt-4">:</span>

                        {{-- Seconds --}}
                        <div class="flex flex-col items-center">
                            <div class="w-12 sm:w-16 h-12 sm:h-16 rounded-xl bg-red-600 border border-red-500 flex items-center justify-center text-lg sm:text-2xl font-black text-white shadow-inner font-mono" :class="saleStatus === 'active' || saleStatus === 'upcoming' ? 'animate-pulse' : 'opacity-70'" x-text="seconds">
                                18
                            </div>
                            <span class="text-[9px] uppercase tracking-wider text-red-300 mt-1 font-bold">Detik</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-white/10 text-[10px] text-slate-300 font-medium space-y-0.5">
                        @if(!empty($flashSaleSession['start_label']) || !empty($flashSaleSession['end_label']))
                            @if(!empty($flashSaleSession['start_label']))
                                <p>Mulai: <span class="text-white font-semibold">{{ $flashSaleSession['start_label'] }}</span></p>
                            @endif
                            @if(!empty($flashSaleSession['end_label']))
                                <p>Berakhir: <span class="text-amber-300 font-semibold">{{ $flashSaleSession['end_label'] }}</span></p>
                            @endif
                        @else
                            <p>Sesi Flash Sale aktif • Stok otomatis diperbarui</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= SECTION: KLAIM VOUCHER TOKO TERTENTU ================= --}}
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm relative overflow-hidden">
            {{-- Header Voucher Section --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 pb-4 border-b border-slate-100">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2563EB] uppercase tracking-widest mb-1">
                        <span>🎟️</span>
                        <span>VOUCHER KHUSUS TOKO RESMI</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-[#1B2A4A] uppercase tracking-tight">
                        Klaim Voucher Toko &amp; Diskon Spesial
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Geser ke kanan untuk melihat semua voucher resmi. Klik <strong>Lihat S&amp;K</strong> untuk syarat lengkap tanpa tampilan padat.
                    </p>
                </div>

                {{-- Scroll Controls & Counter Indicator --}}
                <div class="flex items-center justify-between sm:justify-end gap-3">
                    <span class="text-xs text-slate-400 font-medium inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Geser voucher</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </span>

                    {{-- Tombol Navigasi Geser Kiri / Kanan --}}
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="scrollVouchers('left')"
                            aria-label="Geser ke kiri"
                            title="Geser ke kiri"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 flex items-center justify-center transition-colors cursor-pointer shadow-xs active:scale-95"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button
                            type="button"
                            @click="scrollVouchers('right')"
                            aria-label="Geser ke kanan"
                            title="Geser ke kanan"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-[#1B2A4A] hover:text-white text-slate-700 flex items-center justify-center transition-colors cursor-pointer shadow-xs active:scale-95"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 1-Baris Horizontal Scrollable Voucher Cards (Bisa digeser ke kanan) --}}
            <div
                x-ref="voucherContainer"
                class="flex items-stretch gap-4 overflow-x-auto pb-4 pt-1 px-1 scroll-smooth snap-x snap-mandatory"
                style="-webkit-overflow-scrolling: touch; scrollbar-width: thin;"
            >
                @foreach($storeVouchers as $voucher)
                    <div
                        class="w-[285px] sm:w-[320px] shrink-0 snap-start relative rounded-2xl border transition-all duration-300 p-4 sm:p-5 flex flex-col justify-between overflow-hidden shadow-xs hover:shadow-md hover:-translate-y-0.5"
                        :class="isVoucherClaimed('{{ $voucher['code'] }}')
                            ? 'bg-emerald-50/50 border-emerald-300'
                            : 'bg-gradient-to-br from-white to-slate-50 border-slate-200 hover:border-blue-300'"
                    >
                        {{-- Top Header: Toko & Discount Badge --}}
                        <div>
                            <div class="flex items-start justify-between gap-2.5 mb-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center font-black text-xs uppercase shadow-xs shrink-0">
                                        {{ $voucher['store_logo'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-xs font-bold text-[#1B2A4A] truncate leading-tight">
                                            {{ $voucher['store_name'] }}
                                        </h3>
                                        <span class="inline-block text-[10px] text-slate-500 font-medium truncate">
                                            {{ $voucher['badge'] }}
                                        </span>
                                    </div>
                                </div>

                                <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full shrink-0 {{ $voucher['discount_type'] === 'shipping' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                    {{ $voucher['discount_label'] }}
                                </span>
                            </div>

                            {{-- Perforated divider line --}}
                            <div class="my-2 border-b-2 border-dashed border-slate-200 relative">
                                <div class="absolute -left-6 -top-2 w-4 h-4 rounded-full bg-white border-r border-slate-200"></div>
                                <div class="absolute -right-6 -top-2 w-4 h-4 rounded-full bg-white border-l border-slate-200"></div>
                            </div>

                            {{-- Main Value Display (Rapi, Luwes, Tidak Terlalu Padat) --}}
                            <div class="space-y-1 my-2.5">
                                <div class="text-base sm:text-lg font-black text-[#DC2626] leading-snug">
                                    {{ $voucher['max_discount'] }}
                                </div>
                                <div class="text-[11px] text-slate-600 font-medium">
                                    {{ $voucher['min_spend_label'] }}
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Section: S&K Button, Expiry & Claim CTA --}}
                        <div class="space-y-3 pt-2">
                            {{-- Info Row: S&K Link & Sisa Kuota --}}
                            <div class="flex items-center justify-between text-[11px] pt-1.5 border-t border-slate-100">
                                <button
                                    type="button"
                                    @click="openTermsModal({{ json_encode($voucher) }})"
                                    class="inline-flex items-center gap-1 font-bold text-blue-600 hover:text-blue-800 hover:underline cursor-pointer group"
                                >
                                    <svg class="w-3.5 h-3.5 text-blue-500 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Lihat S&amp;K</span>
                                </button>

                                <span class="text-slate-400 text-[10px]">
                                    {{ $voucher['expiry'] }}
                                </span>
                            </div>

                            {{-- Claim CTA Button --}}
                            <button
                                type="button"
                                @click="claimVoucher({{ json_encode($voucher) }})"
                                :disabled="isVoucherClaimed('{{ $voucher['code'] }}')"
                                class="w-full py-2.5 px-3 rounded-xl text-xs font-bold uppercase tracking-wider transition-all duration-200 flex items-center justify-center gap-2 shadow-xs"
                                :class="isVoucherClaimed('{{ $voucher['code'] }}')
                                    ? 'bg-emerald-600/90 text-white shadow-sm cursor-not-allowed opacity-90'
                                    : 'bg-[#1B2A4A] text-white hover:bg-[#2563EB] shadow-md cursor-pointer active:scale-[0.98]'"
                            >
                                <template x-if="isVoucherClaimed('{{ $voucher['code'] }}')">
                                    <span class="flex items-center gap-1.5 truncate">
                                        <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span class="truncate">Terklaim ({{ $voucher['code'] }})</span>
                                    </span>
                                </template>
                                <template x-if="!isVoucherClaimed('{{ $voucher['code'] }}')">
                                    <span class="flex items-center gap-1.5 truncate">
                                        <svg class="w-4 h-4 text-amber-300 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"/></svg>
                                        <span class="truncate">Klaim ({{ $voucher['code'] }})</span>
                                    </span>
                                </template>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ================= TAB FILTER DISKON: 20%, 40%, 50%, 60% SAJA ================= --}}
        <div>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-black text-[#1B2A4A] uppercase tracking-tight">
                        Katalog Produk Flash Sale
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Pilih tier diskon untuk menyaring produk flash sale favorit Anda.
                    </p>
                </div>

                {{-- Tier Filter Tabs --}}
                <div class="inline-flex p-1.5 bg-white border border-slate-200 rounded-2xl shadow-xs overflow-x-auto scrollbar-none">
                    {{-- Tab: Semua --}}
                    <button
                        type="button"
                        @click="setDiscountFilter('all')"
                        class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all duration-200 whitespace-nowrap cursor-pointer flex items-center gap-1.5"
                        :class="activeDiscountFilter === 'all'
                            ? 'bg-[#1B2A4A] text-white shadow-sm'
                            : 'text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100'"
                    >
                        <span>Semua Diskon</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeDiscountFilter === 'all' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">
                            {{ $discountCounts['all'] }}
                        </span>
                    </button>

                    {{-- Tab: Diskon 60% --}}
                    <button
                        type="button"
                        @click="setDiscountFilter('60')"
                        class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all duration-200 whitespace-nowrap cursor-pointer flex items-center gap-1.5"
                        :class="activeDiscountFilter === '60'
                            ? 'bg-red-600 text-white shadow-sm ring-2 ring-red-400'
                            : 'text-slate-600 hover:text-red-600 hover:bg-red-50'"
                    >
                        <span>🔥 Diskon 60%</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeDiscountFilter === '60' ? 'bg-white/20 text-white' : 'bg-red-100 text-red-700'">
                            {{ $discountCounts[60] }}
                        </span>
                    </button>

                    {{-- Tab: Diskon 50% --}}
                    <button
                        type="button"
                        @click="setDiscountFilter('50')"
                        class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all duration-200 whitespace-nowrap cursor-pointer flex items-center gap-1.5"
                        :class="activeDiscountFilter === '50'
                            ? 'bg-[#1B2A4A] text-white shadow-sm'
                            : 'text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100'"
                    >
                        <span>Diskon 50%</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeDiscountFilter === '50' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">
                            {{ $discountCounts[50] }}
                        </span>
                    </button>

                    {{-- Tab: Diskon 40% --}}
                    <button
                        type="button"
                        @click="setDiscountFilter('40')"
                        class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all duration-200 whitespace-nowrap cursor-pointer flex items-center gap-1.5"
                        :class="activeDiscountFilter === '40'
                            ? 'bg-[#1B2A4A] text-white shadow-sm'
                            : 'text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100'"
                    >
                        <span>Diskon 40%</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeDiscountFilter === '40' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">
                            {{ $discountCounts[40] }}
                        </span>
                    </button>

                    {{-- Tab: Diskon 20% --}}
                    <button
                        type="button"
                        @click="setDiscountFilter('20')"
                        class="px-4 py-2 rounded-xl text-xs font-bold tracking-wider uppercase transition-all duration-200 whitespace-nowrap cursor-pointer flex items-center gap-1.5"
                        :class="activeDiscountFilter === '20'
                            ? 'bg-[#1B2A4A] text-white shadow-sm'
                            : 'text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100'"
                    >
                        <span>Diskon 20%</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full" :class="activeDiscountFilter === '20' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">
                            {{ $discountCounts[20] }}
                        </span>
                    </button>
                </div>
            </div>

            {{-- ================= GRID PRODUK FLASH SALE ================= --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3.5 sm:gap-6">
                @foreach($flashSaleCatalog as $product)
                    <div
                        class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full group"
                        x-show="activeDiscountFilter === 'all' || activeDiscountFilter === '{{ $product['discount_percent'] }}'"
                        x-transition
                    >
                        {{-- Image & Badges Container (Responsif di HP, Tablet, & Desktop) --}}
                        <div class="relative w-full aspect-[3/4] sm:aspect-auto sm:h-[300px] overflow-hidden bg-slate-100">
                            <a href="{{ route('products.show', $product['slug']) }}" class="block w-full h-full">
                                <img
                                    src="{{ $product['image'] }}"
                                    alt="{{ $product['name'] }}"
                                    class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                                    style="width: 100%; height: 100%; object-fit: cover; object-position: top center;"
                                    loading="lazy"
                                >
                            </a>

                            {{-- Diskon Badge Utama --}}
                            <div class="absolute top-3 left-3 flex flex-col gap-1 items-start z-10">
                                <span class="bg-[#DC2626] text-white text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider shadow-md">
                                    -{{ $product['discount_percent'] }}%
                                </span>
                            </div>

                            {{-- Store Badge --}}
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-xs text-[#1B2A4A] text-[10px] font-bold px-2 py-1 rounded-lg shadow-xs z-10">
                                {{ $product['brand'] }}
                            </div>

                            {{-- Overlay Quick Action Button on Hover --}}
                            <div class="absolute bottom-3 left-3 right-3 flex flex-col gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <button
                                    type="button"
                                    @click="$dispatch('open-ai-tryon', {
                                        name: '{{ addslashes($product['name']) }}',
                                        image: '{{ $product['image'] }}',
                                        brand: '{{ addslashes($product['brand']) }}',
                                        price: '{{ number_format($product['price'], 0, ',', '.') }}',
                                        url: '{{ route('products.show', $product['slug']) }}'
                                    })"
                                    class="w-full bg-linear-to-r from-amber-400 to-rose-500 text-slate-900 py-2 rounded-xl text-xs font-black uppercase tracking-wider text-center shadow-lg transition hover:scale-105 active:scale-95 flex items-center justify-center gap-1.5 cursor-pointer"
                                >
                                    <span>✨ Coba Baju Real-Time</span>
                                </button>
                                <a
                                    href="{{ route('products.show', $product['slug']) }}"
                                    class="w-full bg-white/95 hover:bg-white text-[#1B2A4A] py-1.5 rounded-xl text-xs font-bold uppercase tracking-wider text-center shadow-md transition"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-4 flex flex-col flex-1 justify-between">
                            <div>
                                <div class="flex items-center justify-between text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-1">
                                    <span>{{ $product['category'] }}</span>
                                    <div class="flex items-center text-amber-500 gap-0.5">
                                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="text-slate-700 font-bold">{{ $product['rating'] }}</span>
                                    </div>
                                </div>

                                <a href="{{ route('products.show', $product['slug']) }}" class="text-sm font-bold text-[#1B2A4A] hover:text-[#2563EB] transition leading-snug mb-2" style="height: 42px; min-height: 42px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $product['name'] }}
                                </a>

                                {{-- Price Section --}}
                                <div class="space-y-0.5 mb-3">
                                    <div class="text-base sm:text-lg font-black text-[#DC2626]">
                                        Rp{{ number_format($product['price'], 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-slate-400 line-through">
                                        Rp{{ number_format($product['original_price'], 0, ',', '.') }}
                                    </div>
                                </div>

                                {{-- Flash Sale Stock Progress Bar --}}
                                <div class="mb-4">
                                    <div class="flex items-center justify-between text-[10px] font-bold mb-1">
                                        <span class="text-red-600 flex items-center gap-1">
                                            <span>🔥 Terjual {{ $product['sold_percent'] }}%</span>
                                        </span>
                                        <span class="text-slate-500">Sisa {{ $product['stock_left'] }} pcs</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div
                                            class="h-full bg-linear-to-r from-amber-500 to-red-600 rounded-full"
                                            style="width: {{ $product['sold_percent'] }}%"
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            {{-- Coba Baju AI Button --}}
                            <div class="mb-2.5">
                                <button
                                    type="button"
                                    @click="$dispatch('open-ai-tryon', {
                                        name: '{{ addslashes($product['name']) }}',
                                        image: '{{ $product['image'] }}',
                                        brand: '{{ addslashes($product['brand']) }}',
                                        price: '{{ number_format($product['price'], 0, ',', '.') }}',
                                        url: '{{ route('products.show', $product['slug']) }}'
                                    })"
                                    class="w-full py-1.5 px-3 rounded-xl bg-indigo-50/80 hover:bg-indigo-100 border border-indigo-200 text-[#1B2A4A] text-[11px] font-bold tracking-wide flex items-center justify-center gap-1.5 transition cursor-pointer hover:border-indigo-300"
                                >
                                    <span class="text-amber-500 font-black">✨</span>
                                    <span>Coba Baju Real-Time (AI)</span>
                                </button>
                            </div>

                            {{-- Action CTAs: Beli Sekarang & + Keranjang --}}
                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                                <button
                                    type="button"
                                    @click="addToCart({{ json_encode($product) }}, false)"
                                    class="w-full py-2.5 px-2 bg-slate-100 hover:bg-slate-200 text-[#1B2A4A] rounded-xl text-xs font-bold tracking-wider uppercase transition flex items-center justify-center gap-1 cursor-pointer"
                                    title="Tambah ke Keranjang"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                    <span class="hidden sm:inline">+</span> Keranjang
                                </button>

                                <button
                                    type="button"
                                    @click="addToCart({{ json_encode($product) }}, true)"
                                    class="w-full py-2.5 px-2 bg-[#1B2A4A] hover:bg-[#2563EB] text-white rounded-xl text-xs font-bold tracking-wider uppercase transition shadow-sm flex items-center justify-center gap-1 cursor-pointer"
                                    title="Beli Sekarang & Lanjut Checkout"
                                >
                                    <span>Beli Sekarang</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ================= SECTION: BENEFIT BELANJA DI FERVENT ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-6 border-t border-slate-200 text-center sm:text-left">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#2563EB] flex items-center justify-center text-xl shrink-0">
                    ⚡
                </div>
                <div>
                    <h4 class="text-xs font-black uppercase text-[#1B2A4A]">Diskon Resmi Terverifikasi</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">Potongan asli 20%, 40%, 50%, &amp; 60% tanpa markup harga.</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                    🛡️
                </div>
                <div>
                    <h4 class="text-xs font-black uppercase text-[#1B2A4A]">100% Produk Otentik</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">Jaminan keaslian kurasi FERVENT ATELIER &amp; mitra resmi.</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                    💳
                </div>
                <div>
                    <h4 class="text-xs font-black uppercase text-[#1B2A4A]">Pembayaran Lengkap</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">Bank VA, QRIS Instant, Kartu Debit, dan COD.</p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                    🔄
                </div>
                <div>
                    <h4 class="text-xs font-black uppercase text-[#1B2A4A]">Garansi Retur 30 Hari</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">Pengembalian ukuran &amp; dana praktis tanpa repot.</p>
                </div>
            </div>
        </div>

        {{-- ================= MODAL SYARAT & KETENTUAN (S&K) VOUCHER ================= --}}
        <div
            x-show="showTermsModal"
            x-cloak
            class="fixed inset-0 z-50 overflow-y-auto"
            role="dialog"
            aria-modal="true"
            @keydown.escape.window="closeTermsModal()"
        >
            {{-- Backdrop blur --}}
            <div
                x-show="showTermsModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity"
                @click="closeTermsModal()"
            ></div>

            <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
                <div
                    x-show="showTermsModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all my-8 w-full max-w-lg border border-slate-200"
                    @click.outside="closeTermsModal()"
                >
                    <template x-if="selectedTermsVoucher">
                        <div>
                            {{-- Modal Header --}}
                            <div class="px-6 py-5 bg-[#1B2A4A] text-white flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white/10 text-white flex items-center justify-center font-black text-xs border border-white/20">
                                        <span x-text="selectedTermsVoucher.store_logo"></span>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-black tracking-tight" x-text="selectedTermsVoucher.store_name"></h3>
                                        <p class="text-[11px] text-slate-300 font-medium" x-text="'Syarat & Ketentuan Voucher Toko'"></p>
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="closeTermsModal()"
                                    class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer text-base"
                                    aria-label="Tutup"
                                >
                                    &times;
                                </button>
                            </div>

                            {{-- Modal Body --}}
                            <div class="p-6 space-y-4">
                                {{-- Voucher Promo Card --}}
                                <div class="rounded-2xl p-4 border border-dashed border-blue-300 bg-blue-50/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                    <div>
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-red-100 text-red-700 mb-1" x-text="selectedTermsVoucher.discount_label"></span>
                                        <div class="text-lg font-black text-[#DC2626]" x-text="selectedTermsVoucher.max_discount"></div>
                                        <div class="text-xs text-slate-600 font-medium" x-text="selectedTermsVoucher.min_spend_label"></div>
                                    </div>

                                    {{-- Kode Voucher & Salin --}}
                                    <div class="flex items-center gap-2 bg-white px-3 py-2 rounded-xl border border-slate-200 shadow-xs">
                                        <span class="font-mono font-black text-xs sm:text-sm text-[#1B2A4A] tracking-wider" x-text="selectedTermsVoucher.code"></span>
                                        <button
                                            type="button"
                                            @click="copyCode(selectedTermsVoucher.code)"
                                            class="p-1 text-slate-400 hover:text-blue-600 rounded cursor-pointer transition-colors"
                                            title="Salin Kode Voucher"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </button>
                                    </div>
                                </div>

                                {{-- Info Ringkas: Masa Berlaku & Kuota --}}
                                <div class="grid grid-cols-2 gap-3 text-xs">
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Masa Berlaku</span>
                                        <span class="font-bold text-slate-700" x-text="selectedTermsVoucher.expiry"></span>
                                    </div>
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Sisa Kuota</span>
                                        <span class="font-bold text-slate-700" x-text="selectedTermsVoucher.remaining + ' voucher lagi'"></span>
                                    </div>
                                </div>

                                {{-- Syarat & Ketentuan Lengkap --}}
                                <div>
                                    <h4 class="text-xs font-black uppercase tracking-wider text-[#1B2A4A] mb-2 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Syarat &amp; Ketentuan Lengkap:</span>
                                    </h4>
                                    <ul class="space-y-2 text-xs text-slate-600">
                                        <template x-for="(term, index) in (selectedTermsVoucher.terms || [
                                            'Diskon berlaku sesuai nominal yang tertera pada voucher.',
                                            selectedTermsVoucher.min_spend_label + ' untuk mengaktifkan potongan diskon.',
                                            'Berlaku untuk produk pada toko ' + selectedTermsVoucher.store_name + '.',
                                            'Voucher dapat digunakan untuk 1 kali transaksi per pengguna.',
                                            'Masa berlaku hingga ' + selectedTermsVoucher.expiry + '.'
                                        ])" :key="index">
                                            <li class="flex items-start gap-2">
                                                <span class="w-4 h-4 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-[10px] shrink-0 mt-0.5">✓</span>
                                                <span class="leading-relaxed" x-text="term"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>

                            {{-- Modal Footer --}}
                            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3 rounded-b-3xl">
                                <button
                                    type="button"
                                    @click="closeTermsModal()"
                                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 cursor-pointer transition-colors"
                                >
                                    Tutup
                                </button>
                                <button
                                    type="button"
                                    @click="if (!isVoucherClaimed(selectedTermsVoucher.code)) { claimVoucher(selectedTermsVoucher); closeTermsModal(); }"
                                    :disabled="isVoucherClaimed(selectedTermsVoucher.code)"
                                    class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider text-white shadow-md transition-all flex items-center gap-2"
                                    :class="isVoucherClaimed(selectedTermsVoucher.code)
                                        ? 'bg-emerald-600/90 cursor-not-allowed opacity-90'
                                        : 'bg-[#1B2A4A] hover:bg-[#2563EB] cursor-pointer'"
                                >
                                    <template x-if="isVoucherClaimed(selectedTermsVoucher.code)">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span>Sudah Diklaim</span>
                                        </span>
                                    </template>
                                    <template x-if="!isVoucherClaimed(selectedTermsVoucher.code)">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-amber-300" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"/></svg>
                                            <span x-text="'Klaim Voucher (' + selectedTermsVoucher.code + ')'"></span>
                                        </span>
                                    </template>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function salePage() {
    return {
        activeDiscountFilter: '{{ $selectedDiscount ?? 'all' }}',
        isLoggedIn: {{ auth()->check() ? 'true' : 'false' }},
        userId: {{ auth()->id() ?? 'null' }},
        voucherStorageKey: '{{ auth()->check() ? 'claimed_vouchers_user_' . auth()->id() : '' }}',
        showToast: false,
        toastMessage: '',
        claimedVouchers: [],
        saleStatus: @js($flashSaleSession['status'] ?? 'active'),
        hasCustomSchedule: @js((bool) ($flashSaleSession['has_custom_schedule'] ?? false)),
        targetTimestampMs: @js($flashSaleSession['target_timestamp_ms'] ?? null),
        endTimestampMs: @js($flashSaleSession['end_timestamp_ms'] ?? null),
        serverNowMs: @js($flashSaleSession['server_now_ms'] ?? null),
        days: '00',
        hours: '06',
        minutes: '42',
        seconds: '18',
        countdownInterval: null,
        showTermsModal: false,
        selectedTermsVoucher: null,

        get statusBadgeLabel() {
            if (this.saleStatus === 'upcoming') return 'SEGERA DIMULAI • FLASH SALE';
            if (this.saleStatus === 'ended') return 'SESI BERAKHIR • FLASH SALE';
            if (this.saleStatus === 'inactive') return 'DIJEDA ADMIN • FLASH SALE';
            return 'SEDANG BERLANGSUNG • FLASH SALE';
        },

        get countdownHeading() {
            if (this.saleStatus === 'upcoming') return 'DIMULAI DALAM WAKTU REAL-TIME:';
            if (this.saleStatus === 'ended') return 'SESI FLASH SALE TELAH BERAKHIR';
            if (this.saleStatus === 'inactive') return 'FLASH SALE SEDANG DIJEDA';
            return 'BERAKHIR DALAM WAKTU REAL-TIME:';
        },

        scrollVouchers(direction) {
            const container = this.$refs.voucherContainer;
            if (!container) return;
            const scrollAmount = 320;
            if (direction === 'left') {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        },

        openTermsModal(voucher) {
            this.selectedTermsVoucher = voucher;
            this.showTermsModal = true;
        },

        closeTermsModal() {
            this.showTermsModal = false;
            this.selectedTermsVoucher = null;
        },

        copyCode(code) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code).then(() => {
                    this.triggerToast(`✓ Kode voucher ${code} berhasil disalin!`);
                }).catch(() => {
                    this.triggerToast(`✓ Kode voucher ${code} siap digunakan!`);
                });
            } else {
                this.triggerToast(`✓ Kode voucher ${code} siap digunakan!`);
            }
        },

        initPage() {
            // Hapus key global lama agar saat logout tidak pernah terbawa
            try {
                localStorage.removeItem('claimed_vouchers');
            } catch (e) {}

            // Hanya muat voucher terklaim jika pengguna sedang login
            if (this.isLoggedIn && this.voucherStorageKey) {
                try {
                    const stored = localStorage.getItem(this.voucherStorageKey);
                    if (stored) {
                        const parsed = JSON.parse(stored);
                        this.claimedVouchers = Array.isArray(parsed) ? [...new Set(parsed)] : [];
                    }
                } catch (e) {
                    this.claimedVouchers = [];
                }
            } else {
                this.claimedVouchers = [];
            }

            // Jalankan Countdown Timer Real-time
            this.startCountdown();
        },

        startCountdown() {
            const setDigits = (secs) => {
                const safeSecs = Math.max(0, secs);
                const d = Math.floor(safeSecs / 86400);
                const h = Math.floor((safeSecs % 86400) / 3600);
                const m = Math.floor((safeSecs % 3600) / 60);
                const s = safeSecs % 60;

                this.days = String(d).padStart(2, '0');
                this.hours = String(h).padStart(2, '0');
                this.minutes = String(m).padStart(2, '0');
                this.seconds = String(s).padStart(2, '0');
            };

            if (this.saleStatus === 'inactive' || this.saleStatus === 'ended') {
                setDigits(0);
                return;
            }

            let totalSeconds = (this.targetTimestampMs && this.serverNowMs)
                ? Math.max(0, Math.floor((this.targetTimestampMs - this.serverNowMs) / 1000))
                : ((6 * 3600) + (42 * 60) + 18);

            const updateTimer = () => {
                if (totalSeconds <= 0) {
                    if (this.hasCustomSchedule) {
                        if (this.saleStatus === 'upcoming' && this.endTimestampMs && this.targetTimestampMs && this.endTimestampMs > this.targetTimestampMs) {
                            this.saleStatus = 'active';
                            totalSeconds = Math.max(0, Math.floor((this.endTimestampMs - this.targetTimestampMs) / 1000));
                        } else {
                            this.saleStatus = 'ended';
                            setDigits(0);
                            if (this.countdownInterval) {
                                clearInterval(this.countdownInterval);
                                this.countdownInterval = null;
                            }
                            return;
                        }
                    } else {
                        totalSeconds = 8 * 3600;
                    }
                }

                setDigits(totalSeconds);
                totalSeconds--;
            };

            updateTimer();
            this.countdownInterval = setInterval(updateTimer, 1000);
        },

        setDiscountFilter(discount) {
            this.activeDiscountFilter = discount;
            const url = new URL(window.location);
            if (discount === 'all') {
                url.searchParams.delete('discount');
            } else {
                url.searchParams.set('discount', discount);
            }
            window.history.replaceState({}, '', url);
        },

        isVoucherClaimed(code) {
            if (!this.isLoggedIn) {
                return false;
            }
            return this.claimedVouchers.includes(code);
        },

        claimVoucher(voucher) {
            const code = voucher.code;

            // 1. Wajib login untuk mengklaim voucher toko
            if (!this.isLoggedIn) {
                this.triggerToast('Silakan login terlebih dahulu untuk mengklaim voucher toko.');
                setTimeout(() => {
                    window.location.href = '{{ route('login') }}';
                }, 900);
                return;
            }

            // 2. Cegah klaim berulang pada voucher yang sudah pernah diklaim
            if (this.isVoucherClaimed(code)) {
                this.triggerToast(`Voucher ${code} sudah Anda klaim sebelumnya (maksimal 1x klaim per akun).`);
                return;
            }

            this.claimedVouchers.push(code);
            if (this.voucherStorageKey) {
                try {
                    localStorage.setItem(this.voucherStorageKey, JSON.stringify([...new Set(this.claimedVouchers)]));
                } catch (e) {}
            }

            // Salin kode ke clipboard pengguna
            if (navigator.clipboard) {
                navigator.clipboard.writeText(code).then(() => {
                    this.triggerToast(`✓ Voucher ${code} (${voucher.store_name}) berhasil diklaim & kode tersalin ke clipboard!`);
                }).catch(() => {
                    this.triggerToast(`✓ Voucher ${code} (${voucher.store_name}) berhasil diklaim!`);
                });
            } else {
                this.triggerToast(`✓ Voucher ${code} (${voucher.store_name}) berhasil diklaim!`);
            }
        },

        async addToCart(product, redirect = false) {
            try {
                const res = await fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        produk_id: product.id,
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
                        this.triggerToast('✓ ' + (json.message || `'${product.name}' berhasil ditambahkan ke keranjang belanja!`));
                        const badge = document.querySelector('header [x-text="cartCount"]');
                        if (badge && json.cart_count) {
                            badge.textContent = json.cart_count;
                            badge.style.display = 'flex';
                        }
                    }
                } else {
                    this.triggerToast(json.message || 'Gagal menambahkan produk ke keranjang.');
                }
            } catch (err) {
                if (redirect) {
                    window.location.href = '{{ route('cart.index') }}';
                } else {
                    this.triggerToast('Terjadi kesalahan jaringan.');
                }
            }
        },

        triggerToast(message) {
            this.toastMessage = message;
            this.showToast = true;
            setTimeout(() => {
                this.showToast = false;
            }, 4000);
        }
    };
}
</script>
@endpush
@endsection
