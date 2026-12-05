@extends('admin.layouts.app')

@section('title', 'Detail Retur ' . $retur->kode_retur . ' — Admin FERVENT')

@section('breadcrumb')
    <a href="{{ route('admin.returns.index') }}" class="hover:text-[#1B2A4A] transition">Retur &amp; Pengembalian Dana</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">{{ $retur->kode_retur }}</span>
@endsection

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-2xl font-medium">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm rounded-2xl font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.returns.index') }}" class="text-xs font-bold text-blue-600 hover:underline">&larr; Kembali ke Daftar Retur</a>
            <h1 class="text-2xl font-black text-[#1B2A4A] mt-1">Pengajuan Retur #{{ $retur->kode_retur }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Pesanan Asal: <a href="{{ route('admin.orders.show', $retur->pesanan_id) }}" class="font-mono font-bold text-blue-600 hover:underline">{{ $retur->pesanan?->kode_pesanan }}</a>
                &bull; Diajukan {{ $retur->created_at?->translatedFormat('d F Y, H:i') }} WIB
            </p>
        </div>

        <span class="px-4 py-1.5 rounded-full text-xs font-extrabold
            @if($retur->status_retur === 'refund_selesai') bg-emerald-100 text-emerald-800 border border-emerald-200
            @elseif($retur->status_retur === 'ditolak') bg-rose-100 text-rose-800 border border-rose-200
            @elseif($retur->status_retur === 'menunggu_konfirmasi') bg-amber-100 text-amber-800 border border-amber-200
            @else bg-blue-100 text-blue-800 border border-blue-200 @endif">
            {{ $retur->status_label }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Info Retur, Barang, & Bukti --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 space-y-5 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-5 border-b border-slate-100">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Pelanggan</span>
                        <p class="font-bold text-sm text-[#1B2A4A] mt-1">{{ $retur->user?->name }}</p>
                        <p class="text-slate-500">{{ $retur->user?->email }}</p>
                        <p class="text-amber-700 font-semibold mt-1">Saldo Poin Saat Ini: {{ number_format($retur->user?->poin_reward ?? 0, 0, ',', '.') }} Poin</p>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Tujuan Pengembalian Dana</span>
                        <span class="inline-block px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase mt-1
                            {{ $retur->metode_refund === 'poin' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $retur->metode_refund_label }}
                        </span>
                        @if($retur->metode_refund === 'poin')
                            <p class="font-extrabold text-sm text-amber-700 mt-1">{{ number_format($retur->poin_refund ?: $retur->nominal_refund, 0, ',', '.') }} Poin Belanja (1 Poin = Rp1)</p>
                        @else
                            <p class="font-bold text-sm text-[#1B2A4A] mt-1">{{ $retur->tujuan_penyedia }} — <span class="font-mono">{{ $retur->tujuan_nomor }}</span></p>
                            <p class="text-slate-600">Atas Nama: <strong>{{ $retur->tujuan_nama }}</strong></p>
                        @endif
                    </div>
                </div>

                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-1">Alasan &amp; Keterangan Pelanggan</span>
                    <p class="font-bold text-sm text-[#1B2A4A]">{{ $retur->alasan }}</p>
                    <p class="text-slate-600 mt-1 leading-relaxed">{{ $retur->deskripsi ?: 'Tidak ada keterangan tambahan.' }}</p>
                </div>

                @if($retur->resi_retur)
                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-900">
                        <span class="text-[10px] font-bold uppercase block">Resi Pengiriman Balik Barang dari Pembeli</span>
                        <p class="font-mono font-bold text-sm mt-0.5">{{ $retur->kurir_retur }} — {{ $retur->resi_retur }}</p>
                    </div>
                @endif

                @if($retur->bukti_foto_url)
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block mb-2">Foto Bukti Barang</span>
                        <a href="{{ $retur->bukti_foto_url }}" target="_blank" class="inline-block rounded-2xl overflow-hidden border border-slate-200 max-w-xs">
                            <img src="{{ $retur->bukti_foto_url }}" alt="Bukti Retur" class="w-full h-auto object-cover">
                        </a>
                    </div>
                @endif

                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-3">Barang yang Diretur</span>
                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden">
                        @foreach((array) $retur->items_retur as $item)
                            <div class="p-3.5 flex items-center justify-between gap-3 bg-white">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if(!empty($item['gambar']))
                                        <img src="{{ $item['gambar'] }}" class="w-12 h-14 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-bold text-[#1B2A4A] truncate">{{ $item['nama_produk'] ?? 'Produk' }}</p>
                                        <p class="text-[11px] text-slate-500">Ukuran: {{ $item['ukuran'] ?? '-' }} &bull; Qty: {{ $item['qty'] ?? 1 }}</p>
                                    </div>
                                </div>
                                <span class="font-extrabold text-[#1B2A4A] shrink-0">Rp{{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Panel Aksi Admin --}}
        <div class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 p-6 space-y-5 text-xs">
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Total Nilai Refund</span>
                    <p class="text-2xl font-black text-emerald-700 mt-1">Rp{{ number_format($retur->nominal_refund, 0, ',', '.') }}</p>
                    @if($retur->metode_refund === 'poin')
                        <p class="text-xs font-bold text-amber-700 mt-0.5">= {{ number_format($retur->poin_refund ?: $retur->nominal_refund, 0, ',', '.') }} Poin Belanja</p>
                    @endif
                </div>

                @if($retur->status_retur === 'refund_selesai')
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 space-y-1">
                        <p class="font-extrabold">✓ Pengembalian Dana Telah Selesai</p>
                        <p class="text-[11px]">Diproses pada {{ $retur->dana_dikembalikan_at?->translatedFormat('d M Y, H:i') }} WIB</p>
                        @if($retur->referensi_refund)
                            <p class="text-[11px] font-mono">Ref: {{ $retur->referensi_refund }}</p>
                        @endif
                        <p class="text-[11px]">Stok varian {{ $retur->stok_dikembalikan ? 'sudah dikembalikan ke gudang.' : 'tidak dikembalikan.' }}</p>
                    </div>
                @elseif($retur->status_retur === 'ditolak')
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1">
                        <p class="font-extrabold">✕ Pengajuan Retur Ditolak</p>
                        <p class="text-[11px]">{{ $retur->catatan_admin }}</p>
                    </div>
                @else
                    {{-- Langkah 1: Setujui Retur (opsional sebelum barang dikirim balik) --}}
                    @if($retur->status_retur === 'menunggu_konfirmasi')
                        <form method="POST" action="{{ route('admin.returns.update-status', $retur->id_retur) }}" class="space-y-2.5 pt-2 border-t border-slate-100">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status_retur" value="disetujui">
                            <label class="block font-bold text-slate-600">Catatan Persetujuan (Opsional)</label>
                            <textarea name="catatan_admin" rows="2" placeholder="Silakan kirim barang retur ke gudang Semarang..." class="w-full px-3 py-2 rounded-xl border border-slate-200"></textarea>
                            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition cursor-pointer">
                                ✓ Setujui Retur (Minta Pembeli Kirim Barang)
                            </button>
                        </form>
                    @endif

                    {{-- Langkah 2: Selesaikan & Cairkan Dana / Poin --}}
                    <form method="POST" action="{{ route('admin.returns.update-status', $retur->id_retur) }}" class="space-y-3 pt-4 border-t border-slate-100">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status_retur" value="refund_selesai">
                        <p class="font-extrabold text-[#1B2A4A]">Cairkan Dana / Poin &amp; Selesaikan Retur</p>

                        @if($retur->metode_refund !== 'poin')
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Nomor Referensi Transfer {{ $retur->tujuan_penyedia }}</label>
                                <input type="text" name="referensi_refund" placeholder="Misal: TRF-BCA-2026120601" class="w-full px-3 py-2 rounded-xl border border-slate-200 font-mono">
                            </div>
                        @else
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-[11px]">
                                Menekan tombol di bawah akan langsung menambahkan <strong>+{{ number_format($retur->poin_refund ?: $retur->nominal_refund, 0, ',', '.') }} Poin Belanja</strong> ke akun pelanggan.
                            </div>
                        @endif

                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan Admin (Opsional)</label>
                            <input type="text" name="catatan_admin" placeholder="Barang sudah diterima & dana ditransfer..." class="w-full px-3 py-2 rounded-xl border border-slate-200">
                        </div>

                        <label class="flex items-center gap-2 cursor-pointer text-[11px] font-semibold text-slate-700">
                            <input type="hidden" name="restore_stock" value="0">
                            <input type="checkbox" name="restore_stock" value="1" checked class="rounded text-emerald-600">
                            <span>Kembalikan stok produk ke gudang</span>
                        </label>

                        <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md transition cursor-pointer">
                            {{ $retur->metode_refund === 'poin' ? '🪙 Kreditkan Poin & Selesaikan Retur' : '💸 Tandai Dana Sudah Ditransfer' }}
                        </button>
                    </form>

                    {{-- Tolak Retur --}}
                    <form method="POST" action="{{ route('admin.returns.update-status', $retur->id_retur) }}"
                          onsubmit="return confirm('Yakin ingin menolak pengajuan retur ini?')"
                          class="space-y-2 pt-4 border-t border-slate-100">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status_retur" value="ditolak">
                        <input type="text" name="catatan_admin" required placeholder="Alasan penolakan (wajib diisi)..." class="w-full px-3 py-2 rounded-xl border border-rose-200 bg-rose-50/30">
                        <button type="submit" class="w-full py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold rounded-xl transition cursor-pointer">
                            ✕ Tolak Pengajuan Retur
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
