@extends('layout.app')

@section('title', 'Profil Pengguna & Pesanan — FERVENT APPAREL')

@section('content')
<div
    class="min-h-screen bg-[#FBFBFB] py-8 sm:py-12"
    x-data="profileApp()"
>
    <!-- Notification Toast Floating -->
    <div
        x-show="showToast"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-3"
        class="fixed bottom-6 right-6 z-50 bg-[#1B2A4A] text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-slate-700/50 flex items-center gap-3 text-xs"
    >
        <div class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
        </div>
        <span class="font-medium" x-text="toastMessage"></span>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Flash Notifications dari Server --}}
        @if(session('success'))
            <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-xs">
                <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Breadcrumb Navigation --}}
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
            <span>/</span>
            <span class="text-slate-400">Akun Saya</span>
            <span>/</span>
            <span class="font-semibold text-[#1B2A4A]">Profil Pengguna & Pesanan</span>
        </nav>

        {{-- Hero Header Profil Editorial --}}
        <div class="relative bg-gradient-to-br from-[#1B2A4A] via-[#243B66] to-[#0F1B2E] text-white rounded-3xl p-6 sm:p-8 lg:p-10 shadow-xl overflow-hidden mb-8 border border-slate-800">
            {{-- Decorative circles blur --}}
            <div class="absolute -top-24 -right-24 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                {{-- User Avatar & Identity --}}
                <div class="flex items-center gap-4 sm:gap-6">
                    <div class="relative">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white/10 border-2 border-white/20 flex items-center justify-center text-3xl font-extrabold uppercase shadow-inner text-white backdrop-blur-md">
                            <span x-text="user.fullName ? user.fullName.charAt(0) : 'U'"></span>
                        </div>
                        <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-500 border-2 border-[#1B2A4A] rounded-full" title="Akun Aktif Online"></span>
                    </div>

                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight" x-text="user.fullName"></h1>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                                <svg class="w-3 h-3 text-amber-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span x-text="user.memberTier"></span>
                            </span>
                        </div>
                        <p class="text-sm text-slate-300" x-text="user.email"></p>
                        <p class="text-xs text-white/50" x-text="'Bergabung sejak ' + user.joinedDate"></p>
                    </div>
                </div>

                {{-- Action: Quick Stats, Saldo Poin & Logout --}}
                <div class="flex flex-wrap items-center gap-3 sm:gap-4 w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-white/10">
                    <div
                        @click="activeTab = 'account'"
                        class="px-4 py-2.5 bg-amber-400/15 hover:bg-amber-400/25 rounded-2xl border border-amber-400/30 text-center flex-1 md:flex-none cursor-pointer transition"
                        title="1 Poin = Rp1 — Bisa dipakai belanja di Checkout"
                    >
                        <span class="block text-lg font-extrabold text-amber-300" x-text="Number(user.poinReward || 0).toLocaleString('id-ID')">0</span>
                        <span class="text-[10px] text-amber-200/80 tracking-wider uppercase">Poin Belanja</span>
                    </div>
                    <div class="px-4 py-2.5 bg-white/5 rounded-2xl border border-white/10 text-center flex-1 md:flex-none">
                        <span class="block text-lg font-bold text-amber-300" x-text="orders.filter(o => o.status === 'unpaid').length">0</span>
                        <span class="text-[10px] text-white/60 tracking-wider uppercase">Belum Bayar</span>
                    </div>
                    <div class="px-4 py-2.5 bg-white/5 rounded-2xl border border-white/10 text-center flex-1 md:flex-none">
                        <span class="block text-lg font-bold text-blue-200" x-text="orders.filter(o => o.status === 'packed' || o.status === 'shipping').length">0</span>
                        <span class="text-[10px] text-white/60 tracking-wider uppercase">Dalam Proses</span>
                    </div>
                    <div class="px-4 py-2.5 bg-white/5 rounded-2xl border border-white/10 text-center flex-1 md:flex-none">
                        <span class="block text-lg font-bold text-emerald-300" x-text="orders.filter(o => o.status === 'delivered').length">0</span>
                        <span class="text-[10px] text-white/60 tracking-wider uppercase">Selesai</span>
                    </div>
                    <button
                        type="button"
                        @click="logoutUser()"
                        class="px-4 py-2.5 bg-red-500/20 hover:bg-red-500/30 border border-red-400/30 text-red-200 rounded-2xl text-xs font-semibold transition flex items-center justify-center gap-1.5"
                        title="Keluar dari Akun"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Tab Navigation Bar --}}
        <div class="flex items-center gap-2 sm:gap-4 border-b border-slate-200 pb-3 mb-8 overflow-x-auto select-none">
            {{-- Tab 1: Pesanan Saya --}}
            <button
                type="button"
                @click="activeTab = 'orders'"
                class="px-5 py-2.5 rounded-full text-xs font-bold tracking-wider uppercase transition flex items-center gap-2 shrink-0"
                :class="activeTab === 'orders'
                    ? 'bg-[#1B2A4A] text-white shadow-md shadow-[#1B2A4A]/20'
                    : 'bg-white text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100 border border-slate-200/80'"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span>Pesanan Saya</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                      :class="activeTab === 'orders' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-700'"
                      x-text="orders.length">
                </span>
            </button>

            {{-- Tab 2: Edit Lokasi & Alamat --}}
            <button
                type="button"
                @click="activeTab = 'address'"
                class="px-5 py-2.5 rounded-full text-xs font-bold tracking-wider uppercase transition flex items-center gap-2 shrink-0"
                :class="activeTab === 'address'
                    ? 'bg-[#1B2A4A] text-white shadow-md shadow-[#1B2A4A]/20'
                    : 'bg-white text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100 border border-slate-200/80'"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Alamat & Lokasi Pengiriman</span>
            </button>

            {{-- Tab 3: Informasi Akun --}}
            <button
                type="button"
                @click="activeTab = 'account'"
                class="px-5 py-2.5 rounded-full text-xs font-bold tracking-wider uppercase transition flex items-center gap-2 shrink-0"
                :class="activeTab === 'account'
                    ? 'bg-[#1B2A4A] text-white shadow-md shadow-[#1B2A4A]/20'
                    : 'bg-white text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100 border border-slate-200/80'"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Informasi Akun</span>
            </button>
        </div>

        {{-- ========================================================= --}}
        {{-- TAB 1: PESANAN SAYA (SHOPEE STYLE STATUS TABS)            --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'orders'" x-cloak class="space-y-6">

            {{-- Filter Sub-Kategori Pesanan Ala Shopee --}}
            <div class="bg-white rounded-2xl p-2 sm:p-2.5 border border-slate-200/90 shadow-2xs overflow-x-auto">
                <div class="flex items-center gap-1.5 min-w-max">
                    <button
                        type="button"
                        @click="orderFilter = 'all'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                        :class="orderFilter === 'all' ? 'bg-[#1B2A4A] text-white shadow-xs' : 'text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100'"
                    >
                        <span>Semua</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="orderFilter === 'all' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'" x-text="orders.length"></span>
                    </button>

                    <button
                        type="button"
                        @click="orderFilter = 'unpaid'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                        :class="orderFilter === 'unpaid' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600 hover:text-amber-700 hover:bg-amber-50'"
                    >
                        <span>Belum Bayar</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="orderFilter === 'unpaid' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800'" x-text="orders.filter(o => o.status === 'unpaid').length"></span>
                    </button>

                    <button
                        type="button"
                        @click="orderFilter = 'packed'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                        :class="orderFilter === 'packed' ? 'bg-[#1B2A4A] text-white shadow-xs' : 'text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100'"
                    >
                        <span>Dikemas</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="orderFilter === 'packed' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'" x-text="orders.filter(o => o.status === 'packed').length"></span>
                    </button>

                    <button
                        type="button"
                        @click="orderFilter = 'shipping'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                        :class="orderFilter === 'shipping' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:text-blue-700 hover:bg-blue-50'"
                    >
                        <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse" x-show="orderFilter !== 'shipping' && orders.filter(o => o.status === 'shipping').length > 0"></span>
                        <span>Dikirim</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="orderFilter === 'shipping' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-800'" x-text="orders.filter(o => o.status === 'shipping').length"></span>
                    </button>

                    <button
                        type="button"
                        @click="orderFilter = 'delivered'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                        :class="orderFilter === 'delivered' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50'"
                    >
                        <span>Selesai</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="orderFilter === 'delivered' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800'" x-text="orders.filter(o => o.status === 'delivered').length"></span>
                    </button>

                    <button
                        type="button"
                        @click="orderFilter = 'return'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                        :class="orderFilter === 'return' ? 'bg-purple-600 text-white shadow-xs' : 'text-slate-600 hover:text-purple-700 hover:bg-purple-50'"
                    >
                        <span>Pengembalian</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="orderFilter === 'return' ? 'bg-white/20 text-white' : 'bg-purple-100 text-purple-800'" x-text="orders.filter(o => o.status === 'return').length"></span>
                    </button>

                    <button
                        type="button"
                        @click="orderFilter = 'cancelled'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 shrink-0"
                        :class="orderFilter === 'cancelled' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 hover:text-rose-700 hover:bg-rose-50'"
                    >
                        <span>Dibatalkan</span>
                        <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="orderFilter === 'cancelled' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800'" x-text="orders.filter(o => o.status === 'cancelled').length"></span>
                    </button>
                </div>
            </div>

            {{-- Empty State Jika Tidak Ada Pesanan di Tab Ini --}}
            <template x-if="filteredOrders.length === 0">
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/90 shadow-xs">
                    <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-[#1B2A4A] mb-1">Belum Ada Pesanan di Kategori Ini</h3>
                    <p class="text-xs text-slate-500 mb-6 max-w-sm mx-auto">Semua transaksi Anda yang sesuai dengan filter ini akan muncul di sini secara otomatis.</p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold uppercase tracking-wider rounded-xl transition shadow-xs">
                        <span>Belanja Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </template>

            {{-- Order List Cards --}}
            <div class="space-y-5" x-show="filteredOrders.length > 0">
                <template x-for="order in filteredOrders" :key="order.id">
                    <div class="bg-white rounded-3xl p-5 sm:p-7 shadow-xs border border-slate-200/80 transition hover:shadow-md">

                        {{-- Card Header: Invoice & Status --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                                <span class="font-extrabold text-xs sm:text-sm font-mono text-[#1B2A4A]" x-text="order.kode_pesanan || ('#' + order.id)"></span>
                                <span class="text-[11px] text-slate-400" x-text="'&bull; ' + order.date"></span>
                            </div>

                            {{-- Status Badge Dinamis --}}
                            <div>
                                <template x-if="order.status === 'unpaid'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                        <span>Menunggu Pembayaran</span>
                                    </span>
                                </template>

                                <template x-if="order.status === 'packed'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                        <span>Sedang Dikemas</span>
                                    </span>
                                </template>

                                <template x-if="order.status === 'shipping'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                        <span>Sedang Dikirim</span>
                                    </span>
                                </template>

                                <template x-if="order.status === 'delivered'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Pesanan Selesai</span>
                                    </span>
                                </template>

                                <template x-if="order.status === 'return'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                        <span>Pengembalian</span>
                                    </span>
                                </template>

                                <template x-if="order.status === 'cancelled'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span>Dibatalkan</span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Item Produk dalam Pesanan --}}
                        <div class="divide-y divide-slate-100 my-3">
                            <template x-for="(item, idx) in order.items" :key="idx">
                                <div class="py-3 flex items-center gap-4">
                                    <img :src="item.image" :alt="item.name" class="w-16 h-20 sm:w-18 sm:h-22 object-cover rounded-xl border border-slate-200 shrink-0">
                                    <div class="flex-grow min-w-0">
                                        <h4 class="font-bold text-xs sm:text-sm text-[#1B2A4A] truncate" x-text="item.name"></h4>
                                        <p class="text-[10px] text-slate-400 mt-0.5 uppercase tracking-wider" x-text="item.category"></p>
                                        <div class="flex flex-wrap items-center gap-2 mt-1 text-[11px] text-slate-500">
                                            <span>Ukuran: <strong class="text-slate-700" x-text="item.size"></strong></span>
                                            <span>&bull;</span>
                                            <span>Jumlah: <strong class="text-slate-700" x-text="item.qty + ' barang'"></strong></span>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0 space-y-1.5">
                                        <span class="font-bold text-xs sm:text-sm text-[#1B2A4A] block" x-text="item.priceFormatted"></span>
                                        {{-- [PRESENTASI - ULASAN DI PROFIL] Tombol Beri Ulasan muncul hanya jika order sah & produk belum pernah diulas --}}
                                        <template x-if="order.canReviewOrder && item.produk_id && !item.has_reviewed">
                                            <button
                                                type="button"
                                                @click="openReviewModal(item)"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 text-[11px] font-bold transition cursor-pointer"
                                            >
                                                <span>★ Beri Ulasan</span>
                                            </button>
                                        </template>
                                        <template x-if="order.canReviewOrder && item.produk_id && item.has_reviewed">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold" x-text="'✓ Sudah Diulas (★ ' + item.user_rating + '/5)'"></span>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Card Footer: Total & Actions Ala Shopee --}}
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Total Pesanan:</span>
                                <span class="text-base sm:text-lg font-black text-[#1B2A4A]" x-text="order.totalFormatted"></span>
                                <span class="text-[10px] text-slate-500 block uppercase" x-text="'Metode: ' + order.paymentMethod"></span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                {{-- Aksi 1: Belum Bayar -> Tombol Bayar Sekarang --}}
                                <template x-if="order.status === 'unpaid'">
                                    <a
                                        :href="order.paymentUrl"
                                        class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl transition shadow-xs flex items-center gap-1.5"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        <span>Bayar Sekarang</span>
                                    </a>
                                </template>

                                {{-- Aksi 2: Sedang Dikemas --}}
                                <template x-if="order.status === 'packed'">
                                    <span class="text-xs text-slate-500 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-xl font-medium">
                                        📦 Menunggu penyerahan paket ke kurir
                                    </span>
                                </template>

                                {{-- Aksi 3: Sedang Dikirim -> Resi, Pesanan Diterima & Retur --}}
                                <template x-if="order.status === 'shipping'">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-mono text-blue-700 bg-blue-50 border border-blue-200 px-3 py-2 rounded-xl" x-text="order.courier + ': ' + order.trackingNumber"></span>
                                        <template x-if="order.canConfirmReceived">
                                            <button
                                                type="button"
                                                @click="confirmOrderReceived(order)"
                                                class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer"
                                            >
                                                ✓ Pesanan Diterima
                                            </button>
                                        </template>
                                        <template x-if="order.canReturn">
                                            <button
                                                type="button"
                                                @click="openReturnModal(order)"
                                                class="px-4 py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 text-xs font-bold rounded-xl transition cursor-pointer"
                                            >
                                                ↩ Ajukan Retur
                                            </button>
                                        </template>
                                    </div>
                                </template>

                                {{-- Aksi 4: Selesai / Dibatalkan -> Beri Ulasan, Ajukan Retur & Beli Lagi --}}
                                <template x-if="order.status === 'delivered' || order.status === 'cancelled'">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <template x-if="order.canReviewOrder && order.items.some(i => i.produk_id && !i.has_reviewed)">
                                            <button
                                                type="button"
                                                @click="openReviewModal(order.items.find(i => i.produk_id && !i.has_reviewed))"
                                                class="px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-300 text-xs font-bold rounded-xl transition cursor-pointer"
                                            >
                                                ★ Beri Ulasan
                                            </button>
                                        </template>
                                        <template x-if="order.canReturn">
                                            <button
                                                type="button"
                                                @click="openReturnModal(order)"
                                                class="px-4 py-2.5 bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 text-xs font-bold rounded-xl transition cursor-pointer"
                                            >
                                                ↩ Ajukan Retur &amp; Refund
                                            </button>
                                        </template>
                                        <a
                                            href="{{ route('products.index') }}"
                                            class="px-5 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold rounded-xl transition shadow-xs"
                                        >
                                            Beli Lagi
                                        </a>
                                    </div>
                                </template>

                                {{-- Aksi 5: Pengembalian / Refund --}}
                                <template x-if="order.status === 'return' && order.retur">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-mono font-bold text-purple-700 bg-purple-50 border border-purple-200 px-3 py-2 rounded-xl" x-text="order.retur.kode_retur"></span>
                                        <a
                                            href="{{ route('products.index') }}"
                                            x-show="order.retur.status_retur === 'refund_selesai' && order.retur.metode_refund === 'poin'"
                                            class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl transition shadow-xs"
                                        >
                                            Belanjakan Poin Lagi →
                                        </a>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Panel Rincian Retur & Pengembalian Dana (Jika Ada Pengajuan Retur) --}}
                        <template x-if="order.retur">
                            <div class="mt-4 p-4 sm:p-5 rounded-2xl border text-xs space-y-3"
                                 :class="{
                                     'bg-purple-50/70 border-purple-200': order.retur.status_retur !== 'ditolak' && order.retur.status_retur !== 'refund_selesai',
                                     'bg-emerald-50/80 border-emerald-200': order.retur.status_retur === 'refund_selesai',
                                     'bg-rose-50/80 border-rose-200': order.retur.status_retur === 'ditolak'
                                 }">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="font-extrabold text-[#1B2A4A] uppercase tracking-wider">Detail Retur &amp; Pengembalian Dana</span>
                                        <span class="font-mono font-bold px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-700" x-text="order.retur.kode_retur"></span>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full font-bold text-[11px]"
                                          :class="{
                                              'bg-amber-100 text-amber-800': order.retur.status_retur === 'menunggu_konfirmasi',
                                              'bg-blue-100 text-blue-800': order.retur.status_retur === 'disetujui' || order.retur.status_retur === 'barang_dikirim',
                                              'bg-emerald-100 text-emerald-800': order.retur.status_retur === 'refund_selesai',
                                              'bg-rose-100 text-rose-800': order.retur.status_retur === 'ditolak'
                                          }"
                                          x-text="order.retur.status_label"></span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-white/80 p-3 rounded-xl border border-slate-200/70">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Alasan Retur</span>
                                        <span class="font-semibold text-slate-800" x-text="order.retur.alasan"></span>
                                        <p class="text-[11px] text-slate-500 mt-0.5" x-show="order.retur.deskripsi" x-text="order.retur.deskripsi"></p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Tujuan Refund</span>
                                        <span class="font-bold text-[#1B2A4A]" x-text="order.retur.metode_refund_label"></span>
                                        <p class="text-[11px] text-slate-600 mt-0.5" x-show="order.retur.metode_refund !== 'poin'"
                                           x-text="order.retur.tujuan_penyedia + ' • ' + order.retur.tujuan_nomor + ' (a.n. ' + order.retur.tujuan_nama + ')'"></p>
                                        <p class="text-[11px] text-amber-700 font-semibold mt-0.5" x-show="order.retur.metode_refund === 'poin'">
                                            Masuk ke Saldo Poin Akun (1 Poin = Rp1)
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Nilai Pengembalian</span>
                                        <span class="text-sm font-black text-emerald-700" x-text="order.retur.nominal_formatted"></span>
                                        <span class="block text-[11px] font-bold text-amber-700" x-show="order.retur.metode_refund === 'poin'"
                                              x-text="'= ' + Number(order.retur.poin_refund || 0).toLocaleString('id-ID') + ' Poin Belanja'"></span>
                                    </div>
                                </div>

                                <template x-if="order.retur.catatan_admin">
                                    <div class="p-2.5 rounded-xl bg-white border border-slate-200 text-slate-700">
                                        <span class="font-bold text-[#1B2A4A]">Catatan Admin:</span>
                                        <span x-text="order.retur.catatan_admin"></span>
                                        <template x-if="order.retur.referensi_refund">
                                            <span class="block text-[11px] font-mono text-emerald-700 mt-0.5" x-text="'Ref. Transfer: ' + order.retur.referensi_refund"></span>
                                        </template>
                                    </div>
                                </template>

                                {{-- Input Resi Pengembalian oleh Pembeli jika sudah disetujui --}}
                                <template x-if="order.retur.status_retur === 'disetujui'">
                                    <div class="p-3.5 rounded-xl bg-white border border-blue-200 space-y-2.5">
                                        <p class="font-bold text-[#1B2A4A]">📦 Kirimkan Barang Retur ke Gudang FERVENT</p>
                                        <p class="text-[11px] text-slate-600">Alamat Retur: <strong>Jl. Pandanaran No. 58, Semarang Tengah, Jawa Tengah 50135 (Gudang FERVENT APPAREL)</strong>. Masukkan nomor resi pengiriman balik di bawah:</p>
                                        <form :action="`/returns/${order.retur.id_retur}/tracking`" method="POST" class="flex flex-col sm:flex-row gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="kurir_retur" placeholder="Nama Kurir (JNE / J&T / SiCepat)" required
                                                   class="sm:w-48 px-3 py-2 rounded-lg border border-slate-300 text-xs">
                                            <input type="text" name="resi_retur" placeholder="Nomor Resi Pengiriman Retur" required
                                                   class="flex-1 px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono">
                                            <button type="submit" class="px-4 py-2 bg-[#2563EB] hover:bg-blue-700 text-white font-bold rounded-lg text-xs cursor-pointer">
                                                Kirim Resi Retur
                                            </button>
                                        </form>
                                    </div>
                                </template>

                                <template x-if="order.retur.status_retur === 'barang_dikirim' && order.retur.resi_retur">
                                    <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 flex items-center justify-between">
                                        <span>Resi Retur Anda: <strong class="font-mono" x-text="order.retur.kurir_retur + ' — ' + order.retur.resi_retur"></strong></span>
                                        <span class="text-[11px] font-semibold">Menunggu gudang menerima &amp; mencairkan dana</span>
                                    </div>
                                </template>
                            </div>
                        </template>

                    </div>
                </template>
            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- TAB 2: ALAMAT & EDIT LOKASI PENGIRIMAN (MAKSIMAL 3 ALAMAT) --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'address'" x-cloak class="space-y-6">

            {{-- Heading & Action Tambah Alamat --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl sm:text-2xl font-bold text-[#1B2A4A]">Buku Alamat Pengiriman</h2>
                        <span class="text-xs bg-slate-100 text-slate-700 font-bold px-2.5 py-0.5 rounded-full" x-text="addresses.length + ' / 3 Alamat'"></span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Simpan maksimal 3 alamat pengiriman (1 alamat utama wajib, 2 alamat alternatif opsional).
                    </p>
                </div>
                <button
                    type="button"
                    @click="openAddAddress()"
                    :disabled="addresses.length >= 3"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white rounded-xl text-xs font-semibold transition shadow-md shadow-[#1B2A4A]/20 disabled:opacity-50 disabled:cursor-not-allowed self-start sm:self-auto"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Alamat</span>
                </button>
            </div>

            {{-- Daftar Kartu Alamat Pengguna --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <template x-for="(addr, idx) in addresses" :key="addr.id_alamat">
                    <div
                        @click="selectedAddressIndex = idx"
                        class="bg-white rounded-3xl p-5 border cursor-pointer transition relative flex flex-col justify-between"
                        :class="selectedAddressIndex === idx
                            ? 'border-[#2563EB] shadow-md ring-2 ring-[#2563EB]/20 bg-blue-50/20'
                            : 'border-slate-200/90 hover:border-slate-300 shadow-xs'"
                    >
                        <div>
                            {{-- Header Kartu Alamat --}}
                            {{-- <div class="flex items-center justify-between mb-3">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-800 text-xs font-bold rounded-lg" x-text="addr.label || 'Alamat'"></span>
                                <div class="flex items-center gap-1.5">
                                    <span x-show="addr.is_utama" class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-full border border-emerald-200">
                                        Utama
                                    </span>
                                    <span x-show="!addr.is_utama" class="px-2 py-0.5 bg-slate-100 text-slate-500 text-[10px] font-medium rounded-full">
                                        Alternatif
                                    </span>
                                </div>
                            </div> --}}

                            <div class="space-y-1 mb-3">
                                <h4 class="text-sm font-bold text-[#1B2A4A]" x-text="addr.nama_penerima"></h4>
                                <p class="text-xs font-mono text-slate-500" x-text="addr.nomor_telepon"></p>
                            </div>

                            <p class="text-xs text-slate-700 font-medium leading-relaxed mb-1" x-text="addr.alamat_lengkap"></p>
                            <p class="text-[11px] text-slate-500 mb-2">
                                <span x-text="addr.kecamatan ? addr.kecamatan + ', ' : ''"></span>
                                <span class="font-semibold text-slate-700" x-text="addr.kota"></span>,
                                <span x-text="addr.provinsi"></span>
                                <span x-text="addr.kode_pos ? ' (' + addr.kode_pos + ')' : ''"></span>
                            </p>

                            <div x-show="addr.catatan_patokan" class="p-2.5 rounded-xl bg-amber-50/70 text-[11px] text-amber-900 border border-amber-200/50 mb-3">
                                <strong>Patokan:</strong> <span x-text="addr.catatan_patokan"></span>
                            </div>
                        </div>

                        {{-- Action Buttons per Alamat --}}
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-3">
                                <button
                                    type="button"
                                    @click.stop="openEditAddress(addr)"
                                    class="text-[#2563EB] hover:text-[#1D4ED8] font-bold"
                                >
                                    Ubah
                                </button>
                                <button
                                    type="button"
                                    x-show="addresses.length > 1"
                                    @click.stop="deleteAddress(addr)"
                                    class="text-red-500 hover:text-red-700 font-semibold"
                                >
                                    Hapus
                                </button>
                            </div>
                            <button
                                type="button"
                                x-show="!addr.is_utama"
                                @click.stop="setAsPrimary(addr)"
                                class="text-[11px] bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 font-bold px-2 py-1 rounded-lg transition"
                            >
                                Jadikan Utama
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Card Detail Peta Lokasi Alamat Aktif --}}
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center gap-6 justify-between">
                <div class="space-y-2 flex-1">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-slate-400">Titik Koordinat Lokasi Terpilih</span>
                    <h3 class="text-base font-bold text-[#1B2A4A]" x-text="activeAddress.label + ' — ' + (activeAddress.is_utama ? 'Alamat Utama' : 'Alamat Alternatif')"></h3>
                    <p class="text-xs text-slate-600" x-text="activeAddress.alamat_lengkap + ', ' + activeAddress.kota + ', ' + activeAddress.provinsi"></p>
                    <p class="text-xs font-mono text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg inline-block" x-text="'GPS: ' + (activeAddress.koordinat_gps || '-6.9904, 110.4229')"></p>
                </div>
                <button
                    type="button"
                    @click="openEditAddress(activeAddress)"
                    class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-[#1B2A4A] rounded-xl text-xs font-bold transition shrink-0"
                >
                    Sesuaikan Data Alamat Ini
                </button>
            </div>

            {{-- MODAL TAMBAH / EDIT ALAMAT PENGIRIMAN --}}
            <div
                x-show="addressModalOpen"
                x-cloak
                class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4"
                @keydown.escape.window="addressModalOpen = false"
            >
                <div
                    @click.away="addressModalOpen = false"
                    class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-xl w-full max-h-[90vh] flex flex-col overflow-hidden my-auto"
                >
                    {{-- Modal Sticky Header --}}
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between shrink-0 bg-white">
                        <h3 class="font-bold text-base text-[#1B2A4A] flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span x-text="addressModalMode === 'edit' ? 'Ubah Alamat Pengiriman' : 'Tambah Alamat Pengiriman Alternatif'"></span>
                        </h3>
                        <button type="button" @click="addressModalOpen = false" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-100 transition">✕</button>
                    </div>

                    {{-- Modal Scrollable Body --}}
                    <div class="p-6 overflow-y-auto flex-1 overscroll-contain">
                        <form id="addressFormElement" @submit.prevent="submitAddressForm()" class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Label</label>
                                    <input
                                        type="text"
                                        x-model="editAddressForm.label"
                                        placeholder="Rumah, Kantor, Kost"
                                        required
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Nama Penerima</label>
                                    <input
                                        type="text"
                                        x-model="editAddressForm.nama_penerima"
                                        required
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Telepon / WhatsApp</label>
                                    <input
                                        type="tel"
                                        x-model="editAddressForm.nomor_telepon"
                                        required
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20"
                                    >
                                </div>
                            </div>

                            {{-- Cascading Dropdowns: Wilayah Indonesia --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">
                                        Provinsi <span class="text-rose-500">*</span>
                                    </label>
                                    <select
                                        x-model="selectedProvKode"
                                        @change="onProvinceChange()"
                                        required
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20 cursor-pointer"
                                    >
                                        <option value="">-- Pilih Provinsi --</option>
                                        <template x-for="p in provinceList" :key="p.kode">
                                            <option :value="p.kode" x-text="p.nama" :selected="p.nama === editAddressForm.provinsi"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">
                                        Kota / Kabupaten <span class="text-rose-500">*</span>
                                    </label>
                                    <select
                                        x-model="selectedRegKode"
                                        @change="onRegencyChange()"
                                        :disabled="!selectedProvKode || regencyList.length === 0"
                                        required
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20 disabled:opacity-50 cursor-pointer"
                                    >
                                        <option value="">-- Pilih Kota / Kabupaten --</option>
                                        <template x-for="r in regencyList" :key="r.kode">
                                            <option :value="r.kode" x-text="r.nama" :selected="r.nama === editAddressForm.kota"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">
                                        Kecamatan <span class="text-rose-500">*</span>
                                    </label>
                                    <select
                                        x-model="selectedDistKode"
                                        @change="onDistrictChange()"
                                        :disabled="!selectedRegKode || districtList.length === 0"
                                        required
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20 disabled:opacity-50 cursor-pointer"
                                    >
                                        <option value="">-- Pilih Kecamatan --</option>
                                        <template x-for="d in districtList" :key="d.kode">
                                            <option :value="d.kode" x-text="d.nama" :selected="d.nama === editAddressForm.kecamatan"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">
                                        Kode Pos <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        x-model="editAddressForm.kode_pos"
                                        placeholder="Contoh: 50135"
                                        required
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Alamat Jalan & No. Rumah</label>
                                <textarea
                                    rows="2"
                                    x-model="editAddressForm.alamat_lengkap"
                                    required
                                    placeholder="Nama jalan, nomor rumah, RT/RW, gedung"
                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Patokan Lokasi Kurir</label>
                                <input
                                    type="text"
                                    x-model="editAddressForm.catatan_patokan"
                                    placeholder="Contoh: Seberang minimarket, pagar cat putih"
                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20"
                                >
                            </div>

                            {{-- Titik Koordinat & Peta Pinpoint Interaktif Leaflet --}}
                            <div class="space-y-2 pt-1">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[11px] font-semibold text-slate-600 uppercase">
                                        Titik Pinpoint Peta & Koordinat GPS
                                    </label>
                                    <button
                                        type="button"
                                        @click="detectCurrentGPS()"
                                        class="inline-flex items-center gap-1.5 text-[10px] font-bold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-2.5 py-1 rounded-lg transition"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>Gunakan Lokasi Saat Ini</span>
                                    </button>
                                </div>

                                {{-- Wadah Peta Leaflet --}}
                                <div id="modal-address-map" class="w-full h-44 rounded-2xl border border-slate-200 bg-slate-100 overflow-hidden shadow-inner relative z-0"></div>

                                <div class="flex items-center gap-2">
                                    <div class="relative flex-1">
                                        <input
                                            type="text"
                                            x-model="editAddressForm.koordinat_gps"
                                            @input="onCoordinateInput($event.target.value)"
                                            placeholder="Contoh: -6.9904, 110.4229 atau paste link Google Maps"
                                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:outline-none focus:ring-2 focus:ring-[#2563EB]/20"
                                        >
                                    </div>
                                    <span class="text-[10px] text-slate-400 shrink-0">Bisa geser pin di peta atau salin dari Google Maps</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <input
                                    type="checkbox"
                                    id="is_utama_check"
                                    x-model="editAddressForm.is_utama"
                                    class="w-4 h-4 text-[#2563EB] rounded border-slate-300 focus:ring-[#2563EB]"
                                >
                                <label for="is_utama_check" class="text-xs text-slate-700 font-semibold cursor-pointer">
                                    Jadikan sebagai Alamat Utama
                                </label>
                            </div>
                        </form>
                    </div>

                    {{-- Modal Sticky Footer --}}
                    <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-3 shrink-0 bg-white">
                        <button
                            type="button"
                            @click="addressModalOpen = false"
                            class="px-4 py-2 border border-slate-200 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            form="addressFormElement"
                            class="px-5 py-2 bg-[#1B2A4A] hover:bg-[#243B66] text-white rounded-xl text-xs font-bold transition shadow-md shadow-[#1B2A4A]/20"
                        >
                            Simpan Alamat
                        </button>
                    </div>
                </div>
            </div>

        </div>

        {{-- TAB 3: INFORMASI AKUN (EDIT PROFIL PENGGUNA)             --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'account'" x-cloak class="space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm max-w-2xl">
                <div class="flex items-center justify-between pb-4 border-b border-slate-200 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[#1B2A4A]">Informasi Akun Anda</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola data diri dan kontak akun FERVENT APPAREL.</p>
                    </div>
                    <button
                        type="button"
                        x-show="!editAccountMode"
                        @click="editAccountMode = true"
                        class="text-xs text-blue-600 hover:text-blue-800 font-semibold"
                    >
                        Edit Profil
                    </button>
                </div>

                {{-- Mode Lihat Akun --}}
                <div x-show="!editAccountMode" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Nama Lengkap</span>
                            <span class="text-sm font-semibold text-slate-800" x-text="user.fullName"></span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Alamat Email</span>
                            <span class="text-sm font-semibold text-slate-800" x-text="user.email"></span>
                        </div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Nomor Ponsel / WhatsApp</span>
                        <span class="text-sm font-semibold text-slate-800" x-text="user.phone || 'Belum ditambahkan'"></span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Status Keanggotaan</span>
                            <span class="text-sm font-bold text-amber-600" x-text="user.memberTier"></span>
                        </div>
                        <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-full">Aktif</span>
                    </div>

                    {{-- Saldo Poin Belanja & Riwayat Poin --}}
                    <div class="p-5 bg-gradient-to-br from-amber-50 to-orange-50/70 rounded-2xl border border-amber-200/80 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-amber-700 block tracking-wider">Saldo Poin Belanja FERVENT (1 Poin = Rp1)</span>
                                <p class="text-2xl font-black text-[#1B2A4A] mt-0.5">
                                    <span x-text="Number(user.poinReward || 0).toLocaleString('id-ID')"></span>
                                    <span class="text-xs font-bold text-amber-700">Poin</span>
                                </p>
                                <p class="text-[11px] text-slate-600 mt-0.5">
                                    Setara <strong class="text-emerald-700" x-text="'Rp' + Number(user.poinReward || 0).toLocaleString('id-ID')"></strong> — dapat langsung dibelanjakan saat checkout!
                                </p>
                            </div>
                            <a href="{{ route('products.index') }}" class="px-4 py-2 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold rounded-xl transition">
                                Belanjakan Poin
                            </a>
                        </div>

                        @if(isset($pointTransactions) && $pointTransactions->isNotEmpty())
                            <div class="pt-3 border-t border-amber-200/60 space-y-2 max-h-56 overflow-y-auto">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block">Riwayat Mutasi Poin Terakhir</span>
                                @foreach($pointTransactions as $ptx)
                                    <div class="flex items-center justify-between bg-white/90 px-3 py-2 rounded-xl border border-amber-100 text-xs">
                                        <div class="min-w-0 pr-3">
                                            <p class="font-semibold text-slate-800 truncate">{{ $ptx->description }}</p>
                                            <span class="text-[10px] text-slate-400">{{ $ptx->created_at?->translatedFormat('d M Y, H:i') }} WIB</span>
                                        </div>
                                        <span class="font-extrabold shrink-0 {{ $ptx->points >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                            {{ $ptx->points >= 0 ? '+' : '' }}{{ number_format($ptx->points, 0, ',', '.') }} Poin
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Mode Edit Akun --}}
                <form x-show="editAccountMode" @submit.prevent="saveAccount()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                        <input
                            type="text"
                            x-model="editAccountForm.fullName"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Email</label>
                        <input
                            type="email"
                            x-model="editAccountForm.email"
                            disabled
                            class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs text-slate-500 cursor-not-allowed"
                            title="Alamat email utama tidak dapat diubah"
                        >
                        <span class="text-[10px] text-slate-400 mt-1 block">Email utama tertaut pada riwayat pesanan.</span>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Ponsel / WhatsApp</label>
                        <input
                            type="tel"
                            x-model="editAccountForm.phone"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                        >
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-3">
                        <button
                            type="button"
                            @click="editAccountMode = false"
                            class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold rounded-xl transition"
                        >
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- MODAL INTERAKTIF: LACAK PERJALANAN PAKET                  --}}
    {{-- ========================================================= --}}
    <div
        x-show="trackingModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
        @click.self="trackingModalOpen = false"
    >
        <div
            x-show="trackingModalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200 space-y-5"
        >
            {{-- Modal Header --}}
            <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 block">Status Pelacakan Pengiriman</span>
                    <h3 class="text-lg font-bold text-[#1B2A4A]" x-text="'Pesanan #' + (selectedOrderForTracking ? selectedOrderForTracking.id : '')"></h3>
                </div>
                <button
                    type="button"
                    @click="trackingModalOpen = false"
                    class="p-2 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-100"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Ekspedisi & Resi Card --}}
            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px]">Kurir Pengantaran</span>
                    <strong class="text-slate-800" x-text="selectedOrderForTracking ? selectedOrderForTracking.courier : ''"></strong>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block text-[10px]">Nomor Resi</span>
                    <span class="font-mono font-bold text-blue-700" x-text="selectedOrderForTracking ? selectedOrderForTracking.trackingNumber : ''"></span>
                </div>
            </div>

            {{-- Tracking Stepper Timeline --}}
            <div class="space-y-4 pt-2">
                <span class="text-xs font-bold text-slate-700 block">Riwayat Perjalanan Paket:</span>
                <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    <template x-for="(step, idx) in (selectedOrderForTracking ? selectedOrderForTracking.timeline : [])" :key="idx">
                        <div class="relative flex items-start gap-3">
                            <span class="absolute -left-6 top-1 w-3 h-3 rounded-full border-2 border-white ring-2"
                                  :class="idx === 0 ? 'bg-blue-600 ring-blue-400 animate-pulse' : 'bg-slate-400 ring-slate-200'">
                            </span>
                            <div>
                                <p class="text-xs font-semibold leading-snug"
                                   :class="idx === 0 ? 'text-[#1B2A4A] font-bold' : 'text-slate-600'"
                                   x-text="step.text"></p>
                                <span class="text-[10px] text-slate-400 mt-0.5 block" x-text="step.time"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Modal Close --}}
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button
                    type="button"
                    @click="trackingModalOpen = false"
                    class="px-5 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold rounded-xl transition"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL INTERAKTIF: AJUKAN RETUR BARANG & PENGEMBALIAN DANA --}}
    {{-- ========================================================= --}}
    <div
        x-show="returnModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
        @click.self="returnModalOpen = false"
        @keydown.escape.window="returnModalOpen = false"
    >
        <div
            x-show="returnModalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-200 overflow-hidden my-8"
        >
            <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-[#1B2A4A] to-[#243B66] text-white flex items-start justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-300 block">Garansi Kepuasan 30 Hari</span>
                    <h3 class="text-lg font-extrabold mt-0.5">Ajukan Retur Barang &amp; Pengembalian Dana</h3>
                    <p class="text-xs text-slate-300 mt-0.5" x-text="'Pesanan: ' + (returnOrder?.kode_pesanan || '')"></p>
                </div>
                <button type="button" @click="returnModalOpen = false" class="p-1.5 rounded-full hover:bg-white/10 text-slate-200">&times;</button>
            </div>

            <form
                x-if="returnOrder"
                :action="`/orders/${returnOrder.id}/return`"
                method="POST"
                enctype="multipart/form-data"
                class="p-6 space-y-5 max-h-[78vh] overflow-y-auto text-xs"
            >
                @csrf

                {{-- 1. Pilih Barang yang Ingin Diretur --}}
                <div>
                    <label class="block font-bold uppercase tracking-wider text-slate-600 mb-2">1. Pilih Produk yang Diretur</label>
                    <div class="space-y-2 max-h-44 overflow-y-auto pr-1">
                        <template x-for="item in (returnOrder?.items || [])" :key="item.detail_id">
                            <label class="flex items-center justify-between gap-3 p-3 rounded-xl border cursor-pointer transition"
                                   :class="returnForm.selectedItemIds.includes(item.detail_id) ? 'border-[#1B2A4A] bg-slate-50' : 'border-slate-200'">
                                <div class="flex items-center gap-3 min-w-0">
                                    <input
                                        type="checkbox"
                                        name="item_ids[]"
                                        :value="item.detail_id"
                                        :checked="returnForm.selectedItemIds.includes(item.detail_id)"
                                        @change="toggleReturnItem(item.detail_id)"
                                        class="w-4 h-4 rounded text-[#1B2A4A]"
                                    >
                                    <img :src="item.image" class="w-10 h-12 rounded-lg object-cover border border-slate-200 shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#1B2A4A] truncate" x-text="item.name"></p>
                                        <p class="text-[11px] text-slate-500" x-text="`Ukuran: ${item.size} • Qty: ${item.qty}`"></p>
                                    </div>
                                </div>
                                <span class="font-extrabold text-[#1B2A4A] shrink-0" x-text="item.priceFormatted"></span>
                            </label>
                        </template>
                    </div>
                </div>

                {{-- 2. Alasan & Bukti Foto --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-600 mb-1.5">2. Alasan Retur <span class="text-rose-500">*</span></label>
                        <select name="alasan" x-model="returnForm.alasan" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-800">
                            <option value="Ukuran Tidak Sesuai">Ukuran Tidak Sesuai (Kekecilan / Kebesaran)</option>
                            <option value="Barang Cacat / Rusak">Barang Cacat / Jahitan Rusak</option>
                            <option value="Barang Tidak Sesuai Pesanan">Salah Kirim Model / Warna</option>
                            <option value="Kualitas Tidak Sesuai Ekspektasi">Kualitas Bahan Tidak Sesuai</option>
                            <option value="Lainnya">Alasan Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold uppercase tracking-wider text-slate-600 mb-1.5">Foto Bukti Barang (Opsional)</label>
                        <input type="file" name="bukti_foto" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-50 text-[11px]">
                    </div>
                </div>

                <div>
                    <label class="block font-bold uppercase tracking-wider text-slate-600 mb-1.5">Keterangan Tambahan</label>
                    <textarea name="deskripsi" x-model="returnForm.deskripsi" rows="2" placeholder="Jelaskan kendala produk yang diterima..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300"></textarea>
                </div>

                {{-- 3. Pilih Metode Pengembalian Dana (Bank / E-Wallet / Poin Belanja) --}}
                <div class="space-y-3">
                    <label class="block font-bold uppercase tracking-wider text-slate-600">3. Pilih Metode Pengembalian Dana <span class="text-rose-500">*</span></label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        {{-- Opsi A: Transfer Bank --}}
                        <label class="p-3.5 rounded-2xl border-2 cursor-pointer transition flex flex-col gap-1"
                               :class="returnForm.metode_refund === 'bank' ? 'border-[#2563EB] bg-blue-50/40' : 'border-slate-200 hover:border-slate-300'">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-[#1B2A4A]">🏦 Transfer Bank</span>
                                <input type="radio" name="metode_refund" value="bank" x-model="returnForm.metode_refund" class="text-[#2563EB]">
                            </div>
                            <span class="text-[11px] text-slate-500">BCA, Mandiri, BNI, BRI, dll (1–2 hari kerja)</span>
                        </label>

                        {{-- Opsi B: E-Wallet --}}
                        <label class="p-3.5 rounded-2xl border-2 cursor-pointer transition flex flex-col gap-1"
                               :class="returnForm.metode_refund === 'ewallet' ? 'border-[#2563EB] bg-blue-50/40' : 'border-slate-200 hover:border-slate-300'">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-[#1B2A4A]">📱 E-Wallet</span>
                                <input type="radio" name="metode_refund" value="ewallet" x-model="returnForm.metode_refund" class="text-[#2563EB]">
                            </div>
                            <span class="text-[11px] text-slate-500">GoPay, OVO, DANA, ShopeePay, LinkAja</span>
                        </label>

                        {{-- Opsi C: Poin Belanja FERVENT --}}
                        <label class="p-3.5 rounded-2xl border-2 cursor-pointer transition flex flex-col gap-1"
                               :class="returnForm.metode_refund === 'poin' ? 'border-amber-500 bg-amber-50/60' : 'border-slate-200 hover:border-slate-300'">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-[#1B2A4A]">🪙 Poin Belanja</span>
                                <input type="radio" name="metode_refund" value="poin" x-model="returnForm.metode_refund" class="text-amber-600">
                            </div>
                            <span class="text-[11px] text-amber-800 font-semibold">1 Poin = Rp1 • Langsung bisa dibelanjakan lagi!</span>
                        </label>
                    </div>

                    {{-- Sub-form Bank --}}
                    <div x-show="returnForm.metode_refund === 'bank'" x-transition class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nama Bank <span class="text-rose-500">*</span></label>
                            <select name="tujuan_penyedia" x-model="returnForm.tujuan_penyedia" :disabled="returnForm.metode_refund !== 'bank'" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                                <option value="BCA">BCA</option>
                                <option value="Mandiri">Bank Mandiri</option>
                                <option value="BNI">BNI</option>
                                <option value="BRI">BRI</option>
                                <option value="CIMB Niaga">CIMB Niaga</option>
                                <option value="Permata">Permata Bank</option>
                                <option value="BSI">Bank Syariah Indonesia (BSI)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nomor Rekening <span class="text-rose-500">*</span></label>
                            <input type="text" name="tujuan_nomor" x-model="returnForm.tujuan_nomor" :disabled="returnForm.metode_refund !== 'bank'" required placeholder="Contoh: 8270192837" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nama Pemilik Rekening <span class="text-rose-500">*</span></label>
                            <input type="text" name="tujuan_nama" x-model="returnForm.tujuan_nama" :disabled="returnForm.metode_refund !== 'bank'" required placeholder="Sesuai buku tabungan" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                        </div>
                    </div>

                    {{-- Sub-form E-Wallet --}}
                    <div x-show="returnForm.metode_refund === 'ewallet'" x-transition class="p-4 rounded-2xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Pilih E-Wallet <span class="text-rose-500">*</span></label>
                            <select name="tujuan_penyedia" x-model="returnForm.tujuan_penyedia" :disabled="returnForm.metode_refund !== 'ewallet'" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                                <option value="GoPay">GoPay</option>
                                <option value="OVO">OVO</option>
                                <option value="DANA">DANA</option>
                                <option value="ShopeePay">ShopeePay</option>
                                <option value="LinkAja">LinkAja</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nomor HP E-Wallet <span class="text-rose-500">*</span></label>
                            <input type="text" name="tujuan_nomor" x-model="returnForm.tujuan_nomor" :disabled="returnForm.metode_refund !== 'ewallet'" required placeholder="0812xxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nama Akun E-Wallet <span class="text-rose-500">*</span></label>
                            <input type="text" name="tujuan_nama" x-model="returnForm.tujuan_nama" :disabled="returnForm.metode_refund !== 'ewallet'" required placeholder="Nama terdaftar di aplikasi" class="w-full px-3 py-2 rounded-xl border border-slate-300">
                        </div>
                    </div>

                    {{-- Sub-info Poin Belanja --}}
                    <div x-show="returnForm.metode_refund === 'poin'" x-transition class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-[#1B2A4A]">Pengembalian Instan ke Poin Belanja FERVENT</p>
                            <p class="text-[11px] text-amber-900 mt-0.5">Nilai <strong>1 Poin = Rp1</strong> tanpa biaya admin. Setelah retur disetujui, poin otomatis masuk ke akun Anda dan bisa langsung digunakan saat checkout.</p>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-white border border-amber-300 font-black text-amber-700 shrink-0"
                              x-text="estimatedRefundAmount.toLocaleString('id-ID') + ' Poin'"></span>
                    </div>
                </div>

                {{-- Estimasi Nilai Pengembalian --}}
                <div class="p-4 rounded-2xl bg-[#1B2A4A] text-white flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase tracking-wider text-slate-300 block">Estimasi Dana / Poin yang Dikembalikan</span>
                        <span class="text-lg font-black" x-text="'Rp' + estimatedRefundAmount.toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="returnModalOpen = false" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold cursor-pointer">Batal</button>
                        <button type="submit" :disabled="returnForm.selectedItemIds.length === 0" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 disabled:opacity-40 text-white font-bold uppercase tracking-wider cursor-pointer shadow-md">
                            Kirim Pengajuan Retur
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- MODAL INTERAKTIF: BERI ULASAN PRODUK (1 ULASAN / PRODUK)  --}}
    {{-- ========================================================= --}}
    <div
        x-show="reviewModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
        @click.self="reviewModalOpen = false"
        @keydown.escape.window="reviewModalOpen = false"
    >
        <div
            x-show="reviewModalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="bg-white rounded-3xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden my-8"
        >
            <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-[#1B2A4A] to-[#243B66] text-white flex items-start justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-amber-300 block">Pembeli Terverifikasi</span>
                    <h3 class="text-lg font-extrabold mt-0.5">Beri Ulasan Produk</h3>
                    <p class="text-xs text-slate-300 mt-0.5" x-text="reviewItem?.name || ''"></p>
                </div>
                <button type="button" @click="reviewModalOpen = false" class="p-1.5 rounded-full hover:bg-white/10 text-slate-200">&times;</button>
            </div>

            <form
                x-if="reviewItem && reviewItem.produk_id"
                :action="`/products/${reviewItem.produk_id}/reviews`"
                method="POST"
                class="p-6 space-y-5 text-xs"
            >
                @csrf
                <input type="hidden" name="redirect_to" value="profile">
                <input type="hidden" name="rating" :value="reviewForm.rating">

                <div>
                    <label class="block font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Rating Bintang (1–5) <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-center gap-2">
                        @for($star = 1; $star <= 5; $star++)
                            <button
                                type="button"
                                @click="reviewForm.rating = {{ $star }}"
                                class="p-2 rounded-xl border transition cursor-pointer"
                                :class="reviewForm.rating >= {{ $star }} ? 'border-amber-300 bg-amber-50 text-amber-400' : 'border-slate-200 bg-white text-slate-300 hover:text-amber-300'"
                            >
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </button>
                        @endfor
                        <span class="font-bold text-slate-700 ml-2" x-text="reviewForm.rating + ' / 5 Bintang'"></span>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="profile_review_komentar" class="font-bold uppercase tracking-wider text-slate-600">
                            Komentar (Opsional)
                        </label>
                        <span class="font-mono text-[11px] text-slate-400">
                            <span x-text="(reviewForm.komentar || '').length"></span>/500 karakter
                        </span>
                    </div>
                    <textarea
                        id="profile_review_komentar"
                        name="komentar"
                        rows="3"
                        maxlength="500"
                        x-model="reviewForm.komentar"
                        placeholder="Bagikan pengalaman Anda mengenai produk ini (maksimal 500 karakter)..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-slate-800 focus:border-[#1B2A4A] focus:ring-[#1B2A4A]"
                    ></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="reviewModalOpen = false" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1B2A4A] hover:bg-[#243B66] text-white font-bold uppercase tracking-wider cursor-pointer shadow-md">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function profileApp() {
        return {
            activeTab: new URLSearchParams(window.location.search).get('tab') || 'orders',
            orderFilter: 'all',
            trackingModalOpen: false,
            selectedOrderForTracking: null,
            returnModalOpen: false,
            returnOrder: null,
            returnForm: {
                alasan: 'Ukuran Tidak Sesuai',
                deskripsi: '',
                metode_refund: 'bank',
                tujuan_penyedia: 'BCA',
                tujuan_nomor: '',
                tujuan_nama: '{{ auth()->check() ? addslashes(auth()->user()->name) : '' }}',
                selectedItemIds: [],
            },
            reviewModalOpen: false,
            reviewItem: null,
            reviewForm: {
                rating: 5,
                komentar: '',
            },
            editAddressMode: false,
            editAccountMode: false,
            toastMessage: '',
            showToast: false,

            user: {
                fullName: '{{ auth()->check() ? auth()->user()->name : 'Jessica Pratama' }}',
                email: '{{ auth()->check() ? auth()->user()->email : 'jessica@fervent.com' }}',
                phone: '{{ auth()->check() && !empty(auth()->user()->nomor_telepon) ? auth()->user()->nomor_telepon : '0812-3456-7890' }}',
                memberTier: '{{ auth()->check() && auth()->user()->role === "admin" ? "FERVENT Administrator" : "FERVENT VIP Black Tier" }}',
                joinedDate: '{{ auth()->check() && auth()->user()->created_at ? auth()->user()->created_at->translatedFormat("F Y") : "Januari 2025" }}',
                poinReward: {{ auth()->check() ? (int) (auth()->user()->poin_reward ?? 0) : 0 }}
            },

            addresses: @json($userAddresses ?? []),
            selectedAddressIndex: 0,
            addressModalMode: null,
            addressModalOpen: false,

            // Master data wilayah untuk cascading dropdown
            provinceList: [],
            regencyList: [],
            districtList: [],
            postalList: [],
            selectedProvKode: '',
            selectedRegKode: '',
            selectedDistKode: '',

            // Leaflet map instance
            leafletMap: null,
            leafletMarker: null,

            editAddressForm: {},
            editAccountForm: {},

            orders: @json($formattedOrders ?? []),

            async init() {
                // [PRESENTASI - HINDARI MEMORY LEAK] Watcher ditaruh di init() agar terdaftar 1x saja, bukan saat modal dibuka berulang
                // Inisialisasi daftar alamat
                if (this.addresses.length > 0) {
                    const idx = this.addresses.findIndex(a => a.is_utama);
                    this.selectedAddressIndex = idx !== -1 ? idx : 0;
                }

                // Muat master provinsi
                await this.fetchProvinces();

                this.$watch('returnForm.metode_refund', (val) => {
                    if (val === 'bank' && !['BCA', 'Mandiri', 'BNI', 'BRI', 'CIMB Niaga', 'Permata', 'BSI'].includes(this.returnForm.tujuan_penyedia)) {
                        this.returnForm.tujuan_penyedia = 'BCA';
                    } else if (val === 'ewallet' && !['GoPay', 'OVO', 'DANA', 'ShopeePay', 'LinkAja'].includes(this.returnForm.tujuan_penyedia)) {
                        this.returnForm.tujuan_penyedia = 'GoPay';
                    }
                });

                // Muat data user dari localStorage jika ada
                try {
                    const storedUser = localStorage.getItem('fervent_current_user');
                    if (storedUser) {
                        const parsed = JSON.parse(storedUser);
                        if (parsed.fullName) this.user.fullName = parsed.fullName;
                        if (parsed.email) this.user.email = parsed.email;
                        if (parsed.phone) this.user.phone = parsed.phone;
                    }
                } catch (e) {}

                this.editAccountForm = JSON.parse(JSON.stringify(this.user));
            },

            async fetchProvinces() {
                try {
                    const res = await fetch('/api/wilayah/provinces');
                    const json = await res.json();
                    if (json.status === 'success') {
                        this.provinceList = json.data;
                    }
                } catch (e) {
                    console.error('Gagal mengambil data provinsi:', e);
                }
            },

            async onProvinceChange() {
                const prov = this.provinceList.find(p => p.kode === this.selectedProvKode);
                this.editAddressForm.provinsi = prov ? prov.nama : '';
                this.selectedRegKode = '';
                this.selectedDistKode = '';
                this.regencyList = [];
                this.districtList = [];
                this.editAddressForm.kota = '';
                this.editAddressForm.kecamatan = '';
                this.editAddressForm.kode_pos = '';

                if (!this.selectedProvKode) return;

                try {
                    const res = await fetch(`/api/wilayah/regencies?prov_kode=${this.selectedProvKode}`);
                    const json = await res.json();
                    if (json.status === 'success') {
                        this.regencyList = json.data;
                    }
                } catch (e) {
                    console.error('Gagal mengambil data kota/kabupaten:', e);
                }
            },

            async onRegencyChange() {
                const reg = this.regencyList.find(r => r.kode === this.selectedRegKode);
                this.editAddressForm.kota = reg ? reg.nama : '';
                this.selectedDistKode = '';
                this.districtList = [];
                this.editAddressForm.kecamatan = '';
                this.editAddressForm.kode_pos = '';

                if (!this.selectedRegKode) return;

                try {
                    const res = await fetch(`/api/wilayah/districts?reg_kode=${this.selectedRegKode}`);
                    const json = await res.json();
                    if (json.status === 'success') {
                        this.districtList = json.data;
                    }
                } catch (e) {
                    console.error('Gagal mengambil data kecamatan:', e);
                }
            },

            async onDistrictChange() {
                const dist = this.districtList.find(d => d.kode === this.selectedDistKode);
                this.editAddressForm.kecamatan = dist ? dist.nama : '';
                this.postalList = [];
                this.editAddressForm.kode_pos = '';

                if (!this.selectedDistKode) return;

                try {
                    const res = await fetch(`/api/wilayah/postal-code?dist_kode=${this.selectedDistKode}`);
                    const json = await res.json();
                    if (json.status === 'success') {
                        this.postalList = json.data || [];
                        this.editAddressForm.kode_pos = json.default_code || (this.postalList[0] ? this.postalList[0].code : '');
                    }
                } catch (e) {
                    console.error('Gagal mengambil kode pos:', e);
                }
            },

            initMap(lat = -6.9904, lng = 110.4229) {
                this.$nextTick(() => {
                    const container = document.getElementById('modal-address-map');
                    if (!container) return;

                    if (this.leafletMap) {
                        this.leafletMap.remove();
                        this.leafletMap = null;
                    }

                    this.leafletMap = L.map(container).setView([lat, lng], 14);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 19
                    }).addTo(this.leafletMap);

                    this.leafletMarker = L.marker([lat, lng], { draggable: true }).addTo(this.leafletMap);

                    // Saat marker digeser user
                    this.leafletMarker.on('dragend', (event) => {
                        const position = event.target.getLatLng();
                        const formatted = `${position.lat.toFixed(5)}, ${position.lng.toFixed(5)}`;
                        this.editAddressForm.koordinat_gps = formatted;
                        this.triggerToast(`Titik koordinat diperbarui: ${formatted}`);
                    });

                    // Saat peta diklik user
                    this.leafletMap.on('click', (event) => {
                        const position = event.latlng;
                        this.leafletMarker.setLatLng(position);
                        const formatted = `${position.lat.toFixed(5)}, ${position.lng.toFixed(5)}`;
                        this.editAddressForm.koordinat_gps = formatted;
                        this.triggerToast(`Titik pin dipindahkan: ${formatted}`);
                    });

                    setTimeout(() => {
                        this.leafletMap.invalidateSize();
                    }, 250);
                });
            },

            onCoordinateInput(val) {
                if (!val) return;
                // Cek jika user mem-paste link Google Maps
                let lat = null, lng = null;

                // Match @lat,lng misal https://www.google.com/maps/.../@-6.9904,110.4229,15z
                const urlMatch = val.match(/@(-?\d+\.\d+),(-?\d+\.\d+)/);
                if (urlMatch) {
                    lat = parseFloat(urlMatch[1]);
                    lng = parseFloat(urlMatch[2]);
                    this.editAddressForm.koordinat_gps = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                } else {
                    // Match format "-6.9904, 110.4229"
                    const coordMatch = val.match(/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
                    if (coordMatch) {
                        lat = parseFloat(coordMatch[1]);
                        lng = parseFloat(coordMatch[2]);
                    }
                }

                if (lat !== null && lng !== null && this.leafletMap && this.leafletMarker) {
                    this.leafletMarker.setLatLng([lat, lng]);
                    this.leafletMap.setView([lat, lng], 15);
                    this.triggerToast(`Koordinat Google Maps terdeteksi (${lat.toFixed(4)}, ${lng.toFixed(4)})`);
                }
            },

            triggerToast(msg) {
                this.toastMessage = msg;
                this.showToast = true;
                setTimeout(() => {
                    this.showToast = false;
                }, 3500);
            },

            get activeAddress() {
                return this.addresses[this.selectedAddressIndex] || {
                    label: 'Rumah Utama',
                    nama_penerima: this.user.fullName,
                    nomor_telepon: this.user.phone,
                    provinsi: 'Jawa Tengah',
                    kota: 'Semarang',
                    kecamatan: 'Semarang Tengah',
                    kode_pos: '50135',
                    alamat_lengkap: 'Belum ada alamat',
                    catatan_patokan: '-',
                    koordinat_gps: '-6.9904, 110.4229',
                    is_utama: true
                };
            },

            async openAddAddress() {
                if (this.addresses.length >= 3) {
                    alert('Batas maksimal tercapai. Setiap akun hanya dapat menyimpan maksimal 3 alamat (1 alamat utama dan 2 alternatif).');
                    return;
                }
                this.addressModalMode = 'create';
                this.selectedProvKode = '33'; // Default Jawa Tengah
                this.selectedRegKode = '';
                this.selectedDistKode = '';
                this.regencyList = [];
                this.districtList = [];

                this.editAddressForm = {
                    id_alamat: null,
                    label: 'Alamat ' + (this.addresses.length + 1),
                    nama_penerima: this.user.fullName,
                    nomor_telepon: this.user.phone,
                    provinsi: 'Jawa Tengah',
                    kota: '',
                    kecamatan: '',
                    kode_pos: '',
                    alamat_lengkap: '',
                    catatan_patokan: '',
                    koordinat_gps: '-6.9904, 110.4229',
                    is_utama: this.addresses.length === 0
                };

                await this.onProvinceChange();
                this.addressModalOpen = true;
                this.initMap(-6.9904, 110.4229);
            },

            async openEditAddress(addr) {
                this.addressModalMode = 'edit';
                this.editAddressForm = JSON.parse(JSON.stringify(addr));

                // Cocokkan provinsi
                const prov = this.provinceList.find(p => p.nama.toLowerCase() === (addr.provinsi || '').toLowerCase());
                this.selectedProvKode = prov ? prov.kode : '';

                if (this.selectedProvKode) {
                    const resReg = await fetch(`/api/wilayah/regencies?prov_kode=${this.selectedProvKode}`);
                    const jsonReg = await resReg.json();
                    if (jsonReg.status === 'success') {
                        this.regencyList = jsonReg.data;
                        const reg = this.regencyList.find(r => r.nama.toLowerCase() === (addr.kota || '').toLowerCase());
                        this.selectedRegKode = reg ? reg.kode : '';

                        if (this.selectedRegKode) {
                            const resDist = await fetch(`/api/wilayah/districts?reg_kode=${this.selectedRegKode}`);
                            const jsonDist = await resDist.json();
                            if (jsonDist.status === 'success') {
                                this.districtList = jsonDist.data;
                                const dist = this.districtList.find(d => d.nama.toLowerCase() === (addr.kecamatan || '').toLowerCase());
                                this.selectedDistKode = dist ? dist.kode : '';

                                if (this.selectedDistKode) {
                                    const resPost = await fetch(`/api/wilayah/postal-code?dist_kode=${this.selectedDistKode}`);
                                    const jsonPost = await resPost.json();
                                    if (jsonPost.status === 'success') {
                                        this.postalList = jsonPost.data || [];
                                    }
                                }
                            }
                        }
                    }
                }

                this.addressModalOpen = true;

                // Parse koordinat atau default Semarang
                let lat = -6.9904, lng = 110.4229;
                if (addr.koordinat_gps) {
                    const parts = addr.koordinat_gps.split(',');
                    if (parts.length === 2 && !isNaN(parseFloat(parts[0])) && !isNaN(parseFloat(parts[1]))) {
                        lat = parseFloat(parts[0]);
                        lng = parseFloat(parts[1]);
                    }
                }
                this.initMap(lat, lng);
            },

            async submitAddressForm() {
                if (!this.editAddressForm.nama_penerima || !this.editAddressForm.alamat_lengkap || !this.editAddressForm.kota) {
                    alert('Harap lengkapi nama penerima, kota, dan alamat jalan.');
                    return;
                }

                const isEdit = this.addressModalMode === 'edit';
                const url = isEdit ? `/alamat-pengiriman/${this.editAddressForm.id_alamat}` : '/alamat-pengiriman';
                const method = isEdit ? 'PUT' : 'POST';

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            ...this.editAddressForm,
                            _method: method
                        })
                    });

                    const json = await res.json();
                    if (res.ok && json.success) {
                        if (isEdit) {
                            const idx = this.addresses.findIndex(a => a.id_alamat === json.data.id_alamat);
                            if (idx !== -1) this.addresses[idx] = json.data;
                        } else {
                            this.addresses.push(json.data);
                        }

                        if (json.data.is_utama) {
                            this.addresses.forEach(a => {
                                if (a.id_alamat !== json.data.id_alamat) a.is_utama = false;
                            });
                        }

                        this.addressModalOpen = false;
                        this.triggerToast(json.message);
                    } else {
                        alert(json.message || 'Gagal menyimpan alamat.');
                    }
                } catch (e) {
                    alert('Terjadi kesalahan jaringan.');
                }
            },

            async setAsPrimary(addr) {
                try {
                    const res = await fetch(`/alamat-pengiriman/${addr.id_alamat}/utama`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    const json = await res.json();
                    if (res.ok && json.success) {
                        this.addresses.forEach(a => {
                            a.is_utama = (a.id_alamat === addr.id_alamat);
                        });
                        this.triggerToast('Alamat utama berhasil ditetapkan.');
                    }
                } catch (e) {
                    alert('Gagal menetapkan alamat utama.');
                }
            },

            async deleteAddress(addr) {
                if (this.addresses.length <= 1) {
                    alert('Anda wajib memiliki minimal 1 alamat utama pengiriman. Alamat ini tidak dapat dihapus.');
                    return;
                }

                if (!confirm(`Hapus alamat '${addr.label}'?`)) return;

                try {
                    const res = await fetch(`/alamat-pengiriman/${addr.id_alamat}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ _method: 'DELETE' })
                    });

                    const json = await res.json();
                    if (res.ok && json.success) {
                        this.addresses = this.addresses.filter(a => a.id_alamat !== addr.id_alamat);
                        if (this.selectedAddressIndex >= this.addresses.length) {
                            this.selectedAddressIndex = 0;
                        }
                        this.triggerToast('Alamat berhasil dihapus.');
                    } else {
                        alert(json.message || 'Gagal menghapus alamat.');
                    }
                } catch (e) {
                    alert('Terjadi kesalahan jaringan.');
                }
            },

            detectCurrentGPS() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            const lat = pos.coords.latitude;
                            const lng = pos.coords.longitude;
                            const formatted = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                            this.editAddressForm.koordinat_gps = formatted;
                            if (this.leafletMap && this.leafletMarker) {
                                this.leafletMarker.setLatLng([lat, lng]);
                                this.leafletMap.setView([lat, lng], 16);
                            }
                            this.triggerToast(`GPS berhasil disinkronkan (${lat.toFixed(4)}, ${lng.toFixed(4)})`);
                        },
                        (err) => {
                            const lat = -6.9904, lng = 110.4229;
                            this.editAddressForm.koordinat_gps = '-6.9904, 110.4229';
                            if (this.leafletMap && this.leafletMarker) {
                                this.leafletMarker.setLatLng([lat, lng]);
                                this.leafletMap.setView([lat, lng], 14);
                            }
                            this.triggerToast('Lokasi GPS disimulasikan Semarang (-6.9904, 110.4229)');
                        }
                    );
                } else {
                    const lat = -6.9904, lng = 110.4229;
                    this.editAddressForm.koordinat_gps = '-6.9904, 110.4229';
                    if (this.leafletMap && this.leafletMarker) {
                        this.leafletMarker.setLatLng([lat, lng]);
                        this.leafletMap.setView([lat, lng], 14);
                    }
                    this.triggerToast('Lokasi GPS disimulasikan Semarang (-6.9904, 110.4229)');
                }
            },

            saveAccount() {
                this.user.fullName = this.editAccountForm.fullName;
                this.user.phone = this.editAccountForm.phone;
                try {
                    localStorage.setItem('fervent_current_user', JSON.stringify({
                        email: this.user.email,
                        fullName: this.user.fullName,
                        phone: this.user.phone,
                        updatedAt: new Date().toISOString()
                    }));
                } catch(e) {}
                this.editAccountMode = false;
                this.triggerToast('Informasi profil berhasil diperbarui!');
            },

            openTracking(order) {
                this.selectedOrderForTracking = order;
                this.trackingModalOpen = true;
            },

            openReturnModal(order) {
                this.returnOrder = order;
                this.returnForm = {
                    alasan: 'Ukuran Tidak Sesuai',
                    deskripsi: '',
                    metode_refund: 'bank',
                    tujuan_penyedia: 'BCA',
                    tujuan_nomor: '',
                    tujuan_nama: this.user.fullName || '',
                    selectedItemIds: (order.items || []).map(i => i.detail_id),
                };
                this.returnModalOpen = true;
            },

            openReviewModal(item) {
                this.reviewItem = item;
                this.reviewForm = {
                    rating: 5,
                    komentar: '',
                };
                this.reviewModalOpen = true;
            },

            toggleReturnItem(detailId) {
                const idx = this.returnForm.selectedItemIds.indexOf(detailId);
                if (idx > -1) {
                    this.returnForm.selectedItemIds.splice(idx, 1);
                } else {
                    this.returnForm.selectedItemIds.push(detailId);
                }
            },

            get estimatedRefundAmount() {
                if (!this.returnOrder) return 0;
                const items = this.returnOrder.items || [];
                const totalSub = items.reduce((s, i) => s + Number(i.subtotal || 0), 0);
                const selectedSub = items
                    .filter(i => this.returnForm.selectedItemIds.includes(i.detail_id))
                    .reduce((s, i) => s + Number(i.subtotal || 0), 0);
                const maxRef = Number(this.returnOrder.maxRefundable || this.returnOrder.total || 0);
                if (totalSub <= 0) return Math.round(maxRef);
                return Math.round(maxRef * Math.min(1, selectedSub / totalSub));
            },

            async confirmOrderReceived(order) {
                if (!confirm(`Konfirmasi bahwa pesanan ${order.kode_pesanan} sudah diterima?`)) return;
                try {
                    const res = await fetch(`/orders/${order.id}/confirm-received`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                    });
                    const json = await res.json();
                    if (res.ok && json.success) {
                        window.location.reload();
                    } else {
                        alert(json.message || 'Gagal mengonfirmasi penerimaan pesanan.');
                    }
                } catch (e) {
                    alert('Terjadi kesalahan jaringan.');
                }
            },

            get filteredOrders() {
                if (this.orderFilter === 'all') {
                    return this.orders;
                }
                return this.orders.filter(o => o.status === this.orderFilter);
            }
        };
    }
</script>
@endpush

