@extends('layout.app')

@section('title', 'Checkout Pemesanan — FERVENT APPAREL')

@push('head')
    {{-- Midtrans Snap JS (Sandbox / Production dinamis) --}}
    <script 
        type="text/javascript"
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"
    ></script>
@endpush

@section('content')
<div class="bg-[#F8F9FA] min-h-screen py-10 sm:py-14 text-slate-800" x-data="checkoutApp()">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Toast Alert Notifikasi --}}
        <div
            x-show="toast.show"
            x-cloak
            x-transition
            class="fixed bottom-6 right-6 z-50 max-w-md p-4 rounded-2xl shadow-xl flex items-center gap-3 border text-xs font-semibold backdrop-blur-md"
            :class="toast.type === 'error' ? 'bg-rose-50/95 border-rose-200 text-rose-800' : 'bg-emerald-50/95 border-emerald-200 text-emerald-800'"
        >
            <svg x-show="toast.type === 'error'" class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <svg x-show="toast.type !== 'error'" class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span x-text="toast.message"></span>
            <button type="button" @click="toast.show = false" class="ml-auto text-slate-400 hover:text-slate-600">✕</button>
        </div>

        {{-- Breadcrumb Minimalis --}}
        <nav class="mb-6 flex items-center gap-2 text-[11px] text-slate-400 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-[#1B2A4A] transition">Keranjang</a>
            <span>/</span>
            <span class="text-[#1B2A4A] font-bold">Checkout</span>
        </nav>

        {{-- Header Halaman --}}
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200/70 pb-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B2A4A] tracking-tight uppercase">
                    Checkout Pembayaran
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Gudang Pusat: <span class="font-bold text-[#1B2A4A]">Semarang, Jawa Tengah</span>
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-1.5 rounded-full self-start">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Midtrans & RajaOngkir Ready</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- ==================== KOLOM KIRI (3 KOMPONEN UTAMA) ==================== --}}
            <div class="lg:col-span-7 space-y-6">

                {{-- 1. KOMPONEN ALAMAT PENGIRIMAN (Minimalis: 1 Alamat Terpilih + Modal Pindah Alamat) --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-[#1B2A4A] text-white text-[11px] font-bold flex items-center justify-center">1</span>
                            <h2 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A]">Alamat Pengiriman</h2>
                        </div>
                        <button
                            type="button"
                            @click="addressModalOpen = true"
                            class="text-xs font-bold text-[#2563EB] hover:text-[#1D4ED8] bg-blue-50/70 hover:bg-blue-100/70 px-3 py-1.5 rounded-lg transition flex items-center gap-1.5"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            <span>Ganti Alamat</span>
                        </button>
                    </div>

                    {{-- Card Tampilan 1 Alamat Utama/Aktif --}}
                    <div x-show="selectedAddress" class="p-4 rounded-xl border border-blue-200/80 bg-blue-50/30">
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="text-xs font-extrabold text-[#1B2A4A]" x-text="selectedAddress?.label || 'Alamat'"></span>
                            <span x-show="selectedAddress?.is_utama" class="text-[9px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Utama</span>
                        </div>
                        <p class="text-xs font-bold text-slate-800" x-text="(selectedAddress?.nama_penerima || '') + ' (' + (selectedAddress?.nomor_telepon || '') + ')'"></p>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed" x-text="selectedAddress?.alamat_lengkap"></p>
                        <p class="text-[11px] text-slate-500 mt-1">
                            <span x-text="selectedAddress?.kecamatan ? selectedAddress.kecamatan + ', ' : ''"></span>
                            <span class="font-bold text-slate-700" x-text="selectedAddress?.kota"></span>,
                            <span x-text="selectedAddress?.provinsi"></span>
                            <span x-text="selectedAddress?.kode_pos ? ' (' + selectedAddress.kode_pos + ')' : ''"></span>
                        </p>
                    </div>

                    <div x-show="!selectedAddress" class="p-6 text-center text-xs text-slate-500 border border-dashed rounded-xl">
                        <p class="mb-2">Belum ada alamat pengiriman terpilih.</p>
                        <a href="{{ route('profile') }}" class="text-[#2563EB] font-bold underline">Tambah Alamat di Profil</a>
                    </div>
                </div>

                {{-- 2. KOMPONEN PILIHAN EKSPEDISI & ONGKIR RAJAONGKIR --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-[#1B2A4A] text-white text-[11px] font-bold flex items-center justify-center">2</span>
                            <h2 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A]">Pilihan Ekspedisi</h2>
                        </div>
                        <span class="text-[11px] text-slate-500 font-medium" x-text="'Total: ' + totalWeight.toLocaleString('id-ID') + ' gram'"></span>
                    </div>

                    {{-- Tab Kurir --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mb-4">
                        <button
                            type="button"
                            @click="selectCourier('jne')"
                            class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition text-center flex flex-col items-center justify-center gap-0.5"
                            :class="courier === 'jne' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-xs' : 'bg-slate-50/70 text-slate-600 border-slate-200 hover:border-slate-300'"
                        >
                            <span>JNE Express</span>
                            <span class="text-[9px] font-normal opacity-80">Jalur Tercepat</span>
                        </button>
                        <button
                            type="button"
                            @click="selectCourier('pos')"
                            class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition text-center flex flex-col items-center justify-center gap-0.5"
                            :class="courier === 'pos' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-xs' : 'bg-slate-50/70 text-slate-600 border-slate-200 hover:border-slate-300'"
                        >
                            <span>POS Indonesia</span>
                            <span class="text-[9px] font-normal opacity-80">Jangkauan Luas</span>
                        </button>
                        <button
                            type="button"
                            @click="selectCourier('tiki')"
                            class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition text-center flex flex-col items-center justify-center gap-0.5"
                            :class="courier === 'tiki' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-xs' : 'bg-slate-50/70 text-slate-600 border-slate-200 hover:border-slate-300'"
                        >
                            <span>TIKI</span>
                            <span class="text-[9px] font-normal opacity-80">Aman & Terpercaya</span>
                        </button>
                    </div>

                    {{-- State Loading Ongkir --}}
                    <div x-show="loadingOngkir" class="py-5 text-center text-xs text-slate-500">
                        <div class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-slate-300 border-t-[#1B2A4A] mb-2"></div>
                        <p>Menghitung tarif ongkos kirim ke <span class="font-bold text-slate-700" x-text="selectedAddress?.kota || 'Tujuan'"></span>...</p>
                    </div>

                    {{-- List Layanan Kurir --}}
                    <div x-show="!loadingOngkir && shippingServices.length > 0" class="space-y-2">
                        <template x-for="(service, idx) in shippingServices" :key="idx">
                            <label
                                class="flex items-center justify-between p-3.5 rounded-xl border cursor-pointer transition"
                                :class="selectedService?.service === service.service && selectedService?.courier_code === service.courier_code
                                    ? 'border-[#2563EB] bg-blue-50/40 ring-1 ring-[#2563EB]'
                                    : 'border-slate-200 hover:border-slate-300 bg-white'"
                            >
                                <div class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="shipping_service"
                                        :value="service.service"
                                        @change="selectService(service)"
                                        :checked="selectedService?.service === service.service && selectedService?.courier_code === service.courier_code"
                                        class="w-4 h-4 text-[#2563EB] border-slate-300 focus:ring-[#2563EB]"
                                    >
                                    <div>
                                        <p class="text-xs font-bold text-[#1B2A4A]" x-text="service.courier_name + ' — ' + service.service"></p>
                                        <p class="text-[10px] text-slate-500" x-text="service.description + ' • Estimasi: ' + service.etd"></p>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-[#1B2A4A]" x-text="service.formatted_cost"></span>
                            </label>
                        </template>
                    </div>
                </div>

                {{-- 3. KOMPONEN METODE PEMBAYARAN (GAYA SHOPEE: QRIS, VA BANK DROPDOWN, & KARTU KREDIT/DEBIT DROPDOWN) --}}
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-[#1B2A4A] text-white text-[11px] font-bold flex items-center justify-center">3</span>
                            <h2 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A]">Metode Pembayaran</h2>
                        </div>
                        <span class="text-[11px] text-emerald-600 font-bold bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">1 Pilihan Pembayaran</span>
                    </div>

                    <div class="space-y-3">
                        {{-- 1. OPSI QRIS (Radio Button 1) --}}
                        <label
                            class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition"
                            :class="paymentCategory === 'qris' ? 'border-[#2563EB] bg-blue-50/30 ring-1 ring-[#2563EB]' : 'border-slate-200 hover:border-slate-300 bg-white'"
                        >
                            <input
                                type="radio"
                                name="payment_method_group"
                                value="qris"
                                x-model="paymentCategory"
                                class="w-4 h-4 mt-0.5 text-[#2563EB] focus:ring-[#2563EB]"
                            >
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-[#1B2A4A] flex items-center gap-1.5">
                                        <span>QRIS</span>
                                        <span class="text-[9px] bg-red-100 text-red-700 font-extrabold px-1.5 py-0.2 rounded">INSTAN</span>
                                    </span>
                                    <span class="text-[11px] text-slate-500 font-medium">BCA, Livin, GoPay, OVO, ShopeePay</span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    Scan kode QR langsung dari semua aplikasi mobile banking dan e-wallet. Verifikasi otomatis dalam hitungan detik.
                                </p>
                            </div>
                        </label>

                        {{-- 2. OPSI VIRTUAL ACCOUNT (Radio Button 2 + Dropdown Bank) --}}
                        <div
                            class="p-4 rounded-xl border transition"
                            :class="paymentCategory === 'va' ? 'border-[#2563EB] bg-blue-50/30 ring-1 ring-[#2563EB]' : 'border-slate-200 bg-white'"
                        >
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input
                                    type="radio"
                                    name="payment_method_group"
                                    value="va"
                                    x-model="paymentCategory"
                                    class="w-4 h-4 mt-0.5 text-[#2563EB] focus:ring-[#2563EB]"
                                >
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-[#1B2A4A]">Virtual Account (Transfer Bank)</span>
                                        <span class="text-[10px] bg-blue-100 text-blue-800 font-bold px-1.5 py-0.2 rounded">24 Jam</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Bayar via transfer ATM, m-Banking, atau Internet Banking dengan nomor rekening unik otomatis.
                                    </p>
                                </div>
                            </label>

                            {{-- Dropdown Pilihan Bank VA --}}
                            <div x-show="paymentCategory === 'va'" x-transition class="mt-3 pt-3 border-t border-blue-100/80">
                                <label class="text-[11px] font-bold text-slate-700 block mb-1.5">Pilih Bank Virtual Account:</label>
                                <select
                                    x-model="selectedBankVa"
                                    class="w-full text-xs font-semibold text-[#1B2A4A] bg-white border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-[#2563EB] focus:outline-hidden"
                                >
                                    <option value="bca_va">BCA Virtual Account (Otomatis)</option>
                                    <option value="mandiri_va">Mandiri Bill Payment (Livin' / ATM)</option>
                                    <option value="bni_va">BNI Virtual Account (Otomatis)</option>
                                    <option value="bri_va">BRI BRIVA (BRImo / ATM)</option>
                                    <option value="permata_va">Permata Virtual Account</option>
                                </select>
                            </div>
                        </div>

                        {{-- 3. OPSI KARTU KREDIT / DEBIT (Radio Button 3 + Dropdown Tipe Kartu) --}}
                        <div
                            class="p-4 rounded-xl border transition"
                            :class="paymentCategory === 'card' ? 'border-[#2563EB] bg-blue-50/30 ring-1 ring-[#2563EB]' : 'border-slate-200 bg-white'"
                        >
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input
                                    type="radio"
                                    name="payment_method_group"
                                    value="card"
                                    x-model="paymentCategory"
                                    class="w-4 h-4 mt-0.5 text-[#2563EB] focus:ring-[#2563EB]"
                                >
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-[#1B2A4A]">Kartu Kredit / Debit Online</span>
                                        <div class="flex items-center gap-1">
                                            <span class="text-[9px] bg-slate-100 border text-slate-600 font-bold px-1 rounded">Visa</span>
                                            <span class="text-[9px] bg-slate-100 border text-slate-600 font-bold px-1 rounded">Mastercard</span>
                                            <span class="text-[9px] bg-slate-100 border text-slate-600 font-bold px-1 rounded">JCB</span>
                                        </div>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Mendukung semua kartu debit dan kredit berlogo Visa, Mastercard, JCB berlisensi 3D Secure OTP.
                                    </p>
                                </div>
                            </label>

                            {{-- Dropdown Opsi Kartu --}}
                            <div x-show="paymentCategory === 'card'" x-transition class="mt-3 pt-3 border-t border-blue-100/80">
                                <label class="text-[11px] font-bold text-slate-700 block mb-1.5">Tipe Kartu / Jaringan:</label>
                                <select
                                    x-model="selectedCardType"
                                    class="w-full text-xs font-semibold text-[#1B2A4A] bg-white border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-[#2563EB] focus:outline-hidden"
                                >
                                    <option value="credit_card">Kartu Kredit / Debit Reguler (Visa / Mastercard / JCB)</option>
                                    <option value="credit_card_cicilan">Cicilan 0% Bebas Bunga (Khusus Kartu Kredit Tertentu)</option>
                                </select>
                            </div>
                        </div>

                        {{-- 4. OPSI COD (Bayar di Tempat) --}}
                        <label
                            class="flex items-start gap-3 p-4 rounded-xl border cursor-pointer transition"
                            :class="paymentCategory === 'cod' ? 'border-[#2563EB] bg-blue-50/30 ring-1 ring-[#2563EB]' : 'border-slate-200 hover:border-slate-300 bg-white'"
                        >
                            <input
                                type="radio"
                                name="payment_method_group"
                                value="cod"
                                x-model="paymentCategory"
                                class="w-4 h-4 mt-0.5 text-[#2563EB] focus:ring-[#2563EB]"
                            >
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-[#1B2A4A] flex items-center gap-1.5">
                                        <span>Bayar di Tempat (COD)</span>
                                        <span class="text-[9px] bg-emerald-100 text-emerald-800 font-extrabold px-1.5 py-0.2 rounded">TUNAI</span>
                                    </span>
                                    <span class="text-[11px] text-slate-500 font-medium">Bebas Biaya Admin</span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    Bayar secara tunai langsung kepada kurir ekspedisi saat paket sampai di alamat rumah Anda.
                                </p>
                            </div>
                        </label>
                    </div>
                </div>

            </div>

            {{-- ==================== KOLOM KANAN: RINCIAN PRODUK PESANAN & RINGKASAN TAGIHAN ==================== --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs sticky top-24 space-y-5">
                    
                    {{-- Header Ringkasan Pesanan --}}
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A] flex items-center gap-1.5">
                            <span>Pesanan Anda</span>
                            <span class="text-slate-400 font-normal">(<span x-text="items.length"></span> barang)</span>
                        </h2>
                        <a href="{{ route('cart.index') }}" class="text-[11px] text-[#2563EB] hover:text-[#1D4ED8] font-bold">
                            Kelola Keranjang
                        </a>
                    </div>

                    {{-- State Kosong --}}
                    <div x-show="items.length === 0" class="py-8 text-center text-xs text-slate-500">
                        <p class="mb-3">Tidak ada produk di dalam pesanan ini.</p>
                        <a href="{{ route('products.index') }}" class="inline-block bg-[#1B2A4A] text-white text-[11px] font-bold uppercase px-4 py-2 rounded-xl">
                            Belanja Sekarang
                        </a>
                    </div>

                    {{-- List Produk Pesanan dengan Tambah, Kurang & Hapus --}}
                    <div x-show="items.length > 0" class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        <template x-for="item in items" :key="item.cart_key">
                            <div class="p-3 bg-slate-50/70 border border-slate-100 rounded-xl flex items-start gap-3 relative group">
                                <img :src="item.image" :alt="item.name" class="w-14 h-16 object-cover rounded-lg border border-slate-200 shrink-0">
                                
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-bold text-[#1B2A4A] truncate" x-text="item.name"></h4>
                                    <p class="text-[10px] text-slate-500 mb-1">
                                        Ukuran: <span class="font-semibold text-slate-700" x-text="item.size"></span> •
                                        Sisa: <span class="font-semibold text-slate-700" x-text="item.stock"></span>
                                    </p>
                                    <p class="text-xs font-extrabold text-[#1B2A4A]" x-text="'Rp' + Number(item.price).toLocaleString('id-ID')"></p>
                                    
                                    {{-- Kontrol Quantity Tambah & Kurang --}}
                                    <div class="mt-2 flex items-center justify-between">
                                        <div class="inline-flex items-center border border-slate-200 rounded-md bg-white overflow-hidden shadow-2xs">
                                            <button
                                                type="button"
                                                @click="updateItemQty(item, 'decrement')"
                                                :disabled="item.quantity <= 1 || loadingQty"
                                                class="px-2 py-0.5 text-slate-600 hover:bg-slate-100 hover:text-black transition disabled:opacity-40 text-xs"
                                                title="Kurangi"
                                            >
                                                −
                                            </button>
                                            <span class="px-2.5 text-xs font-bold text-slate-800" x-text="item.quantity"></span>
                                            <button
                                                type="button"
                                                @click="updateItemQty(item, 'increment')"
                                                :disabled="item.quantity >= item.stock || loadingQty"
                                                class="px-2 py-0.5 text-slate-600 hover:bg-slate-100 hover:text-black transition disabled:opacity-40 text-xs"
                                                title="Tambah"
                                            >
                                                +
                                            </button>
                                        </div>

                                        {{-- Tombol Hapus Barang --}}
                                        <button
                                            type="button"
                                            @click="removeItem(item)"
                                            class="text-[10px] text-rose-500 hover:text-rose-700 font-semibold transition flex items-center gap-1"
                                            title="Hapus produk ini"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <hr class="border-slate-100">

                    {{-- Komponen Voucher Diskon Toko --}}
                    <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-200/80 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-[#1B2A4A] flex items-center gap-1.5 uppercase tracking-wider">
                                <span>🎟️</span>
                                <span>Voucher Diskon Toko</span>
                            </label>
                            <template x-if="appliedVoucher">
                                <button type="button" @click="removeVoucher()" class="text-[11px] text-red-600 font-bold hover:underline cursor-pointer">
                                    ✕ Batalkan
                                </button>
                            </template>
                        </div>

                        {{-- Input Kode & Tombol Terapkan --}}
                        <div class="flex items-center gap-2">
                            <input
                                type="text"
                                x-model="voucherCodeInput"
                                placeholder="Masukkan kode voucher..."
                                class="flex-1 bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs font-semibold uppercase tracking-wider text-[#1B2A4A] focus:outline-hidden focus:ring-1 focus:ring-[#1B2A4A]"
                                :disabled="appliedVoucher !== null"
                            >
                            <button
                                type="button"
                                @click="applyVoucher(voucherCodeInput)"
                                :disabled="appliedVoucher !== null || !voucherCodeInput"
                                class="px-4 py-2 bg-[#1B2A4A] hover:bg-[#2563EB] disabled:bg-slate-300 text-white rounded-lg text-xs font-bold uppercase tracking-wider transition cursor-pointer"
                            >
                                Pakai
                            </button>
                        </div>

                        {{-- Rekomendasi Voucher Terklaim dari Halaman Flash Sale / Toko --}}
                        <div x-show="claimedVoucherPills.length > 0" class="pt-1">
                            <p class="text-[10px] text-slate-500 font-medium mb-1.5">Voucher dari Toko &amp; Flash Sale (Klik untuk pasang):</p>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="code in claimedVoucherPills" :key="code">
                                    <button
                                        type="button"
                                        @click="applyVoucher(code)"
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase transition border flex items-center gap-1 cursor-pointer"
                                        :class="appliedVoucher?.code === code
                                            ? 'bg-emerald-600 text-white border-emerald-600'
                                            : 'bg-white text-slate-700 border-slate-300 hover:border-[#1B2A4A] hover:text-[#1B2A4A]'"
                                    >
                                        <span x-text="code"></span>
                                        <span x-show="appliedVoucher?.code === code">✓</span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- Info Voucher Aktif --}}
                        <template x-if="appliedVoucher">
                            <div class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-800 flex items-center justify-between">
                                <span class="font-bold flex items-center gap-1">
                                    <span>✓</span>
                                    <span x-text="appliedVoucher.name + ' (' + appliedVoucher.code + ')'"></span>
                                </span>
                                <span class="font-extrabold" x-text="'-' + formatRupiah(discountAmount)"></span>
                            </div>
                        </template>
                    </div>

                    {{-- Tukar Poin Belanja FERVENT (Termasuk Poin Hasil Refund) --}}
                    <div class="p-3.5 bg-amber-50/70 rounded-xl border border-amber-200/80 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <label class="flex items-center gap-2 text-xs font-bold text-[#1B2A4A] cursor-pointer">
                                <input
                                    type="checkbox"
                                    x-model="usePoints"
                                    @change="onTogglePoints()"
                                    :disabled="availablePoints <= 0"
                                    class="w-4 h-4 rounded text-amber-600 focus:ring-amber-500 disabled:opacity-40"
                                >
                                <span>🪙 Gunakan Poin Belanja</span>
                            </label>
                            <span class="text-[11px] font-extrabold text-amber-800 bg-white px-2.5 py-0.5 rounded-full border border-amber-200"
                                  x-text="availablePoints.toLocaleString('id-ID') + ' Poin'"></span>
                        </div>
                        <p class="text-[10px] text-slate-600">
                            1 Poin = Rp1. <span x-show="availablePoints > 0">Saldo Anda setara <strong x-text="formatRupiah(availablePoints)"></strong>.</span>
                            <span x-show="availablePoints <= 0" class="text-slate-400">Belum memiliki saldo poin tersedia.</span>
                        </p>
                        <div x-show="usePoints && availablePoints > 0" x-transition class="flex items-center gap-2">
                            <input
                                type="number"
                                min="0"
                                :max="maxRedeemablePoints"
                                x-model.number="pointsInput"
                                class="flex-1 bg-white border border-amber-300 rounded-lg px-3 py-1.5 text-xs font-bold text-[#1B2A4A]"
                            >
                            <button
                                type="button"
                                @click="pointsInput = maxRedeemablePoints"
                                class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-[10px] font-bold uppercase cursor-pointer"
                            >
                                Pakai Maksimal
                            </button>
                        </div>
                    </div>

                    {{-- Rincian Tagihan --}}
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal Produk</span>
                            <span class="font-bold text-slate-800" x-text="formatRupiah(subtotal)"></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Ongkos Kirim (<span x-text="selectedService ? (selectedService.courier_name + ' ' + selectedService.service) : 'Kurir'"></span>)</span>
                            <span class="font-bold text-slate-800" x-text="selectedService ? selectedService.formatted_cost : 'Pilih layanan...'"></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Biaya Layanan &amp; Asuransi</span>
                            <span class="font-bold text-slate-800" x-text="formatRupiah(serviceFee)"></span>
                        </div>
                        <template x-if="discountAmount > 0">
                            <div class="flex justify-between text-emerald-600 font-bold">
                                <span>Potongan Voucher (<span x-text="appliedVoucher?.code"></span>)</span>
                                <span x-text="'-' + formatRupiah(discountAmount)"></span>
                            </div>
                        </template>
                        <template x-if="pointsDiscount > 0">
                            <div class="flex justify-between text-amber-700 font-bold">
                                <span>Potongan Poin Belanja (<span x-text="pointsUsedAmount.toLocaleString('id-ID')"></span> Poin)</span>
                                <span x-text="'-' + formatRupiah(pointsDiscount)"></span>
                            </div>
                        </template>
                        <div class="pt-3 border-t border-slate-100 flex justify-between text-base">
                            <span class="font-bold text-[#1B2A4A]">Total Pembayaran</span>
                            <span class="font-extrabold text-[#1B2A4A]" x-text="formatRupiah(totalAmount)"></span>
                        </div>
                    </div>

                    {{-- Tombol Lanjut ke Payment Gateway (Midtrans) --}}
                    <button
                        type="button"
                        @click="proceedToPayment()"
                        :disabled="items.length === 0 || !selectedService || loadingQty || loadingPayment"
                        class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-bold py-3.5 px-4 rounded-xl text-xs uppercase tracking-widest text-center flex items-center justify-center gap-2 transition duration-200 shadow-md shadow-[#1B2A4A]/20 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        <svg x-show="loadingPayment" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span x-text="loadingPayment ? 'Menyiapkan Pembayaran...' : (totalAmount === 0 && pointsUsedAmount > 0 ? 'Bayar Lunas Pakai Poin' : 'Bayar Sekarang (QRIS & VA)')"></span>
                        <svg x-show="!loadingPayment" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </button>

                    <div class="p-3 bg-slate-50/80 rounded-xl flex items-center gap-2 text-[10px] text-slate-500">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Terenkripsi 256-bit SSL. Aman terhubung langsung ke Midtrans Snap.</span>
                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- ==================== MODAL GANTI ALAMAT PENGIRIMAN ==================== --}}
    <div
        x-show="addressModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4"
    >
        <div
            @click.away="addressModalOpen = false"
            class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-4"
        >
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider">Pilih Alamat Pengiriman</h3>
                <button type="button" @click="addressModalOpen = false" class="text-slate-400 hover:text-slate-600 text-sm">✕</button>
            </div>

            <p class="text-xs text-slate-500">Pilih salah satu alamat dari buku alamat profil Anda untuk pesanan ini:</p>

            <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                <template x-for="addr in savedAddresses" :key="addr.id_alamat">
                    <div
                        @click="selectAddressAndClose(addr)"
                        class="p-4 rounded-xl border cursor-pointer transition relative"
                        :class="selectedAddress?.id_alamat === addr.id_alamat
                            ? 'border-[#2563EB] bg-blue-50/40 ring-1 ring-[#2563EB]'
                            : 'border-slate-200 hover:border-slate-300 bg-white'"
                    >
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#1B2A4A]" x-text="addr.label || 'Alamat'"></span>
                                <span x-show="addr.is_utama" class="text-[9px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full uppercase">Utama</span>
                            </div>
                            <span x-show="selectedAddress?.id_alamat === addr.id_alamat" class="text-[11px] text-[#2563EB] font-bold">✓ Terpilih</span>
                        </div>
                        <p class="text-xs font-semibold text-slate-800" x-text="addr.nama_penerima + ' (' + addr.nomor_telepon + ')'"></p>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed" x-text="addr.alamat_lengkap"></p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            <span x-text="addr.kecamatan ? addr.kecamatan + ', ' : ''"></span>
                            <span class="font-semibold text-slate-700" x-text="addr.kota"></span>,
                            <span x-text="addr.provinsi"></span>
                            <span x-text="addr.kode_pos ? ' (' + addr.kode_pos + ')' : ''"></span>
                        </p>
                    </div>
                </template>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('profile') }}" class="text-xs text-[#2563EB] hover:underline font-semibold flex items-center gap-1">
                    <span>+ Kelola / Tambah Alamat Baru</span>
                </a>
                <button
                    type="button"
                    @click="addressModalOpen = false"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl transition"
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
    function checkoutApp() {
        return {
            savedAddresses: @json($savedAddresses),
            selectedAddress: null,
            addressModalOpen: false,
            items: @json($checkoutItems),
            subtotal: {{ $subtotal }},
            totalWeight: {{ $totalWeight }},
            serviceFee: 1000,
            courier: 'jne',
            shippingServices: [],
            selectedService: null,
            loadingOngkir: false,
            loadingQty: false,
            loadingPayment: false,

            // Shopee Style Payment Selection
            paymentCategory: 'qris', // 'qris', 'va', 'card', 'cod'
            selectedBankVa: 'bca_va',
            selectedCardType: 'credit_card',

            // Voucher State
            voucherCodeInput: '',
            appliedVoucher: null,
            claimedVoucherPills: [],
            availablePoints: {{ (int) ($user->poin_reward ?? 0) }},
            usePoints: false,
            pointsInput: 0,
            availableVouchers: [
                { code: 'ATELIER60', name: 'FERVENT ATELIER Official (60%)', type: 'percentage', value: 60, max_discount: 150000, min_spend: 250000 },
                { code: 'STUDIO50', name: 'Studio 94 Contemporary (50%)', type: 'percentage', value: 50, max_discount: 200000, min_spend: 300000 },
                { code: 'BASICS40', name: 'FERVENT Basics Everyday (40%)', type: 'percentage', value: 40, max_discount: 100000, min_spend: 150000 },
                { code: 'MCMLUXE20', name: 'MCM Luxury Corner (20%)', type: 'percentage', value: 20, max_discount: 1000000, min_spend: 2000000 },
                { code: 'GRATISONGKIR', name: 'Gratis Ongkir Nasional', type: 'shipping', value: 25000, max_discount: 25000, min_spend: 100000 },
                { code: 'FERVENTVIP', name: 'VIP Member Special (15%)', type: 'percentage', value: 15, max_discount: 100000, min_spend: 200000 }
            ],

            toast: {
                show: false,
                message: '',
                type: 'info'
            },

            triggerToast(message, type = 'info') {
                this.toast.message = message;
                this.toast.type = type;
                this.toast.show = true;
                setTimeout(() => {
                    this.toast.show = false;
                }, 3500);
            },

            init() {
                // Pilih alamat utama atau alamat pertama di profil
                if (this.savedAddresses.length > 0) {
                    const primary = this.savedAddresses.find(a => a.is_utama) || this.savedAddresses[0];
                    this.selectAddress(primary);
                }

                // Muat voucher yang sudah diklaim oleh akun yang sedang login
                try {
                    const userVoucherKey = '{{ auth()->check() ? 'claimed_vouchers_user_' . auth()->id() : '' }}';
                    const stored = userVoucherKey ? localStorage.getItem(userVoucherKey) : null;
                    if (stored) {
                        const parsed = JSON.parse(stored);
                        this.claimedVoucherPills = Array.isArray(parsed) ? [...new Set(parsed)] : [];
                        if (this.claimedVoucherPills.length > 0 && !this.appliedVoucher) {
                            this.applyVoucher(this.claimedVoucherPills[0], false);
                        }
                    }
                } catch (e) {}
            },

            selectAddress(addr) {
                this.selectedAddress = addr;
                this.checkOngkir();
            },

            selectAddressAndClose(addr) {
                this.selectAddress(addr);
                this.addressModalOpen = false;
                this.triggerToast(`Alamat pengiriman diubah ke: ${addr.label || addr.kota}`, 'info');
            },

            selectCourier(courierName) {
                this.courier = courierName;
                this.checkOngkir();
            },

            resolveDestinationCityId(address) {
                const kota = (address?.kota || '').toLowerCase();
                if (kota.includes('semarang')) return 399;
                if (kota.includes('jakarta')) return 151;
                if (kota.includes('bandung')) return 23;
                if (kota.includes('bekasi')) return 78;
                if (kota.includes('bogor')) return 79;
                if (kota.includes('depok')) return 115;
                if (kota.includes('surabaya')) return 444;
                if (kota.includes('malang')) return 255;
                if (kota.includes('yogyakarta') || kota.includes('sleman') || kota.includes('bantul')) return 501;
                if (kota.includes('denpasar')) return 114;
                if (kota.includes('jayapura')) return 160;
                if (kota.includes('sorong')) return 426;
                if (kota.includes('merauke')) return 278;
                return 399;
            },

            async checkOngkir() {
                if (!this.selectedAddress || this.items.length === 0) {
                    this.shippingServices = [];
                    this.selectedService = null;
                    return;
                }

                this.loadingOngkir = true;
                this.selectedService = null;

                const destinationCityId = this.resolveDestinationCityId(this.selectedAddress);

                try {
                    const res = await fetch('/api/rajaongkir/check-cost', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            destination_city_id: destinationCityId,
                            provinsi: this.selectedAddress.provinsi || '',
                            kota: this.selectedAddress.kota || '',
                            weight: this.totalWeight,
                            courier: this.courier
                        })
                    });

                    const json = await res.json();
                    if (json.status === 'success') {
                        this.shippingServices = json.services;
                        if (this.shippingServices.length > 0) {
                            this.selectedService = this.shippingServices[0];
                        }
                    }
                } catch (e) {
                    console.error('Gagal mengecek ongkir:', e);
                } finally {
                    this.loadingOngkir = false;
                }
            },

            selectService(service) {
                this.selectedService = service;
            },

            async updateItemQty(item, action) {
                if (action === 'decrement' && item.quantity <= 1) {
                    this.triggerToast("Jumlah minimal adalah 1 produk. Gunakan tombol 'Hapus' jika ingin membatalkan item ini.", 'error');
                    return;
                }

                if (action === 'increment' && item.quantity >= item.stock) {
                    this.triggerToast(`Stok hanya tersedia ${item.stock} produk.`, 'error');
                    return;
                }

                this.loadingQty = true;

                try {
                    const res = await fetch('{{ route('cart.update') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            item_key: item.cart_key,
                            action: action
                        })
                    });

                    const json = await res.json();

                    if (res.ok && json.status === 'success') {
                        item.quantity = json.item.quantity;
                        this.subtotal = json.subtotal;
                        this.totalWeight = json.total_weight;
                        this.triggerToast(`Jumlah '${item.name}' diperbarui.`, 'info');
                        this.checkOngkir();
                    } else {
                        this.triggerToast(json.message || 'Gagal mengubah jumlah produk.', 'error');
                    }
                } catch (e) {
                    this.triggerToast('Terjadi kesalahan jaringan.', 'error');
                } finally {
                    this.loadingQty = false;
                }
            },

            async removeItem(item) {
                if (!confirm(`Hapus '${item.name}' dari pesanan?`)) return;

                this.loadingQty = true;

                try {
                    const res = await fetch('{{ route('cart.remove') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            item_key: item.cart_key
                        })
                    });

                    const json = await res.json();

                    if (res.ok && json.status === 'success') {
                        this.items = this.items.filter(i => i.cart_key !== item.cart_key);
                        this.subtotal = json.subtotal;
                        this.totalWeight = json.total_weight;
                        this.triggerToast(json.message, 'success');
                        this.checkOngkir();
                    } else {
                        this.triggerToast(json.message || 'Gagal menghapus item.', 'error');
                    }
                } catch (e) {
                    this.triggerToast('Terjadi kesalahan jaringan.', 'error');
                } finally {
                    this.loadingQty = false;
                }
            },

            applyVoucher(rawCode, notify = true) {
                if (!rawCode) return;
                const code = rawCode.trim().toUpperCase();
                const found = this.availableVouchers.find(v => v.code === code);
                if (!found) {
                    if (notify) this.triggerToast(`Kode voucher '${code}' tidak valid.`, 'error');
                    return;
                }
                if (this.subtotal < found.min_spend) {
                    if (notify) this.triggerToast(`Voucher ${code} memerlukan minimal belanja ${this.formatRupiah(found.min_spend)}.`, 'error');
                    return;
                }
                this.appliedVoucher = found;
                this.voucherCodeInput = code;
                if (notify) this.triggerToast(`✓ Voucher ${code} (${found.name}) berhasil diterapkan!`, 'info');
            },

            removeVoucher() {
                this.appliedVoucher = null;
                this.voucherCodeInput = '';
                this.triggerToast('Voucher diskon dibatalkan.', 'info');
            },

            get discountAmount() {
                if (!this.appliedVoucher) return 0;
                const v = this.appliedVoucher;
                if (v.type === 'shipping') {
                    const shippingCost = this.selectedService ? this.selectedService.cost : 0;
                    return Math.min(shippingCost, v.value);
                }
                const rawDisc = (this.subtotal * v.value) / 100;
                return Math.min(rawDisc, v.max_discount || rawDisc);
            },

<<<<<<< HEAD
            get totalAmount() {
                if (this.items.length === 0) return 0;
                const shippingCost = this.selectedService ? Number(this.selectedService.cost) : 0;
                return Math.max(1000, this.subtotal + shippingCost + this.serviceFee - this.discountAmount);
=======
            get totalBeforePoints() {
                const shippingCost = this.selectedService ? this.selectedService.cost : 0;
                return Math.max(0, this.subtotal + shippingCost - this.discountAmount);
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
            },

            get maxRedeemablePoints() {
                return Math.max(0, Math.min(this.availablePoints, Math.round(this.totalBeforePoints)));
            },

            onTogglePoints() {
                if (this.usePoints) {
                    this.pointsInput = this.maxRedeemablePoints;
                } else {
                    this.pointsInput = 0;
                }
            },

            get pointsUsedAmount() {
                if (!this.usePoints || this.availablePoints <= 0) return 0;
                const val = parseInt(this.pointsInput || 0, 10);
                if (isNaN(val) || val <= 0) return 0;
                return Math.min(val, this.maxRedeemablePoints);
            },

            get pointsDiscount() {
                return this.pointsUsedAmount;
            },

            get totalAmount() {
                return Math.max(0, this.totalBeforePoints - this.pointsDiscount);
            },

            formatRupiah(num) {
                return 'Rp' + Number(num).toLocaleString('id-ID');
            },

            async proceedToPayment() {
                if (this.items.length === 0) {
                    this.triggerToast('Pesanan Anda kosong.', 'error');
                    return;
                }

                if (!this.selectedAddress) {
                    this.triggerToast('Pilih alamat pengiriman terlebih dahulu.', 'error');
                    return;
                }

                if (!this.selectedService) {
                    this.triggerToast('Pilih layanan pengiriman ongkir terlebih dahulu.', 'error');
                    return;
                }

                this.loadingPayment = true;

                let paymentMethodCode = 'qris';
                if (this.paymentCategory === 'va') {
                    paymentMethodCode = this.selectedBankVa;
                } else if (this.paymentCategory === 'card') {
                    paymentMethodCode = this.selectedCardType;
                } else if (this.paymentCategory === 'cod') {
                    paymentMethodCode = 'cod';
                }

                const payload = {
                    items: this.items.map(i => ({
                        id: i.id,
                        name: i.name,
                        price: i.price,
                        quantity: i.quantity,
                        size: i.size,
                        color: i.color
                    })),
                    address_id: this.selectedAddress.id_alamat || null,
                    recipient_name: this.selectedAddress.nama_penerima,
                    recipient_phone: this.selectedAddress.nomor_telepon,
                    shipping_address: `${this.selectedAddress.alamat_lengkap}, Kec. ${this.selectedAddress.kecamatan}, ${this.selectedAddress.kota}, ${this.selectedAddress.provinsi} ${this.selectedAddress.kode_pos || ''}`.trim(),
                    city: this.selectedAddress.kota,
                    postal_code: this.selectedAddress.kode_pos || '',
                    destination_city_id: this.resolveDestinationCityId(this.selectedAddress),
                    courier: this.courier,
                    courier_service: this.selectedService ? `${this.courier}_${this.selectedService.service}`.toLowerCase() : null,
                    shipping_cost: this.selectedService.cost,
                    payment_method: paymentMethodCode,
                    discount_amount: this.discountAmount,
                    voucher_code: this.appliedVoucher ? this.appliedVoucher.code : null,
                    use_points: this.usePoints && this.pointsUsedAmount > 0,
                    points_used: this.pointsUsedAmount,
                    notes: this.selectedAddress.catatan_patokan || ''
                };

                try {
                    const res = await fetch('{{ route('checkout.process') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    const json = await res.json();

                    if (res.ok && json.success) {
                        if (json.snap_token && window.snap) {
                            window.snap.pay(json.snap_token, {
                                onSuccess: function(result) {
                                    window.location.href = json.redirect_url;
                                },
                                onPending: function(result) {
                                    window.location.href = json.redirect_url;
                                },
                                onError: function(result) {
                                    alert('Pembayaran gagal atau dibatalkan.');
                                    window.location.reload();
                                },
                                onClose: function() {
                                    alert('Anda menutup pop-up pembayaran sebelum menyelesaikan transaksi.');
                                    window.location.href = json.redirect_url;
                                }
                            });
                        } else {
                            window.location.href = json.redirect_url;
                        }
                    } else {
                        this.triggerToast(json.message || 'Gagal memproses pesanan.', 'error');
                    }
                } catch (err) {
                    this.triggerToast('Terjadi kesalahan jaringan saat memproses pesanan.', 'error');
                } finally {
                    this.loadingPayment = false;
                }
            }
        };
    }
</script>
@endpush
