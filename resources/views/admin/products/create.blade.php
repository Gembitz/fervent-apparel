@extends('admin.layouts.app')

@section('title', 'Tambah Produk Baru — Admin FERVENT APPAREL')

@section('breadcrumb')
    <a href="{{ url('/admin/products') }}" class="hover:text-[#1B2A4A] transition">Data Produk</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">Tambah Produk</span>
@endsection

@section('content')
<div x-data="productForm()">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Tambah Produk Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Lengkapi informasi produk di bawah ini.</p>
        </div>
        <a href="{{ url('/admin/products') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-[#1B2A4A] font-medium transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <form @submit.prevent="submitForm()">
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
                                x-model="form.name"
                                placeholder="Contoh: Structured Azure Wrap Blazer"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                                required
                            >
                        </div>

                        {{-- Brand & SKU --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Brand <span class="text-rose-500">*</span></label>
                                <select
                                    x-model="form.brand"
                                    class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer"
                                >
                                    <option value="">Pilih Brand</option>
                                    <option value="FERVENT ATELIER">FERVENT ATELIER</option>
                                    <option value="FERVENT BASICS">FERVENT BASICS</option>
                                    <option value="STUDIO 94">STUDIO 94</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">SKU</label>
                                <input
                                    type="text"
                                    x-model="form.sku"
                                    placeholder="FA-BLZ-001"
                                    class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition font-mono"
                                >
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Deskripsi Produk</label>
                            <textarea
                                x-model="form.description"
                                rows="4"
                                placeholder="Tulis deskripsi produk yang menarik..."
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition resize-none"
                            ></textarea>
                            <p class="text-[11px] text-slate-400 mt-1" x-text="(form.description ? form.description.length : 0) + '/500 karakter'"></p>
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

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Harga Jual (Rp) <span class="text-rose-500">*</span></label>
                            <input
                                type="number"
                                x-model="form.price"
                                placeholder="489000"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Harga Asli (Rp)</label>
                            <input
                                type="number"
                                x-model="form.originalPrice"
                                placeholder="699000"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Diskon (%)</label>
                            <input
                                type="number"
                                x-model="form.discount"
                                placeholder="30"
                                min="0" max="100"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                            >
                        </div>
                    </div>

                    {{-- Price Preview --}}
                    <div class="mt-4 p-3 bg-slate-50 rounded-xl" x-show="form.price > 0">
                        <p class="text-xs text-slate-500">Pratinjau Harga:</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-lg font-bold text-[#1B2A4A]" x-text="'Rp' + Number(form.price || 0).toLocaleString('id-ID')"></span>
                            <span class="text-sm text-slate-400 line-through" x-show="form.originalPrice > 0" x-text="'Rp' + Number(form.originalPrice || 0).toLocaleString('id-ID')"></span>
                            <span class="text-[11px] font-bold text-[#DC2626] bg-red-50 px-2 py-0.5 rounded" x-show="form.discount > 0" x-text="'-' + form.discount + '%'"></span>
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
                                <button
                                    type="button"
                                    @click="toggleSize('{{ $size }}')"
                                    class="min-w-[2.75rem] h-10 flex items-center justify-center text-xs font-bold rounded-xl border transition-all duration-200 uppercase tracking-wider"
                                    :class="form.sizes.includes('{{ $size }}')
                                        ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-md'
                                        : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A] hover:text-[#1B2A4A]'"
                                >
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Warna --}}
                    <div>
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
                                <button
                                    type="button"
                                    @click="toggleColor('{{ $color['hex'] }}')"
                                    class="w-9 h-9 rounded-full border-2 transition-all duration-200 relative flex items-center justify-center hover:scale-110"
                                    :class="form.colors.includes('{{ $color['hex'] }}')
                                        ? 'ring-2 ring-offset-2 ring-[#2563EB] scale-110'
                                        : ''"
                                    style="background-color: {{ $color['hex'] }}; border-color: {{ $color['hex'] === '#F9FAFB' ? '#d1d5db' : $color['hex'] }};"
                                    title="{{ $color['name'] }}"
                                >
                                    <svg
                                        x-show="form.colors.includes('{{ $color['hex'] }}')"
                                        x-cloak
                                        class="w-4 h-4"
                                        :class="'{{ $color['hex'] }}' === '#F9FAFB' ? 'text-slate-700' : 'text-white'"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    >
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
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
                            x-model="form.status"
                            class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer"
                        >
                            <option value="active">Aktif (Tampil di Toko)</option>
                            <option value="draft">Draft (Tersembunyi)</option>
                        </select>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select
                            x-model="form.category"
                            class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer"
                        >
                            <option value="">Pilih Kategori</option>
                            <option value="Dresses">Dresses</option>
                            <option value="Tops & Blouses">Tops & Blouses</option>
                            <option value="Outerwear">Outerwear</option>
                            <option value="Pants & Trousers">Pants & Trousers</option>
                            <option value="Skirts">Skirts</option>
                            <option value="Loungewear">Loungewear</option>
                        </select>
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Jumlah Stok</label>
                        <input
                            type="number"
                            x-model="form.stock"
                            placeholder="0"
                            min="0"
                            class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                        >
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
                                    x-model="form.badge"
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
                                x-model="form.badge"
                                class="w-4 h-4 text-[#2563EB] border-slate-300 focus:ring-[#2563EB] focus:ring-offset-0"
                            >
                            <span class="text-sm text-slate-400 italic">Tanpa Badge</span>
                        </label>
                    </div>
                </div>

                {{-- Upload Gambar Placeholder --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5">Gambar Produk</h2>
                    <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-[#2563EB]/40 transition cursor-pointer group">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-3 group-hover:text-[#2563EB]/60 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-[#2563EB] transition">Klik untuk unggah gambar</p>
                        <p class="text-[10px] text-slate-400 mt-1">JPG, PNG, WebP. Maks 2MB</p>
                    </div>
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
                        href="{{ url('/admin/products') }}"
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

@push('scripts')
<script>
    function productForm() {
        return {
            form: {
                name: '',
                brand: '',
                sku: '',
                description: '',
                price: '',
                originalPrice: '',
                discount: '',
                category: '',
                status: 'active',
                stock: '',
                badge: '',
                sizes: [],
                colors: [],
            },

            toggleSize(size) {
                const idx = this.form.sizes.indexOf(size);
                if (idx > -1) {
                    this.form.sizes.splice(idx, 1);
                } else {
                    this.form.sizes.push(size);
                }
            },

            toggleColor(hex) {
                const idx = this.form.colors.indexOf(hex);
                if (idx > -1) {
                    this.form.colors.splice(idx, 1);
                } else {
                    this.form.colors.push(hex);
                }
            },

            submitForm() {
                if (!this.form.name || !this.form.price || !this.form.category) {
                    alert('Harap lengkapi field yang wajib diisi (Nama, Harga, Kategori).');
                    return;
                }
                alert('Produk "' + this.form.name + '" berhasil disimpan! (demo)');
                console.log('Form data:', JSON.parse(JSON.stringify(this.form)));
            }
        }
    }
</script>
@endpush

