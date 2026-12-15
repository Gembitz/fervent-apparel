@extends('admin.layouts.app')

@section('title', 'Detail Produk — Admin FERVENT APPAREL')

@section('breadcrumb')
    <a href="{{ route('admin.products.index') }}" class="hover:text-[#1B2A4A] transition">Data Produk</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">Detail Produk</span>
@endsection

@section('content')

{{-- Flash Messages --}}
@if(session('success'))
    <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success') }}
    </div>
@endif

<div x-data="{ showDeleteModal: false }">
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">{{ $product->nama_produk }}</h1>
            <p class="text-sm text-slate-500 mt-0.5 font-mono">
                {{ $product->sku ?? '—' }} &middot; {{ $product->brand ?? '—' }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('admin.products.edit', $product->id_produk) }}"
                class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-xl transition shadow-md"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Produk
            </a>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-[#1B2A4A] px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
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
                    {{-- Gambar & Video --}}
                    <div class="aspect-[3/4] md:aspect-auto bg-slate-100 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-slate-200/80 overflow-hidden">
                        @if($product->gambar_url)
                            <img
                                src="{{ $product->gambar_url }}"
                                alt="{{ $product->nama_produk }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <div class="text-center p-8">
                                <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-xs text-slate-400">Belum ada gambar</p>
                            </div>
                        @endif
                        @if(!empty($product->galeri_gambar_urls))
                            <div class="w-full bg-white border-t border-slate-200 p-3">
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Galeri Foto Tambahan ({{ count($product->galeri_gambar_urls) }})</p>
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach($product->galeri_gambar_urls as $gUrl)
                                        <a href="{{ $gUrl }}" target="_blank" class="aspect-[3/4] rounded-lg overflow-hidden border border-slate-200 bg-slate-50 block">
                                            <img src="{{ $gUrl }}" alt="Galeri {{ $product->nama_produk }}" class="w-full h-full object-cover">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        @if($product->video_url)
                            <div class="w-full bg-black border-t border-slate-200 p-2">
                                <p class="text-[10px] font-bold text-white/80 uppercase tracking-wider mb-1 px-1">🎬 Video Produk (Autoplay &amp; Loop)</p>
                                <video src="{{ $product->video_url }}" autoplay muted loop controls playsinline class="w-full max-h-60 rounded-lg object-contain"></video>
                            </div>
                        @endif
                    </div>

                    {{-- Product Details --}}
                    <div class="p-6 flex flex-col justify-between">
                        <div>
                            {{-- Badge & Status --}}
                            <div class="flex items-center gap-2 mb-3">
                                @if($product->badge)
                                    <span class="bg-[#1B2A4A] text-white text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full">
                                        {{ $product->badge }}
                                    </span>
                                @endif
                                @if($product->status === 'active')
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                        Aktif
                                    </span>
                                @elseif($product->status === 'draft')
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                                        Draft
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                        Diarsipkan
                                    </span>
                                @endif
                            </div>

                            {{-- Name --}}
                            <h2 class="text-xl font-bold text-[#1B2A4A] mb-1">{{ $product->nama_produk }}</h2>
                            <p class="text-xs text-slate-400 font-mono mb-4">{{ $product->sku ?? '—' }}</p>

                            {{-- Price --}}
                            <div class="flex items-baseline gap-3 pb-4 border-b border-slate-100">
                                <span class="text-2xl font-bold text-[#1B2A4A]">Rp{{ number_format($product->harga_dasar, 0, ',', '.') }}</span>
                                @if((float) ($product->harga_coret ?? 0) > 0)
                                    <span class="text-sm text-slate-400 line-through">Rp{{ number_format($product->harga_coret, 0, ',', '.') }}</span>
                                @endif
                                @if((int) ($product->diskon ?? 0) > 0)
                                    <span class="text-[11px] font-bold text-[#DC2626] bg-red-50 px-2 py-0.5 rounded-full">-{{ $product->diskon }}%</span>
                                @endif
                            </div>

                            {{-- Description --}}
                            @if($product->deskripsi)
                                <div class="py-4 border-b border-slate-100">
                                    <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Deskripsi</h3>
                                    <p class="text-sm text-slate-600 leading-relaxed">{{ $product->deskripsi }}</p>
                                </div>
                            @endif

                            {{-- Varian SKU --}}
                            @if($product->varianSkus->count())
                                <div class="py-4">
                                    <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Varian & Stok</h3>
                                    <div class="space-y-2">
                                        @foreach($product->varianSkus as $varian)
                                            <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="min-w-[2rem] h-7 flex items-center justify-center text-[11px] font-bold rounded-lg border border-slate-200 bg-slate-50 text-slate-700 px-2">
                                                        {{ $varian->ukuran }}
                                                    </span>
                                                    @if($varian->warna && $varian->warna !== 'Default')
                                                        <span class="text-[11px] text-slate-500">{{ $varian->warna }}</span>
                                                    @endif
                                                </div>
                                                <span class="text-xs font-semibold {{ $varian->stok_fisik === 0 ? 'text-rose-500' : ($varian->stok_fisik <= 5 ? 'text-amber-500' : 'text-slate-700') }}">
                                                    {{ $varian->stok_fisik }} pcs
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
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
                @php $totalStok = $product->total_stok; @endphp
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">Total Stok</span>
                        <span class="text-sm font-bold text-[#1B2A4A]">{{ $totalStok }} pcs</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">Status Stok</span>
                        @if($totalStok > 10)
                            <span class="text-xs font-semibold text-emerald-600">Tersedia</span>
                        @elseif($totalStok > 0)
                            <span class="text-xs font-semibold text-amber-500">Stok Menipis</span>
                        @else
                            <span class="text-xs font-semibold text-rose-500">Habis</span>
                        @endif
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 mt-2">
                        <div class="{{ $totalStok > 10 ? 'bg-emerald-500' : ($totalStok > 0 ? 'bg-amber-400' : 'bg-rose-400') }} h-2 rounded-full transition-all" style="width: {{ min(($totalStok / 100) * 100, 100) }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Detail Tambahan --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-4">Detail Lainnya</h2>
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">Brand</span>
                        <span class="font-semibold text-slate-700">{{ $product->brand ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">Kategori</span>
                        <span class="font-semibold text-slate-700">{{ $product->kategori?->nama_kategori ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">Rating</span>
                        <span class="font-semibold text-slate-700">{{ $product->rating ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                        <span class="text-slate-500">Dibuat</span>
                        <span class="font-semibold text-slate-700">{{ $product->created_at?->format('d M Y') ?? '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="text-slate-500">Terakhir Diubah</span>
                        <span class="font-semibold text-slate-700">{{ $product->updated_at?->format('d M Y') ?? '—' }}</span>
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
                    <button
                        @click="showDeleteModal = true"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-rose-500 hover:bg-rose-50 transition font-medium w-full text-left"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Produk
                    </button>
                </div>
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
                Apakah Anda yakin ingin menghapus <span class="font-semibold text-slate-700">{{ $product->nama_produk }}</span>? Semua varian SKU terkait juga akan dihapus. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="flex items-center gap-3">
                <button
                    @click="showDeleteModal = false"
                    class="flex-1 px-4 py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition"
                >
                    Batal
                </button>
                <form action="{{ route('admin.products.destroy', $product->id_produk) }}" method="POST" class="flex-1">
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
