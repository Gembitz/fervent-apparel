@extends('layout.app')

@section('title', 'Konfirmasi Pesanan — FERVENT APPAREL')

@section('content')
@php
    $totalTagihan = $pesanan ? (float) $pesanan->total_tagihan : 18519000;
    $rawMetode = strtolower($metode ?? 'bca_va');

    $isVa = str_contains($rawMetode, 'va');
    $isQris = str_contains($rawMetode, 'qris');
    $isDebit = str_contains($rawMetode, 'debit');
    $isCod = str_contains($rawMetode, 'cod');

    $bankName = 'BCA Virtual Account';
    $vaNumber = '8277 0812 3456 7890';
    if (str_contains($rawMetode, 'mandiri')) {
        $bankName = 'Mandiri Virtual Account';
        $vaNumber = '8870 0812 3456 7890';
    } elseif (str_contains($rawMetode, 'bni')) {
        $bankName = 'BNI Virtual Account';
        $vaNumber = '8241 0812 3456 7890';
    } elseif (str_contains($rawMetode, 'bri')) {
        $bankName = 'BRI BRIVA';
        $vaNumber = '8881 0812 3456 7890';
    } elseif (str_contains($rawMetode, 'permata')) {
        $bankName = 'Permata Virtual Account';
        $vaNumber = '8528 0812 3456 7890';
    }
@endphp

<div
    class="bg-[#F8F9FA] text-slate-800 min-h-screen py-8 md:py-14"
    x-data="{
        copiedVa: false,
        copiedAmount: false,
        activeGuideTab: 'mbanking',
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
            }
        }
    }"
>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Success Card Container --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-md p-6 sm:p-10 text-center">

            {{-- Top Icon --}}
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full mx-auto mb-5 flex items-center justify-center {{ $isDebit ? 'bg-emerald-100 text-emerald-600' : ($isCod ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                @if($isDebit)
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                @elseif($isCod)
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                @else
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @endif
            </div>

            {{-- Title & Subtitle --}}
            <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#1B2A4A] mb-1">
                @if($isDebit)
                    Pembayaran Berhasil!
                @elseif($isCod)
                    Pesanan COD Berhasil Dikonfirmasi!
                @else
                    Menunggu Pembayaran
                @endif
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mb-6">
                Nomor Invoice: <strong class="text-[#1B2A4A] font-mono">{{ $invoiceNumber }}</strong>
            </p>

            {{-- Total Tagihan Box --}}
            <div class="bg-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200 mb-8 max-w-lg mx-auto">
                <span class="text-xs text-slate-500 block mb-1">Total Tagihan Pembayaran</span>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-2xl sm:text-3xl font-serif font-black text-[#1B2A4A]">
                        Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                    </span>
                    <button
                        type="button"
                        @click="copyToClipboard('{{ $totalTagihan }}', 'amount')"
                        class="p-1.5 text-slate-400 hover:text-[#1B2A4A] transition"
                        title="Salin Jumlah Tagihan"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                </div>
                <template x-if="copiedAmount">
                    <span class="text-[10px] text-emerald-600 font-bold block mt-1">✓ Nominal berhasil disalin!</span>
                </template>
            </div>

            {{-- ================= SPECIFIC PAYMENT INSTRUCTIONS ================= --}}

            {{-- 1. VIRTUAL ACCOUNT DETAILS --}}
            @if($isVa)
                <div class="bg-blue-50/50 rounded-3xl border border-blue-200/80 p-5 sm:p-8 text-left mb-8 space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-blue-200">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                            <span class="font-extrabold text-sm text-[#1B2A4A]">{{ $bankName }}</span>
                        </div>
                        <span class="text-[10px] font-extrabold uppercase bg-blue-100 text-blue-800 px-2 py-0.5 rounded">
                            Batas Waktu: 24 Jam
                        </span>
                    </div>

                    {{-- VA Number with Copy Button --}}
                    <div>
                        <span class="text-xs text-slate-500 block mb-1">Nomor Virtual Account (VA)</span>
                        <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-300 shadow-inner">
                            <span class="font-mono text-base sm:text-lg font-black text-[#1B2A4A] tracking-wider">{{ $vaNumber }}</span>
                            <button
                                type="button"
                                @click="copyToClipboard('{{ str_replace(' ', '', $vaNumber) }}', 'va')"
                                class="bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-[11px] font-bold uppercase tracking-wider px-3.5 py-1.5 rounded-xl transition cursor-pointer"
                            >
                                <span x-show="!copiedVa">Salin VA</span>
                                <span x-show="copiedVa">✓ Tersalin</span>
                            </button>
                        </div>
                    </div>

                    {{-- Step by Step Guide Accordion Tabs --}}
                    <div class="space-y-3 pt-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-600 block">Panduan Cara Pembayaran:</span>
                        <div class="flex gap-2 text-xs">
                            <button
                                type="button"
                                @click="activeGuideTab = 'mbanking'"
                                class="px-3 py-1.5 rounded-xl font-bold transition"
                                :class="activeGuideTab === 'mbanking' ? 'bg-[#1B2A4A] text-white' : 'bg-white text-slate-600 border border-slate-200'"
                            >
                                m-Banking
                            </button>
                            <button
                                type="button"
                                @click="activeGuideTab = 'atm'"
                                class="px-3 py-1.5 rounded-xl font-bold transition"
                                :class="activeGuideTab === 'atm' ? 'bg-[#1B2A4A] text-white' : 'bg-white text-slate-600 border border-slate-200'"
                            >
                                ATM
                            </button>
                            <button
                                type="button"
                                @click="activeGuideTab = 'ibanking'"
                                class="px-3 py-1.5 rounded-xl font-bold transition"
                                :class="activeGuideTab === 'ibanking' ? 'bg-[#1B2A4A] text-white' : 'bg-white text-slate-600 border border-slate-200'"
                            >
                                Internet Banking
                            </button>
                        </div>

                        {{-- Tab 1: m-Banking --}}
                        <div x-show="activeGuideTab === 'mbanking'" class="text-xs text-slate-600 space-y-1.5 bg-white p-4 rounded-2xl border border-slate-200">
                            <p>1. Buka aplikasi Mobile Banking Anda dan lakukan login.</p>
                            <p>2. Pilih menu <strong>Transfer</strong> &gt; <strong>Virtual Account</strong>.</p>
                            <p>3. Masukkan nomor VA: <strong class="font-mono text-[#1B2A4A]">{{ $vaNumber }}</strong>.</p>
                            <p>4. Periksa kesesuaian nama tagihan: <strong>FERVENT APPAREL</strong> dan nominal tagihan.</p>
                            <p>5. Masukkan PIN transaksi Anda. Pembayaran akan diverifikasi secara otomatis dalam 1 menit.</p>
                        </div>

                        {{-- Tab 2: ATM --}}
                        <div x-show="activeGuideTab === 'atm'" class="text-xs text-slate-600 space-y-1.5 bg-white p-4 rounded-2xl border border-slate-200">
                            <p>1. Masukkan kartu ATM dan PIN Anda di mesin ATM.</p>
                            <p>2. Pilih menu <strong>Transaksi Lainnya</strong> &gt; <strong>Transfer</strong> &gt; <strong>Ke Rek Virtual Account</strong>.</p>
                            <p>3. Masukkan nomor Virtual Account: <strong class="font-mono text-[#1B2A4A]">{{ $vaNumber }}</strong>.</p>
                            <p>4. Konfirmasi rincian pembayaran pada layar ATM.</p>
                            <p>5. Selesaikan transaksi dan simpan struk pembayaran sebagai bukti.</p>
                        </div>

                        {{-- Tab 3: Internet Banking --}}
                        <div x-show="activeGuideTab === 'ibanking'" class="text-xs text-slate-600 space-y-1.5 bg-white p-4 rounded-2xl border border-slate-200">
                            <p>1. Login ke website Internet Banking bank Anda.</p>
                            <p>2. Buka menu <strong>Pembayaran</strong> &gt; <strong>Tagihan Virtual Account</strong>.</p>
                            <p>3. Masukkan nomor Virtual Account <strong class="font-mono text-[#1B2A4A]">{{ $vaNumber }}</strong>.</p>
                            <p>4. Masukkan kode otentikasi / Token SMS untuk menyelesaikan pembayaran.</p>
                        </div>
                    </div>
                </div>

            {{-- 2. QRIS DETAILS --}}
            @elseif($isQris)
                <div class="bg-slate-50 rounded-3xl border border-slate-200 p-6 sm:p-8 mb-8 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                        <span class="font-extrabold text-sm text-[#1B2A4A]">QRIS Nasional (NMID: ID1020038849201)</span>
                        <span class="text-[10px] font-extrabold uppercase bg-amber-100 text-amber-800 px-2 py-0.5 rounded">
                            Berlaku 15 Menit
                        </span>
                    </div>

                    {{-- QR Code Mockup --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-300 w-52 sm:w-60 mx-auto shadow-sm text-center">
                        {{-- QR Vector simulation --}}
                        <div class="aspect-square w-full bg-slate-900 rounded-xl p-3 flex flex-col justify-between items-center relative overflow-hidden">
                            <div class="w-full flex justify-between">
                                <div class="w-10 h-10 border-4 border-white bg-slate-900 rounded-md p-1 flex items-center justify-center">
                                    <div class="w-4 h-4 bg-white rounded-xs"></div>
                                </div>
                                <div class="w-10 h-10 border-4 border-white bg-slate-900 rounded-md p-1 flex items-center justify-center">
                                    <div class="w-4 h-4 bg-white rounded-xs"></div>
                                </div>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center font-extrabold text-[9px] text-[#1B2A4A] shadow">
                                QRIS
                            </div>
                            <div class="w-full flex justify-between">
                                <div class="w-10 h-10 border-4 border-white bg-slate-900 rounded-md p-1 flex items-center justify-center">
                                    <div class="w-4 h-4 bg-white rounded-xs"></div>
                                </div>
                                <div class="w-8 h-8 border-2 border-white/40 flex items-center justify-center">
                                    <div class="w-2 h-2 bg-emerald-400"></div>
                                </div>
                            </div>
                        </div>
                        <span class="text-[10px] text-slate-500 font-semibold block mt-2">FERVENT APPAREL OFFICIAL</span>
                    </div>

                    <p class="text-xs text-slate-600 max-w-md mx-auto">
                        Buka aplikasi <strong>GoPay, OVO, DANA, ShopeePay, BCA Mobile, Livin by Mandiri</strong>, atau aplikasi mobile banking favorit Anda, lalu arahkan kamera ke kode QR di atas.
                    </p>
                </div>

            {{-- 3. KARTU DEBIT DETAILS --}}
            @elseif($isDebit)
                <div class="bg-emerald-50/60 rounded-3xl border border-emerald-200 p-6 sm:p-8 mb-8 text-left space-y-3">
                    <div class="flex items-center gap-2 font-bold text-sm text-emerald-900 pb-2 border-b border-emerald-200">
                        <svg class="w-5 h-5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>Transaksi Terverifikasi dan Lunas</span>
                    </div>
                    <p class="text-xs text-slate-700">
                        Kartu debit/kredit Anda telah berhasil diotorisasi dengan enkripsi 3D-Secure. Pesanan Anda saat ini langsung diteruskan ke tim gudang FERVENT untuk proses pengemasan eksklusif.
                    </p>
                    <div class="text-[11px] text-slate-500 pt-1">
                        Nomor Otorisasi: <strong class="font-mono text-slate-800">AUTH-3DS-{{ rand(100000, 999999) }}</strong>
                    </div>
                </div>

            {{-- 4. COD DETAILS --}}
            @elseif($isCod)
                <div class="bg-blue-50/60 rounded-3xl border border-blue-200 p-6 sm:p-8 mb-8 text-left space-y-3">
                    <div class="flex items-center gap-2 font-bold text-sm text-[#1B2A4A] pb-2 border-b border-blue-200">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Instruksi Bayar di Tempat (COD)</span>
                    </div>
                    <p class="text-xs text-slate-700">
                        Pesanan Anda sedang dipersiapkan dan segera diserahkan ke pihak kurir. Mohon siapkan uang tunai sebesar <strong>Rp{{ number_format($totalTagihan, 0, ',', '.') }}</strong> saat kurir mengantar ke alamat Anda.
                    </p>
                    <div class="text-[11px] text-slate-600 bg-white p-3 rounded-xl border border-blue-100">
                        Kurir akan menghubungi nomor telepon penerima sebelum tiba di lokasi.
                    </div>
                </div>
            @endif

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
                <a
                    href="{{ route('products.index') }}"
                    class="w-full sm:w-auto bg-[#1B2A4A] hover:bg-[#2563EB] text-white text-xs font-bold uppercase tracking-wider py-3.5 px-8 rounded-2xl transition shadow-lg shadow-[#1B2A4A]/20"
                >
                    Belanja Produk Lainnya
                </a>
                <a
                    href="{{ route('home') }}"
                    class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider py-3.5 px-8 rounded-2xl transition"
                >
                    Kembali ke Beranda
                </a>
            </div>

        </div>

    </div>
</div>
@endsection
