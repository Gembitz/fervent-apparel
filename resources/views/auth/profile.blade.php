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

                {{-- Action: Quick Stats & Logout --}}
                <div class="flex flex-wrap items-center gap-3 sm:gap-4 w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-white/10">
                    <div class="px-4 py-2.5 bg-white/5 rounded-2xl border border-white/10 text-center flex-1 md:flex-none">
                        <span class="block text-lg font-bold text-blue-200">1</span>
                        <span class="text-[10px] text-white/60 tracking-wider uppercase">Dalam Pengiriman</span>
                    </div>
                    <div class="px-4 py-2.5 bg-white/5 rounded-2xl border border-white/10 text-center flex-1 md:flex-none">
                        <span class="block text-lg font-bold text-white">2</span>
                        <span class="text-[10px] text-white/60 tracking-wider uppercase">Selesai Terbeli</span>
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
                      :class="activeTab === 'orders' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-700'">
                    3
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
        {{-- TAB 1: PESANAN SAYA (DALAM PENGIRIMAN & SUDAH TERBELI)    --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'orders'" x-cloak class="space-y-6">

            {{-- Filter Sub-Kategori Pesanan --}}
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="orderFilter = 'all'"
                        class="px-4 py-1.5 rounded-xl text-xs font-semibold transition"
                        :class="orderFilter === 'all' ? 'bg-[#1B2A4A] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        Semua Pesanan (3)
                    </button>
                    <button
                        type="button"
                        @click="orderFilter = 'shipping'"
                        class="px-4 py-1.5 rounded-xl text-xs font-semibold transition flex items-center gap-1.5"
                        :class="orderFilter === 'shipping' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100'"
                    >
                        <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse" x-show="orderFilter !== 'shipping'"></span>
                        <span>Dalam Pengiriman (1)</span>
                    </button>
                    <button
                        type="button"
                        @click="orderFilter = 'delivered'"
                        class="px-4 py-1.5 rounded-xl text-xs font-semibold transition"
                        :class="orderFilter === 'delivered' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
                    >
                        Selesai / Terbeli (2)
                    </button>
                </div>

                <p class="text-xs text-slate-500">
                    Menampilkan <strong class="text-slate-800" x-text="filteredOrders.length"></strong> transaksi
                </p>
            </div>

            {{-- Order List Cards --}}
            <div class="space-y-6">
                <template x-for="order in filteredOrders" :key="order.id">
                    <div class="bg-white rounded-3xl p-5 sm:p-7 shadow-sm border border-slate-200/80 transition hover:shadow-md">

                        {{-- Card Header: Invoice & Status --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-sm sm:text-base text-[#1B2A4A]" x-text="'No. Pesanan: #' + order.id"></span>
                                <span class="text-xs text-slate-400" x-text="'&bull; ' + order.date"></span>
                            </div>

                            {{-- Status Badge --}}
                            <div>
                                <template x-if="order.status === 'shipping'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                        <span>Dalam Pengiriman</span>
                                    </span>
                                </template>
                                <template x-if="order.status === 'delivered'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Selesai / Terbeli</span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Section Khusus Pengiriman (Jika Order Sedang Dikirim) --}}
                        <template x-if="order.status === 'shipping'">
                            <div class="my-4 p-4 rounded-2xl bg-gradient-to-r from-blue-50/60 to-indigo-50/40 border border-blue-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                        <span class="text-xs font-bold text-blue-900" x-text="order.courier"></span>
                                        <span class="text-[11px] font-mono text-blue-700 bg-white px-2 py-0.5 rounded-md border border-blue-200" x-text="order.trackingNumber"></span>
                                    </div>
                                    <p class="text-xs text-blue-800" x-text="'Estimasi Tiba: ' + order.estimatedArrival"></p>
                                </div>
                                <button
                                    type="button"
                                    @click="openTracking(order)"
                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold transition shrink-0 shadow-xs"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                    <span>Lacak Perjalanan Paket</span>
                                </button>
                            </div>
                        </template>

                        {{-- Item Produk dalam Pesanan --}}
                        <div class="divide-y divide-slate-100 my-4">
                            <template x-for="(item, idx) in order.items" :key="idx">
                                <div class="py-3.5 flex items-center gap-4">
                                    <img :src="item.image" :alt="item.name" class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-xl border border-slate-200 shrink-0">
                                    <div class="flex-grow min-w-0">
                                        <h4 class="font-bold text-xs sm:text-sm text-[#1B2A4A] truncate" x-text="item.name"></h4>
                                        <p class="text-[11px] text-slate-400 mt-0.5" x-text="item.category"></p>
                                        <div class="flex flex-wrap items-center gap-2 mt-1 text-[11px] text-slate-500">
                                            <span>Warna: <strong class="text-slate-700" x-text="item.color"></strong></span>
                                            <span>&bull;</span>
                                            <span>Ukuran: <strong class="text-slate-700" x-text="item.size"></strong></span>
                                            <span>&bull;</span>
                                            <span>Jumlah: <strong class="text-slate-700" x-text="item.qty + 'x'"></strong></span>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-bold text-xs sm:text-sm text-[#1B2A4A]" x-text="item.priceFormatted"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Card Footer: Total & Actions --}}
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="text-xs text-slate-400 block">Total Pembayaran:</span>
                                <span class="text-lg font-black text-[#1B2A4A]" x-text="order.totalFormatted"></span>
                                <span class="text-[11px] text-slate-500 block" x-text="'Metode: ' + order.paymentMethod"></span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                <template x-if="order.status === 'shipping'">
                                    <div class="flex gap-2 w-full sm:w-auto">
                                        <button
                                            type="button"
                                            @click="openTracking(order)"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold rounded-xl transition shadow-xs"
                                        >
                                            Rincian Pengiriman
                                        </button>
                                        <a
                                            href="https://wa.me/6281123456789"
                                            target="_blank"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition text-center"
                                        >
                                            Hubungi Kurir
                                        </a>
                                    </div>
                                </template>

                                <template x-if="order.status === 'delivered'">
                                    <div class="flex gap-2 w-full sm:w-auto">
                                        <a
                                            href="{{ route('products.index') }}"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold rounded-xl transition text-center shadow-xs"
                                        >
                                            Beli Lagi
                                        </a>
                                        <button
                                            type="button"
                                            @click="triggerToast('Invoice pesanan #' + order.id + ' siap diunduh!')"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl transition"
                                        >
                                            Unduh Invoice
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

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
            editAddressMode: false,
            editAccountMode: false,
            toastMessage: '',
            showToast: false,

            user: {
                fullName: '{{ auth()->check() ? auth()->user()->name : 'Jessica Pratama' }}',
                email: '{{ auth()->check() ? auth()->user()->email : 'jessica@fervent.com' }}',
                phone: '{{ auth()->check() && !empty(auth()->user()->nomor_telepon) ? auth()->user()->nomor_telepon : '0812-3456-7890' }}',
                memberTier: '{{ auth()->check() && auth()->user()->role === "admin" ? "FERVENT Administrator" : "FERVENT VIP Black Tier" }}',
                joinedDate: '{{ auth()->check() && auth()->user()->created_at ? auth()->user()->created_at->translatedFormat("F Y") : "Januari 2025" }}'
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

            orders: [
                {
                    id: 'FRV-892410',
                    date: '08 Nov 2026, 14:30 WIB',
                    status: 'shipping',
                    statusLabel: 'Dalam Pengiriman',
                    courier: 'JNE Express VIP (Reguler)',
                    trackingNumber: 'JNE-88291048123',
                    estimatedArrival: 'Besok, 10 Nov 2026 (Estimasi 12:00 - 17:00 WIB)',
                    totalFormatted: 'Rp1.548.000',
                    shippingFee: 'Gratis (Voucher VIP)',
                    paymentMethod: 'BCA Virtual Account (Lunas)',
                    items: [
                        {
                            name: 'Fervent Tech-Pocket Oversized Hoodie',
                            category: 'Men / Outerwear',
                            color: 'Charcoal Black',
                            size: 'L',
                            qty: 1,
                            priceFormatted: 'Rp899.000',
                            image: 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=300&q=80'
                        },
                        {
                            name: 'Fervent Minimalist Pleated Trousers',
                            category: 'Women / Pants',
                            color: 'Sand Beige',
                            size: '32',
                            qty: 1,
                            priceFormatted: 'Rp649.000',
                            image: 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=300&q=80'
                        }
                    ],
                    timeline: [
                        { time: '09 Nov 2026 - 09:30 WIB', text: 'Paket sedang dibawa oleh kurir menuju alamat penerima.', active: true },
                        { time: '09 Nov 2026 - 04:15 WIB', text: 'Paket telah tiba di Jakarta Selatan Sorting Center Hub.', active: true },
                        { time: '08 Nov 2026 - 21:00 WIB', text: 'Paket diberangkatkan dari Warehouse Pusat Bandung.', active: true },
                        { time: '08 Nov 2026 - 18:00 WIB', text: 'Paket selesai dikemas dan siap diserahkan ke kurir JNE.', active: true },
                        { time: '08 Nov 2026 - 14:35 WIB', text: 'Pembayaran pesanan terkonfirmasi otomatis.', active: true },
                        { time: '08 Nov 2026 - 14:30 WIB', text: 'Pesanan berhasil dibuat di FERVENT APPAREL.', active: true }
                    ]
                },
                {
                    id: 'FRV-739102',
                    date: '24 Okt 2026, 11:15 WIB',
                    deliveredDate: '27 Okt 2026, 15:40 WIB',
                    status: 'delivered',
                    statusLabel: 'Selesai / Terbeli',
                    courier: 'SiCepat Cargo Express',
                    trackingNumber: 'SCP-0019284711',
                    totalFormatted: 'Rp1.948.000',
                    shippingFee: 'Gratis',
                    paymentMethod: 'QRIS Gopay (Lunas)',
                    items: [
                        {
                            name: 'Fervent Heavyweight Raw Cut Tee',
                            category: 'Unisex / T-Shirt',
                            color: 'Vintage White',
                            size: 'M',
                            qty: 2,
                            priceFormatted: 'Rp598.000',
                            image: 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=300&q=80'
                        },
                        {
                            name: 'Fervent Tailored Wool Trench Coat',
                            category: 'Luxury Collection',
                            color: 'Midnight Navy',
                            size: 'L',
                            qty: 1,
                            priceFormatted: 'Rp1.450.000',
                            image: 'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=300&q=80'
                        }
                    ],
                    timeline: [
                        { time: '27 Okt 2026 - 15:40 WIB', text: 'Paket telah diterima oleh penerima (Jessica).', active: true },
                        { time: '27 Okt 2026 - 09:10 WIB', text: 'Paket sedang dalam perjalanan dengan kurir SiCepat.', active: true },
                        { time: '25 Okt 2026 - 16:00 WIB', text: 'Paket keluar dari Transit Hub Bandung.', active: true },
                        { time: '24 Okt 2026 - 11:15 WIB', text: 'Pesanan berhasil dibuat & diverifikasi.', active: true }
                    ]
                },
                {
                    id: 'FRV-618290',
                    date: '12 Sep 2026, 16:20 WIB',
                    deliveredDate: '15 Sep 2026, 13:10 WIB',
                    status: 'delivered',
                    statusLabel: 'Selesai / Terbeli',
                    courier: 'JNE Express',
                    trackingNumber: 'JNE-710294821',
                    totalFormatted: 'Rp489.000',
                    shippingFee: 'Rp20.000',
                    paymentMethod: 'Bank Transfer Mandiri (Lunas)',
                    items: [
                        {
                            name: 'Fervent Essential Relaxed Shirt',
                            category: 'Men / Casual Shirt',
                            color: 'Deep Charcoal',
                            size: 'M',
                            qty: 1,
                            priceFormatted: 'Rp489.000',
                            image: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=300&q=80'
                        }
                    ]
                }
            ],

            async init() {
                // Inisialisasi daftar alamat
                if (this.addresses.length > 0) {
                    const idx = this.addresses.findIndex(a => a.is_utama);
                    this.selectedAddressIndex = idx !== -1 ? idx : 0;
                }

                // Muat master provinsi
                await this.fetchProvinces();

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

            get filteredOrders() {
                if (this.orderFilter === 'shipping') {
                    return this.orders.filter(o => o.status === 'shipping');
                }
                if (this.orderFilter === 'delivered') {
                    return this.orders.filter(o => o.status === 'delivered');
                }
                return this.orders;
            }
        };
    }
</script>
@endpush

