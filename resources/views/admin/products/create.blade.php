@extends('admin.layouts.app')

@section('title', 'Tambah Produk Baru — Admin FERVENT APPAREL')

@section('breadcrumb')
    <a href="{{ route('admin.products.index') }}" class="hover:text-[#1B2A4A] transition">Data Produk</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">Tambah Produk</span>
@endsection

@section('content')
<div x-data="buildProductForm(@js(old('harga_dasar', '')), @js(old('harga_coret', '')), @js(old('diskon', 0)))">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Tambah Produk Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Lengkapi informasi produk di bawah ini.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-[#1B2A4A] font-medium transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-5 bg-rose-50 border border-rose-200 rounded-xl p-4">
            <p class="text-xs font-bold text-rose-700 uppercase tracking-wider mb-2">Terdapat kesalahan input:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li class="text-xs text-rose-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ========== LEFT: Main Product Info ========== --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Informasi Dasar --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Informasi Dasar
                    </h2>

                    <div class="space-y-4">
                        {{-- Nama Produk --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Nama Produk <span class="text-rose-500">*</span></label>
                            <input
                                type="text"
                                name="nama_produk"
                                value="{{ old('nama_produk') }}"
                                placeholder="Contoh: Structured Azure Wrap Blazer"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition @error('nama_produk') border-rose-400 @enderror"
                                required
                            >
                            @error('nama_produk')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Brand & SKU --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Brand <span class="text-rose-500">*</span></label>
                                <select
                                    name="brand"
                                    class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer @error('brand') border-rose-400 @enderror"
                                >
                                    <option value="">Pilih Brand</option>
                                    @foreach(['FERVENT ATELIER', 'FERVENT BASICS', 'STUDIO 94'] as $b)
                                        <option value="{{ $b }}" {{ old('brand') === $b ? 'selected' : '' }}>{{ $b }}</option>
                                    @endforeach
                                </select>
                                @error('brand')
                                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">SKU</label>
                                <input
                                    type="text"
                                    name="sku"
                                    value="{{ old('sku') }}"
                                    placeholder="FA-BLZ-001"
                                    class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition font-mono"
                                >
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Deskripsi Produk</label>
                            <textarea
                                name="deskripsi"
                                rows="4"
                                placeholder="Tulis deskripsi produk yang menarik..."
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition resize-none"
                            >{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Harga & Diskon --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Harga & Diskon
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" x-data="{
                        hargaAwal: '{{ old('harga_coret', '') }}',
                        diskonPersen: '{{ old('diskon', '') }}',
                        hargaJual: '{{ old('harga_dasar', '') }}',
                        recalc() {
                            let ha = parseFloat(this.hargaAwal) || 0;
                            let dp = parseFloat(this.diskonPersen) || 0;
                            if (ha > 0 && dp > 0) {
                                this.hargaJual = Math.round(ha * (1 - (dp / 100)));
                            } else if (ha > 0 && dp === 0) {
                                this.hargaJual = ha;
                            }
                        }
                    }">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Harga Normal / Asli (Rp)</label>
                            <input
                                type="number"
                                name="harga_coret"
                                x-model="hargaAwal"
                                @input="recalc()"
                                placeholder="699000"
                                min="0"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                            >
                            <p class="text-[11px] text-slate-400 mt-1">Akan menjadi harga tercoret jika ada diskon.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Diskon (%)</label>
                            <input
                                type="number"
                                name="diskon"
                                x-model="diskonPersen"
                                @input="recalc()"
                                placeholder="30"
                                min="0" max="100"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                            >
                            <p class="text-[11px] text-slate-400 mt-1">Masukkan 1 - 100%.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Harga Akhir / Bayar (Rp) <span class="text-rose-500">*</span></label>
                            <input
                                type="number"
                                name="harga_dasar"
                                x-model="hargaJual"
                                placeholder="489000"
                                min="0"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 font-bold placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition @error('harga_dasar') border-rose-400 @enderror"
                                required
                            >
                            <p class="text-[11px] text-blue-600 mt-1 font-medium">Harga aktual yang dibayar pembeli.</p>
                            @error('harga_dasar')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Variasi: Ukuran & Warna --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                        Variasi Produk
                    </h2>

                    {{-- Ukuran --}}
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2.5">Ukuran Tersedia</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $size)
                                <label class="cursor-pointer">
                                    <input type="checkbox" name="sizes[]" value="{{ $size }}"
                                        {{ in_array($size, old('sizes', [])) ? 'checked' : '' }}
                                        class="sr-only peer"
                                    >
                                    <span class="min-w-[2.75rem] h-10 flex items-center justify-center px-3 text-xs font-bold rounded-xl border transition-all duration-200 uppercase tracking-wider cursor-pointer peer-checked:bg-[#1B2A4A] peer-checked:text-white peer-checked:border-[#1B2A4A] peer-checked:shadow-md bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]">
                                        {{ $size }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Warna --}}
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2.5">Warna Tersedia</label>
                        <div class="flex flex-wrap gap-3">
                            @php
                                $colorOptions = [
                                    ['name' => 'Black', 'hex' => '#111827'],
                                    ['name' => 'Navy', 'hex' => '#1B2A4A'],
                                    ['name' => 'Gray', 'hex' => '#6B7280'],
                                    ['name' => 'White', 'hex' => '#F9FAFB'],
                                    ['name' => 'Red', 'hex' => '#DC2626'],
                                    ['name' => 'Blue', 'hex' => '#2563EB'],
                                    ['name' => 'Pink', 'hex' => '#EC4899'],
                                    ['name' => 'Teal', 'hex' => '#0D9488'],
                                ];
                            @endphp
                            @foreach($colorOptions as $color)
                                <label class="cursor-pointer relative group" title="{{ $color['name'] }}">
                                    <input type="checkbox" name="colors[]" value="{{ $color['hex'] }}"
                                        {{ in_array($color['hex'], old('colors', [])) ? 'checked' : '' }}
                                        class="sr-only peer"
                                    >
                                    <span
                                        class="w-9 h-9 rounded-full border-2 flex items-center justify-center transition-all duration-200 hover:scale-110 peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-[#2563EB] peer-checked:scale-110 peer-checked:[&>svg]:block [&>svg]:hidden"
                                        style="background-color: {{ $color['hex'] }}; border-color: {{ $color['hex'] === '#F9FAFB' ? '#d1d5db' : $color['hex'] }};"
                                    >
                                        <svg class="w-4 h-4 {{ $color['hex'] === '#F9FAFB' ? 'text-slate-700' : 'text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Stok default --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Jumlah Stok</label>
                        <input
                            type="number"
                            name="stock"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Stok akan dibagi rata ke setiap kombinasi ukuran × warna yang dipilih.</p>
                    </div>
                </div>
            </div>

            {{-- ========== RIGHT: Sidebar Settings ========== --}}
            <div class="space-y-6">

                {{-- Status & Kategori --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5">Status & Kategori</h2>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Status Produk</label>
                        <select
                            name="status"
                            class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer"
                        >
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif (Tampil di Toko)</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Tersembunyi)</option>
                            <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                        </select>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-4" x-data="{ isNewCategory: false }">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">Kategori <span class="text-rose-500">*</span></label>
                            <button
                                type="button"
                                @click="isNewCategory = !isNewCategory"
                                class="text-[11px] font-semibold text-[#2563EB] hover:underline"
                                x-text="isNewCategory ? 'Pilih dari List' : '+ Kategori Baru'"
                            ></button>
                        </div>

                        <div x-show="!isNewCategory">
                            <select
                                name="kategori_id"
                                :disabled="isNewCategory"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer @error('kategori_id') border-rose-400 @enderror"
                            >
                                <option value="">Pilih Kategori (Pria / Wanita)</option>
                                <optgroup label="── Koleksi Wanita (Women) ──">
                                    @foreach($categories->where('gender', 'women') as $cat)
                                        <option value="{{ $cat->id_kategori }}" {{ old('kategori_id') == $cat->id_kategori ? 'selected' : '' }}>
                                            {{ $cat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="── Koleksi Pria (Men) ──">
                                    @foreach($categories->where('gender', 'men') as $cat)
                                        <option value="{{ $cat->id_kategori }}" {{ old('kategori_id') == $cat->id_kategori ? 'selected' : '' }}>
                                            {{ $cat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </optgroup>
                                @if($categories->where('gender', 'unisex')->isNotEmpty())
                                    <optgroup label="── Unisex / Aksesoris ──">
                                        @foreach($categories->where('gender', 'unisex') as $cat)
                                            <option value="{{ $cat->id_kategori }}" {{ old('kategori_id') == $cat->id_kategori ? 'selected' : '' }}>
                                                {{ $cat->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                        </div>

                        <div x-show="isNewCategory" x-cloak class="space-y-2">
                            <input
                                type="text"
                                name="new_kategori_nama"
                                :disabled="!isNewCategory"
                                placeholder="Contoh: Kemeja Men / Kemeja Women..."
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                            >
                            <select
                                name="new_kategori_gender"
                                :disabled="!isNewCategory"
                                class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2.5 text-slate-700 bg-slate-50 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                            >
                                <option value="women">Khusus Wanita (Women)</option>
                                <option value="men">Khusus Pria (Men)</option>
                                <option value="unisex">Unisex</option>
                            </select>
                            <p class="text-[10px] text-slate-400">Kategori baru otomatis masuk ke kelompok gender yang dipilih.</p>
                        </div>

                        @error('kategori_id')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Badge --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5">Label / Badge</h2>
                    <div class="space-y-2">
                        @foreach(['NEW', 'TRENDING', 'SALE', 'FAST DELIVERY', 'LIMITED EDITION'] as $badge)
                            <label class="flex items-center gap-3 cursor-pointer group py-1">
                                <input
                                    type="radio"
                                    name="badge"
                                    value="{{ $badge }}"
                                    {{ old('badge') === $badge ? 'checked' : '' }}
                                    class="w-4 h-4 text-[#2563EB] border-slate-300 focus:ring-[#2563EB] focus:ring-offset-0"
                                >
                                <span class="text-sm text-slate-600 group-hover:text-[#1B2A4A] transition">{{ $badge }}</span>
                            </label>
                        @endforeach
                        <label class="flex items-center gap-3 cursor-pointer group py-1">
                            <input
                                type="radio"
                                name="badge"
                                value=""
                                {{ old('badge', '') === '' ? 'checked' : '' }}
                                class="w-4 h-4 text-[#2563EB] border-slate-300 focus:ring-[#2563EB] focus:ring-offset-0"
                            >
                            <span class="text-sm text-slate-400 italic">Tanpa Badge</span>
                        </label>
                    </div>
                </div>

                {{-- Upload Gambar --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5">Gambar Produk</h2>

                    {{-- Preview --}}
                    <div
                        x-show="imagePreview"
                        x-cloak
                        class="mb-3 space-y-2"
                    >
                        <div class="rounded-xl overflow-hidden border border-slate-200 aspect-square bg-slate-50">
                            <img :src="imagePreview" alt="Preview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex justify-end">
                            <button
                                type="button"
                                @click="clearImagePreview($refs.imageInputCreate, $refs.imageUrlInputCreate)"
                                class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer"
                            >Hapus Gambar Preview</button>
                        </div>
                    </div>

                    <label class="block border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-[#2563EB]/40 transition cursor-pointer group">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-3 group-hover:text-[#2563EB]/60 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-[#2563EB] transition">Klik untuk unggah gambar</p>
                        <p class="text-[10px] text-slate-400 mt-1">JPG, PNG, WebP — Otomatis dikonversi ke WebP · Maks 5MB</p>
                        <input
                            x-ref="imageInputCreate"
                            type="file"
                            name="gambar"
                            accept="image/*"
                            class="sr-only"
                            @change="previewImage($event)"
                        >
                    </label>

                    <div class="mt-3">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Atau Tempel URL Gambar</label>
                        <input
                            x-ref="imageUrlInputCreate"
                            type="url"
                            name="gambar_url"
                            value="{{ old('gambar_url') }}"
                            placeholder="https://images.unsplash.com/photo-..."
                            @input="previewImageUrl($event.target.value, $refs.imageInputCreate)"
                            class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                        >
                    </div>

                    @error('gambar')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                    @error('gambar_url')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Galeri Foto Tambahan Manual --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider">Galeri Foto Tambahan</h2>
                        <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">Manual</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mb-4 leading-relaxed">Tambahkan beberapa sudut foto produk secara manual (upload file atau tempel beberapa URL) agar galeri produk akurat.</p>

                    {{-- Preview File Galeri --}}
                    <div x-show="galeriFilePreviews.length > 0" x-cloak class="mb-3 space-y-2">
                        <div class="grid grid-cols-3 gap-2">
                            <template x-for="(item, idx) in galeriFilePreviews" :key="idx">
                                <div class="aspect-[3/4] rounded-lg overflow-hidden border border-slate-200 bg-slate-50">
                                    <img :src="item.url" :alt="item.name" class="w-full h-full object-cover">
                                </div>
                            </template>
                        </div>
                        <div class="flex justify-end">
                            <button type="button" @click="clearGaleriFiles($refs.galeriFilesCreate)" class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">
                                Hapus File Terpilih
                            </button>
                        </div>
                    </div>

                    <label class="block border-2 border-dashed border-slate-200 rounded-xl p-4 text-center hover:border-[#2563EB]/40 transition cursor-pointer group">
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-[#2563EB] transition">+ Pilih Beberapa File Foto Galeri</p>
                        <p class="text-[10px] text-slate-400 mt-1">Bisa pilih lebih dari 1 foto · Maks 10 foto</p>
                        <input
                            x-ref="galeriFilesCreate"
                            type="file"
                            name="galeri_files[]"
                            accept="image/*"
                            multiple
                            class="sr-only"
                            @change="previewGaleriFiles($event)"
                        >
                    </label>

                    {{-- Input Beberapa URL Galeri Manual --}}
                    <div class="mt-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Atau Tambah URL Foto Galeri</label>
                            <button
                                type="button"
                                @click="addGaleriUrl()"
                                class="text-[11px] font-bold text-[#2563EB] hover:underline cursor-pointer"
                            >+ Tambah URL</button>
                        </div>
                        <template x-for="(url, idx) in galeriUrls" :key="idx">
                            <div class="flex items-center gap-2">
                                <template x-if="url && (url.startsWith('http://') || url.startsWith('https://'))">
                                    <img :src="url" class="w-9 h-11 rounded-lg object-cover border border-slate-200 shrink-0 bg-slate-50">
                                </template>
                                <input
                                    type="url"
                                    name="galeri_urls[]"
                                    x-model="galeriUrls[idx]"
                                    placeholder="https://images.unsplash.com/photo-..."
                                    class="flex-1 text-xs border border-slate-200 rounded-xl px-3 py-2 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                                >
                                <button
                                    type="button"
                                    @click="removeGaleriUrl(idx)"
                                    class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition cursor-pointer"
                                    title="Hapus baris URL"
                                >&times;</button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Upload Video Produk (Opsional) --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span>Video Produk</span>
                        </h2>
                        <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">Opsional</span>
                    </div>

                    {{-- Preview Video --}}
                    <div x-show="videoPreview" x-cloak class="mb-3 space-y-2">
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-black aspect-[3/4]">
                            <video :src="videoPreview" controls playsinline class="w-full h-full object-contain"></video>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                            <span class="truncate font-medium" x-text="videoFileName"></span>
                            <button
                                type="button"
                                @click="clearVideoPreview($refs.videoInputCreate)"
                                class="text-rose-600 hover:underline font-bold ml-2 shrink-0 cursor-pointer"
                            >Hapus</button>
                        </div>
                    </div>

                    <label class="block border-2 border-dashed border-slate-200 rounded-xl p-5 text-center hover:border-[#2563EB]/40 transition cursor-pointer group">
                        <svg class="w-9 h-9 text-slate-300 mx-auto mb-2 group-hover:text-[#2563EB]/60 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-[#2563EB] transition">Klik untuk unggah video produk</p>
                        <p class="text-[10px] text-slate-400 mt-1">MP4, WebM, MOV · Maks 50MB</p>
                        <input
                            x-ref="videoInputCreate"
                            type="file"
                            name="video"
                            accept="video/mp4,video/webm,video/quicktime,video/ogg"
                            class="sr-only"
                            @change="previewVideo($event)"
                        >
                    </label>

                    <div class="mt-3">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Atau Tempel URL Video (MP4)</label>
                        <input
                            type="url"
                            name="video_url"
                            value="{{ old('video_url') }}"
                            placeholder="https://.../lookbook-video.mp4"
                            class="w-full text-xs border border-slate-200 rounded-xl px-3 py-2 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                        >
                    </div>

                    @error('video')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                    @error('video_url')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Action Buttons --}}
                <div class="space-y-3">
                    <button
                        type="submit"
                        class="w-full bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-bold uppercase tracking-widest py-3.5 rounded-xl transition-all duration-200 shadow-md shadow-blue-500/20 hover:shadow-lg flex items-center justify-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Produk
                    </button>
                    <a
                        href="{{ route('admin.products.index') }}"
                        class="w-full block text-center text-xs font-semibold text-slate-500 hover:text-slate-700 uppercase tracking-wider py-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition"
                    >
                        Batal
                    </a>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@include('admin.products._product_form_script')
