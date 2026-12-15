@extends('admin.layouts.app')

@section('title', 'Tambah Varian Produk — Admin FERVENT APPAREL')

@section('breadcrumb')
    <a href="{{ url('/admin/products') }}" class="hover:text-[#1B2A4A] transition">Admin</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <a href="{{ url('/admin/variants') }}" class="hover:text-[#1B2A4A] transition">Stok & Varian</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">Tambah Varian Baru</span>
@endsection

@section('content')
<div x-data="createVariantForm()">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Tambah Varian Warna & Ukuran</h1>
            <p class="text-sm text-slate-500 mt-0.5">Buat SKU varian baru untuk produk dengan alokasi stok fisik awal.</p>
        </div>
        <a href="{{ url('/admin/variants') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-[#1B2A4A] font-medium transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Varian
        </a>
    </div>

    {{-- Form Container --}}
    <form @submit.prevent="submitForm()">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main Form Fields --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Card 1: Produk & Kombinasi Varian --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                        Kombinasi Produk & Varian
                    </h2>

                    <div class="space-y-5">
                        {{-- Pilih Produk --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Pilih Produk Induk <span class="text-rose-500">*</span>
                            </label>
                            <select
                                x-model.number="form.produk_id"
                                @change="updateSku()"
                                class="w-full text-sm border border-slate-200 rounded-xl px-4 py-3 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition cursor-pointer"
                                required
                            >
                                <option value="">-- Pilih Produk --</option>
                                @foreach($products as $prod)
                                    <option value="{{ $prod['id_produk'] }}">{{ $prod['nama_produk'] }} ({{ $prod['kode'] }})</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Pilihan Warna --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">
                                Pilihan Warna Varian <span class="text-rose-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                <template x-for="color in colors" :key="color.name">
                                    <button
                                        type="button"
                                        @click="selectColor(color)"
                                        class="flex items-center gap-2.5 p-3 rounded-xl border text-xs font-semibold transition text-left"
                                        :class="form.warna === color.name
                                            ? 'border-[#2563EB] bg-blue-50/60 text-[#1B2A4A] ring-2 ring-[#2563EB]/20'
                                            : 'border-slate-200 hover:border-slate-300 text-slate-600 bg-white'"
                                    >
                                        <span class="w-4 h-4 rounded-full border border-slate-300 shrink-0" :style="'background-color: ' + color.hex"></span>
                                        <span class="truncate" x-text="color.name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Pilihan Ukuran --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">
                                Pilihan Ukuran (Size) <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex flex-wrap gap-2.5">
                                <template x-for="sz in sizes" :key="sz">
                                    <button
                                        type="button"
                                        @click="selectSize(sz)"
                                        class="min-w-[3rem] h-11 px-4 flex items-center justify-center text-xs font-bold rounded-xl border transition uppercase tracking-wider"
                                        :class="form.ukuran === sz
                                            ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-xs'
                                            : 'bg-white text-slate-600 border-slate-200 hover:border-[#1B2A4A]'"
                                        x-text="sz"
                                    ></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Pengelolaan Stok Fisik (AC #2 & AC #3) --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        Alokasi Stok Fisik Awal
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">
                                Jumlah Stok Fisik <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    type="number"
                                    min="0"
                                    step="1"
                                    x-model.number="form.stok_fisik"
                                    @input="validateStock()"
                                    placeholder="0"
                                    class="w-full text-lg font-bold text-[#1B2A4A] border rounded-xl px-4 py-3 placeholder-slate-300 focus:outline-hidden transition"
                                    :class="stockError ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB]'"
                                    required
                                >
                                <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-bold text-slate-400">
                                    Pcs / Unit
                                </span>
                            </div>

                            {{-- Error Message (Sistem Menolak Angka Negatif) --}}
                            <p x-show="stockError" x-cloak class="text-xs text-rose-600 font-semibold mt-1.5 flex items-center gap-1">
                                <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span x-text="stockError"></span>
                            </p>
                            <p x-show="!stockError" class="text-[11px] text-slate-400 mt-1">
                                * Nilai harus berupa bilangan bulat &ge; 0. Sistem otomatis menolak nilai negatif.
                            </p>
                        </div>

                        {{-- Quick Presets --}}
                        <div>
                            <span class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-2">Preset Stok Cepat:</span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="setPresetStock(10)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">10 pcs</button>
                                <button type="button" @click="setPresetStock(25)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">25 pcs</button>
                                <button type="button" @click="setPresetStock(50)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">50 pcs</button>
                                <button type="button" @click="setPresetStock(100)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">100 pcs</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar Summary & Action --}}
            <div class="space-y-6">

                {{-- Pratinjau SKU Varian --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-4">Ringkasan SKU Baru</h2>

                    <div class="space-y-3">
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider font-bold block">Kode SKU Dihasilkan</span>
                            <span class="text-sm font-mono font-bold text-[#1B2A4A] mt-0.5 block break-all" x-text="computedSku || 'Lengkapi form lebih dulu'"></span>
                        </div>

                        <div class="flex items-center justify-between text-xs py-2 border-b border-slate-50">
                            <span class="text-slate-500">Warna Terpilih</span>
                            <div class="flex items-center gap-1.5 font-semibold text-slate-700">
                                <span class="w-3 h-3 rounded-full border border-slate-300" :style="'background-color: ' + form.warna_hex"></span>
                                <span x-text="form.warna"></span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs py-2 border-b border-slate-50">
                            <span class="text-slate-500">Ukuran Terpilih</span>
                            <span class="font-bold text-[#1B2A4A] bg-slate-100 px-2 py-0.5 rounded" x-text="form.ukuran"></span>
                        </div>

                        <div class="flex items-center justify-between text-xs py-2">
                            <span class="text-slate-500">Alokasi Stok Awal</span>
                            <span class="font-bold text-[#2563EB]" x-text="(form.stok_fisik || 0) + ' pcs'"></span>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="space-y-3">
                    <button
                        type="submit"
                        :disabled="!isValid"
                        class="w-full bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-xs font-bold uppercase tracking-widest py-3.5 rounded-xl transition-all duration-200 shadow-md shadow-blue-500/20 hover:shadow-lg flex items-center justify-center gap-2 disabled:opacity-40 disabled:cursor-not-allowed"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Varian SKU
                    </button>
                    <a
                        href="{{ url('/admin/variants') }}"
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
    function createVariantForm() {
        return {
            products: @json($products),
            colors: [
                { name: 'Navy Blue', hex: '#1B2A4A', code: 'NVY' },
                { name: 'Azure Blue', hex: '#2563EB', code: 'AZR' },
                { name: 'Crisp White', hex: '#F9FAFB', code: 'WHT' },
                { name: 'Midnight Black', hex: '#111827', code: 'BLK' },
                { name: 'Terracotta', hex: '#DC2626', code: 'TER' },
                { name: 'Sage Green', hex: '#0D9488', code: 'SAG' },
                { name: 'Slate Gray', hex: '#6B7280', code: 'GRY' },
                { name: 'Soft Pink', hex: '#EC4899', code: 'PNK' },
            ],
            sizes: ['XS', 'S', 'M', 'L', 'XL', 'XXL'],

            form: {
                produk_id: '',
                warna: 'Navy Blue',
                warna_hex: '#1B2A4A',
                warna_code: 'NVY',
                ukuran: 'M',
                stok_fisik: 15,
            },

            stockError: '',
            computedSku: '',

            init() {
                if (this.products.length) {
                    this.form.produk_id = this.products[0].id_produk;
                }
                this.updateSku();
            },

            selectColor(c) {
                this.form.warna = c.name;
                this.form.warna_hex = c.hex;
                this.form.warna_code = c.code;
                this.updateSku();
            },

            selectSize(s) {
                this.form.ukuran = s;
                this.updateSku();
            },

            setPresetStock(val) {
                this.form.stok_fisik = val;
                this.validateStock();
            },

            updateSku() {
                const p = this.products.find(item => item.id_produk === Number(this.form.produk_id));
                const code = p ? p.kode : 'PROD';
                this.computedSku = `${code}-${this.form.warna_code}-${this.form.ukuran}`;
            },

            validateStock() {
                if (this.form.stok_fisik === null || this.form.stok_fisik === '' || isNaN(this.form.stok_fisik)) {
                    this.stockError = 'Jumlah stok fisik wajib diisi.';
                    return false;
                }
                // AC #3: Sistem menolak angka negatif
                if (this.form.stok_fisik < 0) {
                    this.stockError = 'Sistem menolak angka negatif! Stok fisik harus berupa bilangan >= 0.';
                    return false;
                }
                this.stockError = '';
                return true;
            },

            get isValid() {
                return this.form.produk_id &&
                       this.form.warna &&
                       this.form.ukuran &&
                       this.form.stok_fisik !== '' &&
                       !isNaN(this.form.stok_fisik) &&
                       this.form.stok_fisik >= 0;
            },

            async submitForm() {
                if (!this.validateStock()) return;

                try {
                    const res = await fetch(`{{ route('admin.variants.store') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            produk_id: Number(this.form.produk_id),
                            warna: this.form.warna,
                            ukuran: this.form.ukuran,
                            stok_fisik: Number(this.form.stok_fisik),
                        }),
                    });

                    const json = await res.json();

                    if (!res.ok || !json.success) {
                        const firstError = json.errors ? Object.values(json.errors)[0]?.[0] : null;
                        this.stockError = firstError || json.message || 'Gagal menyimpan varian SKU ke database.';
                        return;
                    }

                    window.location.href = "{{ route('admin.variants.index') }}";
                } catch (err) {
                    this.stockError = 'Terjadi kesalahan jaringan saat menyimpan varian SKU.';
                }
            }
        }
    }
</script>
@endpush

