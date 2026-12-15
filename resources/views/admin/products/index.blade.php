@extends('admin.layouts.app')

@section('title', 'Data Produk — Admin FERVENT APPAREL')

@section('breadcrumb')
    <span class="text-[#1B2A4A] font-semibold">Data Produk</span>
@endsection

@section('content')
<div x-data="productManager()">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 flex items-center gap-3 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm font-medium">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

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
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">{{ $totalProduk }}</p>
                    <p class="text-[11px] font-medium mt-1 text-slate-400">Semua produk</p>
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
                    <p class="text-[11px] font-semibold tracking-wider uppercase text-slate-400">Total Stok</p>
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">{{ number_format($totalStok) }}</p>
                    <p class="text-[11px] font-medium mt-1 text-slate-400">Semua varian</p>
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
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">{{ $produkDiskon }}</p>
                    <p class="text-[11px] font-medium mt-1 text-amber-600">Ada harga coret/diskon</p>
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
                    <p class="text-2xl font-bold text-[#1B2A4A] mt-1">{{ $stokHabis }}</p>
                    <p class="text-[11px] font-medium mt-1 text-rose-500">Tanpa stok aktif</p>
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
    <form method="GET" action="{{ route('admin.products.index') }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 mb-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
            {{-- Search --}}
            <div class="flex items-center bg-slate-50 rounded-xl px-3 py-2.5 flex-1 min-w-0 w-full sm:w-auto border border-slate-100 focus-within:ring-2 focus-within:ring-[#2563EB]/20 focus-within:bg-white focus-within:border-[#2563EB]/30 transition">
                <svg class="w-4 h-4 text-slate-400 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama produk, SKU, brand..."
                    class="bg-transparent text-sm text-slate-700 placeholder-slate-400 outline-none w-full"
                >
            </div>

            {{-- Category Filter --}}
            <select
                name="category"
                class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]/30 focus:bg-white transition cursor-pointer w-full sm:w-auto"
                onchange="this.form.submit()"
            >
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->nama_kategori }}" {{ request('category') === $cat->nama_kategori ? 'selected' : '' }}>
                        {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            {{-- Status Filter --}}
            <select
                name="status"
                class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]/30 focus:bg-white transition cursor-pointer w-full sm:w-auto"
                onchange="this.form.submit()"
            >
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
            </select>

            {{-- Search Button --}}
            <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-[#1B2A4A] hover:bg-[#2563EB] px-4 py-2.5 rounded-xl transition w-full sm:w-auto justify-center">
                Cari
            </button>
            @if(request()->hasAny(['search','category','status']))
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-rose-500 px-4 py-2.5 rounded-xl border border-slate-200 hover:border-rose-200 transition w-full sm:w-auto justify-center">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Products Table --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80">
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 w-10">#</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Produk</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 hidden md:table-cell">Kategori</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500">Harga</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 hidden lg:table-cell">Stok</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 hidden lg:table-cell">Status</th>
                        <th class="px-4 py-3.5 text-[10px] font-bold tracking-widest uppercase text-slate-500 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($produks as $produk)
                        <tr class="hover:bg-slate-50/50 transition group">
                            {{-- No --}}
                            <td class="px-4 py-3.5 text-xs text-slate-400 font-mono">
                                {{ $loop->iteration + ($produks->currentPage() - 1) * $produks->perPage() }}
                            </td>

                            {{-- Product Info --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    {{-- Gambar --}}
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200/80 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                        @if($produk->gambar_url)
                                            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.products.show', $produk->id_produk) }}" class="text-sm font-semibold text-[#1B2A4A] hover:text-[#2563EB] transition truncate block">
                                            {{ $produk->nama_produk }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[11px] text-slate-400 font-mono">{{ $produk->sku ?? '-' }}</span>
                                            @if($produk->brand)
                                                <span class="text-[10px] text-slate-300">•</span>
                                                <span class="text-[11px] text-slate-400">{{ $produk->brand }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Category --}}
                            <td class="px-4 py-3.5 hidden md:table-cell">
                                <span class="inline-flex items-center text-[11px] font-medium text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                                    {{ $produk->kategori?->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>
                            </td>

                            {{-- Price --}}
                            <td class="px-4 py-3.5">
                                <div>
                                    <span class="text-sm font-bold text-[#1B2A4A]">Rp{{ number_format($produk->harga_dasar, 0, ',', '.') }}</span>
                                    @if((float) ($produk->harga_coret ?? 0) > 0 || (int) ($produk->diskon ?? 0) > 0)
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            @if((float) ($produk->harga_coret ?? 0) > 0)
                                                <span class="text-[11px] text-slate-400 line-through">Rp{{ number_format($produk->harga_coret, 0, ',', '.') }}</span>
                                            @endif
                                            @if((int) ($produk->diskon ?? 0) > 0)
                                                <span class="text-[10px] font-bold text-[#DC2626] bg-red-50 px-1.5 py-0.5 rounded">-{{ $produk->diskon }}%</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </td>

                            {{-- Stock --}}
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                @php $stok = $produk->total_stok; @endphp
                                @if($stok === 0)
                                    <span class="text-sm font-semibold text-rose-500">Habis</span>
                                @elseif($stok <= 10)
                                    <span class="text-sm font-semibold text-amber-500">{{ $stok }} pcs</span>
                                @else
                                    <span class="text-sm font-semibold text-slate-700">{{ $stok }} pcs</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                @if($produk->status === 'active')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                        Aktif
                                    </span>
                                @elseif($produk->status === 'draft')
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                                        Draft
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                        Diarsipkan
                                    </span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-center gap-1">
                                    {{-- View --}}
                                    <a href="{{ route('admin.products.show', $produk->id_produk) }}" class="p-2 text-slate-400 hover:text-[#2563EB] hover:bg-blue-50 rounded-lg transition" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.products.edit', $produk->id_produk) }}" class="p-2 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Edit Produk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    {{-- Delete --}}
                                    <button
                                        @click="confirmDelete({{ $produk->id_produk }}, '{{ addslashes($produk->nama_produk) }}')"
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
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center">
                                <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <p class="text-sm font-semibold text-slate-400">Belum ada produk</p>
                                <p class="text-xs text-slate-300 mt-1">Tambahkan produk pertama Anda sekarang</p>
                                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 mt-4 text-xs font-bold text-white bg-[#2563EB] px-4 py-2 rounded-xl hover:bg-[#1D4ED8] transition">
                                    + Tambah Produk
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($produks->hasPages())
            <div class="flex flex-col sm:flex-row items-center justify-between px-4 py-4 border-t border-slate-100 gap-3">
                <p class="text-xs text-slate-400">
                    Menampilkan <span class="font-semibold text-slate-700">{{ $produks->firstItem() }}–{{ $produks->lastItem() }}</span>
                    dari <span class="font-semibold text-slate-700">{{ $produks->total() }}</span> produk
                </p>
                <div class="text-xs">
                    {{ $produks->links() }}
                </div>
            </div>
        @else
            <div class="px-4 py-4 border-t border-slate-100">
                <p class="text-xs text-slate-400">
                    Menampilkan <span class="font-semibold text-slate-700">{{ $produks->total() }}</span> produk
                </p>
            </div>
        @endif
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
                {{-- Form DELETE --}}
                <form :action="deleteFormAction" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="w-full px-4 py-2.5 text-sm font-bold text-white bg-rose-500 hover:bg-rose-600 rounded-xl transition shadow-md"
                    >
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function productManager() {
        return {
            showDeleteModal: false,
            deleteProductId: null,
            deleteProductName: '',
            deleteFormAction: '',

            confirmDelete(id, name) {
                this.deleteProductId = id;
                this.deleteProductName = name;
                this.deleteFormAction = '/admin/products/' + id;
                this.showDeleteModal = true;
            },
        }
    }
</script>
@endpush
