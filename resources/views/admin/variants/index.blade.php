@extends('admin.layouts.app')

@section('title', 'Pengelolaan Stok & Varian — Admin FERVENT APPAREL')

@section('breadcrumb')
    <a href="{{ url('/admin/products') }}" class="hover:text-[#1B2A4A] transition">Admin</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">Stok & Varian</span>
@endsection

@section('content')
<div x-data="variantStockManager()">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Pengelolaan Stok & Varian</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-blue-100 text-[#2563EB]">
                    SKU Management
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-0.5">Kelola kombinasi warna, ukuran, dan jumlah stok fisik per varian produk.</p>
        </div>
        <div class="flex items-center gap-2">
            <button
                type="button"
                @click="openAddVariantModal()"
                class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-xl transition-all duration-200 shadow-md shadow-blue-500/20 hover:shadow-lg"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Varian Baru
            </button>
            <a
                href="{{ url('/admin/variants/create') }}"
                class="hidden sm:inline-flex items-center gap-1.5 px-3 py-3 border border-slate-200 hover:border-slate-300 text-slate-600 hover:text-[#1B2A4A] rounded-xl text-xs font-semibold bg-white transition"
                title="Buka Form Halaman Penuh"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- QA Interactive Validation Notice Banner --}}
    <div class="bg-gradient-to-r from-blue-50 via-indigo-50/40 to-slate-50 border border-blue-200/80 rounded-2xl p-4 sm:p-5 mb-6 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#2563EB]/10 flex items-center justify-center shrink-0 text-[#2563EB]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]">Kriteria Penerimaan & Validasi Stok (QA Testing)</h3>
                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                        Sistem dilengkapi validasi ketat yang <strong>menolak nilai stok berupa angka negatif (&lt; 0)</strong> baik saat penambahan varian baru maupun pembaruan stok fisik.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 self-start md:self-auto shrink-0">
                <button
                    type="button"
                    @click="testNegativeValidation()"
                    class="text-[11px] font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 shadow-xs"
                    title="Uji coba sistem menolak nilai negatif"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Uji Validasi Angka Negatif (-5)
                </button>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Unit --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Total Stok Fisik</p>
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1" x-text="calculateTotalUnits().toLocaleString('id-ID') + ' pcs'"></p>
                    <p class="text-[11px] font-medium mt-1 text-emerald-600">Unit siap jual</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Total SKU Varian --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Total Varian SKU</p>
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1" x-text="variants.length + ' varian'"></p>
                    <p class="text-[11px] font-medium mt-1 text-slate-500">Kombinasi aktif</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Stok Menipis --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Stok Menipis (&le; 10)</p>
                    <p class="text-2xl font-bold text-amber-500 mt-1" x-text="calculateLowStockCount() + ' SKU'"></p>
                    <p class="text-[11px] font-medium mt-1 text-amber-600">Perlu restock segera</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Stok Habis --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Stok Habis (0)</p>
                    <p class="text-2xl font-bold text-rose-500 mt-1" x-text="calculateOutOfStockCount() + ' SKU'"></p>
                    <p class="text-[11px] font-medium mt-1 text-rose-500">Tidak tersedia di toko</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 mb-6">
        <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3">
            {{-- Search Box --}}
            <div class="flex items-center bg-slate-50 rounded-xl px-3 py-2.5 flex-1 min-w-0 border border-slate-100 focus-within:ring-2 focus-within:ring-[#2563EB]/20 focus-within:bg-white focus-within:border-[#2563EB]/30 transition">
                <svg class="w-4 h-4 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    x-model="searchQuery"
                    placeholder="Cari SKU varian, nama produk, warna, ukuran..."
                    class="bg-transparent text-sm text-slate-700 placeholder-slate-400 outline-none w-full"
                >
            </div>

            {{-- Filter Status Stok --}}
            <select
                x-model="filterStatus"
                class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]/30 focus:bg-white transition cursor-pointer"
            >
                <option value="">Semua Status Stok</option>
                <option value="safe">Stok Aman (&gt; 10)</option>
                <option value="low">Stok Menipis (1 - 10)</option>
                <option value="empty">Stok Habis (0)</option>
            </select>

            {{-- Filter Ukuran --}}
            <select
                x-model="filterSize"
                class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]/30 focus:bg-white transition cursor-pointer"
            >
                <option value="">Semua Ukuran</option>
                <option value="XS">XS</option>
                <option value="S">S</option>
                <option value="M">M</option>
                <option value="L">L</option>
                <option value="XL">XL</option>
                <option value="XXL">XXL</option>
            </select>

            {{-- Reset Filter Button --}}
            <button
                type="button"
                @click="resetFilters()"
                class="px-3 py-2.5 text-xs font-semibold text-slate-500 hover:text-slate-800 border border-slate-200 rounded-xl hover:bg-slate-50 transition shrink-0"
            >
                Reset Filter
            </button>
        </div>
    </div>

    {{-- Variants Stock Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80">
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Produk & SKU Varian</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Varian Warna</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 text-center">Ukuran</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Harga Satuan</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Stok Fisik</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Status</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 text-center">Update Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="item in filteredVariants" :key="item.id_varian">
                        <tr class="hover:bg-slate-50/50 transition group">
                            {{-- Produk & SKU --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/80 flex items-center justify-center shrink-0 text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-sm font-semibold text-[#1B2A4A] truncate block" x-text="item.nama_produk"></span>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[11px] font-mono text-slate-400 bg-slate-50 px-1.5 py-0.5 rounded border border-slate-100" x-text="item.sku"></span>
                                            <span class="text-[10px] text-slate-300">•</span>
                                            <span class="text-[11px] text-slate-400" x-text="item.kategori"></span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Warna --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="w-4 h-4 rounded-full border border-slate-300 shadow-xs shrink-0"
                                        :style="'background-color: ' + item.warna_hex"
                                    ></span>
                                    <span class="text-xs font-medium text-slate-700" x-text="item.warna"></span>
                                </div>
                            </td>

                            {{-- Ukuran --}}
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center justify-center min-w-[2rem] h-7 px-2 rounded-lg bg-slate-100 border border-slate-200 text-xs font-bold text-slate-700 uppercase" x-text="item.ukuran"></span>
                            </td>

                            {{-- Harga --}}
                            <td class="px-4 py-3.5">
                                <span class="text-xs font-bold text-[#1B2A4A]" x-text="'Rp' + Number(item.harga).toLocaleString('id-ID')"></span>
                            </td>

                            {{-- Stok Fisik (Visual Bar & Value) --}}
                            <td class="px-4 py-3.5">
                                <div class="min-w-[120px]">
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-bold text-sm" :class="getStockTextColor(item.stok_fisik)" x-text="item.stok_fisik + ' pcs'"></span>
                                        <span class="text-[10px] text-slate-400" x-text="'ID: #' + item.id_varian"></span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div
                                            class="h-1.5 rounded-full transition-all duration-300"
                                            :class="getStockBarColor(item.stok_fisik)"
                                            :style="'width: ' + Math.min((item.stok_fisik / 50) * 100, 100) + '%'"
                                        ></div>
                                    </div>
                                </div>
                            </td>

                            {{-- Status Badge --}}
                            <td class="px-4 py-3.5">
                                <template x-if="item.stok_fisik > 10">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                        Aman
                                    </span>
                                </template>
                                <template x-if="item.stok_fisik > 0 && item.stok_fisik <= 10">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200/60 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                        Menipis
                                    </span>
                                </template>
                                <template x-if="item.stok_fisik <= 0">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-700 bg-rose-50 border border-rose-200/60 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                        Habis
                                    </span>
                                </template>
                            </td>

                            {{-- Aksi Update Stok --}}
                            <td class="px-4 py-3.5 text-center">
                                <div class="inline-flex items-center gap-1 bg-slate-50 p-1 rounded-xl border border-slate-200/80">
                                    {{-- Quick Decrease (-1) with negative validation --}}
                                    <button
                                        type="button"
                                        @click="quickAdjustStock(item, -1)"
                                        :disabled="item.stok_fisik <= 0"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-rose-600 hover:border-rose-300 disabled:opacity-30 disabled:cursor-not-allowed transition"
                                        title="Kurangi 1 unit"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/>
                                        </svg>
                                    </button>

                                    {{-- Edit Modal Button --}}
                                    <button
                                        type="button"
                                        @click="openStockModal(item)"
                                        class="px-2.5 h-7 flex items-center gap-1 text-[11px] font-bold text-[#1B2A4A] hover:text-[#2563EB] hover:bg-white rounded-lg transition"
                                        title="Ubah Stok Fisik"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </button>

                                    {{-- Quick Increase (+1) --}}
                                    <button
                                        type="button"
                                        @click="quickAdjustStock(item, 1)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-300 transition"
                                        title="Tambah 1 unit"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>

                                    {{-- Delete Variant Button --}}
                                    <button
                                        type="button"
                                        @click="deleteVariant(item)"
                                        class="w-7 h-7 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-rose-600 hover:border-rose-300 transition"
                                        title="Hapus Varian"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>

                    {{-- Empty State Row --}}
                    <tr x-show="filteredVariants.length === 0" x-cloak>
                        <td colspan="7" class="py-12 text-center">
                            <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3 text-slate-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">Tidak ada varian yang cocok</p>
                            <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian atau filter yang berbeda.</p>
                            <button
                                type="button"
                                @click="resetFilters()"
                                class="mt-3 text-xs font-bold text-[#2563EB] hover:underline"
                            >
                                Reset Semua Filter
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL 1: UPDATE STOK FISIK PER VARIAN SKU (AC #2 & AC #3) --}}
    {{-- ======================================================== --}}
    <div
        x-show="showStockModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        <div class="absolute inset-0 bg-black/50 backdrop-blur-xs" @click="closeStockModal()"></div>
        <div
            x-show="showStockModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 sm:p-7 overflow-hidden"
        >
            {{-- Modal Header --}}
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#1B2A4A]/5 flex items-center justify-center text-[#1B2A4A]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-[#1B2A4A]">Perbarui Stok Fisik</h3>
                        <p class="text-[11px] font-mono text-slate-400" x-text="activeVariant.sku"></p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="closeStockModal()"
                    class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Variant Summary Pill --}}
            <div class="my-4 p-3 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-800 block truncate max-w-[220px]" x-text="activeVariant.nama_produk"></span>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="text-[11px] text-slate-500" x-text="'Warna: ' + activeVariant.warna"></span>
                        <span class="text-slate-300">•</span>
                        <span class="text-[11px] text-slate-500" x-text="'Ukuran: ' + activeVariant.ukuran"></span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-[10px] text-slate-400 uppercase tracking-wider block">Stok Saat Ini</span>
                    <span class="text-sm font-bold text-[#1B2A4A]" x-text="activeVariant.stok_fisik + ' pcs'"></span>
                </div>
            </div>

            {{-- Validation Error Alert (AC #3: Menolak Angka Negatif) --}}
            <div
                x-show="stockErrorMsg"
                x-cloak
                x-transition
                class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2"
            >
                <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-text="stockErrorMsg"></span>
            </div>

            {{-- Form Inputs --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Jumlah Stok Fisik Baru <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="number"
                            min="0"
                            step="1"
                            x-model.number="newStockValue"
                            @input="validateStockValue()"
                            placeholder="Contoh: 25"
                            class="w-full text-lg font-bold text-[#1B2A4A] border rounded-xl px-4 py-3 placeholder-slate-300 focus:outline-hidden transition"
                            :class="stockErrorMsg ? 'border-rose-400 focus:ring-2 focus:ring-rose-200 bg-rose-50/30' : 'border-slate-200 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]'"
                        >
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-bold text-slate-400">
                            Unit (pcs)
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Masukkan angka bulat &ge; 0 (Sistem menolak angka negatif).
                    </p>
                </div>

                {{-- Quick Stock Buttons --}}
                <div>
                    <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">
                        Pilihan Penyesuaian Cepat:
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <button
                            type="button"
                            @click="applyStockOffset(5)"
                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition"
                        >
                            +5 pcs
                        </button>
                        <button
                            type="button"
                            @click="applyStockOffset(10)"
                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition"
                        >
                            +10 pcs
                        </button>
                        <button
                            type="button"
                            @click="applyStockOffset(25)"
                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition"
                        >
                            +25 pcs
                        </button>
                        <button
                            type="button"
                            @click="setStockZero()"
                            class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold rounded-lg transition ml-auto"
                        >
                            Set Habis (0)
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Catatan Perubahan (Opsional)
                    </label>
                    <input
                        type="text"
                        x-model="stockNote"
                        placeholder="Contoh: Restock penerimaan pabrik / koreksi opname"
                        class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                    >
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3 pt-5 mt-5 border-t border-slate-100">
                <button
                    type="button"
                    @click="closeStockModal()"
                    class="flex-1 py-3 px-4 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition uppercase tracking-wider"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="saveStockUpdate()"
                    :disabled="isStockInvalid"
                    class="flex-1 py-3 px-4 text-xs font-bold text-white bg-[#2563EB] hover:bg-[#1D4ED8] disabled:opacity-40 disabled:cursor-not-allowed rounded-xl transition uppercase tracking-wider shadow-md shadow-blue-500/20"
                >
                    Simpan Stok
                </button>
            </div>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- MODAL 2: TAMBAH VARIAN BARU PER PRODUK (AC #1 & AC #3)    --}}
    {{-- ======================================================== --}}
    <div
        x-show="showAddModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
    >
        <div class="fixed inset-0 bg-black/50 backdrop-blur-xs" @click="closeAddModal()"></div>
        <div
            x-show="showAddModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 sm:p-7 my-8"
        >
            {{-- Header --}}
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center text-[#2563EB]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-[#1B2A4A]">Tambah Varian Warna & Ukuran</h3>
                        <p class="text-[11px] text-slate-400">Tambahkan kombinasi SKU baru untuk produk pilihan</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="closeAddModal()"
                    class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form @submit.prevent="submitNewVariant()" class="mt-4 space-y-4">
                {{-- 1. Pilih Produk Induk --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Produk Induk <span class="text-rose-500">*</span>
                    </label>
                    <select
                        x-model.number="newVariantForm.produk_id"
                        @change="generateSkuPreview()"
                        class="w-full text-sm border border-slate-200 rounded-xl px-4 py-2.5 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer"
                        required
                    >
                        <option value="">Pilih Produk</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod['id_produk'] }}">{{ $prod['nama_produk'] }} ({{ $prod['kode'] }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- 2. Pilihan Warna --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Varian Warna <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-2">
                        <template x-for="color in colorPalette" :key="color.name">
                            <button
                                type="button"
                                @click="selectVariantColor(color)"
                                class="flex items-center gap-2 p-2 rounded-xl border text-xs font-medium transition text-left"
                                :class="newVariantForm.warna === color.name
                                    ? 'border-[#2563EB] bg-blue-50/50 text-[#1B2A4A] ring-2 ring-[#2563EB]/20'
                                    : 'border-slate-200 hover:border-slate-300 text-slate-600'"
                            >
                                <span class="w-3.5 h-3.5 rounded-full border border-slate-300 shrink-0" :style="'background-color: ' + color.hex"></span>
                                <span class="truncate" x-text="color.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- 3. Pilihan Ukuran --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Ukuran <span class="text-rose-500">*</span>
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="sz in sizeOptions" :key="sz">
                            <button
                                type="button"
                                @click="selectVariantSize(sz)"
                                class="min-w-[2.5rem] h-9 px-3 flex items-center justify-center text-xs font-bold rounded-xl border transition uppercase tracking-wider"
                                :class="newVariantForm.ukuran === sz
                                    ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-xs'
                                    : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A]'"
                                x-text="sz"
                            ></button>
                        </template>
                    </div>
                </div>

                {{-- 4. Stok Fisik Awal dengan Validasi Angka Negatif (AC #3) --}}
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                        Stok Fisik Awal <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input
                            type="number"
                            min="0"
                            step="1"
                            x-model.number="newVariantForm.stok_fisik"
                            @input="validateNewVariantStock()"
                            placeholder="Contoh: 20"
                            class="w-full text-sm border rounded-xl px-4 py-2.5 text-slate-700 placeholder-slate-300 focus:outline-hidden transition font-semibold"
                            :class="newStockErrorMsg ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]'"
                            required
                        >
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-medium text-slate-400">
                            pcs
                        </span>
                    </div>

                    {{-- Error message jika negatif --}}
                    <p x-show="newStockErrorMsg" x-cloak class="text-xs text-rose-600 font-medium mt-1 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-text="newStockErrorMsg"></span>
                    </p>
                </div>

                {{-- 5. Preview SKU yang digenerate --}}
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                    <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400 block">Kode SKU Otomatis:</span>
                    <span class="text-xs font-mono font-bold text-[#1B2A4A] mt-0.5 block" x-text="previewSku || 'Pilih produk, warna & ukuran dahulu'"></span>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                    <button
                        type="button"
                        @click="closeAddModal()"
                        class="flex-1 py-3 px-4 text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition uppercase tracking-wider"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        :disabled="!canSubmitNewVariant"
                        class="flex-1 py-3 px-4 text-xs font-bold text-white bg-[#2563EB] hover:bg-[#1D4ED8] disabled:opacity-40 disabled:cursor-not-allowed rounded-xl transition uppercase tracking-wider shadow-md shadow-blue-500/20"
                    >
                        Simpan Varian
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Toast Notification --}}
    <div
        x-show="toast.show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-6 right-6 z-50 max-w-sm rounded-2xl shadow-xl p-4 flex items-center gap-3 border"
        :class="toast.type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-[#1B2A4A] border-slate-700 text-white'"
    >
        <template x-if="toast.type === 'error'">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </template>
        <template x-if="toast.type !== 'error'">
            <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </template>
        <div class="text-xs">
            <p class="font-bold" x-text="toast.title"></p>
            <p class="mt-0.5 opacity-90" x-text="toast.message"></p>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function variantStockManager() {
        return {
            variants: @json($variants),
            products: @json($products),

            searchQuery: '',
            filterStatus: '',
            filterSize: '',

            // Color Palette
            colorPalette: [
                { name: 'Navy Blue', hex: '#1B2A4A', code: 'NVY' },
                { name: 'Azure Blue', hex: '#2563EB', code: 'AZR' },
                { name: 'Crisp White', hex: '#F9FAFB', code: 'WHT' },
                { name: 'Midnight Black', hex: '#111827', code: 'BLK' },
                { name: 'Terracotta', hex: '#DC2626', code: 'TER' },
                { name: 'Sage Green', hex: '#0D9488', code: 'SAG' },
                { name: 'Slate Gray', hex: '#6B7280', code: 'GRY' },
                { name: 'Soft Pink', hex: '#EC4899', code: 'PNK' },
            ],
            sizeOptions: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],

            // Modal Update Stok
            showStockModal: false,
            activeVariant: {},
            newStockValue: 0,
            stockNote: '',
            stockErrorMsg: '',

            // Modal Tambah Varian
            showAddModal: false,
            newVariantForm: {
                produk_id: '',
                warna: 'Navy Blue',
                warna_hex: '#1B2A4A',
                warna_code: 'NVY',
                ukuran: 'M',
                stok_fisik: 10,
            },
            newStockErrorMsg: '',
            previewSku: '',

            // Toast Alert
            toast: {
                show: false,
                title: '',
                message: '',
                type: 'success',
                timeout: null
            },

            showToast(title, message, type = 'success') {
                this.toast.title = title;
                this.toast.message = message;
                this.toast.type = type;
                this.toast.show = true;

                if (this.toast.timeout) clearTimeout(this.toast.timeout);
                this.toast.timeout = setTimeout(() => {
                    this.toast.show = false;
                }, 4000);
            },

            // Filtering
            get filteredVariants() {
                return this.variants.filter(item => {
                    const q = (this.searchQuery || '').toLowerCase().trim();
                    const matchesSearch = !q ||
                        item.nama_produk.toLowerCase().includes(q) ||
                        item.sku.toLowerCase().includes(q) ||
                        item.warna.toLowerCase().includes(q) ||
                        item.ukuran.toLowerCase().includes(q);

                    let matchesStatus = true;
                    if (this.filterStatus === 'safe') {
                        matchesStatus = item.stok_fisik > 10;
                    } else if (this.filterStatus === 'low') {
                        matchesStatus = item.stok_fisik > 0 && item.stok_fisik <= 10;
                    } else if (this.filterStatus === 'empty') {
                        matchesStatus = item.stok_fisik <= 0;
                    }

                    const matchesSize = !this.filterSize || item.ukuran === this.filterSize;

                    return matchesSearch && matchesStatus && matchesSize;
                });
            },

            resetFilters() {
                this.searchQuery = '';
                this.filterStatus = '';
                this.filterSize = '';
            },

            // Stats Helper
            calculateTotalUnits() {
                return this.variants.reduce((acc, v) => acc + (Number(v.stok_fisik) || 0), 0);
            },
            calculateLowStockCount() {
                return this.variants.filter(v => v.stok_fisik > 0 && v.stok_fisik <= 10).length;
            },
            calculateOutOfStockCount() {
                return this.variants.filter(v => v.stok_fisik <= 0).length;
            },

            getStockTextColor(val) {
                if (val <= 0) return 'text-rose-600';
                if (val <= 10) return 'text-amber-500';
                return 'text-[#1B2A4A]';
            },

            getStockBarColor(val) {
                if (val <= 0) return 'bg-rose-500';
                if (val <= 10) return 'bg-amber-500';
                return 'bg-emerald-500';
            },

            // Quick Adjust Stock (Persisted to Database)
            async quickAdjustStock(item, delta) {
                const targetVal = Number(item.stok_fisik) + delta;

                // VALIDASI: Tolak nilai negatif (AC #3)
                if (targetVal < 0) {
                    this.showToast('Validasi Gagal', 'Stok fisik tidak dapat bernilai negatif (< 0).', 'error');
                    return;
                }

                try {
                    const res = await fetch(`{{ url('/admin/variants') }}/${item.id_varian}`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            stok_fisik: targetVal,
                        }),
                    });

                    const json = await res.json();

                    if (!res.ok || !json.success) {
                        const errMsg = json.errors?.stok_fisik?.[0] || json.message || 'Gagal memperbarui stok fisik.';
                        this.showToast('Gagal Menyimpan Stok', errMsg, 'error');
                        return;
                    }

                    item.stok_fisik = targetVal;
                    item.updated_at = 'Baru saja';
                    this.showToast('Stok Diperbarui', `Stok ${item.sku} disimpan ke database menjadi ${item.stok_fisik} pcs.`);
                } catch (err) {
                    this.showToast('Kesalahan Jaringan', 'Tidak dapat terhubung ke server untuk menyimpan stok.', 'error');
                }
            },

            // Modal Update Stok (AC #2 & AC #3)
            openStockModal(item) {
                this.activeVariant = { ...item };
                this.newStockValue = Number(item.stok_fisik);
                this.stockNote = '';
                this.stockErrorMsg = '';
                this.showStockModal = true;
            },

            closeStockModal() {
                this.showStockModal = false;
            },

            validateStockValue() {
                if (this.newStockValue === null || this.newStockValue === '' || isNaN(this.newStockValue)) {
                    this.stockErrorMsg = 'Jumlah stok fisik wajib diisi.';
                    return false;
                }

                // VALIDASI UTAMA: Tolak nilai negatif (AC #3)
                if (this.newStockValue < 0) {
                    this.stockErrorMsg = 'Sistem menolak nilai negatif! Jumlah stok fisik harus berupa angka >= 0.';
                    return false;
                }

                this.stockErrorMsg = '';
                return true;
            },

            get isStockInvalid() {
                return this.newStockValue === null || this.newStockValue === '' || isNaN(this.newStockValue) || this.newStockValue < 0;
            },

            applyStockOffset(offset) {
                const calculated = (Number(this.newStockValue) || 0) + offset;
                if (calculated < 0) {
                    this.stockErrorMsg = 'Penyesuaian menghasilkan angka negatif.';
                    return;
                }
                this.newStockValue = calculated;
                this.validateStockValue();
            },

            setStockZero() {
                this.newStockValue = 0;
                this.validateStockValue();
            },

            async saveStockUpdate() {
                if (!this.validateStockValue()) {
                    return;
                }

                try {
                    const res = await fetch(`{{ url('/admin/variants') }}/${this.activeVariant.id_varian}`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            stok_fisik: Number(this.newStockValue),
                        }),
                    });

                    const json = await res.json();

                    if (!res.ok || !json.success) {
                        const errMsg = json.errors?.stok_fisik?.[0] || json.message || 'Gagal memperbarui stok fisik.';
                        this.showToast('Gagal Menyimpan Stok', errMsg, 'error');
                        return;
                    }

                    const target = this.variants.find(v => v.id_varian === this.activeVariant.id_varian);
                    if (target) {
                        target.stok_fisik = Number(this.newStockValue);
                        target.updated_at = 'Baru saja';
                    }

                    this.closeStockModal();
                    this.showToast('Stok Berhasil Disimpan', json.message || `Stok fisik SKU ${this.activeVariant.sku} berhasil diubah menjadi ${this.newStockValue} pcs.`);
                } catch (err) {
                    this.showToast('Kesalahan Jaringan', 'Tidak dapat terhubung ke server untuk menyimpan stok.', 'error');
                }
            },

            // Modal Tambah Varian (AC #1 & AC #3)
            openAddVariantModal() {
                this.newVariantForm = {
                    produk_id: this.products.length ? this.products[0].id_produk : '',
                    warna: 'Navy Blue',
                    warna_hex: '#1B2A4A',
                    warna_code: 'NVY',
                    ukuran: 'M',
                    stok_fisik: 15,
                };
                this.newStockErrorMsg = '';
                this.generateSkuPreview();
                this.showAddModal = true;
            },

            closeAddModal() {
                this.showAddModal = false;
            },

            selectVariantColor(color) {
                this.newVariantForm.warna = color.name;
                this.newVariantForm.warna_hex = color.hex;
                this.newVariantForm.warna_code = color.code;
                this.generateSkuPreview();
            },

            selectVariantSize(sz) {
                this.newVariantForm.ukuran = sz;
                this.generateSkuPreview();
            },

            generateSkuPreview() {
                const prod = this.products.find(p => p.id_produk === Number(this.newVariantForm.produk_id));
                const code = prod ? prod.kode : 'PROD';
                const color = this.newVariantForm.warna_code || 'CLR';
                const size = this.newVariantForm.ukuran || 'M';
                this.previewSku = `${code}-${color}-${size}`;
            },

            validateNewVariantStock() {
                if (this.newVariantForm.stok_fisik === null || this.newVariantForm.stok_fisik === '' || isNaN(this.newVariantForm.stok_fisik)) {
                    this.newStockErrorMsg = 'Stok fisik awal wajib diisi.';
                    return false;
                }
                if (this.newVariantForm.stok_fisik < 0) {
                    this.newStockErrorMsg = 'Sistem menolak angka negatif! Stok fisik awal harus >= 0.';
                    return false;
                }
                this.newStockErrorMsg = '';
                return true;
            },

            get canSubmitNewVariant() {
                return this.newVariantForm.produk_id &&
                       this.newVariantForm.warna &&
                       this.newVariantForm.ukuran &&
                       this.newVariantForm.stok_fisik !== '' &&
                       !isNaN(this.newVariantForm.stok_fisik) &&
                       this.newVariantForm.stok_fisik >= 0;
            },

            async submitNewVariant() {
                if (!this.validateNewVariantStock()) return;

                try {
                    const res = await fetch(`{{ route('admin.variants.store') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            produk_id: Number(this.newVariantForm.produk_id),
                            warna: this.newVariantForm.warna,
                            ukuran: this.newVariantForm.ukuran,
                            stok_fisik: Number(this.newVariantForm.stok_fisik),
                        }),
                    });

                    const json = await res.json();

                    if (!res.ok || !json.success) {
                        const firstError = json.errors ? Object.values(json.errors)[0]?.[0] : null;
                        this.showToast('Gagal Menambah Varian', firstError || json.message || 'Gagal menyimpan varian ke database.', 'error');
                        return;
                    }

                    const created = json.data || {};
                    const prod = this.products.find(p => p.id_produk === Number(this.newVariantForm.produk_id));

                    const newObj = {
                        id_varian: created.id_varian,
                        produk_id: Number(this.newVariantForm.produk_id),
                        nama_produk: created.produk?.nama_produk || (prod ? prod.nama_produk : 'Produk Fervent'),
                        sku: this.previewSku + '-' + created.id_varian,
                        warna: this.newVariantForm.warna,
                        warna_hex: this.newVariantForm.warna_hex,
                        ukuran: this.newVariantForm.ukuran,
                        stok_fisik: Number(this.newVariantForm.stok_fisik),
                        harga: Number(created.produk?.harga_dasar || 0),
                        kategori: created.produk?.kategori?.nama_kategori || 'Umum',
                        updated_at: 'Baru saja',
                    };

                    this.variants.unshift(newObj);
                    this.closeAddModal();
                    this.showToast('Varian Berhasil Ditambahkan', json.message || `SKU ${newObj.sku} telah disimpan ke database.`);
                } catch (err) {
                    this.showToast('Kesalahan Jaringan', 'Tidak dapat terhubung ke server untuk menyimpan varian.', 'error');
                }
            },

            async deleteVariant(item) {
                if (!confirm(`Hapus varian ${item.sku} (${item.warna} - ${item.ukuran}) secara permanen?`)) {
                    return;
                }

                try {
                    const res = await fetch(`{{ url('/admin/variants') }}/${item.id_varian}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                    });

                    const json = await res.json();

                    if (!res.ok || !json.success) {
                        this.showToast('Gagal Menghapus Varian', json.message || 'Varian gagal dihapus.', 'error');
                        return;
                    }

                    this.variants = this.variants.filter(v => v.id_varian !== item.id_varian);
                    this.showToast('Varian Dihapus', json.message || `Varian ${item.sku} telah dihapus dari database.`);
                } catch (err) {
                    this.showToast('Kesalahan Jaringan', 'Tidak dapat terhubung ke server untuk menghapus varian.', 'error');
                }
            },

            // Interactive QA Demo: Test Negative Validation
            testNegativeValidation() {
                this.openStockModal(this.variants[0]);
                this.newStockValue = -5;
                this.validateStockValue();
                this.showToast('QA Test: Nilai Negatif Ditolak', 'Input "-5" otomatis ditolak sistem dengan indikator error & tombol simpan dinonaktifkan.', 'error');
            }
        }
    }
</script>
@endpush

