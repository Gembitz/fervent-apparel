@extends('layout.app')

@section('title', 'Checkout Pengiriman — FERVENT APPAREL')

@section('content')
<div class="bg-[#FBFBFB] py-10 sm:py-14" x-data="checkoutApp()">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Toast Alert Notifikasi --}}
        <div
            x-show="toast.show"
            x-cloak
            x-transition
            class="fixed bottom-6 right-6 z-50 max-w-md p-4 rounded-2xl shadow-xl flex items-center gap-3 border text-xs font-semibold"
            :class="toast.type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
        >
            <svg x-show="toast.type === 'error'" class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <svg x-show="toast.type !== 'error'" class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span x-text="toast.message"></span>
            <button type="button" @click="toast.show = false" class="ml-auto text-slate-400 hover:text-slate-600">✕</button>
        </div>

        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center gap-2 text-xs text-slate-500 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-[#1B2A4A] transition">Keranjang</a>
            <span>/</span>
            <span class="text-[#1B2A4A] font-bold">Checkout & Pengiriman</span>
        </div>

        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200/80 pb-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B2A4A] tracking-tight uppercase">
                    Checkout Pemesanan
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Gudang Pengiriman: <span class="font-bold text-[#1B2A4A]">Semarang, Jawa Tengah (Origin ID: 399)</span>
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-full self-start">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>RajaOngkir Connected</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            {{-- Kolom Kiri: Alamat Profil & Pilihan Ekspedisi --}}
            <div class="lg:col-span-7 space-y-6">

                {{-- 1. Alamat Pengiriman dari Profil Pelanggan (Tidak perlu input manual lagi) --}}
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A] flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            1. Alamat Pengiriman (Dari Profil Anda)
                        </h2>
                        <a href="{{ route('profile') }}?tab=address" class="text-[11px] text-[#2563EB] hover:text-[#1D4ED8] font-bold underline flex items-center gap-1">
                            <span>Kelola di Profil</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>

                    {{-- Pilihan Alamat yang Tersimpan di Profil --}}
                    <div class="space-y-3">
                        <template x-for="addr in savedAddresses" :key="addr.id_alamat">
                            <div
                                @click="selectAddress(addr)"
                                class="p-4 rounded-2xl border cursor-pointer transition relative"
                                :class="selectedAddress?.id_alamat === addr.id_alamat
                                    ? 'border-[#2563EB] bg-blue-50/40 shadow-xs ring-1 ring-[#2563EB]'
                                    : 'border-slate-200 hover:border-slate-300 bg-white'"
                            >
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xs font-bold text-[#1B2A4A]" x-text="addr.label || 'Alamat'"></span>
                                        <span x-show="addr.is_utama" class="text-[9px] bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Utama</span>
                                    </div>
                                    <input
                                        type="radio"
                                        name="selected_address_id"
                                        :value="addr.id_alamat"
                                        :checked="selectedAddress?.id_alamat === addr.id_alamat"
                                        class="w-4 h-4 text-[#2563EB] focus:ring-[#2563EB]"
                                    >
                                </div>
                                <p class="text-xs font-semibold text-slate-800" x-text="addr.nama_penerima + ' (' + addr.nomor_telepon + ')'"></p>
                                <p class="text-xs text-slate-600 mt-1" x-text="addr.alamat_lengkap"></p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    <span x-text="addr.kecamatan ? addr.kecamatan + ', ' : ''"></span>
                                    <span class="font-semibold text-slate-700" x-text="addr.kota"></span>,
                                    <span x-text="addr.provinsi"></span>
                                    <span x-text="addr.kode_pos ? ' (' + addr.kode_pos + ')' : ''"></span>
                                </p>
                            </div>
                        </template>
                    </div>

                    <div class="mt-3 p-3 bg-slate-50 rounded-xl flex items-center gap-2 text-[11px] text-slate-500">
                        <svg class="w-4 h-4 text-[#2563EB] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Data penerima dan lokasi pengiriman diambil otomatis dari profil akun Anda.</span>
                    </div>
                </div>

                {{-- 2. Pilihan Ekspedisi & Layanan RajaOngkir --}}
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A] flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                            2. Ekspedisi & Ongkos Kirim (Asal: Semarang)
                        </h2>
                        <span class="text-[10px] text-slate-500 font-semibold uppercase" x-text="'Total Berat: ' + totalWeight.toLocaleString('id-ID') + ' gr'"></span>
                    </div>

                    {{-- Tombol Pilihan Kurir --}}
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <button
                            type="button"
                            @click="selectCourier('jne')"
                            class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition text-center"
                            :class="courier === 'jne' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400'"
                        >
                            JNE Express
                        </button>
                        <button
                            type="button"
                            @click="selectCourier('pos')"
                            class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition text-center"
                            :class="courier === 'pos' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400'"
                        >
                            POS Indonesia
                        </button>
                        <button
                            type="button"
                            @click="selectCourier('tiki')"
                            class="py-2.5 px-3 rounded-xl border text-xs font-bold uppercase tracking-wider transition text-center"
                            :class="courier === 'tiki' ? 'bg-[#1B2A4A] text-white border-[#1B2A4A] shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-slate-400'"
                        >
                            TIKI
                        </button>
                    </div>

                    {{-- Status Loading / Pilihan Layanan --}}
                    <div x-show="loadingOngkir" class="py-6 text-center text-xs text-slate-500">
                        <div class="inline-block animate-spin rounded-full h-5 w-5 border-2 border-slate-300 border-t-[#1B2A4A] mb-2"></div>
                        <p>Menghitung ongkos kirim dari Semarang ke <span class="font-semibold text-slate-700" x-text="selectedAddress?.kota || 'Tujuan'"></span>...</p>
                    </div>

                    <div x-show="!loadingOngkir && shippingServices.length > 0" class="space-y-2">
                        <template x-for="(service, idx) in shippingServices" :key="idx">
                            <label
                                class="flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition"
                                :class="selectedService?.service === service.service && selectedService?.courier_code === service.courier_code
                                    ? 'border-[#2563EB] bg-blue-50/50 shadow-xs'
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
                                        <p class="text-[10px] text-slate-500" x-text="service.description + ' (Estimasi: ' + service.etd + ')'"></p>
                                    </div>
                                </div>
                                <span class="text-xs font-extrabold text-[#1B2A4A]" x-text="service.formatted_cost"></span>
                            </label>
                        </template>
                    </div>
                </div>

            </div>

            {{-- Kolom Kanan: Rincian Produk, Tombol Tambah/Kurang/Hapus & Total --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm sticky top-24 space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h2 class="text-xs font-bold tracking-widest uppercase text-[#1B2A4A]">
                            Produk Pesanan (<span x-text="items.length"></span>)
                        </h2>
                        <a href="{{ route('cart.index') }}" class="text-[11px] text-[#2563EB] hover:text-[#1D4ED8] font-semibold">
                            Buka Keranjang
                        </a>
                    </div>

                    {{-- State Jika Semua Item Dihapus --}}
                    <div x-show="items.length === 0" class="py-8 text-center text-xs text-slate-500">
                        <p class="mb-3">Tidak ada produk di dalam pesanan ini.</p>
                        <a href="{{ route('products.index') }}" class="inline-block bg-[#1B2A4A] text-white text-[11px] font-bold uppercase px-4 py-2 rounded-xl">
                            Belanja Sekarang
                        </a>
                    </div>

                    {{-- Item List Interaktif dengan Tambah, Kurang & Hapus --}}
                    <div x-show="items.length > 0" class="space-y-4 max-h-72 overflow-y-auto pr-1">
                        <template x-for="item in items" :key="item.cart_key">
                            <div class="p-3 bg-slate-50/70 border border-slate-100 rounded-2xl flex items-start gap-3 relative group">
                                <img :src="item.image" :alt="item.name" class="w-14 h-16 object-cover rounded-xl border border-slate-200 shrink-0">
                                
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-bold text-[#1B2A4A] truncate" x-text="item.name"></h4>
                                    <p class="text-[10px] text-slate-500 mb-1.5">
                                        Ukuran: <span class="font-semibold text-slate-700" x-text="item.size"></span> •
                                        Sisa Stok: <span class="font-semibold text-slate-700" x-text="item.stock"></span>
                                    </p>
                                    <p class="text-xs font-extrabold text-[#1B2A4A]" x-text="'Rp' + Number(item.price).toLocaleString('id-ID')"></p>
                                    
                                    {{-- Kontrol Quantity Tambah & Kurang --}}
                                    <div class="mt-2 flex items-center justify-between">
                                        <div class="inline-flex items-center border border-slate-200 rounded-lg bg-white overflow-hidden shadow-2xs">
                                            <button
                                                type="button"
                                                @click="updateItemQty(item, 'decrement')"
                                                :disabled="item.quantity <= 1 || loadingQty"
                                                class="px-2 py-1 text-slate-600 hover:bg-slate-100 hover:text-black transition disabled:opacity-40"
                                                title="Kurangi Jumlah"
                                            >
                                                −
                                            </button>
                                            <span class="px-3 text-xs font-bold text-slate-800" x-text="item.quantity"></span>
                                            <button
                                                type="button"
                                                @click="updateItemQty(item, 'increment')"
                                                :disabled="item.quantity >= item.stock || loadingQty"
                                                class="px-2 py-1 text-slate-600 hover:bg-slate-100 hover:text-black transition disabled:opacity-40"
                                                title="Tambah Jumlah"
                                            >
                                                +
                                            </button>
                                        </div>

                                        {{-- Tombol Hapus Barang --}}
                                        <button
                                            type="button"
                                            @click="removeItem(item)"
                                            class="text-[11px] text-red-500 hover:text-red-700 font-semibold transition flex items-center gap-1"
                                            title="Hapus dari pesanan"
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

                    {{-- Breakdown Biaya --}}
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-slate-800" x-text="formatRupiah(subtotal)"></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Ongkos Kirim (RajaOngkir)</span>
                            <span class="font-bold text-slate-800" x-text="selectedService ? selectedService.formatted_cost : 'Menghitung...'"></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Tujuan</span>
                            <span class="font-semibold text-slate-800 truncate max-w-[180px]" x-text="selectedAddress ? (selectedAddress.kota + ', ' + selectedAddress.provinsi) : '-'"></span>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex justify-between text-base">
                            <span class="font-bold text-[#1B2A4A]">Total Tagihan</span>
                            <span class="font-extrabold text-[#1B2A4A]" x-text="formatRupiah(totalAmount)"></span>
                        </div>
                    </div>

                    {{-- Tombol Lanjut ke Payment Gateway (Midtrans) --}}
                    <button
                        type="button"
                        @click="proceedToPayment()"
                        :disabled="items.length === 0 || !selectedService || loadingQty"
                        class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-bold py-3.5 px-4 rounded-xl text-xs uppercase tracking-widest text-center flex items-center justify-center gap-2 transition duration-200 shadow-md shadow-[#1B2A4A]/20 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span>Lanjut ke Pembayaran (Midtrans)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </button>

                    <div class="p-3 bg-slate-50 rounded-2xl flex items-center gap-3 text-[11px] text-slate-500">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Transaksi terenkripsi aman via Midtrans. Mendukung QRIS, VA Bank & Kartu Kredit.</span>
                    </div>
                </div>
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
            items: @json($checkoutItems),
            subtotal: {{ $subtotal }},
            totalWeight: {{ $totalWeight }},
            courier: 'jne',
            shippingServices: [],
            selectedService: null,
            loadingOngkir: false,
            loadingQty: false,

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
            },

            selectAddress(addr) {
                this.selectedAddress = addr;
                this.checkOngkir();
            },

            selectCourier(courierName) {
                this.courier = courierName;
                this.checkOngkir();
            },

            async checkOngkir() {
                if (!this.selectedAddress || this.items.length === 0) {
                    this.shippingServices = [];
                    this.selectedService = null;
                    return;
                }

                this.loadingOngkir = true;
                this.selectedService = null;

                // Tentukan city id dari nama kota yang ada di profil (Semarang default 399, dll)
                let destinationCityId = 399;
                const kota = (this.selectedAddress.kota || '').toLowerCase();
                const provinsi = (this.selectedAddress.provinsi || '').toLowerCase();

                if (kota.includes('semarang')) destinationCityId = 399;
                else if (kota.includes('surakarta') || kota.includes('solo')) destinationCityId = 427;
                else if (kota.includes('magelang')) destinationCityId = 249;
                else if (kota.includes('pekalongan')) destinationCityId = 349;
                else if (kota.includes('tegal')) destinationCityId = 449;
                else if (kota.includes('banyumas') || kota.includes('purwokerto')) destinationCityId = 74;
                else if (kota.includes('kudus')) destinationCityId = 209;
                else if (kota.includes('jakarta selatan')) destinationCityId = 153;
                else if (kota.includes('jakarta')) destinationCityId = 151;
                else if (kota.includes('bandung')) destinationCityId = 23;
                else if (kota.includes('bekasi')) destinationCityId = 78;
                else if (kota.includes('bogor')) destinationCityId = 79;
                else if (kota.includes('depok')) destinationCityId = 115;
                else if (kota.includes('surabaya')) destinationCityId = 444;
                else if (kota.includes('malang')) destinationCityId = 255;
                else if (kota.includes('yogyakarta') || kota.includes('sleman') || kota.includes('bantul')) destinationCityId = 501;
                else if (kota.includes('denpasar')) destinationCityId = 114;
                else if (kota.includes('jayapura')) destinationCityId = 160;
                else if (kota.includes('sorong')) destinationCityId = 426;
                else if (kota.includes('merauke')) destinationCityId = 278;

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
                    this.triggerToast(`Jumlah tidak dapat ditambah. Stok maksimal yang tersedia adalah ${item.stock} produk.`, 'error');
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
                        this.triggerToast(`Jumlah produk '${item.name}' berhasil diperbarui (${item.quantity}).`, 'success');
                        this.checkOngkir();
                    } else {
                        this.triggerToast(json.message || 'Gagal mengubah jumlah.', 'error');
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

            get totalAmount() {
                const shippingCost = this.selectedService ? this.selectedService.cost : 0;
                return this.subtotal + shippingCost;
            },

            formatRupiah(num) {
                return 'Rp' + Number(num).toLocaleString('id-ID');
            },

            proceedToPayment() {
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

                alert(`Pemesanan siap!\nPenerima: ${this.selectedAddress.nama_penerima} (${this.selectedAddress.nomor_telepon})\nTujuan: ${this.selectedAddress.kota}, ${this.selectedAddress.provinsi}\nKurir: ${this.selectedService.courier_name} (${this.selectedService.service})\nOngkir: ${this.selectedService.formatted_cost}\nTotal Tagihan: ${this.formatRupiah(this.totalAmount)}\n\nSiap lanjut ke Midtrans Snap Popup!`);
            }
        };
    }
</script>
@endpush
