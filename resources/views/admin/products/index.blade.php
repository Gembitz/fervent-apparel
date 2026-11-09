@extends('admin.layouts.app')

@section('title', 'Data Produk — Admin FERVENT APPAREL')

@section('breadcrumb')
    <span class="text-[#1B2A4A] font-semibold">Data Produk</span>
@endsection

@section('content')
<div x-data="productManager()">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Data Produk</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola semua produk dalam katalog Fervent Apparel.</p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ url('/admin/variants') }}"
                class="inline-flex items-center gap-2 border border-slate-200 hover:border-slate-300 text-slate-700 hover:text-[#1B2A4A] text-xs font-bold uppercase tracking-wider px-4 py-3 rounded-xl bg-white transition shadow-xs"
            >
                <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                </svg>
                Kelola Stok & Varian
            </a>
            <a
                href="{{ url('/admin/products/create') }}"
                class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-xl transition-all duration-200 shadow-md shadow-blue-500/20 hover:shadow-lg"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Produk
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Produk --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Total Produk</p>
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">128</p>
                    <p class="text-[11px] font-medium mt-1 text-emerald-600">+12 bulan ini</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Stok Tersedia --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Stok Tersedia</p>
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">1.450</p>
                    <p class="text-[11px] font-medium mt-1 text-emerald-600">+85 bulan ini</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Produk Diskon --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Produk Diskon</p>
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">24</p>
                    <p class="text-[11px] font-medium mt-1 text-rose-500">-3 bulan ini</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Stok Habis --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Stok Habis</p>
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">5</p>
                    <p class="text-[11px] font-medium mt-1 text-rose-500">+2 bulan ini</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 mb-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
            {{-- Search --}}
            <div class="flex items-center bg-slate-50 rounded-xl px-3 py-2.5 flex-1 min-w-0 w-full sm:w-auto border border-slate-100 focus-within:ring-2 focus-within:ring-[#2563EB]/20 focus-within:bg-white focus-within:border-[#2563EB]/30 transition">
                <svg class="w-4 h-4 text-slate-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    x-model="searchQuery"
                    placeholder="Cari nama produk, SKU, brand..."
                    class="bg-transparent text-sm text-slate-700 placeholder-slate-400 outline-none w-full"
                >
            </div>

            {{-- Category Filter --}}
            <select
                x-model="filterCategory"
                class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]/30 focus:bg-white transition cursor-pointer w-full sm:w-auto"
            >
                <option value="">Semua Kategori</option>
                <option value="Dresses">Dresses</option>
                <option value="Tops & Blouses">Tops & Blouses</option>
                <option value="Outerwear">Outerwear</option>
                <option value="Pants & Trousers">Pants & Trousers</option>
                <option value="Skirts">Skirts</option>
            </select>

            {{-- Status Filter --}}
            <select
                x-model="filterStatus"
                class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]/30 focus:bg-white transition cursor-pointer w-full sm:w-auto"
            >
                <option value="">Semua Status</option>
                <option value="active">Aktif</option>
                <option value="draft">Draft</option>
                <option value="out_of_stock">Stok Habis</option>
            </select>
        </div>
    </div>

    {{-- Products Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80">
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 w-10">
                            <input type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                        </th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Produk</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 hidden md:table-cell">Kategori</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Harga</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 hidden lg:table-cell">Stok</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 hidden lg:table-cell">Status</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $adminProducts = [
                            ['id' => 1, 'name' => 'Structured Azure Wrap Blazer', 'sku' => 'FA-BLZ-001', 'brand' => 'FERVENT ATELIER', 'price' => 489000, 'originalPrice' => 699000, 'discount' => 30, 'category' => 'Dresses', 'stock' => 45, 'status' => 'active', 'badge' => 'TRENDING'],
                            ['id' => 2, 'name' => 'Draped Poplin Midi Dress', 'sku' => 'ST-DRS-002', 'brand' => 'STUDIO 94', 'price' => 349000, 'originalPrice' => null, 'discount' => null, 'category' => 'Dresses', 'stock' => 78, 'status' => 'active', 'badge' => 'NEW'],
                            ['id' => 3, 'name' => 'Bias-Cut Terracotta Silk Skirt', 'sku' => 'FA-SKR-003', 'brand' => 'FERVENT ATELIER', 'price' => 545000, 'originalPrice' => 780000, 'discount' => 30, 'category' => 'Skirts', 'stock' => 12, 'status' => 'active', 'badge' => 'SALE'],
                            ['id' => 4, 'name' => 'Sage Relaxed Linen Jumpsuit', 'sku' => 'FB-TOP-004', 'brand' => 'FERVENT BASICS', 'price' => 299000, 'originalPrice' => null, 'discount' => null, 'category' => 'Tops & Blouses', 'stock' => 150, 'status' => 'active', 'badge' => null],
                            ['id' => 5, 'name' => 'Midnight Velvet Evening Gown', 'sku' => 'FA-DRS-005', 'brand' => 'FERVENT ATELIER', 'price' => 1250000, 'originalPrice' => null, 'discount' => null, 'category' => 'Dresses', 'stock' => 0, 'status' => 'out_of_stock', 'badge' => 'NEW'],
                            ['id' => 6, 'name' => 'Coastal Breeze Knit Top', 'sku' => 'FB-TOP-006', 'brand' => 'FERVENT BASICS', 'price' => 199000, 'originalPrice' => 299000, 'discount' => 33, 'category' => 'Tops & Blouses', 'stock' => 200, 'status' => 'active', 'badge' => 'SALE'],
                            ['id' => 7, 'name' => 'Tailored Wool Trench Coat', 'sku' => 'ST-OUT-007', 'brand' => 'STUDIO 94', 'price' => 899000, 'originalPrice' => null, 'discount' => null, 'category' => 'Outerwear', 'stock' => 5, 'status' => 'draft', 'badge' => 'TRENDING'],
                            ['id' => 8, 'name' => 'Wide Leg Palazzo Pants', 'sku' => 'FB-PNT-008', 'brand' => 'FERVENT BASICS', 'price' => 329000, 'originalPrice' => null, 'discount' => null, 'category' => 'Pants & Trousers', 'stock' => 92, 'status' => 'active', 'badge' => 'FAST DELIVERY'],
                        ];
                    @endphp

                    @foreach($adminProducts as $product)
                        <tr
                            class="hover:bg-slate-50/50 transition group"
                            x-show="matchesFilter('{{ addslashes($product['name']) }}', '{{ $product['sku'] }}', '{{ addslashes($product['brand']) }}', '{{ $product['category'] }}', '{{ $product['status'] }}')"
                            x-transition
                        >
                            {{-- Checkbox --}}
                            <td class="px-4 py-3.5">
                                <input type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#2563EB] focus:ring-[#2563EB]">
                            </td>

                            {{-- Product Info --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200/80 flex items-center justify-center flex-shrink-0 text-slate-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ url('/admin/products/' . $product['id']) }}" class="text-sm font-semibold text-[#1B2A4A] hover:text-[#2563EB] transition truncate block">
                                            {{ $product['name'] }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[11px] text-slate-400 font-mono">{{ $product['sku'] }}</span>
                                            <span class="text-[10px] text-slate-300">•</span>
                                            <span class="text-[11px] text-slate-400">{{ $product['brand'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Category --}}
                            <td class="px-4 py-3.5 hidden md:table-cell">
                                <span class="inline-flex items-center text-[11px] font-medium text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                                    {{ $product['category'] }}
                                </span>
                            </td>

                            {{-- Price --}}
                            <td class="px-4 py-3.5">
                                <div>
                                    <span class="text-sm font-bold text-[#1B2A4A]">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
                                    @if($product['originalPrice'])
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[11px] text-slate-400 line-through">Rp{{ number_format($product['originalPrice'], 0, ',', '.') }}</span>
                                            <span class="text-[10px] font-bold text-[#DC2626] bg-red-50 px-1.5 py-0.5 rounded">-{{ $product['discount'] }}%</span>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            {{-- Stock --}}
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                @if($product['stock'] == 0)
                                    <span class="text-sm font-semibold text-rose-500">Habis</span>
                                @elseif($product['stock'] <= 10)
                                    <span class="text-sm font-semibold text-amber-500">{{ $product['stock'] }} pcs</span>
                                @else
                                    <span class="text-sm font-semibold text-slate-700">{{ $product['stock'] }} pcs</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                @if($product['status'] === 'active')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                        Aktif
                                    </span>
                                @elseif($product['status'] === 'draft')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                                        Draft
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                        Stok Habis
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1">
                                    {{-- View --}}
                                    <a href="{{ url('/admin/products/' . $product['id']) }}" class="p-2 text-slate-400 hover:text-[#2563EB] hover:bg-blue-50 rounded-lg transition" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ url('/admin/products/' . $product['id'] . '/edit') }}" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Edit Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    {{-- Delete --}}
                                    <button
                                        @click="confirmDelete({{ $product['id'] }}, '{{ $product['name'] }}')"
                                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                        title="Hapus Produk"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="flex flex-col sm:flex-row items-center justify-between px-4 py-4 border-t border-slate-100 gap-3">
            <p class="text-xs text-slate-400">Menampilkan <span class="font-semibold text-slate-700">1-8</span> dari <span class="font-semibold text-slate-700">128</span> produk</p>
            <div class="flex items-center gap-1">
                <button class="w-8 h-8 rounded-lg bg-[#1B2A4A] text-white text-xs font-bold shadow-sm">1</button>
                <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 text-xs font-medium hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition">2</button>
                <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 text-xs font-medium hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition">3</button>
                <span class="text-slate-300 px-1 text-xs">...</span>
                <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-600 text-xs font-medium hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition">16</button>
                <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 text-xs hover:border-[#1B2A4A] hover:text-[#1B2A4A] transition flex items-center justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div
        x-show="showDeleteModal"
        x-cloak
        class="fixed inset-0 z-[60] flex items-center justify-center p-4"
    >
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showDeleteModal = false"></div>
        <div
            x-show="showDeleteModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center"
        >
            <div class="w-14 h-14 bg-rose-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-[#1B2A4A] mb-2">Hapus Produk?</h3>
            <p class="text-sm text-slate-500 mb-6">
                Apakah Anda yakin ingin menghapus <span class="font-semibold text-slate-700" x-text="deleteProductName"></span>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="flex items-center gap-3">
                <button
                    @click="showDeleteModal = false"
                    class="flex-1 px-4 py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition"
                >
                    Batal
                </button>
                <button
                    @click="deleteProduct()"
                    class="flex-1 px-4 py-2.5 text-sm font-bold text-white bg-rose-500 hover:bg-rose-600 rounded-xl transition shadow-md"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function productManager() {
        return {
            searchQuery: '',
            filterCategory: '',
            filterStatus: '',
            showDeleteModal: false,
            deleteProductId: null,
            deleteProductName: '',

            matchesFilter(name, sku, brand, category, status) {
                const q = (this.searchQuery || '').toLowerCase().trim();
                const matchesSearch = !q || 
                    name.toLowerCase().includes(q) || 
                    sku.toLowerCase().includes(q) || 
                    brand.toLowerCase().includes(q);

                const matchesCategory = !this.filterCategory || category === this.filterCategory;
                const matchesStatus = !this.filterStatus || status === this.filterStatus;

                return matchesSearch && matchesCategory && matchesStatus;
            },

            confirmDelete(id, name) {
                this.deleteProductId = id;
                this.deleteProductName = name;
                this.showDeleteModal = true;
            },

            deleteProduct() {
                // Placeholder — di sini nanti dipanggil backend untuk delete
                alert('Produk "' + this.deleteProductName + '" berhasil dihapus! (demo)');
                this.showDeleteModal = false;
            }
        }
    }
</script>
@endpush

