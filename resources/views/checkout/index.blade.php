@extends('layout.app')

@section('title', 'Pembayaran & Checkout — FERVENT APPAREL')

@section('content')
<div
    class="bg-[#F8F9FA] text-slate-800 min-h-screen py-6 md:py-10"
    x-data="{
        items: [],
        recipientName: '{{ Auth::user()?->name ?? 'Jessica Pratama' }}',
        recipientPhone: '081234567890',
        shippingAddress: 'Jl. Senopati No. 42B, RT 05 / RW 02, Kebayoran Baru',
        city: 'Jakarta Selatan',
        postalCode: '12160',
        notes: '',
        selectedAddressId: {{ !empty($savedAddresses) && $savedAddresses->count() > 0 ? $savedAddresses->first()->id_alamat : 'null' }},

        couriers: @js($couriers),
        selectedCourier: 'jne_reg',

        paymentCategory: 'va',
        selectedPaymentMethod: 'bca_va',

        // Form Debit
        cardNumber: '',
        cardExpiry: '',
        cardCvv: '',
        cardName: '{{ Auth::user()?->name ?? 'JESSICA PRATAMA' }}',

        // Voucher
        availableVouchers: @js($availableVouchers),
        selectedVoucher: null,
        voucherInput: '',
        voucherSuccess: '',
        voucherError: '',

        // Processing State
        isSubmitting: false,
        submitError: '',

        init() {
            // Muat item belanja dari localStorage
            try {
                let saved = JSON.parse(localStorage.getItem('fervent_checkout_items'));
                if (!saved || saved.length === 0) {
                    saved = JSON.parse(localStorage.getItem('fervent_cart') || '[]');
                }
                if (!Array.isArray(saved) || saved.length === 0) {
                    // Seed fallback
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
                        }
                    ];
                }
                this.items = saved;
            } catch(e) {
                this.items = [];
            }

            // Muat voucher jika ada
            try {
                const savedVoucher = JSON.parse(localStorage.getItem('fervent_voucher'));
                if (savedVoucher) {
                    this.selectedVoucher = savedVoucher;
                    this.voucherInput = savedVoucher.code;
                }
            } catch(e) {}
        },

        get subtotal() {
            return this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        get courierCost() {
            const found = this.couriers.find(c => c.id === this.selectedCourier);
            let cost = found ? found.cost : 18000;
            if (this.selectedVoucher && this.selectedVoucher.type === 'shipping') {
                return 0;
            }
            if (this.subtotal >= 500000) {
                return 0;
            }
            return cost;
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

        get serviceFee() {
            return 1000; // Asuransi & Proteksi Pengiriman FERVENT Care
        },

        get grandTotal() {
            return Math.max(0, this.subtotal + this.courierCost + this.serviceFee - this.discountAmount);
        },

        applyVoucher(code) {
            this.voucherError = '';
            this.voucherSuccess = '';
            const searchCode = (code || this.voucherInput || '').trim().toUpperCase();

            if (!searchCode) {
                this.voucherError = 'Silakan masukkan kode voucher.';
                return;
            }

            const found = this.availableVouchers.find(v => v.code === searchCode);
            if (!found) {
                this.voucherError = `Voucher '${searchCode}' tidak ditemukan.`;
                return;
            }

            if (this.subtotal < found.min_spend) {
                this.voucherError = `Min. belanja untuk voucher ini adalah Rp${new Intl.NumberFormat('id-ID').format(found.min_spend)}.`;
                return;
            }

            this.selectedVoucher = found;
            this.voucherInput = found.code;
            this.voucherSuccess = `Voucher '${found.code}' aktif! Hemat Rp${new Intl.NumberFormat('id-ID').format(this.discountAmount)}.`;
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

        formatCardNumber(e) {
            let val = e.target.value.replace(/\\D/g, '').substring(0, 16);
            let formatted = val.match(/.{1,4}/g)?.join(' ') || val;
            this.cardNumber = formatted;
        },

        formatCardExpiry(e) {
            let val = e.target.value.replace(/\\D/g, '').substring(0, 4);
            if (val.length >= 2) {
                this.cardExpiry = val.substring(0, 2) + '/' + val.substring(2);
            } else {
                this.cardExpiry = val;
            }
        },

        async submitOrder() {
            this.submitError = '';

            // Validasi alamat penerima
            if (!this.recipientName.trim()) {
                this.submitError = 'Nama penerima wajib diisi.';
                return;
            }
            if (!this.recipientPhone.trim()) {
                this.submitError = 'Nomor telepon / WhatsApp penerima wajib diisi.';
                return;
            }
            if (!this.shippingAddress.trim()) {
                this.submitError = 'Alamat pengiriman lengkap wajib diisi.';
                return;
            }

            // Validasi jika kartu debit dipilih
            if (this.paymentCategory === 'debit') {
                const cleanCard = this.cardNumber.replace(/\\s/g, '');
                if (cleanCard.length < 16) {
                    this.submitError = 'Nomor kartu debit/kredit harus 16 digit.';
                    return;
                }
                if (!this.cardExpiry || this.cardExpiry.length < 5) {
                    this.submitError = 'Masa berlaku kartu (MM/YY) tidak valid.';
                    return;
                }
                if (!this.cardCvv || this.cardCvv.length < 3) {
                    this.submitError = 'Kode CVV harus 3 digit.';
                    return;
                }
            }

            this.isSubmitting = true;

            const payload = {
                items: this.items,
                recipient_name: this.recipientName,
                recipient_phone: this.recipientPhone,
                shipping_address: this.shippingAddress,
                city: this.city,
                postal_code: this.postalCode,
                courier: this.selectedCourier,
                shipping_cost: this.courierCost,
                payment_method: this.paymentCategory === 'va' ? this.selectedPaymentMethod : this.paymentCategory,
                voucher_code: this.selectedVoucher ? this.selectedVoucher.code : null,
                discount_amount: this.discountAmount,
                notes: this.notes,
                _token: '{{ csrf_token() }}'
            };

            try {
                const res = await fetch('{{ route('checkout.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();

                if (data.success) {
                    // Bersihkan keranjang belanja
                    try {
                        localStorage.removeItem('fervent_cart');
                        localStorage.removeItem('fervent_checkout_items');
                        localStorage.removeItem('fervent_voucher');
                        window.dispatchEvent(new CustomEvent('cart-updated'));
                    } catch(e) {}

                    // Arahkan ke halaman sukses / instruksi pembayaran
                    window.location.href = data.redirect_url;
                } else {
                    this.isSubmitting = false;
                    this.submitError = data.message || 'Terjadi kesalahan saat memproses pesanan.';
                }
            } catch(err) {
                this.isSubmitting = false;
                this.submitError = 'Koneksi terputus. Silakan coba lagi.';
            }
        },

        formatPrice(val) {
            return new Intl.NumberFormat('id-ID').format(val || 0);
        }
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header & Progress Stepper --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-200">
            <div>
                <nav class="flex items-center text-xs text-slate-500 font-medium tracking-wide uppercase mb-1">
                    <a href="{{ url('/') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <a href="{{ route('cart.index') }}" class="hover:text-[#1B2A4A] transition">Keranjang</a>
                    <span class="mx-2 text-slate-300">/</span>
                    <span class="text-[#1B2A4A] font-bold">Checkout &amp; Pembayaran</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#1B2A4A]">Pengiriman &amp; Pembayaran</h1>
            </div>

            {{-- Checkout Stepper Indicator --}}
            <div class="flex items-center gap-2 sm:gap-3 text-xs">
                <a href="{{ route('cart.index') }}" class="flex items-center gap-2 font-medium text-emerald-600 hover:underline">
                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-[11px] font-bold">✓</span>
                    <span>Keranjang</span>
                </a>
                <div class="w-6 sm:w-10 h-0.5 bg-emerald-500"></div>
                <div class="flex items-center gap-2 font-bold text-[#1B2A4A]">
                    <span class="w-6 h-6 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center text-[11px]">2</span>
                    <span>Pengiriman &amp; Pembayaran</span>
                </div>
                <div class="w-6 sm:w-10 h-0.5 bg-slate-300"></div>
                <div class="flex items-center gap-2 font-medium text-slate-400">
                    <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center text-[11px]">3</span>
                    <span>Selesai</span>
                </div>
            </div>
        </div>

        {{-- Error Banner --}}
        <template x-if="submitError">
            <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 rounded-xl mb-6 shadow-sm flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <span class="text-xs sm:text-sm font-semibold" x-text="submitError"></span>
                </div>
                <button type="button" @click="submitError = ''" class="text-red-700 hover:text-red-900 font-bold text-sm">&times;</button>
            </div>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- LEFT COLUMN: Shipping & Payment Controls (8 Cols) --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- SECTION 1: Alamat Pengiriman --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center text-xs font-bold">1</span>
                            <h2 class="text-base sm:text-lg font-serif font-bold text-[#1B2A4A]">Alamat Pengiriman</h2>
                        </div>
                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                            Terverifikasi
                        </span>
                    </div>

                    {{-- Form Input Alamat Lengkap --}}
                    <div class="space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Penerima <span class="text-red-500">*</span></label>
                                <input
                                    type="text"
                                    x-model="recipientName"
                                    placeholder="Nama lengkap penerima"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                >
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                                <input
                                    type="text"
                                    x-model="recipientPhone"
                                    placeholder="Contoh: 081234567890"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Alamat Lengkap (Jalan, No. Rumah, RT/RW, Patokan) <span class="text-red-500">*</span></label>
                            <textarea
                                x-model="shippingAddress"
                                rows="2"
                                placeholder="Tuliskan alamat lengkap pengantaran paket"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                            ></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kota / Kabupaten</label>
                                <input
                                    type="text"
                                    x-model="city"
                                    placeholder="Contoh: Jakarta Selatan"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                >
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kode Pos</label>
                                <input
                                    type="text"
                                    x-model="postalCode"
                                    placeholder="Contoh: 12160"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Catatan Pesanan / Kurir (Opsional)</label>
                            <input
                                type="text"
                                x-model="notes"
                                placeholder="Contoh: Titipkan di pos satpam bila tidak ada orang di rumah"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                            >
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: Layanan Pengiriman / Kurir --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center text-xs font-bold">2</span>
                            <h2 class="text-base sm:text-lg font-serif font-bold text-[#1B2A4A]">Pilih Layanan Pengiriman</h2>
                        </div>
                        <span class="text-xs text-slate-500">Asuransi Otomatis Dilindungi</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="courier in couriers" :key="courier.id">
                            <label
                                class="p-3.5 rounded-2xl border-2 transition cursor-pointer flex flex-col justify-between"
                                :class="selectedCourier === courier.id ? 'border-[#1B2A4A] bg-blue-50/30 ring-2 ring-[#1B2A4A]/20' : 'border-slate-200 hover:border-slate-300 bg-white'"
                            >
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <input
                                            type="radio"
                                            name="courier_choice"
                                            :value="courier.id"
                                            x-model="selectedCourier"
                                            class="w-4 h-4 text-[#1B2A4A] focus:ring-[#1B2A4A] border-slate-300 cursor-pointer"
                                        >
                                        <div>
                                            <span class="font-bold text-xs text-[#1B2A4A]" x-text="courier.name"></span>
                                            <span class="text-[10px] text-slate-500 block" x-text="courier.service"></span>
                                        </div>
                                    </div>
                                    <template x-if="courier.badge">
                                        <span class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded bg-blue-100 text-blue-800" x-text="courier.badge"></span>
                                    </template>
                                </div>

                                <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-500 text-[11px]">Estimasi: <strong class="text-slate-700" x-text="courier.etd"></strong></span>
                                    <span class="font-extrabold text-[#1B2A4A]">
                                        <template x-if="courierCost === 0 && selectedCourier === courier.id">
                                            <span class="text-emerald-600 font-bold uppercase text-[11px]">GRATIS ONGKIR</span>
                                        </template>
                                        <template x-if="!(courierCost === 0 && selectedCourier === courier.id)">
                                            <span>Rp<span x-text="formatPrice(courier.cost)"></span></span>
                                        </template>
                                    </span>
                                </div>
                            </label>
                        </template>
                    </div>
                </div>

                {{-- SECTION 3: Metode Pembayaran (VA, QRIS, DEBIT, COD) --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-xl bg-[#1B2A4A] text-white flex items-center justify-center text-xs font-bold">3</span>
                            <h2 class="text-base sm:text-lg font-serif font-bold text-[#1B2A4A]">Pilih Metode Pembayaran</h2>
                        </div>
                        <span class="text-xs text-slate-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Otomatis Terverifikasi
                        </span>
                    </div>

                    {{-- Category Tabs: VA, QRIS, DEBIT, COD --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                        {{-- Tab 1: Bank Virtual Account --}}
                        <button
                            type="button"
                            @click="paymentCategory = 'va'"
                            class="p-3 rounded-2xl border-2 text-center transition flex flex-col items-center justify-center gap-1.5 cursor-pointer"
                            :class="paymentCategory === 'va' ? 'border-[#1B2A4A] bg-[#1B2A4A] text-white shadow-md' : 'border-slate-200 hover:border-slate-300 bg-slate-50/50 text-slate-700'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <span class="text-[11px] font-bold">Virtual Account</span>
                        </button>

                        {{-- Tab 2: QRIS --}}
                        <button
                            type="button"
                            @click="paymentCategory = 'qris'"
                            class="p-3 rounded-2xl border-2 text-center transition flex flex-col items-center justify-center gap-1.5 cursor-pointer"
                            :class="paymentCategory === 'qris' ? 'border-[#1B2A4A] bg-[#1B2A4A] text-white shadow-md' : 'border-slate-200 hover:border-slate-300 bg-slate-50/50 text-slate-700'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            <span class="text-[11px] font-bold">QRIS Instant</span>
                        </button>

                        {{-- Tab 3: Kartu Debit Online --}}
                        <button
                            type="button"
                            @click="paymentCategory = 'debit'"
                            class="p-3 rounded-2xl border-2 text-center transition flex flex-col items-center justify-center gap-1.5 cursor-pointer"
                            :class="paymentCategory === 'debit' ? 'border-[#1B2A4A] bg-[#1B2A4A] text-white shadow-md' : 'border-slate-200 hover:border-slate-300 bg-slate-50/50 text-slate-700'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <span class="text-[11px] font-bold">Kartu Debit</span>
                        </button>

                        {{-- Tab 4: COD --}}
                        <button
                            type="button"
                            @click="paymentCategory = 'cod'"
                            class="p-3 rounded-2xl border-2 text-center transition flex flex-col items-center justify-center gap-1.5 cursor-pointer"
                            :class="paymentCategory === 'cod' ? 'border-[#1B2A4A] bg-[#1B2A4A] text-white shadow-md' : 'border-slate-200 hover:border-slate-300 bg-slate-50/50 text-slate-700'"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span class="text-[11px] font-bold">COD (Bayar Tunai)</span>
                        </button>
                    </div>

                    {{-- TAB CONTENT 1: Virtual Account Banks --}}
                    <div x-show="paymentCategory === 'va'" class="space-y-2.5 pt-2">
                        <div class="bg-blue-50/70 p-3 rounded-xl border border-blue-200 text-xs text-blue-900 flex items-center justify-between mb-3">
                            <span>Pilih Bank penerbit Virtual Account. Nomor VA akan langsung terbit setelah pesanan dibuat:</span>
                            <span class="font-extrabold uppercase text-[10px] bg-blue-200/60 px-2 py-0.5 rounded">24 JAM</span>
                        </div>

                        <div class="space-y-2">
                            @foreach($paymentMethods['va']['options'] as $bank)
                                <label
                                    class="p-3.5 rounded-2xl border-2 transition cursor-pointer flex items-center justify-between"
                                    :class="selectedPaymentMethod === '{{ $bank['id'] }}' ? 'border-[#1B2A4A] bg-blue-50/40 ring-1 ring-[#1B2A4A]' : 'border-slate-200 hover:border-slate-300 bg-white'"
                                >
                                    <div class="flex items-center gap-3">
                                        <input
                                            type="radio"
                                            name="va_bank"
                                            value="{{ $bank['id'] }}"
                                            x-model="selectedPaymentMethod"
                                            class="w-4 h-4 text-[#1B2A4A] focus:ring-[#1B2A4A] border-slate-300 cursor-pointer"
                                        >
                                        <div>
                                            <span class="font-bold text-xs text-[#1B2A4A] block">{{ $bank['name'] }}</span>
                                            <span class="text-[10px] text-slate-500">Kode Bank: {{ $bank['bank_code'] }} • Verifikasi Otomatis</span>
                                        </div>
                                    </div>
                                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                        {{ $bank['badge'] }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- TAB CONTENT 2: QRIS --}}
                    <div x-show="paymentCategory === 'qris'" class="pt-2">
                        <div class="bg-slate-50 rounded-2xl p-4 sm:p-6 border border-slate-200 text-center space-y-4">
                            <div class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-slate-200 shadow-xs">
                                <span class="font-extrabold text-sm tracking-wider text-[#1B2A4A]">QRIS</span>
                                <span class="text-xs text-slate-400">|</span>
                                <span class="text-[10px] text-slate-600">Standar Pembayaran Nasional</span>
                            </div>

                            <p class="text-xs text-slate-600 max-w-md mx-auto">
                                Kode QR dinamis siap scan akan muncul otomatis setelah Anda menekan tombol <strong>Bayar Sekarang</strong>.
                                Mendukung seluruh aplikasi perbankan (BCA, Mandiri, BRI, BNI) dan dompet digital (GoPay, OVO, DANA, ShopeePay, LinkAja).
                            </p>

                            <div class="flex items-center justify-center gap-2 text-[11px] text-emerald-700 font-semibold bg-emerald-50 py-2 px-4 rounded-xl max-w-sm mx-auto border border-emerald-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Batas Waktu Scan: 15 Menit setelah order dibuat</span>
                            </div>
                        </div>
                    </div>

                    {{-- TAB CONTENT 3: Kartu Debit --}}
                    <div x-show="paymentCategory === 'debit'" class="pt-2 space-y-4">
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3 text-xs">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                                <span class="font-bold text-[#1B2A4A]">Informasi Kartu Debit / Kredit</span>
                                <div class="flex items-center gap-1.5 text-[10px] text-slate-500 font-bold">
                                    <span>VISA</span> • <span>MASTERCARD</span> • <span>JCB</span> • <span>GPN</span>
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nomor Kartu (16 Digit)</label>
                                <input
                                    type="text"
                                    x-model="cardNumber"
                                    @input="formatCardNumber($event)"
                                    placeholder="4000 1234 5678 9010"
                                    maxlength="19"
                                    class="w-full font-mono text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                >
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Masa Berlaku (MM/YY)</label>
                                    <input
                                        type="text"
                                        x-model="cardExpiry"
                                        @input="formatCardExpiry($event)"
                                        placeholder="12/28"
                                        maxlength="5"
                                        class="w-full font-mono text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                    >
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">CVV / CVC (3 Digit)</label>
                                    <input
                                        type="password"
                                        x-model="cardCvv"
                                        placeholder="123"
                                        maxlength="3"
                                        class="w-full font-mono text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                    >
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Pemilik Kartu</label>
                                <input
                                    type="text"
                                    x-model="cardName"
                                    placeholder="Sesuai nama pada kartu"
                                    class="w-full uppercase text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A] focus:ring-1 focus:ring-[#1B2A4A]"
                                >
                            </div>

                            <p class="text-[10px] text-slate-500 pt-1 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>Dilindungi oleh protokol 3D-Secure One Time Password (OTP) dari Bank penerbit kartu.</span>
                            </p>
                        </div>
                    </div>

                    {{-- TAB CONTENT 4: COD --}}
                    <div x-show="paymentCategory === 'cod'" class="pt-2">
                        <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-4 sm:p-5 space-y-3 text-xs text-amber-900">
                            <div class="flex items-center gap-2 font-bold text-sm text-amber-900">
                                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Ketentuan Pembayaran di Tempat (COD)</span>
                            </div>
                            <ul class="space-y-1.5 pl-5 list-disc text-[11px] text-slate-700">
                                <li>Pembayaran dilakukan secara <strong>tunai (cash)</strong> langsung kepada kurir saat pesanan tiba di alamat tujuan.</li>
                                <li>Mohon pastikan nomor telepon/WhatsApp Anda aktif agar kurir dapat melakukan konfirmasi sebelum pengantaran.</li>
                                <li>Harap siapkan uang pas sebesar <strong>Rp<span x-text="formatPrice(grandTotal)"></span></strong> guna mempercepat proses serah terima barang.</li>
                                <li>Paket dapat dibuka setelah pembayaran lunas diserahkan kepada kurir. Jika terdapat ketidaksesuaian ukuran/warna, Anda dilindungi fitur <strong>Gratis Retur 30 Hari</strong> resmi FERVENT.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN: Sticky Order Summary & Pay CTA (4 Cols) --}}
            <div class="lg:col-span-4 space-y-4">

                {{-- Purchased Items Preview Card --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]">Rincian Barang</span>
                        <a href="{{ route('cart.index') }}" class="text-[11px] font-bold text-blue-600 hover:underline">Ubah Keranjang</a>
                    </div>

                    <div class="space-y-2.5 max-h-56 overflow-y-auto pr-1">
                        <template x-for="(item, idx) in items" :key="idx">
                            <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-50/60 border border-slate-100">
                                <img :src="item.image" :alt="item.name" class="w-12 h-14 object-cover rounded-lg shrink-0 border border-slate-200">
                                <div class="flex-1 min-w-0 text-xs">
                                    <span class="font-bold text-[#1B2A4A] block truncate" x-text="item.name"></span>
                                    <span class="text-[10px] text-slate-500 block">
                                        <span x-text="item.size"></span> • <span x-text="item.colorName || 'Standar'"></span> • <strong class="text-slate-700"><span x-text="item.quantity"></span>x</strong>
                                    </span>
                                    <span class="font-extrabold text-[11px] text-slate-800 mt-0.5 block">
                                        Rp<span x-text="formatPrice(item.price * item.quantity)"></span>
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Voucher Input Box --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm space-y-3">
                    <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                        <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 7H12a1 1 0 100-2H8.414l1.293-1.293z" clip-rule="evenodd"/></svg>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A]">Kupon Diskon</span>
                    </div>

                    <div class="flex items-center gap-2">
                        <input
                            type="text"
                            x-model="voucherInput"
                            placeholder="Kode voucher"
                            class="flex-1 uppercase font-mono text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-hidden focus:border-[#1B2A4A]"
                            @keydown.enter.prevent="applyVoucher()"
                        >
                        <button
                            type="button"
                            @click="applyVoucher()"
                            class="bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-xs font-bold uppercase tracking-wider px-3.5 py-2.5 rounded-xl transition shrink-0"
                        >
                            Terapkan
                        </button>
                    </div>

                    <template x-if="voucherSuccess">
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] px-3 py-1.5 rounded-lg flex items-center justify-between">
                            <span x-text="voucherSuccess"></span>
                            <button type="button" @click="removeVoucher()" class="text-emerald-700 font-bold ml-1">&times;</button>
                        </div>
                    </template>
                    <template x-if="voucherError">
                        <div class="bg-red-50 border border-red-200 text-red-700 text-[11px] px-3 py-1.5 rounded-lg" x-text="voucherError"></div>
                    </template>
                </div>

                {{-- Sticky Cost Breakdown Card --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm sticky top-24 space-y-4">
                    <h2 class="text-base font-serif font-bold text-[#1B2A4A] pb-3 border-b border-slate-100">
                        Rincian Pembayaran
                    </h2>

                    <div class="space-y-2.5 text-xs text-slate-600">
                        <div class="flex items-center justify-between">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-slate-800">
                                Rp<span x-text="formatPrice(subtotal)"></span>
                            </span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span>Ongkos Kirim</span>
                            <span>
                                <template x-if="courierCost === 0">
                                    <span class="font-bold text-emerald-600 uppercase text-[10px] bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">GRATIS</span>
                                </template>
                                <template x-if="courierCost > 0">
                                    <span class="font-semibold text-slate-800">Rp<span x-text="formatPrice(courierCost)"></span></span>
                                </template>
                            </span>
                        </div>

                        <template x-if="discountAmount > 0">
                            <div class="flex items-center justify-between text-emerald-600 font-semibold">
                                <span>Potongan Voucher</span>
                                <span>-Rp<span x-text="formatPrice(discountAmount)"></span></span>
                            </div>
                        </template>

                        <div class="flex items-center justify-between">
                            <span class="flex items-center gap-1">
                                <span>Asuransi &amp; Proteksi Belanja</span>
                                <span class="text-[9px] bg-blue-100 text-blue-700 px-1 rounded font-bold">PROMO</span>
                            </span>
                            <span class="font-semibold text-slate-800">Rp<span x-text="formatPrice(serviceFee)"></span></span>
                        </div>
                    </div>

                    {{-- Total Tagihan --}}
                    <div class="pt-4 border-t border-slate-200">
                        <div class="flex items-baseline justify-between mb-1">
                            <span class="text-sm font-bold text-slate-800">Total Pembayaran</span>
                            <span class="text-xl sm:text-2xl font-serif font-black text-[#1B2A4A]">
                                Rp<span x-text="formatPrice(grandTotal)"></span>
                            </span>
                        </div>
                        <span class="text-[10px] text-slate-400 block text-right">Metode: <strong class="text-slate-700 uppercase" x-text="paymentCategory === 'va' ? selectedPaymentMethod.replace('_', ' ') : paymentCategory"></strong></span>
                    </div>

                    {{-- Pay Now CTA --}}
                    <button
                        type="button"
                        @click="submitOrder()"
                        :disabled="isSubmitting || items.length === 0"
                        class="w-full bg-[#1B2A4A] hover:bg-[#2563EB] disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold py-4 px-6 rounded-2xl text-xs sm:text-sm tracking-widest uppercase transition-all duration-300 shadow-xl shadow-[#1B2A4A]/20 flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <template x-if="!isSubmitting">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <span x-text="paymentCategory === 'cod' ? 'Konfirmasi Pesanan COD' : 'Bayar Sekarang'"></span>
                            </div>
                        </template>
                        <template x-if="isSubmitting">
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                <span>Memproses Pesanan...</span>
                            </div>
                        </template>
                    </button>

                    <div class="pt-2 text-center text-[10px] text-slate-400">
                        Dengan menyelesaikan pesanan, Anda menyetujui Ketentuan Layanan &amp; Kebijakan Privasi FERVENT APPAREL.
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
