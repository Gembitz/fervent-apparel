@extends('layout.app')

@section('title', 'Status Pembayaran & Konfirmasi Pesanan — FERVENT APPAREL')

@section('content')
@php
    $totalTagihan = $pesanan ? (float) $pesanan->total_tagihan : 0;
    $rawMetode = strtolower($metode ?? $pesanan?->pembayaran?->metode_bayar ?? 'qris');
    $statusPesanan = strtolower($pesanan?->status_pesanan ?? 'pending');
    $statusBayar = strtolower($pesanan?->pembayaran?->status_bayar ?? 'unpaid');

    $isPendingCod = ($statusBayar === 'pending_cod');
    $isPaid = !$isPendingCod && (in_array($statusBayar, ['paid', 'settlement']) || in_array($statusPesanan, ['diproses', 'selesai']));
    $isQris = str_contains($rawMetode, 'qris');
    $isVa = str_contains($rawMetode, 'va') || str_contains($rawMetode, 'echannel');
    $isCard = str_contains($rawMetode, 'credit_card') || str_contains($rawMetode, 'debit');

    // Ambil QR Code resmi dari Midtrans jika ada, fallback ke dynamic generator
    $officialMidtransQrUrl = $pesanan?->pembayaran?->qr_code_url;
    $rawQrString = $pesanan?->pembayaran?->qr_string;

    $qrisImageUrl = $officialMidtransQrUrl ?: ($rawQrString 
        ? "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($rawQrString)
        : "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode("00020101021226670014ID.LINKAJA.WWW011893600911002003884902150000000000000000303UMI51440014ID.GO-PAY.WWW011893600911002003884902150000000000000000303UMI520454115303360540" . ((int)$totalTagihan) . "5802ID5915FERVENT+APPAREL6008SEMARANG61055013562210717" . ($pesanan?->kode_pesanan ?? 'FERVENT') . "6304"));

    $bankName = 'BCA Virtual Account';
    $vaNumber = $pesanan?->pembayaran?->va_number ?? '8277 0812 3456 7890';
    if (str_contains($rawMetode, 'mandiri') || str_contains($rawMetode, 'echannel')) {
        $bankName = 'Mandiri Bill Payment';
        $vaNumber = $pesanan?->pembayaran?->bill_key ?? '8870 0812 3456 7890';
    } elseif (str_contains($rawMetode, 'bni')) {
        $bankName = 'BNI Virtual Account';
        $vaNumber = $pesanan?->pembayaran?->va_number ?? '8241 0812 3456 7890';
    } elseif (str_contains($rawMetode, 'bri')) {
        $bankName = 'BRI BRIVA';
        $vaNumber = $pesanan?->pembayaran?->va_number ?? '8881 0812 3456 7890';
    } elseif (str_contains($rawMetode, 'permata')) {
        $bankName = 'Permata Virtual Account';
        $vaNumber = $pesanan?->pembayaran?->va_number ?? '8528 0812 3456 7890';
    }
@endphp

<div
    class="bg-[#F8F9FA] text-slate-800 min-h-screen py-10 sm:py-16"
    x-data="{
        copiedVa: false,
        copiedAmount: false,
        copiedQrUrl: false,
        activeGuideTab: 'mbanking',
        // Countdown timer 15 menit untuk QRIS / 24 jam untuk VA
        timeLeft: {{ $isQris ? 900 : 86400 }},
        formattedTimer: '',
        timerInterval: null,
        pollInterval: null,
        isOrderPaid: {{ $isPaid ? 'true' : 'false' }},
        isPendingCod: {{ $isPendingCod ? 'true' : 'false' }},
        orderId: {{ $pesanan?->id_pesanan ?? 'null' }},
        
        init() {
            if (!this.isOrderPaid && !this.isPendingCod) {
                this.updateTimerDisplay();
                this.timerInterval = setInterval(() => {
                    if (this.timeLeft > 0) {
                        this.timeLeft--;
                        this.updateTimerDisplay();
                    } else {
                        clearInterval(this.timerInterval);
                    }
                }, 1000);

                // Real-time polling status pembayaran jika belum lunas
                if (this.orderId) {
                    this.pollInterval = setInterval(async () => {
                        try {
                            const res = await fetch(`/checkout/status/${this.orderId}`);
                            if (res.ok) {
                                const data = await res.json();
                                if (data.is_paid) {
                                    clearInterval(this.pollInterval);
                                    clearInterval(this.timerInterval);
                                    // Reload halaman agar tampilan langsung berganti ke 'Terima Kasih / Lunas'
                                    window.location.reload();
                                }
                            }
                        } catch (e) {
                            // Silent fail
                        }
                    }, 3000);
                }
            }
        },

        updateTimerDisplay() {
            const hours = Math.floor(this.timeLeft / 3600);
            const minutes = Math.floor((this.timeLeft % 3600) / 60);
            const seconds = this.timeLeft % 60;
            if (hours > 0) {
                this.formattedTimer = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            } else {
                this.formattedTimer = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            }
        },

        copyToClipboard(text, type) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text);
            }
            if (type === 'va') {
                this.copiedVa = true;
                setTimeout(() => this.copiedVa = false, 3000);
            } else if (type === 'amount') {
                this.copiedAmount = true;
                setTimeout(() => this.copiedAmount = false, 3000);
            } else if (type === 'qr_url') {
                this.copiedQrUrl = true;
                setTimeout(() => this.copiedQrUrl = false, 3000);
            }
        }
    }"
>
    <div class="max-w-2xl mx-auto px-4 sm:px-6">

        {{-- Container Kartu Status Pembayaran --}}
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-lg p-6 sm:p-10 text-center">

            @if($isPaid)
                {{-- ================= KONDISI 1: SUDAH LUNAS / TERBAYAR ================= --}}
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full mx-auto mb-5 bg-emerald-100 text-emerald-600 flex items-center justify-center shadow-inner">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>

                <span class="text-xs font-extrabold uppercase tracking-widest text-emerald-600 block mb-1">Pembayaran Terverifikasi</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B2A4A] tracking-tight uppercase mb-2">
                    Terima Kasih Atas Pesanan Anda!
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto mb-6">
                    Pembayaran Anda telah kami terima secara instan. Tim gudang FERVENT saat ini sedang mempersiapkan pesanan busana Anda dengan kemasan eksklusif.
                </p>

                {{-- Box Rincian Invoice Lunas --}}
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200 mb-8 max-w-md mx-auto text-left space-y-2.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nomor Pesanan</span>
                        <span class="font-mono font-bold text-[#1B2A4A]">{{ $invoiceNumber }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total Pembayaran</span>
                        <span class="font-extrabold text-emerald-600 text-sm">Rp{{ number_format($totalTagihan, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Metode Pembayaran</span>
                        <span class="font-semibold text-slate-700 uppercase">{{ strtoupper(str_replace('_', ' ', $rawMetode)) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Pesanan</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold text-[10px] uppercase">Diproses</span>
                    </div>
                </div>

            @elseif($isPendingCod)
                {{-- ================= KONDISI 3: PESANAN COD (BAYAR DI TEMPAT) ================= --}}
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full mx-auto mb-5 bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200 shadow-inner">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>

                <span class="text-xs font-extrabold uppercase tracking-widest text-amber-600 block mb-1">Pesanan COD Berhasil Dibuat</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B2A4A] tracking-tight uppercase mb-2">
                    Siapkan Pembayaran Tunai Saat Kurir Tiba
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto mb-6">
                    Pesanan COD Anda telah kami terima dan sedang disiapkan oleh tim gudang FERVENT. Harap siapkan uang tunai sesuai total tagihan untuk dibayarkan kepada kurir saat paket tiba.
                </p>

                {{-- Box Rincian Invoice COD --}}
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200 mb-8 max-w-md mx-auto text-left space-y-2.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nomor Pesanan</span>
                        <span class="font-mono font-bold text-[#1B2A4A]">{{ $invoiceNumber }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Total Tagihan (Bayar ke Kurir)</span>
                        <span class="font-extrabold text-[#1B2A4A] text-sm">Rp{{ number_format($totalTagihan, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Metode Pembayaran</span>
                        <span class="font-semibold text-slate-700 uppercase">COD (Bayar di Tempat)</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Pembayaran</span>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px] uppercase">Menunggu Pembayaran Tunai</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Pesanan</span>
                        <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-bold text-[10px] uppercase">Diproses</span>
                    </div>
                </div>

            @else
                {{-- ================= KONDISI 2: MENUNGGU PEMBAYARAN (QRIS / VA / CARD) ================= --}}
                
                {{-- Icon Menunggu --}}
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full mx-auto mb-5 bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200 shadow-inner">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>

                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600 block mb-1">Menunggu Pembayaran</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#1B2A4A] tracking-tight uppercase mb-2">
                    Selesaikan Pembayaran Anda
                </h1>
                <p class="text-xs text-slate-500 mb-6">
                    Nomor Pesanan: <strong class="font-mono text-[#1B2A4A]">{{ $invoiceNumber }}</strong>
                </p>

                {{-- Kotak Timer Expired & Nominal Total Tagihan --}}
                <div class="bg-gradient-to-br from-slate-900 to-[#1B2A4A] text-white rounded-2xl p-5 mb-8 max-w-md mx-auto shadow-md">
                    <div class="flex items-center justify-between pb-3 border-b border-white/10 text-xs">
                        <span class="text-slate-300">Selesaikan Pembayaran Dalam</span>
                        <span class="font-mono font-extrabold text-amber-400 bg-black/30 px-2.5 py-0.5 rounded-md text-sm tracking-wider" x-text="formattedTimer"></span>
                    </div>
                    
                    <div class="pt-4 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-slate-400 block text-left">Total Tagihan</span>
                            <span class="text-xl sm:text-2xl font-black text-white font-mono tracking-tight">
                                Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                            </span>
                        </div>
                        <button
                            type="button"
                            @click="copyToClipboard('{{ (int) $totalTagihan }}', 'amount')"
                            class="bg-white/10 hover:bg-white/20 text-white text-[11px] font-bold px-3 py-1.5 rounded-xl transition flex items-center gap-1 border border-white/20"
                        >
                            <span x-show="!copiedAmount">Salin</span>
                            <span x-show="copiedAmount">✓ Tersalin</span>
                        </button>
                    </div>
                </div>

                {{-- 1. TAMPILAN KHUSUS METODE QRIS (Barcode + Salin QR Code Image URL) --}}
                @if($isQris)
                    <div class="bg-slate-50 rounded-2xl border border-slate-200/90 p-6 mb-8 text-center space-y-4 max-w-md mx-auto">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                            <span class="font-extrabold text-xs text-[#1B2A4A]">QRIS Standar Bank Indonesia</span>
                            <span class="text-[10px] bg-red-100 text-red-700 font-extrabold px-2 py-0.5 rounded">VERIFIKASI OTOMATIS</span>
                        </div>

                        {{-- Barcode QRIS --}}
                        <div class="bg-white p-4 rounded-2xl border border-slate-300 shadow-xs inline-block mx-auto">
                            <div class="w-48 h-48 bg-white p-2 border border-slate-200 rounded-xl flex items-center justify-center relative overflow-hidden">
                                <img
                                    src="{{ $qrisImageUrl }}"
                                    alt="QRIS Barcode"
                                    class="w-full h-full object-contain"
                                >
                                {{-- Badge Tengah QRIS --}}
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <div class="bg-white px-2 py-0.5 rounded-md border border-slate-300 shadow-sm text-[9px] font-black tracking-widest text-[#1B2A4A]">
                                        QRIS
                                    </div>
                                </div>
                            </div>
                            <span class="text-[10px] text-slate-500 font-bold block mt-2 uppercase tracking-wider">FERVENT APPAREL MERCH</span>
                        </div>

                        {{-- Input & Tombol Salin QR Code Image URL --}}
                        <div class="text-left bg-white p-3.5 rounded-xl border border-slate-200 shadow-2xs space-y-1.5">
                            <label class="text-[11px] font-bold text-slate-700 block">QR Code Image URL:</label>
                            <div class="flex items-center gap-2">
                                <input
                                    type="text"
                                    readonly
                                    value="{{ $qrisImageUrl }}"
                                    class="w-full text-xs font-mono text-slate-600 bg-slate-50 border border-slate-200 rounded-lg p-2 truncate focus:outline-hidden"
                                >
                                <button
                                    type="button"
                                    @click="copyToClipboard('{{ $qrisImageUrl }}', 'qr_url')"
                                    class="bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-xs font-bold px-3 py-2 rounded-lg transition shrink-0 flex items-center gap-1 cursor-pointer"
                                >
                                    <span x-show="!copiedQrUrl">Salin</span>
                                    <span x-show="copiedQrUrl">✓ Tersalin</span>
                                </button>
                            </div>
                            <p class="text-[10px] text-slate-400">
                                Klik tombol <strong>Salin</strong> untuk menyalin URL gambar QR Code jika ingin dibuka langsung di tab baru atau simulator.
                            </p>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed">
                            Buka aplikasi <strong>BCA Mobile, Livin' by Mandiri, BRImo, BNI Mobile, GoPay, OVO, ShopeePay, atau DANA</strong>, lalu scan barcode di atas.
                        </p>
                    </div>

                {{-- 2. TAMPILAN KHUSUS METODE VIRTUAL ACCOUNT --}}
                @elseif($isVa)
                    <div class="bg-slate-50 rounded-2xl border border-slate-200/90 p-6 mb-8 text-left space-y-4 max-w-md mx-auto">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                            <span class="font-extrabold text-xs text-[#1B2A4A]">{{ $bankName }}</span>
                            <span class="text-[10px] bg-blue-100 text-blue-800 font-bold px-2 py-0.5 rounded">VERIFIKASI OTOMATIS</span>
                        </div>

                        <div>
                            <span class="text-xs text-slate-500 block mb-1">Nomor Rekening Virtual Account</span>
                            <div class="flex items-center justify-between bg-white px-4 py-3 rounded-xl border border-slate-300">
                                <span class="font-mono text-base font-black text-[#1B2A4A] tracking-wider">{{ $vaNumber }}</span>
                                <button
                                    type="button"
                                    @click="copyToClipboard('{{ str_replace(' ', '', $vaNumber) }}', 'va')"
                                    class="bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-[11px] font-bold px-3 py-1.5 rounded-lg transition"
                                >
                                    <span x-show="!copiedVa">Salin</span>
                                    <span x-show="copiedVa">✓ Tersalin</span>
                                </button>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Transfer melalui ATM, m-Banking, atau Internet Banking sesuai nominal yang tertera tanpa pembulatan.
                        </p>
                    </div>

                {{-- 3. TAMPILAN KARTU KREDIT/DEBIT --}}
                @else
                    <div class="bg-slate-50 rounded-2xl border border-slate-200/90 p-6 mb-8 text-left space-y-3 max-w-md mx-auto text-xs">
                        <span class="font-bold text-slate-700 block">Status Pembayaran Kartu:</span>
                        <p class="text-slate-600">
                            Pesanan Anda sedang menunggu konfirmasi otorisasi 3D Secure dari bank penerbit kartu.
                        </p>
                    </div>
                @endif

            @endif

            {{-- ================= TOMBOL NAVIGASI SESUAI PERMINTAAN USER ================= --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-4 border-t border-slate-100 max-w-md mx-auto">
                {{-- Tombol 1: Ke Menu Pesanan (Melihat Daftar Pesanan di Profil) --}}
                <a
                    href="{{ route('profile') }}?tab=orders"
                    class="w-full sm:w-1/2 bg-[#1B2A4A] hover:bg-[#243B66] text-white text-xs font-bold uppercase tracking-wider py-3.5 px-5 rounded-xl transition shadow-md shadow-[#1B2A4A]/20 flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span>Lihat Pesanan</span>
                </a>

                {{-- Tombol 2: Ke Menu Beranda (Home) --}}
                <a
                    href="{{ route('home') }}"
                    class="w-full sm:w-1/2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider py-3.5 px-5 rounded-xl transition flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Ke Beranda</span>
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
