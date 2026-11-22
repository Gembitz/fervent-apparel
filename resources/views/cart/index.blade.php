@extends('layout.app')

@section('title', 'Keranjang Belanja — FERVENT APPAREL')

@section('content')
<div class="bg-[#FBFBFB] py-10 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb --}}
        <div class="mb-6 flex items-center gap-2 text-xs text-slate-500 uppercase tracking-wider">
            <a href="{{ route('home') }}" class="hover:text-[#1B2A4A] transition">Beranda</a>
            <span>/</span>
            <span class="text-[#1B2A4A] font-bold">Keranjang Belanja</span>
        </div>

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B2A4A] tracking-tight uppercase">
                Keranjang Belanja ({{ count($cartItems) }})
            </h1>
            <a href="{{ route('products.index') }}" class="text-xs text-[#2563EB] hover:text-[#1D4ED8] font-semibold uppercase tracking-wider">
                + Tambah Pakaian Lain
            </a>
        </div>

        @if(empty($cartItems))
            <div class="bg-white rounded-3xl p-12 text-center shadow-xs border border-slate-200">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-[#1B2A4A] mb-2">Keranjang Anda Kosong</h3>
                <p class="text-sm text-slate-500 mb-6 max-w-sm mx-auto">Silakan lihat koleksi pakaian editorial kami dan masukkan ke keranjang belanja.</p>
                <a href="{{ route('products.index') }}" class="inline-flex bg-[#1B2A4A] text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-xl hover:bg-[#243B66] transition">
                    Jelajahi Koleksi
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Daftar Item Keranjang --}}
                <div class="lg:col-span-2 space-y-4">
                    @php $subtotal = 0; @endphp
                    @foreach($cartItems as $item)
                        @php $subtotal += ($item['price'] * $item['quantity']); @endphp
                        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-xs flex items-center gap-4 sm:gap-6">
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-24 sm:w-24 sm:h-28 object-cover rounded-xl border border-slate-100 shrink-0">
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block mb-0.5">FERVENT ATELIER</span>
                                <h3 class="text-sm sm:text-base font-bold text-[#1B2A4A] truncate mb-1">{{ $item['name'] }}</h3>
                                <p class="text-xs text-slate-500 mb-2">
                                    Ukuran: <span class="font-semibold text-slate-800">{{ $item['size'] }}</span> • 
                                    Warna: <span class="inline-block w-2.5 h-2.5 rounded-full align-middle ml-1" style="background-color: {{ $item['color'] }}"></span>
                                </p>
                                <span class="text-sm font-extrabold text-[#1B2A4A]">{{ $item['formatted_price'] }}</span>
                                <div class="flex items-center gap-2 mt-2">
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="item_key" value="{{ $item['id'] . '_' . ($item['variant_id'] ?? 'default') }}">
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-semibold transition flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs bg-slate-100 text-slate-700 font-semibold px-2.5 py-1 rounded-lg">Qty: {{ $item['quantity'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Ringkasan Pesanan & Tombol Checkout --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm sticky top-24">
                        <h2 class="text-sm font-bold tracking-wider uppercase text-[#1B2A4A] mb-4 pb-3 border-b border-slate-100">
                            Ringkasan Pesanan
                        </h2>
                        
                        <div class="space-y-3 text-xs mb-6">
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal Produk</span>
                                <span class="font-bold text-slate-800">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Estimasi Berat</span>
                                <span class="font-semibold text-slate-800">1.000 gr (1 kg)</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Lokasi Pengiriman</span>
                                <span class="font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">Dari Semarang (Origin)</span>
                            </div>
                            <div class="pt-3 border-t border-slate-100 flex justify-between text-sm">
                                <span class="font-bold text-[#1B2A4A]">Total Sementara</span>
                                <span class="font-extrabold text-[#1B2A4A]">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <a
                            href="{{ route('checkout') }}"
                            class="w-full bg-[#1B2A4A] hover:bg-[#243B66] text-white font-bold py-3.5 px-4 rounded-xl text-xs uppercase tracking-widest text-center flex items-center justify-center gap-2 transition duration-200 shadow-md shadow-[#1B2A4A]/20"
                        >
                            <span>Lanjut ke Checkout</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        
                        <p class="text-[10px] text-slate-400 text-center mt-3">
                            🔒 Ongkos kirim akurat via RajaOngkir dihitung pada langkah berikutnya.
                        </p>
                    </div>
                </div>

            </div>
        @endif

    </div>
</div>
@endsection
