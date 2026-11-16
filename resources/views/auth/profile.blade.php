@extends('layout.app')

@section('title', 'Profil Pengguna & Pesanan — FERVENT APPAREL')

@section('content')
<div
    class="min-h-screen bg-[#FBFBFB] py-8 sm:py-12"
    x-data="{
        activeTab: new URLSearchParams(window.location.search).get('tab') || 'orders', // 'orders', 'address', 'account'
        orderFilter: 'all', // 'all', 'shipping', 'delivered'
        trackingModalOpen: false,
        selectedOrderForTracking: null,
        editAddressMode: false,
        editAccountMode: false,
        toastMessage: '',
        showToast: false,

        user: {
            fullName: '{{ auth()->check() ? auth()->user()->name : 'Jessica Pratama' }}',
            email: '{{ auth()->check() ? auth()->user()->email : 'jessica@fervent.com' }}',
            phone: '{{ auth()->check() && !empty(auth()->user()->nomor_telepon) ? auth()->user()->nomor_telepon : '0812-3456-7890' }}',
            memberTier: '{{ auth()->check() && auth()->user()->role === "admin" ? "FERVENT Administrator" : "FERVENT VIP Black Tier" }}',
            joinedDate: '{{ auth()->check() && auth()->user()->created_at ? auth()->user()->created_at->translatedFormat("F Y") : "Januari 2025" }}'
        },

        address: {
            label: 'Rumah Utama',
            receiverName: 'Jessica Pratama',
            phone: '0812-3456-7890',
            province: 'DKI Jakarta',
            city: 'Jakarta Selatan',
            district: 'Kebayoran Baru',
            postalCode: '12160',
            street: 'Jl. Senopati No. 42B, RT 003 / RW 002',
            notes: 'Pagar warna hitam di seberang kedai kopi. Jika sedang tidak ada orang di rumah, paket bisa dititipkan ke pos satpam jaga.',
            coordinates: '-6.2297, 106.8075',
            isDefault: true
        },

        editAddressForm: {},
        editAccountForm: {},

        orders: [
            {
                id: 'FRV-892410',
                date: '08 Nov 2026, 14:30 WIB',
                status: 'shipping',
                statusLabel: 'Dalam Pengiriman',
                courier: 'JNE Express VIP (Reguler)',
                trackingNumber: 'JNE-88291048123',
                estimatedArrival: 'Besok, 10 Nov 2026 (Estimasi 12:00 - 17:00 WIB)',
                totalFormatted: 'Rp1.548.000',
                shippingFee: 'Gratis (Voucher VIP)',
                paymentMethod: 'BCA Virtual Account (Lunas)',
                items: [
                    {
                        name: 'Fervent Tech-Pocket Oversized Hoodie',
                        category: 'Men / Outerwear',
                        color: 'Charcoal Black',
                        size: 'L',
                        qty: 1,
                        priceFormatted: 'Rp899.000',
                        image: 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=300&q=80'
                    },
                    {
                        name: 'Fervent Minimalist Pleated Trousers',
                        category: 'Women / Pants',
                        color: 'Sand Beige',
                        size: '32',
                        qty: 1,
                        priceFormatted: 'Rp649.000',
                        image: 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=300&q=80'
                    }
                ],
                timeline: [
                    { time: '09 Nov 2026 - 09:30 WIB', text: 'Paket sedang dibawa oleh kurir menuju alamat penerima.', active: true },
                    { time: '09 Nov 2026 - 04:15 WIB', text: 'Paket telah tiba di Jakarta Selatan Sorting Center Hub.', active: true },
                    { time: '08 Nov 2026 - 21:00 WIB', text: 'Paket diberangkatkan dari Warehouse Pusat Bandung.', active: true },
                    { time: '08 Nov 2026 - 18:00 WIB', text: 'Paket selesai dikemas dan siap diserahkan ke kurir JNE.', active: true },
                    { time: '08 Nov 2026 - 14:35 WIB', text: 'Pembayaran pesanan terkonfirmasi otomatis.', active: true },
                    { time: '08 Nov 2026 - 14:30 WIB', text: 'Pesanan berhasil dibuat di FERVENT APPAREL.', active: true }
                ]
            },
            {
                id: 'FRV-739102',
                date: '24 Okt 2026, 11:15 WIB',
                deliveredDate: '27 Okt 2026, 15:40 WIB',
                status: 'delivered',
                statusLabel: 'Selesai / Terbeli',
                courier: 'SiCepat Cargo Express',
                trackingNumber: 'SCP-0019284711',
                totalFormatted: 'Rp1.948.000',
                shippingFee: 'Gratis',
                paymentMethod: 'QRIS Gopay (Lunas)',
                items: [
                    {
                        name: 'Fervent Heavyweight Raw Cut Tee',
                        category: 'Unisex / T-Shirt',
                        color: 'Vintage White',
                        size: 'M',
                        qty: 2,
                        priceFormatted: 'Rp598.000',
                        image: 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=300&q=80'
                    },
                    {
                        name: 'Fervent Tailored Wool Trench Coat',
                        category: 'Luxury Collection',
                        color: 'Midnight Navy',
                        size: 'L',
                        qty: 1,
                        priceFormatted: 'Rp1.450.000',
                        image: 'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=300&q=80'
                    }
                ],
                timeline: [
                    { time: '27 Okt 2026 - 15:40 WIB', text: 'Paket telah diterima oleh penerima (Jessica).', active: true },
                    { time: '27 Okt 2026 - 09:10 WIB', text: 'Paket sedang dalam perjalanan dengan kurir SiCepat.', active: true },
                    { time: '25 Okt 2026 - 16:00 WIB', text: 'Paket keluar dari Transit Hub Bandung.', active: true },
                    { time: '24 Okt 2026 - 11:15 WIB', text: 'Pesanan berhasil dibuat & diverifikasi.', active: true }
                ]
            },
            {
                id: 'FRV-618290',
                date: '12 Sep 2026, 16:20 WIB',
                deliveredDate: '15 Sep 2026, 13:10 WIB',
                status: 'delivered',
                statusLabel: 'Selesai / Terbeli',
                courier: 'JNE Express',
                trackingNumber: 'JNE-710294821',
                totalFormatted: 'Rp489.000',
                shippingFee: 'Rp20.000',
                paymentMethod: 'Bank Transfer Mandiri (Lunas)',
                items: [
                    {
                        name: 'Fervent Essential Relaxed Shirt',
                        category: 'Men / Casual Shirt',
                        color: 'Deep Charcoal',
                        size: 'M',
                        qty: 1,
                        priceFormatted: 'Rp489.000',
                        image: 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=300&q=80'
                    }
                ]
            }
        ],

        init() {
            // Prioritaskan data user dari sesi autentikasi server Laravel jika login via database
            @auth
                this.user.fullName = @js(Auth::user()->name);
                this.user.email = @js(Auth::user()->email);
                @if(Auth::user()->isAdmin())
                    this.user.memberTier = 'FERVENT Administrator';
                @endif
            @else
                // Muat data user dari localStorage jika menggunakan simulasi frontend
                try {
                    const storedUser = localStorage.getItem('fervent_current_user');
                    if (storedUser) {
                        const parsed = JSON.parse(storedUser);
                        if (parsed.fullName) this.user.fullName = parsed.fullName;
                        if (parsed.email) this.user.email = parsed.email;
                        if (parsed.phone) this.user.phone = parsed.phone;
                    }
                } catch (e) {}
            @endauth

            // Muat data alamat dari localStorage jika ada
            try {
                const storedAddress = localStorage.getItem('fervent_shipping_address');
                if (storedAddress) {
                    this.address = JSON.parse(storedAddress);
                } else {
                    // Sync initial receiver name with user
                    this.address.receiverName = this.user.fullName;
                    if (this.user.phone) this.address.phone = this.user.phone;
                }
            } catch (e) {}

            this.editAddressForm = JSON.parse(JSON.stringify(this.address));
            this.editAccountForm = JSON.parse(JSON.stringify(this.user));
        },

        triggerToast(msg) {
            this.toastMessage = msg;
            this.showToast = true;
            setTimeout(() => {
                this.showToast = false;
            }, 3500);
        },

        startEditAddress() {
            this.editAddressForm = JSON.parse(JSON.stringify(this.address));
            this.editAddressMode = true;
        },

        saveAddress() {
            if (!this.editAddressForm.receiverName || !this.editAddressForm.street || !this.editAddressForm.city) {
                alert('Harap lengkapi nama penerima, alamat jalan, dan kota.');
                return;
            }
            this.address = JSON.parse(JSON.stringify(this.editAddressForm));
            try {
                localStorage.setItem('fervent_shipping_address', JSON.stringify(this.address));
            } catch (e) {}
            this.editAddressMode = false;
            this.triggerToast('Lokasi dan alamat pengiriman berhasil diperbarui!');
        },

        detectCurrentGPS() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const lat = pos.coords.latitude.toFixed(4);
                        const lng = pos.coords.longitude.toFixed(4);
                        this.editAddressForm.coordinates = `${lat}, ${lng}`;
                        this.triggerToast(`GPS berhasil disinkronkan (${lat}, ${lng})`);
                    },
                    (err) => {
                        // Fallback simulasi koordinat Jakarta
                        this.editAddressForm.coordinates = '-6.2297, 106.8075';
                        this.triggerToast('Lokasi GPS disimulasikan (-6.2297, 106.8075)');
                    }
                );
            } else {
                this.editAddressForm.coordinates = '-6.2297, 106.8075';
                this.triggerToast('Lokasi GPS disimulasikan (-6.2297, 106.8075)');
            }
        },

        saveAccount() {
            this.user.fullName = this.editAccountForm.fullName;
            this.user.phone = this.editAccountForm.phone;
            try {
                localStorage.setItem('fervent_current_user', JSON.stringify({
                    email: this.user.email,
                    fullName: this.user.fullName,
                    phone: this.user.phone,
                    updatedAt: new Date().toISOString()
                }));
            } catch(e) {}
            this.editAccountMode = false;
            this.triggerToast('Informasi profil berhasil diperbarui!');
        },

        openTracking(order) {
            this.selectedOrderForTracking = order;
            this.trackingModalOpen = true;
        },

        get filteredOrders() {
            if (this.orderFilter === 'shipping') {
                return this.orders.filter(o => o.status === 'shipping');
            }
            if (this.orderFilter === 'delivered') {
                return this.orders.filter(o => o.status === 'delivered');
            }
            return this.orders;
        }
    }"
>
    <!-- Notification Toast Floating -->
    <div
        x-show="showToast"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-3"
        class="fixed bottom-6 right-6 z-50 bg-[#1B2A4A] text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-slate-700/50 flex items-center gap-3 text-xs"
    >
        <div class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
        </div>
        <span class="font-medium" x-text="toastMessage"></span>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb Navigation --}}
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
            <span>/</span>
            <span class="text-slate-400">Akun Saya</span>
            <span>/</span>
            <span class="font-semibold text-[#1B2A4A]">Profil Pengguna & Pesanan</span>
        </nav>

        {{-- Hero Header Profil Editorial --}}
        <div class="relative bg-gradient-to-br from-[#1B2A4A] via-[#243B66] to-[#0F1B2E] text-white rounded-3xl p-6 sm:p-8 lg:p-10 shadow-xl overflow-hidden mb-8 border border-slate-800">
            {{-- Decorative circles blur --}}
            <div class="absolute -top-24 -right-24 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                {{-- User Avatar & Identity --}}
                <div class="flex items-center gap-4 sm:gap-6">
                    <div class="relative">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white/10 border-2 border-white/20 flex items-center justify-center text-3xl font-extrabold uppercase shadow-inner text-white backdrop-blur-md">
                            <span x-text="user.fullName ? user.fullName.charAt(0) : 'U'"></span>
                        </div>
                        <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-500 border-2 border-[#1B2A4A] rounded-full" title="Akun Aktif Online"></span>
                    </div>

                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight" x-text="user.fullName"></h1>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/30">
                                <svg class="w-3 h-3 text-amber-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span x-text="user.memberTier"></span>
                            </span>
                        </div>
                        <p class="text-sm text-slate-300" x-text="user.email"></p>
                        <p class="text-xs text-white/50" x-text="'Bergabung sejak ' + user.joinedDate"></p>
                    </div>
                </div>

                {{-- Action: Quick Stats & Logout --}}
                <div class="flex flex-wrap items-center gap-3 sm:gap-4 w-full md:w-auto pt-4 md:pt-0 border-t md:border-t-0 border-white/10">
                    <div class="px-4 py-2.5 bg-white/5 rounded-2xl border border-white/10 text-center flex-1 md:flex-none">
                        <span class="block text-lg font-bold text-blue-200">1</span>
                        <span class="text-[10px] text-white/60 tracking-wider uppercase">Dalam Pengiriman</span>
                    </div>
                    <div class="px-4 py-2.5 bg-white/5 rounded-2xl border border-white/10 text-center flex-1 md:flex-none">
                        <span class="block text-lg font-bold text-white">2</span>
                        <span class="text-[10px] text-white/60 tracking-wider uppercase">Selesai Terbeli</span>
                    </div>
                    <button
                        type="button"
                        @click="logoutUser()"
                        class="px-4 py-2.5 bg-red-500/20 hover:bg-red-500/30 border border-red-400/30 text-red-200 rounded-2xl text-xs font-semibold transition flex items-center justify-center gap-1.5"
                        title="Keluar dari Akun"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Tab Navigation Bar --}}
        <div class="flex items-center gap-2 sm:gap-4 border-b border-slate-200 pb-3 mb-8 overflow-x-auto select-none">
            {{-- Tab 1: Pesanan Saya --}}
            <button
                type="button"
                @click="activeTab = 'orders'"
                class="px-5 py-2.5 rounded-full text-xs font-bold tracking-wider uppercase transition flex items-center gap-2 shrink-0"
                :class="activeTab === 'orders'
                    ? 'bg-[#1B2A4A] text-white shadow-md shadow-[#1B2A4A]/20'
                    : 'bg-white text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100 border border-slate-200/80'"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span>Pesanan Saya</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                      :class="activeTab === 'orders' ? 'bg-white/20 text-white' : 'bg-blue-100 text-blue-700'">
                    3
                </span>
            </button>

            {{-- Tab 2: Edit Lokasi & Alamat --}}
            <button
                type="button"
                @click="activeTab = 'address'"
                class="px-5 py-2.5 rounded-full text-xs font-bold tracking-wider uppercase transition flex items-center gap-2 shrink-0"
                :class="activeTab === 'address'
                    ? 'bg-[#1B2A4A] text-white shadow-md shadow-[#1B2A4A]/20'
                    : 'bg-white text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100 border border-slate-200/80'"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Alamat & Lokasi Pengiriman</span>
            </button>

            {{-- Tab 3: Informasi Akun --}}
            <button
                type="button"
                @click="activeTab = 'account'"
                class="px-5 py-2.5 rounded-full text-xs font-bold tracking-wider uppercase transition flex items-center gap-2 shrink-0"
                :class="activeTab === 'account'
                    ? 'bg-[#1B2A4A] text-white shadow-md shadow-[#1B2A4A]/20'
                    : 'bg-white text-slate-600 hover:text-[#1B2A4A] hover:bg-slate-100 border border-slate-200/80'"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Informasi Akun</span>
            </button>
        </div>

        {{-- ========================================================= --}}
        {{-- TAB 1: PESANAN SAYA (DALAM PENGIRIMAN & SUDAH TERBELI)    --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'orders'" x-cloak class="space-y-6">

            {{-- Filter Sub-Kategori Pesanan --}}
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="orderFilter = 'all'"
                        class="px-4 py-1.5 rounded-xl text-xs font-semibold transition"
                        :class="orderFilter === 'all' ? 'bg-[#1B2A4A] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                    >
                        Semua Pesanan (3)
                    </button>
                    <button
                        type="button"
                        @click="orderFilter = 'shipping'"
                        class="px-4 py-1.5 rounded-xl text-xs font-semibold transition flex items-center gap-1.5"
                        :class="orderFilter === 'shipping' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100'"
                    >
                        <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse" x-show="orderFilter !== 'shipping'"></span>
                        <span>Dalam Pengiriman (1)</span>
                    </button>
                    <button
                        type="button"
                        @click="orderFilter = 'delivered'"
                        class="px-4 py-1.5 rounded-xl text-xs font-semibold transition"
                        :class="orderFilter === 'delivered' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
                    >
                        Selesai / Terbeli (2)
                    </button>
                </div>

                <p class="text-xs text-slate-500">
                    Menampilkan <strong class="text-slate-800" x-text="filteredOrders.length"></strong> transaksi
                </p>
            </div>

            {{-- Order List Cards --}}
            <div class="space-y-6">
                <template x-for="order in filteredOrders" :key="order.id">
                    <div class="bg-white rounded-3xl p-5 sm:p-7 shadow-sm border border-slate-200/80 transition hover:shadow-md">

                        {{-- Card Header: Invoice & Status --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-sm sm:text-base text-[#1B2A4A]" x-text="'No. Pesanan: #' + order.id"></span>
                                <span class="text-xs text-slate-400" x-text="'&bull; ' + order.date"></span>
                            </div>

                            {{-- Status Badge --}}
                            <div>
                                <template x-if="order.status === 'shipping'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                        <span>Dalam Pengiriman</span>
                                    </span>
                                </template>
                                <template x-if="order.status === 'delivered'">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>Selesai / Terbeli</span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- Section Khusus Pengiriman (Jika Order Sedang Dikirim) --}}
                        <template x-if="order.status === 'shipping'">
                            <div class="my-4 p-4 rounded-2xl bg-gradient-to-r from-blue-50/60 to-indigo-50/40 border border-blue-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                        <span class="text-xs font-bold text-blue-900" x-text="order.courier"></span>
                                        <span class="text-[11px] font-mono text-blue-700 bg-white px-2 py-0.5 rounded-md border border-blue-200" x-text="order.trackingNumber"></span>
                                    </div>
                                    <p class="text-xs text-blue-800" x-text="'Estimasi Tiba: ' + order.estimatedArrival"></p>
                                </div>
                                <button
                                    type="button"
                                    @click="openTracking(order)"
                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold transition shrink-0 shadow-xs"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                    <span>Lacak Perjalanan Paket</span>
                                </button>
                            </div>
                        </template>

                        {{-- Item Produk dalam Pesanan --}}
                        <div class="divide-y divide-slate-100 my-4">
                            <template x-for="(item, idx) in order.items" :key="idx">
                                <div class="py-3.5 flex items-center gap-4">
                                    <img :src="item.image" :alt="item.name" class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-xl border border-slate-200 shrink-0">
                                    <div class="flex-grow min-w-0">
                                        <h4 class="font-bold text-xs sm:text-sm text-[#1B2A4A] truncate" x-text="item.name"></h4>
                                        <p class="text-[11px] text-slate-400 mt-0.5" x-text="item.category"></p>
                                        <div class="flex flex-wrap items-center gap-2 mt-1 text-[11px] text-slate-500">
                                            <span>Warna: <strong class="text-slate-700" x-text="item.color"></strong></span>
                                            <span>&bull;</span>
                                            <span>Ukuran: <strong class="text-slate-700" x-text="item.size"></strong></span>
                                            <span>&bull;</span>
                                            <span>Jumlah: <strong class="text-slate-700" x-text="item.qty + 'x'"></strong></span>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-bold text-xs sm:text-sm text-[#1B2A4A]" x-text="item.priceFormatted"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Card Footer: Total & Actions --}}
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="text-xs text-slate-400 block">Total Pembayaran:</span>
                                <span class="text-lg font-black text-[#1B2A4A]" x-text="order.totalFormatted"></span>
                                <span class="text-[11px] text-slate-500 block" x-text="'Metode: ' + order.paymentMethod"></span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                <template x-if="order.status === 'shipping'">
                                    <div class="flex gap-2 w-full sm:w-auto">
                                        <button
                                            type="button"
                                            @click="openTracking(order)"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold rounded-xl transition shadow-xs"
                                        >
                                            Rincian Pengiriman
                                        </button>
                                        <a
                                            href="https://wa.me/6281123456789"
                                            target="_blank"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition text-center"
                                        >
                                            Hubungi Kurir
                                        </a>
                                    </div>
                                </template>

                                <template x-if="order.status === 'delivered'">
                                    <div class="flex gap-2 w-full sm:w-auto">
                                        <a
                                            href="{{ route('products.index') }}"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold rounded-xl transition text-center shadow-xs"
                                        >
                                            Beli Lagi
                                        </a>
                                        <button
                                            type="button"
                                            @click="triggerToast('Invoice pesanan #' + order.id + ' siap diunduh!')"
                                            class="flex-1 sm:flex-none px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl transition"
                                        >
                                            Unduh Invoice
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                    </div>
                </template>
            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- TAB 2: ALAMAT & EDIT LOKASI PENGIRIMAN                   --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'address'" x-cloak class="space-y-6">

            {{-- Heading & Action Edit --}}
            <div class="flex items-center justify-between pb-4 border-b border-slate-200">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#1B2A4A]">Alamat & Titik Lokasi Pengiriman</h2>
                    <p class="text-xs text-slate-500 mt-1">Kelola tujuan pengiriman pesanan Anda dan atur titik lokasi kurir secara akurat.</p>
                </div>
                <button
                    type="button"
                    x-show="!editAddressMode"
                    @click="startEditAddress()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white rounded-xl text-xs font-semibold transition shadow-md shadow-[#1B2A4A]/20"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Edit Lokasi & Alamat</span>
                </button>
            </div>

            {{-- 1. TAMPILAN ALAMAT AKTIF (MODE LIHAT) --}}
            <div x-show="!editAddressMode" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kolom Kiri: Detail Alamat Lengkap --}}
                <div class="lg:col-span-2 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full border border-blue-200" x-text="address.label"></span>
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[11px] font-semibold rounded-full">Alamat Utama (Default)</span>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-[#1B2A4A]" x-text="address.receiverName"></h3>
                        <p class="text-xs font-mono text-slate-500" x-text="address.phone"></p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 block">Alamat Pengiriman:</span>
                        <p class="text-sm font-medium text-slate-800 leading-relaxed" x-text="address.street"></p>
                        <p class="text-xs text-slate-600" x-text="address.district + ', ' + address.city + ', ' + address.province + ' ' + address.postalCode"></p>
                    </div>

                    <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/70 text-xs space-y-1">
                        <div class="flex items-center gap-1.5 text-amber-900 font-bold">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Catatan & Patokan Kurir:</span>
                        </div>
                        <p class="text-amber-800 pl-5 leading-relaxed" x-text="address.notes"></p>
                    </div>
                </div>

                {{-- Kolom Kanan: Visual Mini-Map Pin Mockup --}}
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-[#1B2A4A] uppercase tracking-wider">Pin Point GPS</span>
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Akurat
                            </span>
                        </div>

                        {{-- Visual Mockup Peta --}}
                        <div class="relative w-full h-44 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center shadow-inner group">
                            {{-- Grid pattern visual --}}
                            <div class="absolute inset-0 opacity-40 bg-[radial-gradient(#1B2A4A_1px,transparent_1px)] [background-size:16px_16px]"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-200/60 via-transparent to-transparent"></div>

                            {{-- Road simulation lines --}}
                            <div class="absolute w-full h-3 bg-slate-300 top-1/2 -translate-y-1/2 rotate-12"></div>
                            <div class="absolute h-full w-3 bg-slate-300 left-1/3 -translate-x-1/2 -rotate-6"></div>

                            {{-- Animated Pin --}}
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full bg-red-500 text-white flex items-center justify-center shadow-xl animate-bounce">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <span class="mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#1B2A4A] text-white shadow-md" x-text="address.label"></span>
                            </div>
                        </div>

                        <div class="mt-4 text-xs text-slate-500 space-y-1">
                            <div class="flex justify-between">
                                <span>Koordinat:</span>
                                <span class="font-mono font-semibold text-slate-700" x-text="address.coordinates"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Area Pengiriman:</span>
                                <span class="font-semibold text-slate-700" x-text="address.city"></span>
                            </div>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="startEditAddress()"
                        class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-[#1B2A4A] rounded-xl text-xs font-semibold transition text-center"
                    >
                        Ubah Titik Lokasi
                    </button>
                </div>

            </div>

            {{-- 2. FORM EDIT LOKASI & ALAMAT (MODE EDIT) --}}
            <div x-show="editAddressMode" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-300 shadow-lg space-y-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <h3 class="font-bold text-lg text-[#1B2A4A] flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>Formulir Perubahan Lokasi & Alamat Pengiriman</span>
                    </h3>
                    <button type="button" @click="editAddressMode = false" class="text-slate-400 hover:text-slate-600 text-xs font-semibold">
                        Batal
                    </button>
                </div>

                <form @submit.prevent="saveAddress()" class="space-y-4">
                    {{-- Baris 1: Label Alamat, Nama Penerima, Telepon --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Label Alamat</label>
                            <input
                                type="text"
                                x-model="editAddressForm.label"
                                placeholder="Contoh: Rumah, Kantor, Kost"
                                required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Penerima</label>
                            <input
                                type="text"
                                x-model="editAddressForm.receiverName"
                                placeholder="Nama lengkap penerima"
                                required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor WhatsApp / Telepon</label>
                            <input
                                type="tel"
                                x-model="editAddressForm.phone"
                                placeholder="0812-xxxx-xxxx"
                                required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                            >
                        </div>
                    </div>

                    {{-- Baris 2: Provinsi, Kota, Kecamatan, Kode Pos --}}
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Provinsi</label>
                            <input
                                type="text"
                                x-model="editAddressForm.province"
                                placeholder="DKI Jakarta"
                                required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Kota / Kabupaten</label>
                            <input
                                type="text"
                                x-model="editAddressForm.city"
                                placeholder="Jakarta Selatan"
                                required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Kecamatan</label>
                            <input
                                type="text"
                                x-model="editAddressForm.district"
                                placeholder="Kebayoran Baru"
                                required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Pos</label>
                            <input
                                type="text"
                                x-model="editAddressForm.postalCode"
                                placeholder="12160"
                                required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                            >
                        </div>
                    </div>

                    {{-- Baris 3: Alamat Lengkap --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Lengkap (Nama Jalan, No. Rumah / Gedung, RT/RW)</label>
                        <textarea
                            rows="2"
                            x-model="editAddressForm.street"
                            placeholder="Contoh: Jl. Senopati No. 42B, RT 003 / RW 002"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                        ></textarea>
                    </div>

                    {{-- Baris 4: Patokan Lokasi untuk Kurir --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Patokan Lokasi & Catatan Kurir</label>
                        <input
                            type="text"
                            x-model="editAddressForm.notes"
                            placeholder="Contoh: Pagar hitam seberang minimarket, titipkan ke pos satpam jika tidak ada orang."
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                        >
                    </div>

                    {{-- Baris 5: Titik Koordinat GPS & Tombol Deteksi Otomatis --}}
                    <div class="p-4 bg-blue-50/60 rounded-2xl border border-blue-200/80 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <span class="font-bold text-xs text-blue-950 block">Titik Koordinat Lokasi GPS</span>
                                <span class="text-[11px] text-blue-800">Membantu kurir JNE/SiCepat mengantar langsung ke depan pintu rumah Anda.</span>
                            </div>
                            <button
                                type="button"
                                @click="detectCurrentGPS()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold transition shrink-0 shadow-xs"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Gunakan GPS Saat Ini</span>
                            </button>
                        </div>
                        <input
                            type="text"
                            x-model="editAddressForm.coordinates"
                            placeholder="-6.2297, 106.8075"
                            class="w-full px-3.5 py-2 bg-white border border-blue-200 rounded-xl text-xs font-mono text-slate-800 focus:outline-hidden"
                        >
                    </div>

                    {{-- Buttons: Simpan & Batal --}}
                    <div class="flex items-center justify-end gap-3 pt-3">
                        <button
                            type="button"
                            @click="editAddressMode = false"
                            class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-6 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold rounded-xl transition shadow-md shadow-[#1B2A4A]/20"
                        >
                            Simpan Perubahan Lokasi
                        </button>
                    </div>
                </form>
            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- TAB 3: INFORMASI AKUN (EDIT PROFIL PENGGUNA)             --}}
        {{-- ========================================================= --}}
        <div x-show="activeTab === 'account'" x-cloak class="space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm max-w-2xl">
                <div class="flex items-center justify-between pb-4 border-b border-slate-200 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-[#1B2A4A]">Informasi Akun Anda</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola data diri dan kontak akun FERVENT APPAREL.</p>
                    </div>
                    <button
                        type="button"
                        x-show="!editAccountMode"
                        @click="editAccountMode = true"
                        class="text-xs text-blue-600 hover:text-blue-800 font-semibold"
                    >
                        Edit Profil
                    </button>
                </div>

                {{-- Mode Lihat Akun --}}
                <div x-show="!editAccountMode" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Nama Lengkap</span>
                            <span class="text-sm font-semibold text-slate-800" x-text="user.fullName"></span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Alamat Email</span>
                            <span class="text-sm font-semibold text-slate-800" x-text="user.email"></span>
                        </div>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Nomor Ponsel / WhatsApp</span>
                        <span class="text-sm font-semibold text-slate-800" x-text="user.phone || 'Belum ditambahkan'"></span>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Status Keanggotaan</span>
                            <span class="text-sm font-bold text-amber-600" x-text="user.memberTier"></span>
                        </div>
                        <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-full">Aktif</span>
                    </div>
                </div>

                {{-- Mode Edit Akun --}}
                <form x-show="editAccountMode" @submit.prevent="saveAccount()" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                        <input
                            type="text"
                            x-model="editAccountForm.fullName"
                            required
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Email</label>
                        <input
                            type="email"
                            x-model="editAccountForm.email"
                            disabled
                            class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs text-slate-500 cursor-not-allowed"
                            title="Alamat email utama tidak dapat diubah"
                        >
                        <span class="text-[10px] text-slate-400 mt-1 block">Email utama tertaut pada riwayat pesanan.</span>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Ponsel / WhatsApp</label>
                        <input
                            type="tel"
                            x-model="editAccountForm.phone"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] focus:outline-hidden"
                        >
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-3">
                        <button
                            type="button"
                            @click="editAccountMode = false"
                            class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-xl hover:bg-slate-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold rounded-xl transition"
                        >
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- MODAL INTERAKTIF: LACAK PERJALANAN PAKET                  --}}
    {{-- ========================================================= --}}
    <div
        x-show="trackingModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
        @click.self="trackingModalOpen = false"
    >
        <div
            x-show="trackingModalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200 space-y-5"
        >
            {{-- Modal Header --}}
            <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 block">Status Pelacakan Pengiriman</span>
                    <h3 class="text-lg font-bold text-[#1B2A4A]" x-text="'Pesanan #' + (selectedOrderForTracking ? selectedOrderForTracking.id : '')"></h3>
                </div>
                <button
                    type="button"
                    @click="trackingModalOpen = false"
                    class="p-2 text-slate-400 hover:text-slate-600 rounded-full hover:bg-slate-100"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Ekspedisi & Resi Card --}}
            <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px]">Kurir Pengantaran</span>
                    <strong class="text-slate-800" x-text="selectedOrderForTracking ? selectedOrderForTracking.courier : ''"></strong>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block text-[10px]">Nomor Resi</span>
                    <span class="font-mono font-bold text-blue-700" x-text="selectedOrderForTracking ? selectedOrderForTracking.trackingNumber : ''"></span>
                </div>
            </div>

            {{-- Tracking Stepper Timeline --}}
            <div class="space-y-4 pt-2">
                <span class="text-xs font-bold text-slate-700 block">Riwayat Perjalanan Paket:</span>
                <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    <template x-for="(step, idx) in (selectedOrderForTracking ? selectedOrderForTracking.timeline : [])" :key="idx">
                        <div class="relative flex items-start gap-3">
                            <span class="absolute -left-6 top-1 w-3 h-3 rounded-full border-2 border-white ring-2"
                                  :class="idx === 0 ? 'bg-blue-600 ring-blue-400 animate-pulse' : 'bg-slate-400 ring-slate-200'">
                            </span>
                            <div>
                                <p class="text-xs font-semibold leading-snug"
                                   :class="idx === 0 ? 'text-[#1B2A4A] font-bold' : 'text-slate-600'"
                                   x-text="step.text"></p>
                                <span class="text-[10px] text-slate-400 mt-0.5 block" x-text="step.time"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Modal Close --}}
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button
                    type="button"
                    @click="trackingModalOpen = false"
                    class="px-5 py-2.5 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-semibold rounded-xl transition"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

