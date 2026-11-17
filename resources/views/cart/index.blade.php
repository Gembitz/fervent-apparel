@extends('layout.app')

@section('title', 'Keranjang Belanja — FERVENT APPAREL')

@section('content')
<div
    class="bg-[#F8F9FA] text-slate-800 min-h-screen py-6 md:py-10"
    x-data="{
        items: [],
        selectedVoucher: null,
        voucherInput: '',
        voucherError: '',
        voucherSuccess: '',
        availableVouchers: @js($availableVouchers),
        defaultShippingEstimate: 18000,

        init() {
            try {
                let saved = JSON.parse(localStorage.getItem('fervent_cart') || '[]');
                if (!Array.isArray(saved) || saved.length === 0) {
                    // Seed contoh produk awal jika keranjang masih baru pertama dibuka
                    saved = [
                        {
                            id: 9,
                            name: 'MCM Stark Side Studs Backpack in Visetos Black',
                            brand: 'MCM',
                            sku: 'MCM-STK-4239575',
                            price: 18500000,
                            originalPrice: 21500000,
                            discount: 14,
                            image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=800&q=80',
                            size: 'Medium (40cm)',
                            color: '#111827',
                            colorName: 'Black / Noir',
                            quantity: 1,
                            maxStock: 8,
                            selected: true
                        },
                        {
                            id: 1,
                            name: 'Structured Azure Wrap Blazer',
                            brand: 'FERVENT ATELIER',
                            sku: 'FA-BLZ-001',
                            price: 489000,
                            originalPrice: 699000,
                            discount: 30,
                            image: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80',
                            size: 'M',
                            color: '#1B2A4A',
                            colorName: 'Midnight Navy',
                            quantity: 1,
                            maxStock: 18,
                            selected: true
                        }
                    ];
                    localStorage.setItem('fervent_cart', JSON.stringify(saved));
                }

                // Pastikan setiap item memiliki properti selected
                this.items = saved.map(item => ({
                    ...item,
                    selected: item.selected !== false
                }));
            } catch(e) {
                this.items = [];
            }

            // Cek voucher tersimpan
            try {
                const savedVoucher = JSON.parse(localStorage.getItem('fervent_voucher'));
                if (savedVoucher) {
                    this.selectedVoucher = savedVoucher;
                    this.voucherInput = savedVoucher.code;
                }
            } catch(e) {}

            this.syncStorage();
        },

        syncStorage() {
            try {
                localStorage.setItem('fervent_cart', JSON.stringify(this.items));
                window.dispatchEvent(new CustomEvent('cart-updated'));
            } catch(e) {}
        },

        get selectedItems() {
            return this.items.filter(item => item.selected);
        },

        get isAllSelected() {
            return this.items.length > 0 && this.items.every(item => item.selected);
        },

        toggleSelectAll() {
            const nextState = !this.isAllSelected;
            this.items.forEach(item => item.selected = nextState);
            this.syncStorage();
        },

        increaseQty(index) {
            const item = this.items[index];
            const max = item.maxStock || 20;
            if (item.quantity < max) {
                item.quantity++;
                this.syncStorage();
            }
        },

        decreaseQty(index) {
            const item = this.items[index];
            if (item.quantity > 1) {
                item.quantity--;
                this.syncStorage();
            } else {
                this.removeItem(index);
            }
        },

        removeItem(index) {
            this.items.splice(index, 1);
            this.syncStorage();
        },

        clearCart() {
            if (confirm('Apakah Anda yakin ingin mengosongkan seluruh isi keranjang belanja?')) {
                this.items = [];
                this.selectedVoucher = null;
                localStorage.removeItem('fervent_voucher');
                this.syncStorage();
            }
        },

        get subtotal() {
            return this.selectedItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        get totalSavings() {
            return this.selectedItems.reduce((sum, item) => {
                if (item.originalPrice && item.originalPrice > item.price) {
                    return sum + ((item.originalPrice - item.price) * item.quantity);
                }
                return sum;
            }, 0);
        },

        get discountAmount() {
            if (!this.selectedVoucher) return 0;
            const sub = this.subtotal;
            if (sub < (this.selectedVoucher.min_spend || 0)) return 0;

            if (this.selectedVoucher.type === 'percent') {
                const disc = sub * (this.selectedVoucher.value / 100);
                return Math.min(disc, this.selectedVoucher.max_discount || disc);
            }
            if (this.selectedVoucher.type === 'fixed' || this.selectedVoucher.type === 'shipping') {
                return Math.min(sub, this.selectedVoucher.value);
            }
            return 0;
        },

        get shippingCost() {
            if (this.selectedItems.length === 0) return 0;
            if (this.selectedVoucher && this.selectedVoucher.type === 'shipping') {
                return 0;
            }
            // Bebas ongkir jika belanja di atas 500.000
            if (this.subtotal >= 500000) {
                return 0;
            }
            return this.defaultShippingEstimate;
        },

        get grandTotal() {
            if (this.selectedItems.length === 0) return 0;
            return Math.max(0, this.subtotal + this.shippingCost - this.discountAmount);
        },

        applyVoucher(code) {
            this.voucherError = '';
            this.voucherSuccess = '';
            const searchCode = (code || this.voucherInput || '').trim().toUpperCase();

            if (!searchCode) {
                this.voucherError = 'Silakan masukkan kode voucher terlebih dahulu.';
                return;
            }

            const found = this.availableVouchers.find(v => v.code === searchCode);
            if (!found) {
                this.voucherError = `Kode voucher '${searchCode}' tidak valid atau sudah kadaluarsa.`;
                return;
            }

            if (this.subtotal < found.min_spend) {
                this.voucherError = `Minimum transaksi untuk voucher ini adalah Rp${new Intl.NumberFormat('id-ID').format(found.min_spend)}.`;
                return;
            }

            this.selectedVoucher = found;
            this.voucherInput = found.code;
            this.voucherSuccess = `Voucher '${found.code}' berhasil digunakan! Hemat Rp${new Intl.NumberFormat('id-ID').format(this.discountAmount)}.`;
            try {
                localStorage.setItem('fervent_voucher', JSON.stringify(found));
            } catch(e) {}
        },

        removeVoucher() {
            this.selectedVoucher = null;
            this.voucherInput = '';
            this.voucherSuccess = '';
            this.voucherError = '';
            try {
                localStorage.removeItem('fervent_voucher');
            } catch(e) {}
        },

        proceedToCheckout() {
            if (this.selectedItems.length === 0) {
                alert('Pilih setidaknya satu produk untuk melanjutkan checkout.');
                return;
            }
            // Simpan state item yang dipilih dan diskon untuk checkout
            try {
                localStorage.setItem('fervent_checkout_items', JSON.stringify(this.selectedItems));
                if (this.selectedVoucher) {
                    localStorage.setItem('fervent_voucher', JSON.stringify(this.selectedVoucher));
                }
            } catch(e) {}

            window.location.href = '{{ route('checkout.index') }}';
        },

        formatPrice(val) {
            return new Intl.NumberFormat('id-ID').format(val || 0);
        }
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb & Progress Stepper --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200">
            <div>
                <nav class="flex items-center text-xs text-slate-500 font-medium tracking-wide uppercase mb-1">
                    <a href="{{ url('/') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-[#1B2A4A] font-bold">Keranjang Belanja</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#1B2A4A]">Keranjang Belanja</h1>
            </div>

            {{-- Checkout Stepper Indicator --}}
            <div class="flex items-center gap-2 sm:gap-3 text-xs">
                <div class="flex items-center gap-2 font-bold text-[#1B2A4A]">
                    <span class="w-6 h-6 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center text-[11px]">1</span>
                    <span>Keranjang</span>
                </div>
                <div class="w-6 sm:w-10 h-0.5 bg-slate-300"></div>
                <div class="flex items-center gap-2 font-medium text-slate-400">
                    <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[11px]">2</span>
                    <span>Pengiriman &amp; Pembayaran</span>
                </div>
                <div class="w-6 sm:w-10 h-0.5 bg-slate-300"></div>
                <div class="flex items-center gap-2 font-medium text-slate-400">
                    <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[11px]">3</span>
                    <span>Selesai</span>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT: Two Column Grid when items exist --}}
        <template x-if="items.length > 0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- LEFT COLUMN: Cart Items Table (8 Cols) --}}
                <div class="lg:col-span-8 space-y-4">

                    {{-- Bulk Actions Bar --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex items-center justify-between shadow-xs">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                :checked="isAllSelected"
                                @change="toggleSelectAll()"
                                class="w-4 h-4 rounded text-[#1B2A4A] focus:ring-[#1B2A4A] border-slate-300"
                            >
                            <span class="text-xs sm:text-sm font-bold text-[#1B2A4A]">
                                Pilih Semua (<span x-text="selectedItems.length"></span>/<span x-text="items.length"></span> Produk)
                            </span>
                        </label>

                        <button
                            type="button"
                            @click="clearCart()"
                            class="text-xs text-red-600 hover:text-red-700 font-semibold hover:underline flex items-center gap-1.5 transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Hapus Semua</span>
                        </button>
                    </div>

                    {{-- Cart Items List --}}
                    <div class="space-y-3">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-sm transition hover:shadow-md">
                                <div class="flex items-start gap-3 sm:gap-4">
                                    {{-- Checkbox --}}
                                    <div class="pt-2 sm:pt-4">
                                        <input
                                            type="checkbox"
                                            x-model="item.selected"
                                            @change="syncStorage()"
                                            class="w-4 h-4 rounded text-[#1B2A4A] focus:ring-[#1B2A4A] border-slate-300 cursor-pointer"
                                        >
                                    </div>

                                    {{-- Product Image --}}
                                    <a :href="'/products/' + (item.sku ? item.sku.toLowerCase() : item.id)" class="shrink-0 w-20 sm:w-24 aspect-[3/4] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 relative group">
                                        <img :src="item.image" :alt="item.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    </a>

                                    {{-- Product Info & Price --}}
                                    <div class="flex-1 min-w-0 flex flex-col justify-between self-stretch">
                                        <div>
                                            {{-- Brand & Remove Button --}}
                                            <div class="flex items-start justify-between gap-2">
                                                <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-widest text-[#1B2A4A]/70" x-text="item.brand"></span>
                                                <button
                                                    type="button"
                                                    @click="removeItem(index)"
                                                    class="text-slate-400 hover:text-red-600 transition p-1 -mr-1"
                                                    title="Hapus Barang"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>

                                            {{-- Product Title --}}
                                            <a :href="'/products/' + (item.sku ? item.sku.toLowerCase() : item.id)" class="text-xs sm:text-sm font-bold text-[#1B2A4A] hover:text-blue-600 transition block truncate" x-text="item.name"></a>

                                            {{-- Selected Variant Badge (Size & Color) --}}
                                            <div class="flex flex-wrap items-center gap-2 mt-1.5 text-[11px] text-slate-600">
                                                <span class="inline-flex items-center gap-1.5 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200">
                                                    <span class="w-2.5 h-2.5 rounded-full border border-slate-300" :style="'background-color: ' + (item.color || '#111827')"></span>
                                                    <span x-text="item.colorName || 'Standar'"></span>
                                                </span>
                                                <span class="inline-flex items-center bg-slate-100 px-2.5 py-1 rounded-lg font-semibold border border-slate-200">
                                                    Ukuran: <strong class="ml-1 text-[#1B2A4A]" x-text="item.size || 'M'"></strong>
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Price & Quantity Controls --}}
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-4 pt-3 border-t border-slate-100">
                                            {{-- Pricing with Discount --}}
                                            <div>
                                                <div class="flex items-baseline gap-2">
                                                    <span class="text-sm sm:text-base font-extrabold text-[#1B2A4A]">
                                                        Rp<span x-text="formatPrice(item.price)"></span>
                                                    </span>
                                                    <template x-if="item.originalPrice && item.originalPrice > item.price">
                                                        <span class="text-xs text-slate-400 line-through">
                                                            Rp<span x-text="formatPrice(item.originalPrice)"></span>
                                                        </span>
                                                    </template>
                                                    <template x-if="item.discount > 0">
                                                        <span class="text-[10px] font-bold text-red-600 bg-red-50 px-1.5 py-0.5 rounded border border-red-200">
                                                            -<span x-text="item.discount"></span>%
                                                        </span>
                                                    </template>
                                                </div>
                                                <span class="text-[10px] text-slate-400 block mt-0.5">
                                                    Subtotal: <strong class="text-slate-700">Rp<span x-text="formatPrice(item.price * item.quantity)"></span></strong>
                                                </span>
                                            </div>

                                            {{-- Stepper Quantity --}}
                                            <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50 self-start sm:self-auto">
                                                <button
                                                    type="button"
                                                    @click="decreaseQty(index)"
                                                    class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition font-bold"
                                                    title="Kurangi"
                                                >
                                                    -
                                                </button>
                                                <input
                                                    type="text"
                                                    readonly
                                                    :value="item.quantity"
                                                    class="w-10 h-8 text-center text-xs font-bold text-[#1B2A4A] bg-transparent border-0 focus:ring-0 p-0"
                                                >
                                                <button
                                                    type="button"
                                                    @click="increaseQty(index)"
                                                    :disabled="item.quantity >= (item.maxStock || 20)"
                                                    class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 disabled:opacity-30 transition font-bold"
                                                    title="Tambah"
                                                >
                                                    +
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Guarantee Banner Box --}}
                    <div class="bg-blue-50/60 rounded-2xl border border-blue-200/70 p-4 text-xs text-slate-700 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <span class="font-bold text-[#1B2A4A] block">Jaminan Perlindungan Belanja FERVENT</span>
                            <span class="text-slate-600 text-[11px]">100% Produk Original dari Brand Resmi • Gratis Pengembalian 30 Hari Tanpa Biaya • Asuransi Pengiriman Penuh</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: Sticky Order Summary & Voucher (4 Cols) --}}
                <div class="lg:col-span-4 space-y-4">

                    {{-- Promo / Voucher Coupon Card --}}
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm space-y-3">
                        <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                            <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 7H12a1 1 0 100-2H8.414l1.293-1.293z" clip-rule="evenodd"/></svg>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]">Kupon &amp; Voucher Diskon</span>
                        </div>

                        {{-- Input Code Form --}}
                        <div class="flex items-center gap-2">
                            <input
                                type="text"
                                x-model="voucherInput"
                                placeholder="Masukkan kode voucher"
                                class="flex-1 uppercase font-mono text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                @keydown.enter.prevent="applyVoucher()"
                            >
                            <button
                                type="button"
                                @click="applyVoucher()"
                                class="bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-xl transition shrink-0"
                            >
                                Terapkan
                            </button>
                        </div>

                        {{-- Status Alert Feedback --}}
                        <template x-if="voucherSuccess">
                            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs px-3 py-2 rounded-xl flex items-center justify-between">
                                <span class="font-medium" x-text="voucherSuccess"></span>
                                <button type="button" @click="removeVoucher()" class="text-emerald-700 hover:text-emerald-900 font-bold ml-2 text-sm">&times;</button>
                            </div>
                        </template>

                        <template x-if="voucherError">
                            <div class="bg-red-50 border border-red-200 text-red-700 text-xs px-3 py-2 rounded-xl font-medium" x-text="voucherError"></div>
                        </template>

                        {{-- Recommended Clickable Vouchers List --}}
                        <div class="space-y-2 pt-1">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Voucher Rekomendasi:</span>
                            <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                                <template x-for="v in availableVouchers" :key="v.code">
                                    <div
                                        @click="applyVoucher(v.code)"
                                        class="p-2.5 rounded-xl border transition cursor-pointer flex items-center justify-between text-left"
                                        :class="selectedVoucher && selectedVoucher.code === v.code ? 'border-emerald-500 bg-emerald-50/40 ring-1 ring-emerald-500' : 'border-slate-200 hover:border-slate-400 bg-slate-50/50'"
                                    >
                                        <div class="min-w-0 pr-2">
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-mono font-bold text-xs text-[#1B2A4A]" x-text="v.code"></span>
                                                <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.2 rounded bg-amber-100 text-amber-800" x-text="v.badge"></span>
                                            </div>
                                            <p class="text-[10px] text-slate-500 truncate mt-0.5" x-text="v.description"></p>
                                        </div>
                                        <button
                                            type="button"
                                            class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-md shrink-0 transition"
                                            :class="selectedVoucher && selectedVoucher.code === v.code ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-700 hover:bg-slate-300'"
                                            x-text="selectedVoucher && selectedVoucher.code === v.code ? 'Dipakai' : 'Pakai'"
                                        ></button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    {{-- Sticky Summary Card --}}
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm sticky top-24 space-y-4">
                        <h2 class="text-base font-serif font-bold text-[#1B2A4A] pb-3 border-b border-slate-100">
                            Ringkasan Belanja
                        </h2>

                        <div class="space-y-2.5 text-xs text-slate-600">
                            {{-- Total Items --}}
                            <div class="flex items-center justify-between">
                                <span>Total Item Dipilih</span>
                                <span class="font-bold text-slate-800">
                                    <span x-text="selectedItems.reduce((acc, i) => acc + i.quantity, 0)"></span> Barang
                                </span>
                            </div>

                            {{-- Subtotal --}}
                            <div class="flex items-center justify-between">
                                <span>Subtotal Produk</span>
                                <span class="font-semibold text-slate-800">
                                    Rp<span x-text="formatPrice(subtotal)"></span>
                                </span>
                            </div>

                            {{-- Product Discount Savings --}}
                            <template x-if="totalSavings > 0">
                                <div class="flex items-center justify-between text-emerald-600">
                                    <span>Hemat Diskon Produk</span>
                                    <span class="font-semibold">
                                        -Rp<span x-text="formatPrice(totalSavings)"></span>
                                    </span>
                                </div>
                            </template>

                            {{-- Voucher Discount --}}
                            <template x-if="discountAmount > 0">
                                <div class="flex items-center justify-between text-emerald-600 font-semibold">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        <span>Diskon Voucher</span>
                                    </span>
                                    <span>-Rp<span x-text="formatPrice(discountAmount)"></span></span>
                                </div>
                            </template>

                            {{-- Shipping Cost --}}
                            <div class="flex items-center justify-between">
                                <span>Estimasi Ongkir</span>
                                <span>
                                    <template x-if="shippingCost === 0">
                                        <span class="font-bold text-emerald-600 uppercase text-[10px] bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">GRATIS</span>
                                    </template>
                                    <template x-if="shippingCost > 0">
                                        <span class="font-semibold text-slate-800">Rp<span x-text="formatPrice(shippingCost)"></span></span>
                                    </template>
                                </span>
                            </div>

                            <template x-if="subtotal < 500000 && shippingCost > 0">
                                <p class="text-[10px] text-amber-700 bg-amber-50 p-2 rounded-lg border border-amber-200">
                                    💡 Tambah belanja Rp<span x-text="formatPrice(500000 - subtotal)"></span> lagi untuk nikmati <strong>Bebas Ongkir</strong>!
                                </p>
                            </template>
                        </div>

                        {{-- Grand Total --}}
                        <div class="pt-4 border-t border-slate-200">
                            <div class="flex items-baseline justify-between mb-1">
                                <span class="text-sm font-bold text-slate-800">Total Tagihan</span>
                                <span class="text-xl sm:text-2xl font-serif font-black text-[#1B2A4A]">
                                    Rp<span x-text="formatPrice(grandTotal)"></span>
                                </span>
                            </div>
                            <span class="text-[10px] text-slate-400 block text-right">Sudah termasuk PPN jika berlaku</span>
                        </div>

                        {{-- Checkout CTA Button --}}
                        <button
                            type="button"
                            @click="proceedToCheckout()"
                            :disabled="selectedItems.length === 0"
                            class="w-full bg-[#1B2A4A] hover:bg-[#2563EB] disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold py-4 px-6 rounded-2xl text-xs sm:text-sm tracking-widest uppercase transition-all duration-300 shadow-xl shadow-[#1B2A4A]/20 flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <span>Lanjut ke Checkout</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>

                        <div class="flex items-center justify-center gap-4 pt-2 text-slate-400 text-[10px]">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Enkripsi SSL 256-bit
                            </span>
                            <span>•</span>
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Pembayaran Aman
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </template>

        {{-- EMPTY STATE: When cart has no items --}}
        <template x-if="items.length === 0">
            <div class="bg-white rounded-3xl p-10 sm:p-16 border border-slate-200 text-center max-w-2xl mx-auto shadow-sm my-6">
                <div class="w-24 h-24 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-serif font-bold text-[#1B2A4A] mb-2">Keranjang Belanja Anda Kosong</h2>
                <p class="text-sm text-slate-500 max-w-md mx-auto mb-8">
                    Belum ada barang di keranjang belanja. Temukan busana kontemporer, tas mewah, dan aksesoris eksklusif di etalase FERVENT APPAREL.
                </p>
                <a
                    href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-xs font-bold uppercase tracking-wider py-4 px-8 rounded-2xl transition shadow-lg shadow-[#1B2A4A]/20"
                >
                    <span>Mulai Belanja Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </template>

        {{-- Recommended Products Carousel / Cross-Selling --}}
        @if(!empty($recommendedProducts) && $recommendedProducts->count() > 0)
            <div class="mt-14 pt-10 border-t border-slate-200">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase text-amber-600 block">Koleksi Pilihan</span>
                        <h3 class="text-xl sm:text-2xl font-serif font-bold text-[#1B2A4A]">Rekomendasi Busana Eksklusif</h3>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-xs font-bold text-[#1B2A4A] hover:text-blue-600 transition flex items-center gap-1">
                        <span>Lihat Semua</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                    @foreach($recommendedProducts as $rec)
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition group flex flex-col justify-between">
                            <a href="{{ route('products.show', $rec->slug) }}" class="block relative aspect-[3/4] bg-slate-100 overflow-hidden">
                                <img src="{{ $rec->gambar_url }}" alt="{{ $rec->nama_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @if($rec->diskon > 0)
                                    <span class="absolute top-2.5 right-2.5 bg-[#DC2626] text-white text-[10px] font-black px-2 py-0.5 rounded-lg">
                                        -{{ $rec->diskon }}%
                                    </span>
                                @endif
                            </a>
                            <div class="p-3.5 flex flex-col justify-between flex-1">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block">{{ $rec->brand }}</span>
                                    <a href="{{ route('products.show', $rec->slug) }}" class="text-xs font-bold text-[#1B2A4A] hover:text-blue-600 transition line-clamp-1 mt-0.5">
                                        {{ $rec->nama_produk }}
                                    </a>
                                </div>
                                <div class="mt-2.5 flex items-baseline justify-between">
                                    <span class="text-xs sm:text-sm font-extrabold text-[#1B2A4A]">
                                        Rp{{ number_format($rec->harga_dasar, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('products.show', $rec->slug) }}" class="text-[11px] font-semibold text-blue-600 hover:underline">
                                        Lihat &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
