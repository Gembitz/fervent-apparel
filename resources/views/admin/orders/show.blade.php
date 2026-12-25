@extends('admin.layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->kode_pesanan . ' — Admin FERVENT')

@section('content')
<div class="space-y-6" x-data="{
    modalResiOpen: false,
    resiInput: '{{ $pesanan->pengiriman?->nomor_resi }}',
    kurirInput: '{{ $pesanan->pengiriman?->nama_kurir ?? 'JNE Reguler' }}',
}">

    {{-- Breadcrumb & Navigasi Balik --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-[#1B2A4A] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Pesanan
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Invoice / Label
            </button>
        </div>
    </div>

    {{-- Header Invoice --}}
    @php
        $statusPesanan = strtolower($pesanan->status_pesanan ?? 'pending');
        $statusBayar = strtolower($pesanan->pembayaran?->status_bayar ?? 'unpaid');
        $isPaid = in_array($statusBayar, ['paid', 'settlement']) || in_array($statusPesanan, ['dibayar', 'diproses', 'dikirim', 'selesai']);
    @endphp

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 md:p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-black text-[#1B2A4A] tracking-tight">Pesanan #{{ $pesanan->kode_pesanan }}</h1>
                    @if($isPaid)
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            LUNAS DIBAYAR
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                            MENUNGGU PEMBAYARAN
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 mt-1">
                    Dibuat pada {{ $pesanan->created_at ? $pesanan->created_at->format('d F Y, H:i:s') : '-' }} WIB
                </p>
            </div>

            {{-- Workflow Quick Buttons --}}
            <div class="flex flex-wrap items-center gap-2">
                @if(in_array($statusPesanan, ['dibayar', 'pending']) && $isPaid)
                    <form method="POST" action="{{ route('admin.orders.update-status', $pesanan->id_pesanan) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status_pesanan" value="diproses">
                        <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-xs transition">
                            Proses & Kemas Pesanan
                        </button>
                    </form>
                @endif

                <button
                    type="button"
                    @click="modalResiOpen = true"
                    class="px-4 py-2 bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    {{ $pesanan->pengiriman?->nomor_resi ? 'Ubah No. Resi' : 'Input Resi & Kirim' }}
                </button>

                @if($statusPesanan === 'dikirim')
                    <form method="POST" action="{{ route('admin.orders.update-status', $pesanan->id_pesanan) }}" onsubmit="return confirm('Tandai pesanan ini sudah selesai?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status_pesanan" value="selesai">
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                            Tandai Selesai
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if($pesanan->returAktif)
            <div class="mt-4 p-4 rounded-2xl bg-purple-50 border border-purple-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div>
                    <span class="font-extrabold text-purple-900 uppercase tracking-wider">Pesanan Memiliki Pengajuan Retur ({{ $pesanan->returAktif->kode_retur }})</span>
                    <p class="text-purple-700 mt-0.5">
                        Status: <strong>{{ $pesanan->returAktif->status_label }}</strong> &bull;
                        Metode Refund: <strong>{{ $pesanan->returAktif->metode_refund_label }}</strong> (Rp{{ number_format($pesanan->returAktif->nominal_refund, 0, ',', '.') }})
                    </p>
                </div>
                <a href="{{ route('admin.returns.show', $pesanan->returAktif->id_retur) }}" class="px-4 py-2 bg-purple-700 hover:bg-purple-800 text-white font-bold rounded-xl transition">
                    Kelola Retur &amp; Refund &rarr;
                </a>
            </div>
        @endif

        {{-- Info Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 py-6 border-b border-slate-100 text-xs">
            {{-- Data Pelanggan --}}
            <div>
                <h3 class="font-bold text-slate-400 uppercase tracking-wider mb-2">Pelanggan</h3>
                <p class="font-bold text-[#1B2A4A] text-sm">{{ $pesanan->user?->name ?? 'Pelanggan Guest' }}</p>
                <p class="text-slate-500 mt-0.5">{{ $pesanan->user?->email }}</p>
                <p class="text-slate-500 mt-0.5">{{ $pesanan->user?->nomor_telepon ?? '-' }}</p>
            </div>

            {{-- Alamat Pengiriman --}}
            <div>
                <h3 class="font-bold text-slate-400 uppercase tracking-wider mb-2">Alamat Pengiriman (Tujuan)</h3>
                @if($pesanan->alamatPengiriman)
                    <p class="font-bold text-slate-800">{{ $pesanan->alamatPengiriman->nama_penerima }} ({{ $pesanan->alamatPengiriman->nomor_telepon }})</p>
                    <p class="text-slate-600 mt-0.5">{{ $pesanan->alamatPengiriman->alamat_lengkap }}</p>
                    <p class="text-slate-500 mt-0.5">{{ $pesanan->alamatPengiriman->kecamatan }}, {{ $pesanan->alamatPengiriman->kota }}</p>
                    <p class="text-slate-500">{{ $pesanan->alamatPengiriman->provinsi }} - {{ $pesanan->alamatPengiriman->kode_pos }}</p>
                @else
                    <p class="text-slate-400 italic">Belum mengisi alamat pengiriman</p>
                @endif
            </div>

            {{-- Ekspedisi & Resi --}}
            <div>
                <h3 class="font-bold text-slate-400 uppercase tracking-wider mb-2">Logistik & Resi</h3>
                <p class="font-bold text-slate-800 text-sm">{{ $pesanan->pengiriman?->nama_kurir ?? 'JNE Reguler' }}</p>
                <div class="mt-1">
                    @if($pesanan->pengiriman?->nomor_resi)
                        <span class="inline-block px-2.5 py-1 bg-blue-50 border border-blue-200 text-blue-700 font-mono font-bold rounded-lg text-xs">
                            {{ $pesanan->pengiriman->nomor_resi }}
                        </span>
                    @else
                        <span class="text-amber-600 font-medium bg-amber-50 px-2 py-0.5 rounded">Nomor resi belum diinput</span>
                    @endif
                </div>
                <p class="text-slate-400 text-[11px] mt-1.5">Status Pengiriman: <strong class="uppercase text-slate-700">{{ $pesanan->pengiriman?->status_pengiriman ?? 'Pending' }}</strong></p>
            </div>
        </div>

        {{-- Daftar Item Produk --}}
        <div class="py-6">
            <h3 class="font-bold text-[#1B2A4A] text-sm uppercase tracking-wider mb-4">Daftar Produk yang Dipesan</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-y border-slate-200">
                            <th class="py-3 px-4">Nama Produk</th>
                            <th class="py-3 px-4">Varian (Ukuran / Warna)</th>
                            <th class="py-3 px-4 text-center">Jumlah</th>
                            <th class="py-3 px-4 text-right">Harga Satuan</th>
                            <th class="py-3 px-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pesanan->detailPesanan as $item)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-[#1B2A4A] text-sm block">
                                        {{ $item->varianSku?->produk?->nama_produk ?? 'Produk Busana' }}
                                    </span>
                                    <span class="text-[11px] text-slate-400 font-mono">
                                        SKU: {{ $item->varianSku?->produk?->sku ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 rounded-lg font-medium text-slate-700">
                                        {{ $item->varianSku?->ukuran ?? 'ALL' }} / {{ $item->varianSku?->warna ?? 'Default' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">
                                    {{ $item->kuantitas }}
                                </td>
                                <td class="py-3.5 px-4 text-right text-slate-600">
                                    Rp{{ number_format(($item->kuantitas > 0 ? $item->subtotal_harga / $item->kuantitas : 0), 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right font-bold text-[#1B2A4A]">
                                    Rp{{ number_format($item->subtotal_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-200">
                            <td colspan="4" class="py-4 px-4 text-right font-extrabold text-sm text-[#1B2A4A]">Total Tagihan Akhir:</td>
                            <td class="py-4 px-4 text-right font-black text-base text-[#2563EB]">
                                Rp{{ number_format($pesanan->total_tagihan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL RESI --}}
    <div
        x-show="modalResiOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
        @keydown.escape.window="modalResiOpen = false"
    >
        <div
            @click.away="modalResiOpen = false"
            class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden"
        >
            <form action="{{ route('admin.orders.update-status', $pesanan->id_pesanan) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status_pesanan" value="dikirim">

                <div class="p-6 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-[#1B2A4A]">Input / Ubah Resi Pengiriman</h3>
                    <button type="button" @click="modalResiOpen = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-6 space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Kurir Ekspedisi</label>
                        <select name="nama_kurir" x-model="kurirInput" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 bg-white text-slate-700">
                            <option value="JNE Reguler">JNE Reguler</option>
                            <option value="JNE YES">JNE YES</option>
                            <option value="J&T Express">J&T Express</option>
                            <option value="SiCepat Reguler">SiCepat Reguler</option>
                            <option value="Pos Indonesia Kilat">Pos Indonesia Kilat</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Resi / AWB <span class="text-rose-500">*</span></label>
                        <input type="text" name="nomor_resi" x-model="resiInput" placeholder="Contoh: JNE882910394821" class="w-full text-sm font-mono font-bold border border-slate-200 rounded-xl px-3.5 py-2.5 text-[#1B2A4A]" required>
                    </div>
                </div>

                <div class="p-6 bg-slate-50/60 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="modalResiOpen = false" class="px-4 py-2 font-semibold text-slate-600 hover:bg-slate-200/60 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#2563EB] hover:bg-blue-700 text-white font-bold rounded-xl shadow-md">Simpan Resi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
