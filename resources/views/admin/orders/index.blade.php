@extends('admin.layouts.app')

@section('title', 'Kelola Pesanan & Pengiriman — Admin FERVENT')

@section('content')
<div class="space-y-6" x-data="{
    filterStatus: '{{ request('status', 'all') }}',
    modalResiOpen: false,
    selectedOrder: null,
    resiInput: '',
    kurirInput: 'JNE Reguler',
    catatanInput: '',
    openResiModal(order) {
        this.selectedOrder = order;
        this.resiInput = order.pengiriman?.nomor_resi || '';
        this.kurirInput = order.pengiriman?.nama_kurir || 'JNE Reguler';
        this.catatanInput = '';
        this.modalResiOpen = true;
    }
}">

    {{-- Alert Notifikasi Sukses / Error --}}
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header & Statistik Cepat --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-[#1B2A4A]">Kelola Pesanan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau pesanan berstatus <span class="font-bold text-blue-600">Lunas / Dibayar</span>, verifikasi item produk, dan input resi pengiriman untuk tim gudang.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Segarkan Data
            </button>
        </div>
    </div>

    {{-- Cards Statistik Status Pesanan --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        {{-- Pesanan Siap Diproses / Dibayar --}}
        <a href="{{ route('admin.orders.index', ['status' => 'dibayar']) }}" class="p-4 bg-white rounded-2xl border transition duration-200 shadow-xs hover:border-blue-400 {{ request('status') === 'dibayar' ? 'border-[#2563EB] ring-2 ring-[#2563EB]/20 bg-blue-50/20' : 'border-slate-200/80' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Perlu Diproses</span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-[#1B2A4A]">{{ $countDibayar }}</span>
                <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">Lunas / Dibayar</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Siap dikemas oleh tim gudang</p>
        </a>

        {{-- Sedang Diproses --}}
        <a href="{{ route('admin.orders.index', ['status' => 'diproses']) }}" class="p-4 bg-white rounded-2xl border transition duration-200 shadow-xs hover:border-amber-400 {{ request('status') === 'diproses' ? 'border-amber-500 ring-2 ring-amber-500/20 bg-amber-50/20' : 'border-slate-200/80' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sedang Dikemas</span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-[#1B2A4A]">{{ $countDiproses }}</span>
                <span class="text-[11px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Diproses</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Menunggu nomor resi kurir</p>
        </a>

        {{-- Dalam Pengiriman --}}
        <a href="{{ route('admin.orders.index', ['status' => 'dikirim']) }}" class="p-4 bg-white rounded-2xl border transition duration-200 shadow-xs hover:border-blue-400 {{ request('status') === 'dikirim' ? 'border-blue-500 ring-2 ring-blue-500/20 bg-blue-50/20' : 'border-slate-200/80' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Dikirim</span>
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-[#1B2A4A]">{{ $countDikirim }}</span>
                <span class="text-[11px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">Dalam Kurir</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Resi pengiriman aktif</p>
        </a>

        {{-- Selesai --}}
        <a href="{{ route('admin.orders.index', ['status' => 'selesai']) }}" class="p-4 bg-white rounded-2xl border transition duration-200 shadow-xs hover:border-slate-400 {{ request('status') === 'selesai' ? 'border-slate-600 ring-2 ring-slate-600/20 bg-slate-50' : 'border-slate-200/80' }}">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Selesai</span>
                <span class="w-2.5 h-2.5 rounded-full bg-slate-400"></span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-[#1B2A4A]">{{ $countSelesai }}</span>
                <span class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">Terkirim</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Total selesai diterima pembeli</p>
        </a>
    </div>

    {{-- Filter Nav Tabs & Search Bar --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        {{-- Status Filter Tabs --}}
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
            <a href="{{ route('admin.orders.index', ['status' => 'all']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status', 'all') === 'all' ? 'bg-[#1B2A4A] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Semua ({{ $totalPesanan }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'dibayar']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition flex items-center gap-1.5 {{ request('status') === 'dibayar' ? 'bg-[#2563EB] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                <span>Dibayar / Siap Kirim</span>
                @if($countDibayar > 0)
                    <span class="w-5 h-5 rounded-full bg-emerald-500 text-white text-[10px] flex items-center justify-center font-bold">{{ $countDibayar }}</span>
                @endif
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'diproses']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'diproses' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Diproses ({{ $countDiproses }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'dikirim']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'dikirim' ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Dikirim ({{ $countDikirim }})
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'selesai']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('status') === 'selesai' ? 'bg-slate-700 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100' }}">
                Selesai ({{ $countSelesai }})
            </a>
        </div>

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative w-full sm:w-64">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari Order / Pelanggan / Resi..."
                    class="w-full text-xs pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                >
                <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <button type="submit" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.orders.index', ['status' => request('status', 'all')]) }}" class="p-2 text-slate-400 hover:text-slate-600" title="Reset Pencarian">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Utama Pesanan --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-4">No. Order & Pelanggan</th>
                        <th class="py-3.5 px-4">Item Produk</th>
                        <th class="py-3.5 px-4">Total & Pembayaran</th>
                        <th class="py-3.5 px-4">Status Pesanan</th>
                        <th class="py-3.5 px-4">Pengiriman & Resi</th>
                        <th class="py-3.5 px-4 text-right">Aksi Gudang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($pesanans as $order)
                        @php
                            $statusPesanan = strtolower($order->status_pesanan ?? 'pending');
                            $statusBayar = strtolower($order->pembayaran?->status_bayar ?? 'unpaid');
                            $isPaid = in_array($statusBayar, ['paid', 'settlement']) || in_array($statusPesanan, ['dibayar', 'diproses', 'dikirim', 'selesai']);
                            $resi = $order->pengiriman?->nomor_resi;
                            $kurir = $order->pengiriman?->nama_kurir ?? 'JNE Reguler';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            {{-- Info Order & User --}}
                            <td class="py-4 px-4 align-top">
                                <div class="font-bold text-[#1B2A4A] flex items-center gap-1.5">
                                    <span class="font-mono text-xs">#{{ $order->kode_pesanan ?: ('FRV-' . $order->id_pesanan) }}</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    <span class="font-medium text-slate-700">{{ $order->user?->name ?? 'Pelanggan Guest' }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400 font-mono">
                                    {{ $order->user?->email }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}
                                </div>
                            </td>

                            {{-- Item Produk --}}
                            <td class="py-4 px-4 align-top">
                                <div class="space-y-1.5 max-w-xs">
                                    @foreach($order->detailPesanan->take(2) as $item)
                                        <div class="flex items-center gap-2">
                                            <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-700 font-bold text-[10px] flex items-center justify-center shrink-0">
                                                {{ $item->kuantitas }}x
                                            </span>
                                            <span class="truncate font-medium text-slate-700 text-xs" title="{{ $item->varianSku?->produk?->nama_produk }}">
                                                {{ $item->varianSku?->produk?->nama_produk ?? 'Produk Busana' }}
                                            </span>
                                            <span class="text-[10px] text-slate-400 shrink-0">
                                                ({{ $item->varianSku?->ukuran ?? 'ALL' }} / {{ $item->varianSku?->warna ?? 'Default' }})
                                            </span>
                                        </div>
                                    @endforeach
                                    @if($order->detailPesanan->count() > 2)
                                        <p class="text-[10px] text-blue-600 font-medium">
                                            +{{ $order->detailPesanan->count() - 2 }} produk lainnya
                                        </p>
                                    @endif
                                </div>
                            </td>

                            {{-- Tagihan & Status Bayar --}}
                            <td class="py-4 px-4 align-top">
                                <span class="font-extrabold text-[#1B2A4A] text-sm block">
                                    Rp{{ number_format($order->total_tagihan, 0, ',', '.') }}
                                </span>
                                <div class="mt-1 flex items-center gap-1.5">
                                    @if($isPaid)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3"/></svg>
                                            LUNAS DIBAYAR
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            MENUNGGU BAYAR
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-slate-400 block mt-0.5 uppercase tracking-wider">
                                    {{ $order->pembayaran?->metode_bayar ?? $order->metode_pembayaran_dipilih ?? 'Midtrans' }}
                                </span>
                            </td>

                            {{-- Status Pesanan --}}
                            <td class="py-4 px-4 align-top">
                                @if($statusPesanan === 'dibayar' || ($statusPesanan === 'pending' && $isPaid))
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 inline-block">
                                        Dibayar (Siap Diproses)
                                    </span>
                                @elseif($statusPesanan === 'diproses')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200 inline-block">
                                        Sedang Diproses / Dikemas
                                    </span>
                                @elseif($statusPesanan === 'dikirim')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200 inline-block">
                                        Dalam Pengiriman
                                    </span>
                                @elseif($statusPesanan === 'selesai')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200 inline-block">
                                        Pesanan Selesai
                                    </span>
                                @elseif(in_array($statusPesanan, ['dibatalkan', 'kadaluarsa']))
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 border border-rose-200 inline-block">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200 inline-block">
                                        {{ ucfirst($statusPesanan) }}
                                    </span>
                                @endif
                            </td>

                            {{-- Pengiriman & No Resi --}}
                            <td class="py-4 px-4 align-top">
                                <div class="text-[11px] font-bold text-slate-700 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                    {{ $kurir }}
                                </div>
                                @if($resi)
                                    <div class="mt-1 flex items-center gap-1">
                                        <span class="font-mono text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                                            {{ $resi }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-[10px] text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded font-medium mt-1 inline-block">
                                        Belum Ada Resi
                                    </span>
                                @endif
                                @if($order->alamatPengiriman)
                                    <p class="text-[10px] text-slate-400 mt-1 truncate max-w-xs" title="{{ $order->alamatPengiriman->alamat_lengkap }}, {{ $order->alamatPengiriman->kota }}">
                                        Tujuan: {{ $order->alamatPengiriman->kota }}
                                    </p>
                                @endif
                            </td>

                            {{-- Tombol Aksi Gudang & Workflow --}}
                            <td class="py-4 px-4 align-top text-right space-y-1.5">
                                {{-- Jika status masih Dibayar / Pending paid -> Tombol Proses Pesanan --}}
                                @if(in_array($statusPesanan, ['dibayar', 'pending']) && $isPaid)
                                    <form method="POST" action="{{ route('admin.orders.update-status', $order->id_pesanan) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pesanan" value="diproses">
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-xs transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                            Proses Pesanan
                                        </button>
                                    </form>
                                @endif

                                {{-- Jika sudah Diproses -> Tombol Input Resi & Kirim --}}
                                @if(in_array($statusPesanan, ['diproses', 'dibayar']))
                                    <button
                                        type="button"
                                        @click="openResiModal({
                                            id_pesanan: '{{ $order->id_pesanan }}',
                                            kode_pesanan: '{{ $order->kode_pesanan }}',
                                            pelanggan: '{{ $order->user?->name }}',
                                            total: '{{ number_format($order->total_tagihan, 0, ',', '.') }}',
                                            pengiriman: {
                                                nama_kurir: '{{ $kurir }}',
                                                nomor_resi: '{{ $resi }}'
                                            }
                                        })"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#2563EB] hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-xs transition"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                        Input Resi & Kirim
                                    </button>
                                @endif

                                {{-- Jika status Dikirim -> Tombol Update Resi / Selesaikan Pesanan --}}
                                @if($statusPesanan === 'dikirim')
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            @click="openResiModal({
                                                id_pesanan: '{{ $order->id_pesanan }}',
                                                kode_pesanan: '{{ $order->kode_pesanan }}',
                                                pelanggan: '{{ $order->user?->name }}',
                                                total: '{{ number_format($order->total_tagihan, 0, ',', '.') }}',
                                                pengiriman: {
                                                    nama_kurir: '{{ $kurir }}',
                                                    nomor_resi: '{{ $resi }}'
                                                }
                                            })"
                                            class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg border border-blue-200 transition"
                                            title="Ubah Resi / Kurir"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                        <form method="POST" action="{{ route('admin.orders.update-status', $order->id_pesanan) }}" class="inline-block" onsubmit="return confirm('Tandai pesanan ini sudah selesai diterima pembeli?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status_pesanan" value="selesai">
                                            <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                Selesai
                                            </button>
                                        </form>
                                    </div>
                                @endif

                                <div>
                                    <a href="{{ route('admin.orders.show', $order->id_pesanan) }}" class="inline-block text-[11px] font-semibold text-slate-500 hover:text-[#1B2A4A] underline mt-1">
                                        Lihat Rincian & Invoice &rarr;
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-sm font-semibold text-slate-600">Tidak ada pesanan ditemukan.</p>
                                <p class="text-xs text-slate-400 mt-1">Belum ada pesanan dengan kriteria filter saat ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($pesanans->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $pesanans->links() }}
            </div>
        @endif
    </div>

    {{-- MODAL INPUT NOMOR RESI & UPDATE STATUS PENGIRIMAN --}}
    <div
        x-show="modalResiOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
        @keydown.escape.window="modalResiOpen = false"
    >
        <div
            @click.away="modalResiOpen = false"
            x-show="modalResiOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden"
        >
            <form :action="'{{ url('/admin/orders') }}/' + (selectedOrder ? selectedOrder.id_pesanan : '') + '/status'" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_pesanan" value="dikirim">

                <div class="p-6 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-[#1B2A4A]">Input Nomor Resi Pengiriman</h3>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="'Pesanan #' + (selectedOrder ? selectedOrder.kode_pesanan : '')"></p>
                    </div>
                    <button type="button" @click="modalResiOpen = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <div class="p-3 bg-blue-50/70 border border-blue-200/80 rounded-xl text-xs text-blue-900 space-y-1">
                        <p><span class="font-bold">Pelanggan:</span> <span x-text="selectedOrder?.pelanggan"></span></p>
                        <p><span class="font-bold">Total Pembayaran:</span> Rp<span x-text="selectedOrder?.total"></span></p>
                        <p class="text-[11px] text-blue-600 mt-1">Status pesanan akan otomatis beralih menjadi <strong>"DIKIRIM"</strong> setelah resi disimpan.</p>
                    </div>

                    {{-- Kurir Ekspedisi --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kurir Ekspedisi <span class="text-rose-500">*</span></label>
                        <select
                            name="nama_kurir"
                            x-model="kurirInput"
                            class="w-full text-xs border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition bg-white"
                            required
                        >
                            <option value="JNE Reguler">JNE Reguler</option>
                            <option value="JNE YES">JNE YES (Yakin Esok Sampai)</option>
                            <option value="J&T Express">J&T Express</option>
                            <option value="SiCepat Reguler">SiCepat Reguler</option>
                            <option value="Pos Indonesia Kilat">Pos Indonesia Kilat</option>
                            <option value="Anteraja">Anteraja</option>
                            <option value="GoSend / GrabExpress">GoSend / GrabExpress</option>
                        </select>
                    </div>

                    {{-- Input Nomor Resi --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Resi / AWB <span class="text-rose-500">*</span></label>
                        <input
                            type="text"
                            name="nomor_resi"
                            x-model="resiInput"
                            placeholder="Contoh: JNE882910394821"
                            class="w-full text-sm font-mono font-bold tracking-wide border border-slate-200 rounded-xl px-3.5 py-2.5 text-[#1B2A4A] placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                            required
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Pastikan nomor resi valid dari pihak ekspedisi.</p>
                    </div>

                    {{-- Catatan Opsional --}}
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Catatan Gudang (Opsional)</label>
                        <input
                            type="text"
                            name="catatan"
                            x-model="catatanInput"
                            placeholder="Contoh: Paket sudah di-pickup kurir jam 14:00"
                            class="w-full text-xs border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-700 placeholder-slate-300 focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                        >
                    </div>
                </div>

                <div class="p-6 bg-slate-50/60 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="modalResiOpen = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200/60 rounded-xl transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Resi & Kirim Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
