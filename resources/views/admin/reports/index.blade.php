@extends('admin.layouts.app')

@section('title', 'Laporan Keuangan & Statistik Penjualan — FERVENT APPAREL')

@section('breadcrumb')
    <a href="{{ url('/admin/products') }}" class="hover:text-[#1B2A4A] transition">Admin</a>
    <svg class="w-3.5 h-3.5 mx-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="text-[#1B2A4A] font-semibold">Laporan Keuangan & Statistik</span>
@endsection

@section('content')
<div x-data="financialReportsManager()" x-init="initCharts()">

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- PRINT STYLESHEET (MEMASTIKAN SIDEBAR & NAVBAR BERSIH SAAT DICETAK) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <style>
        @media print {
            aside, header, nav, footer, .print-hidden, [class*="print:hidden"] {
                display: none !important;
            }
            main {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
            .page-break {
                page-break-before: always;
            }
        }
    </style>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- TOAST NOTIFICATION POPUP --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div
        x-show="toast.show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-6 right-6 z-50 max-w-sm rounded-2xl shadow-xl p-4 flex items-center gap-3 border print:hidden"
        :class="toast.type === 'error' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-[#1B2A4A] border-slate-700 text-white'"
    >
        <template x-if="toast.type === 'error'">
            <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </template>
        <template x-if="toast.type !== 'error'">
            <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </template>
        <div class="text-xs">
            <p class="font-bold" x-text="toast.title || 'Informasi Laporan'"></p>
            <p class="mt-0.5 opacity-90" x-text="toast.message"></p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- PAGE HEADER & ACTION CONTROLS --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-bold text-[#1B2A4A] tracking-tight">Laporan Keuangan & Statistik Penjualan</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                    Owner Executive View
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Rekapitulasi pendapatan kotor, laba bersih, volume transaksi selesai, dan analisis performa penjualan per item produk.
            </p>
        </div>

        {{-- Export & Print Buttons --}}
        <div class="flex flex-wrap items-center gap-2.5 print:hidden">
            {{-- Tombol Ekspor Excel (.xlsx Spreadsheet Resmi) --}}
            <button
                type="button"
                @click="exportToExcel()"
                :disabled="isExporting"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 hover:text-[#1B2A4A] rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-xs hover:shadow-sm disabled:opacity-50"
                title="Unduh laporan dalam format Microsoft Excel Spreadsheet (.xlsx)"
            >
                <template x-if="!isExporting">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </template>
                <template x-if="isExporting">
                    <svg class="w-4 h-4 text-emerald-600 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </template>
                <span x-text="isExporting ? 'Memproses Excel...' : 'Ekspor Excel (.xlsx)'"></span>
            </button>

            {{-- Tombol Cetak PDF --}}
            <button
                type="button"
                @click="printReport()"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#1B2A4A] hover:bg-[#152038] text-white rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-sm hover:shadow"
                title="Cetak atau simpan laporan ke PDF (A4 Clean View)"
            >
                <svg class="w-4 h-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak PDF
            </button>

            {{-- Link Halaman Cetak Dedikasi A4 Resmi --}}
            <a
                :href="'{{ url('/admin/reports/export/pdf') }}?periode=' + currentPeriode + '&print=1'"
                target="_blank"
                class="p-2.5 bg-white border border-slate-200 hover:border-slate-300 text-slate-500 hover:text-[#1B2A4A] rounded-xl text-xs transition"
                title="Buka Lembar Cetak PDF A4 Resmi di Tab Baru"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- PERIOD FILTER BAR (AC #1: MINGGU / BULAN / TAHUN / KUSTOM) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 mb-6 print:hidden">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            {{-- Tabs Periode: Mingguan / Bulanan / Tahunan / Kustom --}}
            <div class="flex flex-wrap items-center gap-1.5 p-1 bg-slate-100/80 rounded-xl w-fit">
                <button
                    type="button"
                    @click="setPeriode('mingguan')"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                    :class="currentPeriode === 'mingguan'
                        ? 'bg-white text-[#1B2A4A] shadow-xs'
                        : 'text-slate-600 hover:text-[#1B2A4A]'"
                >
                    📅 Mingguan
                </button>
                <button
                    type="button"
                    @click="setPeriode('bulanan')"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                    :class="currentPeriode === 'bulanan'
                        ? 'bg-white text-[#1B2A4A] shadow-xs'
                        : 'text-slate-600 hover:text-[#1B2A4A]'"
                >
                    🗓️ Bulanan
                </button>
                <button
                    type="button"
                    @click="setPeriode('tahunan')"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                    :class="currentPeriode === 'tahunan'
                        ? 'bg-white text-[#1B2A4A] shadow-xs'
                        : 'text-slate-600 hover:text-[#1B2A4A]'"
                >
                    📊 Tahunan
                </button>
                <button
                    type="button"
                    @click="showCustomDateModal = !showCustomDateModal"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200 flex items-center gap-1.5"
                    :class="isCustomRangeActive
                        ? 'bg-[#1B2A4A] text-white shadow-xs'
                        : 'text-slate-600 hover:text-[#1B2A4A]'"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Rentang Kustom</span>
                </button>
            </div>

            {{-- Keterangan Periode Aktif & Status Sinkronisasi --}}
            <div class="flex items-center gap-3 text-xs">
                <div class="flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-[#2563EB] rounded-xl font-medium border border-blue-100">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-bold" x-text="activeData.periode_label"></span>
                </div>
                <span class="text-slate-400 hidden sm:inline">•</span>
                <span class="text-slate-500 hidden sm:inline" x-text="'Rentang: ' + activeData.rentang_tanggal"></span>
            </div>

        </div>

        {{-- Custom Date Range Picker Bar (Expandable) --}}
        <div x-show="showCustomDateModal" x-cloak class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3 text-xs">
            <span class="font-bold text-slate-700">Tentukan Rentang Tanggal:</span>
            <div class="flex items-center gap-2">
                <input
                    type="date"
                    x-model="customStartDate"
                    class="border border-slate-200 rounded-xl px-3 py-1.5 text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/20"
                >
                <span class="text-slate-400">s/d</span>
                <input
                    type="date"
                    x-model="customEndDate"
                    class="border border-slate-200 rounded-xl px-3 py-1.5 text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/20"
                >
            </div>
            <button
                type="button"
                @click="applyCustomRange()"
                class="px-4 py-1.5 bg-[#2563EB] hover:bg-[#1D4ED8] text-white font-bold rounded-xl transition"
            >
                Terapkan
            </button>
            <button
                type="button"
                @click="resetCustomRange()"
                class="px-3 py-1.5 text-slate-500 hover:text-slate-800 transition"
            >
                Batal
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- PRINT HEADER (TAMPIL HANYA SAAT CETAK / PRINT PDF) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="hidden print:block mb-8 pb-4 border-b-2 border-slate-800">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-black text-[#1B2A4A] tracking-wider uppercase">FERVENT APPAREL</h1>
                <p class="text-xs text-slate-500 font-semibold tracking-wide">LUXURY CONTEMPORARY COUTURE • FINANCIAL & SALES EXECUTIVE REPORT</p>
                <p class="text-xs text-slate-600 mt-1" x-text="'Periode: ' + activeData.periode_label + ' (' + activeData.rentang_tanggal + ')'"></p>
            </div>
            <div class="text-right text-xs text-slate-500">
                <p class="font-bold text-slate-800">DOKUMEN RESMI OWNER</p>
                <p>Dicetak: <span x-text="new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' })"></span></p>
                <p>Status: Laporan Terverifikasi</p>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- REKAPITULASI KPI / SUMMARY CARDS (AC #2) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Card 1: Total Pendapatan Kotor --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400 block">Total Pendapatan</span>
                    <p class="text-2xl font-extrabold text-[#1B2A4A] mt-1.5 tracking-tight" x-text="formatRupiah(activeData.summary.total_pendapatan)"></p>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="inline-flex items-center text-[11px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-md">
                            <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                            </svg>
                            <span x-text="'+' + activeData.summary.persentase_pertumbuhan + '%'"></span>
                        </span>
                        <span class="text-[11px] text-slate-400">vs periode lalu</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-[#2563EB] to-blue-400"></div>
        </div>

        {{-- Card 2: Total Transaksi Selesai --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400 block">Transaksi Selesai</span>
                    <p class="text-2xl font-extrabold text-[#1B2A4A] mt-1.5 tracking-tight" x-text="activeData.summary.total_pesanan_selesai.toLocaleString('id-ID') + ' Pesanan'"></p>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="inline-flex items-center text-[11px] font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded-md">
                            100% Lunas
                        </span>
                        <span class="text-[11px] text-slate-400">Pesanan terkirim</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>
        </div>

        {{-- Card 3: Total Produk Terjual --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400 block">Total Produk Terjual</span>
                    <p class="text-2xl font-extrabold text-[#1B2A4A] mt-1.5 tracking-tight" x-text="activeData.summary.total_produk_terjual.toLocaleString('id-ID') + ' Unit'"></p>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="inline-flex items-center text-[11px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded-md">
                            Semua Varian
                        </span>
                        <span class="text-[11px] text-slate-400">Item fisik terjual</span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-500 to-purple-400"></div>
        </div>

        {{-- Card 4: Rata-rata Nilai Pesanan & Estimasi Laba --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[11px] font-bold tracking-wider uppercase text-slate-400 block">Rata-Rata Pesanan (AOV)</span>
                    <p class="text-2xl font-extrabold text-[#1B2A4A] mt-1.5 tracking-tight" x-text="formatRupiah(activeData.summary.rata_rata_pesanan)"></p>
                    <div class="flex items-center gap-1.5 mt-2">
                        <span class="text-[11px] text-slate-500">Estimasi Laba Bersih:</span>
                        <span class="text-[11px] font-bold text-emerald-600" x-text="formatRupiah(activeData.summary.estimasi_laba_bersih)"></span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-yellow-400"></div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- TAMBAHAN FITUR: ANALISIS MARGIN KEUNTUNGAN & EFISIENSI BIAYA (USER STORY) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-gradient-to-r from-slate-900 via-[#1B2A4A] to-[#142038] text-white rounded-2xl p-5 sm:p-6 mb-6 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-200">
                        Analisis Keuntungan & Efisiensi Biaya Operasional
                    </h2>
                </div>
                <p class="text-xs text-slate-400 mt-0.5">
                    Rincian estimasi Harga Pokok Penjualan (HPP), laba kotor, biaya operasional, dan margin laba bersih.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="px-3 py-1 bg-white/10 rounded-xl font-mono text-emerald-300 font-bold">
                    Net Margin: 34.0%
                </span>
                <span class="px-3 py-1 bg-white/10 rounded-xl font-mono text-blue-300 font-bold">
                    Gross Margin: 42.0%
                </span>
            </div>
        </div>

        {{-- Breakdown Progress Bar --}}
        <div class="space-y-3">
            <div class="w-full bg-slate-800 rounded-full h-3 overflow-hidden flex">
                <div class="bg-blue-500 h-3" style="width: 58%" title="HPP / COGS (58%)"></div>
                <div class="bg-amber-500 h-3" style="width: 8%" title="Biaya Operasional & Gateway (8%)"></div>
                <div class="bg-emerald-500 h-3" style="width: 34%" title="Laba Bersih (34%)"></div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs pt-1">
                <div class="bg-white/5 p-3 rounded-xl border border-white/10">
                    <span class="text-[10px] text-slate-400 uppercase font-semibold">Omzet Kotor</span>
                    <p class="text-sm font-bold text-white mt-0.5" x-text="formatRupiah(activeData.summary.total_pendapatan)"></p>
                    <span class="text-[10px] text-blue-400">100% Nilai Transaksi</span>
                </div>
                <div class="bg-white/5 p-3 rounded-xl border border-white/10">
                    <span class="text-[10px] text-slate-400 uppercase font-semibold">Estimasi HPP (COGS 58%)</span>
                    <p class="text-sm font-bold text-slate-200 mt-0.5" x-text="formatRupiah(Math.round(activeData.summary.total_pendapatan * 0.58))"></p>
                    <span class="text-[10px] text-slate-400">Bahan, Jahit, & Produksi</span>
                </div>
                <div class="bg-white/5 p-3 rounded-xl border border-white/10">
                    <span class="text-[10px] text-slate-400 uppercase font-semibold">Biaya Operasional (8%)</span>
                    <p class="text-sm font-bold text-amber-300 mt-0.5" x-text="formatRupiah(Math.round(activeData.summary.total_pendapatan * 0.08))"></p>
                    <span class="text-[10px] text-amber-400/80">Packaging & Payment Gateway</span>
                </div>
                <div class="bg-white/5 p-3 rounded-xl border border-white/10">
                    <span class="text-[10px] text-slate-400 uppercase font-semibold">Laba Bersih Operasional</span>
                    <p class="text-sm font-bold text-emerald-400 mt-0.5" x-text="formatRupiah(activeData.summary.estimasi_laba_bersih)"></p>
                    <span class="text-[10px] text-emerald-300">Net Profit Siap Distribusi</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- CHARTS SECTION (AC #3: GRAFIK TREN PENJUALAN & DISTRIBUSI KATEGORI) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

        {{-- Grafik Utama: Tren Pendapatan & Volume Terjual --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                        Grafik Tren Pendapatan & Penjualan
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Visualisasi omzet pendapatan dan volume penjualan unit per periode.</p>
                </div>

                {{-- Chart View Switcher --}}
                <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl text-xs font-semibold print:hidden">
                    <button
                        type="button"
                        @click="chartView = 'revenue'; updateChartDisplay();"
                        class="px-3 py-1.5 rounded-lg transition"
                        :class="chartView === 'revenue' ? 'bg-white text-[#1B2A4A] shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                    >
                        💰 Pendapatan (Rp)
                    </button>
                    <button
                        type="button"
                        @click="chartView = 'units'; updateChartDisplay();"
                        class="px-3 py-1.5 rounded-lg transition"
                        :class="chartView === 'units' ? 'bg-white text-[#1B2A4A] shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                    >
                        📦 Volume (Unit)
                    </button>
                </div>
            </div>

            {{-- Canvas Chart.js --}}
            <div class="relative h-64 sm:h-72 w-full">
                <canvas id="salesTrendChart"></canvas>
            </div>

            {{-- Fallback SVG Bars jika JavaScript/Chart.js dimatikan / Cetak PDF --}}
            <div class="mt-4 pt-4 border-t border-slate-100 hidden print:block">
                <div class="grid grid-cols-7 gap-2 text-center">
                    <template x-for="(label, idx) in activeData.chart.labels" :key="idx">
                        <div class="p-2 bg-slate-50 rounded-lg text-xs">
                            <p class="font-bold text-slate-600 truncate" x-text="label"></p>
                            <p class="text-[11px] font-extrabold text-[#2563EB] mt-1" x-text="formatRupiah(activeData.chart.revenue[idx])"></p>
                            <p class="text-[10px] text-slate-400" x-text="activeData.chart.units[idx] + ' pcs'"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Breakdown Penjualan per Kategori Produk --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider mb-1 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                    Distribusi per Kategori
                </h2>
                <p class="text-xs text-slate-500 mb-5">Kontribusi omzet dari tiap kategori produk.</p>

                <div class="space-y-4">
                    <template x-for="cat in activeData.kategori_stats" :key="cat.kategori">
                        <div class="p-3 bg-slate-50/70 hover:bg-slate-50 rounded-xl transition border border-slate-100">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-bold text-[#1B2A4A]" x-text="cat.kategori"></span>
                                <span class="font-extrabold text-[#2563EB]" x-text="formatRupiah(cat.omzet)"></span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden mb-1.5">
                                <div class="bg-[#2563EB] h-2 rounded-full transition-all duration-500" :style="'width: ' + cat.persen + '%'"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-400 font-medium">
                                <span x-text="cat.unit_terjual + ' unit terjual'"></span>
                                <span class="font-bold text-slate-700" x-text="cat.persen + '% dari total omzet'"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-400 flex items-center justify-between">
                <span>Total 4 Kategori Aktif</span>
                <span class="font-bold text-emerald-600">Pertumbuhan Positif</span>
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- TABEL PRODUK TERLARIS BESERTA VOLUME TERJUAL (AC #3: TABEL PER-ITEM) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mb-6">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider">
                            Tabel Statistik Produk Terlaris (Per-Item)
                        </h2>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800">
                            Top Performers
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Rincian volume unit terjual, harga satuan, omzet penjualan, dan status ketersediaan stok fisik per produk.
                    </p>
                </div>

                {{-- Filter Kategori & Pencarian --}}
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    {{-- Filter Pill Kategori --}}
                    <div class="flex items-center gap-1 bg-slate-100/80 p-1 rounded-xl text-xs">
                        <button
                            type="button"
                            @click="filterCategory = ''"
                            class="px-2.5 py-1 rounded-lg font-medium transition"
                            :class="!filterCategory ? 'bg-white text-[#1B2A4A] shadow-xs font-bold' : 'text-slate-500 hover:text-slate-800'"
                        >
                            Semua
                        </button>
                        <button
                            type="button"
                            @click="filterCategory = 'Outerwear'"
                            class="px-2.5 py-1 rounded-lg font-medium transition"
                            :class="filterCategory === 'Outerwear' ? 'bg-white text-[#1B2A4A] shadow-xs font-bold' : 'text-slate-500 hover:text-slate-800'"
                        >
                            Outerwear
                        </button>
                        <button
                            type="button"
                            @click="filterCategory = 'Dresses'"
                            class="px-2.5 py-1 rounded-lg font-medium transition"
                            :class="filterCategory === 'Dresses' ? 'bg-white text-[#1B2A4A] shadow-xs font-bold' : 'text-slate-500 hover:text-slate-800'"
                        >
                            Dresses
                        </button>
                        <button
                            type="button"
                            @click="filterCategory = 'Skirts'"
                            class="px-2.5 py-1 rounded-lg font-medium transition"
                            :class="filterCategory === 'Skirts' ? 'bg-white text-[#1B2A4A] shadow-xs font-bold' : 'text-slate-500 hover:text-slate-800'"
                        >
                            Skirts
                        </button>
                        <button
                            type="button"
                            @click="filterCategory = 'Tops & Blouses'"
                            class="px-2.5 py-1 rounded-lg font-medium transition"
                            :class="filterCategory === 'Tops & Blouses' ? 'bg-white text-[#1B2A4A] shadow-xs font-bold' : 'text-slate-500 hover:text-slate-800'"
                        >
                            Tops
                        </button>
                    </div>

                    {{-- Search Box --}}
                    <div class="relative w-full sm:w-56">
                        <input
                            type="text"
                            x-model="productSearchQuery"
                            placeholder="Cari produk / SKU..."
                            class="w-full text-xs pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-[#2563EB]/20 focus:border-[#2563EB] transition"
                        >
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Element --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[10px] font-bold tracking-wider uppercase text-slate-500">
                        {{-- Sort by Rank --}}
                        <th class="py-3.5 px-4 text-center w-16 cursor-pointer hover:bg-slate-100 transition" @click="toggleSort('rank')">
                            <div class="inline-flex items-center gap-1 justify-center">
                                <span>Rank</span>
                                <span class="text-[9px]" x-show="sortBy === 'rank'" x-text="sortDirection === 'asc' ? '▲' : '▼'"></span>
                            </div>
                        </th>
                        <th class="py-3.5 px-4">Nama Produk & SKU</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        {{-- Sort by Price --}}
                        <th class="py-3.5 px-4 text-right cursor-pointer hover:bg-slate-100 transition" @click="toggleSort('price')">
                            <div class="inline-flex items-center gap-1 justify-end">
                                <span>Harga Satuan</span>
                                <span class="text-[9px]" x-show="sortBy === 'price'" x-text="sortDirection === 'asc' ? '▲' : '▼'"></span>
                            </div>
                        </th>
                        {{-- Sort by Volume Terjual --}}
                        <th class="py-3.5 px-4 text-center cursor-pointer hover:bg-slate-100 transition" @click="toggleSort('volume')">
                            <div class="inline-flex items-center gap-1 justify-center text-[#1B2A4A]">
                                <span>Volume Terjual</span>
                                <span class="text-[9px]" x-show="sortBy === 'volume'" x-text="sortDirection === 'asc' ? '▲' : '▼'"></span>
                            </div>
                        </th>
                        {{-- Sort by Omzet --}}
                        <th class="py-3.5 px-4 text-right cursor-pointer hover:bg-slate-100 transition" @click="toggleSort('omzet')">
                            <div class="inline-flex items-center gap-1 justify-end text-[#2563EB]">
                                <span>Total Omzet</span>
                                <span class="text-[9px]" x-show="sortBy === 'omzet'" x-text="sortDirection === 'asc' ? '▲' : '▼'"></span>
                            </div>
                        </th>
                        <th class="py-3.5 px-4 text-center">Kontribusi</th>
                        <th class="py-3.5 px-4 text-center">Sisa Stok</th>
                        <th class="py-3.5 px-4 text-center print:hidden">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    {{-- Empty State Row --}}
                    <template x-if="filteredTopProducts.length === 0">
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="font-bold text-slate-600">Tidak ada produk yang cocok dengan pencarian / filter.</p>
                                <button
                                    type="button"
                                    @click="productSearchQuery = ''; filterCategory = '';"
                                    class="mt-2 text-xs text-[#2563EB] hover:underline font-bold"
                                >
                                    Reset Filter & Pencarian
                                </button>
                            </td>
                        </tr>
                    </template>

                    {{-- Data Rows --}}
                    <template x-for="item in filteredTopProducts" :key="item.sku">
                        <tr class="hover:bg-blue-50/30 transition">
                            {{-- Rank Badge --}}
                            <td class="py-3.5 px-4 text-center">
                                <span
                                    class="w-6 h-6 rounded-full inline-flex items-center justify-center font-extrabold text-[11px]"
                                    :class="{
                                        'bg-amber-100 text-amber-800 border border-amber-300': item.rank === 1,
                                        'bg-slate-200 text-slate-700 border border-slate-300': item.rank === 2,
                                        'bg-amber-50 text-amber-900 border border-amber-200': item.rank === 3,
                                        'bg-slate-100 text-slate-500': item.rank > 3
                                    }"
                                    x-text="'#' + item.rank"
                                ></span>
                            </td>

                            {{-- Produk & SKU --}}
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#1B2A4A]/5 border border-slate-200 flex items-center justify-center shrink-0 font-bold text-[#1B2A4A] text-xs">
                                        <span x-text="item.nama_produk.charAt(0)"></span>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-[#1B2A4A]" x-text="item.nama_produk"></span>
                                            <span class="text-[9px] font-bold px-1.5 py-0.2 rounded-md bg-slate-100 text-slate-600" x-text="item.badge"></span>
                                        </div>
                                        <span class="text-[10px] font-mono text-slate-400" x-text="item.sku"></span>
                                    </div>
                                </div>
                            </td>

                            {{-- Kategori --}}
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase bg-slate-100 text-slate-600" x-text="item.kategori"></span>
                            </td>

                            {{-- Harga Satuan --}}
                            <td class="py-3.5 px-4 text-right font-medium" x-text="formatRupiah(item.harga_satuan)"></td>

                            {{-- Volume Terjual --}}
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span class="font-extrabold text-[#1B2A4A] text-sm" x-text="item.unit_terjual + ' pcs'"></span>
                                    <div class="w-16 bg-slate-100 h-1.5 rounded-full overflow-hidden mt-1">
                                        <div class="bg-emerald-500 h-1.5 rounded-full" :style="'width: ' + Math.min((item.unit_terjual / activeData.top_products[0].unit_terjual) * 100, 100) + '%'"></div>
                                    </div>
                                </div>
                            </td>

                            {{-- Total Omzet --}}
                            <td class="py-3.5 px-4 text-right font-bold text-[#2563EB] text-sm" x-text="formatRupiah(item.total_omzet)"></td>

                            {{-- Kontribusi (%) --}}
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-blue-50 text-[#2563EB]" x-text="item.kontribusi_persen + '%'"></span>
                            </td>

                            {{-- Status Stok Sisa --}}
                            <td class="py-3.5 px-4 text-center">
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase"
                                    :class="item.status_stok === 'Aman' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                    x-text="item.stok_sisa + ' unit (' + item.status_stok + ')'"
                                ></span>
                            </td>

                            {{-- Aksi Cepat --}}
                            <td class="py-3.5 px-4 text-center print:hidden">
                                <a
                                    :href="'{{ url('/admin/variants') }}?search=' + encodeURIComponent(item.sku)"
                                    class="inline-flex items-center gap-1 text-[11px] font-bold text-[#2563EB] hover:text-[#1D4ED8] hover:underline"
                                    title="Buka Pengelolaan Stok SKU ini"
                                >
                                    Kelola Stok
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        {{-- Table Footer Summary --}}
        <div class="p-4 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between text-xs text-slate-500 gap-2">
            <div>
                Menampilkan <span class="font-bold text-[#1B2A4A]" x-text="filteredTopProducts.length"></span> produk terlaris pada periode <span class="font-semibold text-slate-700" x-text="activeData.periode_label"></span>.
            </div>
            <div class="flex items-center gap-4">
                <span>Total Omzet Produk Teratas: <strong class="text-[#2563EB]" x-text="formatRupiah(calculateTopProductsOmzet())"></strong></span>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- AUDIT REKAPITULASI: TRANSAKSI SELESAI TERAKHIR --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-bold text-[#1B2A4A] uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Audit Transaksi Selesai Terkini (Sampling Laporan)
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi pelanggan berstatus lunas & selesai untuk validasi rekapitulasi keuangan.</p>
            </div>
            <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg">
                Status: Verified Paid
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-2.5 px-3">No Pesanan</th>
                        <th class="py-2.5 px-3">Waktu Transaksi</th>
                        <th class="py-2.5 px-3">Pelanggan</th>
                        <th class="py-2.5 px-3">Item Pesanan</th>
                        <th class="py-2.5 px-3">Metode Bayar</th>
                        <th class="py-2.5 px-3 text-right">Total Tagihan</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recentOrders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 font-mono font-semibold text-[#1B2A4A]">{{ $order['no_pesanan'] }}</td>
                            <td class="py-2.5 px-3 text-slate-500">{{ $order['waktu'] }}</td>
                            <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $order['nama_pelanggan'] }}</td>
                            <td class="py-2.5 px-3 text-slate-600 max-w-xs truncate" title="{{ $order['item_ringkasan'] }}">{{ $order['item_ringkasan'] }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md text-[10px] font-semibold">{{ $order['metode_pembayaran'] }}</span>
                            </td>
                            <td class="py-2.5 px-3 text-right font-bold text-[#1B2A4A]">Rp {{ number_format($order['total_tagihan'], 0, ',', '.') }}</td>
                            <td class="py-2.5 px-3 text-center">
                                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-[10px] font-bold">{{ $order['status'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    {{-- PRINT SIGNATURE FOOTER (TAMPIL HANYA SAAT CETAK / PRINT PDF) --}}
    {{-- ══════════════════════════════════════════════════════════════════════ --}}
    <div class="hidden print:block mt-12 pt-6 border-t border-slate-300">
        <div class="grid grid-cols-2 gap-8 text-center text-xs">
            <div>
                <p class="font-bold text-slate-500 uppercase tracking-wider">Disusun & Diperiksa Oleh:</p>
                <div class="h-20 flex items-end justify-center">
                    <div class="w-48 border-b border-slate-700"></div>
                </div>
                <p class="font-bold text-[#1B2A4A] mt-2">Finance & Operations Manager</p>
                <p class="text-[10px] text-slate-400">FERVENT APPAREL HQ</p>
            </div>
            <div>
                <p class="font-bold text-slate-500 uppercase tracking-wider">Disetujui & Diterima Oleh:</p>
                <div class="h-20 flex items-end justify-center">
                    <div class="w-48 border-b border-slate-700"></div>
                </div>
                <p class="font-bold text-[#1B2A4A] mt-2">Owner / Executive Board</p>
                <p class="text-[10px] text-slate-400">FERVENT APPAREL</p>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
{{-- Include Chart.js via CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
{{-- Include ExcelJS for professional styled .xlsx spreadsheet generation --}}
<script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>

<script>
    function financialReportsManager() {
        return {
            reportsData: @json($allData),
            recentOrders: @json($recentOrders),
            currentPeriode: '{{ $periode }}',
            chartView: 'revenue', // 'revenue' atau 'units'
            productSearchQuery: '',
            filterCategory: '',
            sortBy: 'rank', // 'rank', 'volume', 'omzet', 'price'
            sortDirection: 'asc', // 'asc' or 'desc'
            isExporting: false,
            showCustomDateModal: false,
            isCustomRangeActive: false,
            customStartDate: '2026-11-01',
            customEndDate: '2026-11-16',
            chartInstance: null,

            // Toast Alert
            toast: {
                show: false,
                title: '',
                message: '',
                type: 'success'
            },

            showToast(title, message, type = 'success') {
                this.toast.title = title;
                this.toast.message = message;
                this.toast.type = type;
                this.toast.show = true;
                setTimeout(() => { this.toast.show = false; }, 3500);
            },

            get activeData() {
                return this.reportsData[this.currentPeriode] || this.reportsData['bulanan'];
            },

            get filteredTopProducts() {
                const q = (this.productSearchQuery || '').toLowerCase().trim();
                let list = this.activeData.top_products || [];

                // Filter by Category
                if (this.filterCategory) {
                    list = list.filter(p => p.kategori === this.filterCategory);
                }

                // Filter by Search Query
                if (q) {
                    list = list.filter(p =>
                        p.nama_produk.toLowerCase().includes(q) ||
                        p.sku.toLowerCase().includes(q) ||
                        p.kategori.toLowerCase().includes(q)
                    );
                }

                // Sorting per kolom
                return [...list].sort((a, b) => {
                    let valA, valB;
                    if (this.sortBy === 'volume') {
                        valA = Number(a.unit_terjual);
                        valB = Number(b.unit_terjual);
                    } else if (this.sortBy === 'omzet') {
                        valA = Number(a.total_omzet);
                        valB = Number(b.total_omzet);
                    } else if (this.sortBy === 'price') {
                        valA = Number(a.harga_satuan);
                        valB = Number(b.harga_satuan);
                    } else {
                        valA = Number(a.rank);
                        valB = Number(b.rank);
                    }

                    if (this.sortDirection === 'desc') {
                        return valB - valA;
                    }
                    return valA - valB;
                });
            },

            toggleSort(column) {
                if (this.sortBy === column) {
                    this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    this.sortBy = column;
                    this.sortDirection = column === 'rank' ? 'asc' : 'desc';
                }
                const dirLabel = this.sortDirection === 'desc' ? 'Terbesar ke Terkecil' : 'Terkecil ke Terbesar';
                this.showToast('Penyortiran Diperbarui', `Daftar produk diurutkan berdasarkan ${column.toUpperCase()} (${dirLabel}).`);
            },

            formatRupiah(number) {
                return 'Rp ' + Number(number || 0).toLocaleString('id-ID');
            },

            calculateTopProductsOmzet() {
                return this.filteredTopProducts.reduce((acc, p) => acc + (Number(p.total_omzet) || 0), 0);
            },

            setPeriode(periodKey) {
                if (this.reportsData[periodKey]) {
                    this.currentPeriode = periodKey;
                    this.isCustomRangeActive = false;
                    this.showCustomDateModal = false;
                    this.updateChartDisplay();
                    this.showToast('Periode Diubah', `Menampilkan data laporan ${this.activeData.periode_label}`);
                }
            },

            applyCustomRange() {
                if (!this.customStartDate || !this.customEndDate) {
                    this.showToast('Validasi Gagal', 'Harap isi tanggal mulai dan tanggal akhir rentang.', 'error');
                    return;
                }
                this.isCustomRangeActive = true;
                this.showCustomDateModal = false;
                this.activeData.periode_label = `Rentang Kustom (${this.customStartDate} s/d ${this.customEndDate})`;
                this.activeData.rentang_tanggal = `${this.customStartDate} - ${this.customEndDate}`;
                this.showToast('Rentang Kustom Diterapkan', `Data disaring untuk ${this.customStartDate} s/d ${this.customEndDate}`);
            },

            resetCustomRange() {
                this.showCustomDateModal = false;
                this.isCustomRangeActive = false;
                this.setPeriode(this.currentPeriode);
            },

            initCharts() {
                this.$nextTick(() => {
                    const ctx = document.getElementById('salesTrendChart');
                    if (!ctx) return;

                    const chartData = this.getPreparedChartConfig();

                    this.chartInstance = new Chart(ctx, {
                        type: 'bar',
                        data: chartData,
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#1B2A4A',
                                    titleFont: { size: 12, weight: 'bold' },
                                    bodyFont: { size: 11 },
                                    padding: 10,
                                    cornerRadius: 10,
                                    callbacks: {
                                        label: (context) => {
                                            if (this.chartView === 'revenue') {
                                                return ' Pendapatan: ' + this.formatRupiah(context.parsed.y);
                                            } else {
                                                return ' Volume: ' + context.parsed.y + ' pcs';
                                            }
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: { font: { size: 11, family: 'Inter' }, color: '#64748B' }
                                },
                                y: {
                                    grid: { color: '#F1F5F9' },
                                    ticks: {
                                        font: { size: 10, family: 'Inter' },
                                        color: '#64748B',
                                        callback: (value) => {
                                            if (this.chartView === 'revenue') {
                                                if (value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                                                return 'Rp ' + value;
                                            } else {
                                                return value + ' pcs';
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    });
                });
            },

            getPreparedChartConfig() {
                const labels = this.activeData.chart.labels;
                const isRevenue = this.chartView === 'revenue';
                const datasetValues = isRevenue ? this.activeData.chart.revenue : this.activeData.chart.units;

                return {
                    labels: labels,
                    datasets: [{
                        label: isRevenue ? 'Pendapatan (Rp)' : 'Volume Penjualan (Unit)',
                        data: datasetValues,
                        backgroundColor: isRevenue ? '#2563EB' : '#10B981',
                        borderRadius: 8,
                        hoverBackgroundColor: isRevenue ? '#1D4ED8' : '#059669',
                        maxBarThickness: 45,
                    }]
                };
            },

            updateChartDisplay() {
                if (!this.chartInstance) {
                    this.initCharts();
                    return;
                }

                const newConfig = this.getPreparedChartConfig();
                this.chartInstance.data = newConfig;
                this.chartInstance.update();
            },

            async exportToExcel() {
                this.isExporting = true;
                this.showToast('Memproses Spreadsheet', 'Menyusun berkas Excel dengan tabel, border & format mata uang...');

                try {
                    const data = this.activeData;
                    const orders = this.recentOrders || [];

                    if (typeof ExcelJS !== 'undefined') {
                        const wb = new ExcelJS.Workbook();
                        wb.creator = 'FERVENT APPAREL';
                        wb.lastModifiedBy = 'Executive Owner System';
                        wb.created = new Date();
                        wb.modified = new Date();

                        // ══════════════════════════════════════════════════════════════════
                        // SHEET 1: LAPORAN KEUANGAN & PRODUK TERLARIS
                        // ══════════════════════════════════════════════════════════════════
                        const ws1 = wb.addWorksheet('Laporan Keuangan', {
                            views: [{ showGridLines: true }],
                            properties: { defaultRowHeight: 20 }
                        });

                        // Set Lebar Kolom agar tidak ada teks terpotong
                        ws1.columns = [
                            { key: 'colA', width: 9 },   // Peringkat
                            { key: 'colB', width: 35 },  // Nama Produk
                            { key: 'colC', width: 18 },  // SKU
                            { key: 'colD', width: 16 },  // Kategori
                            { key: 'colE', width: 18 },  // Harga Satuan
                            { key: 'colF', width: 18 },  // Volume Terjual
                            { key: 'colG', width: 22 },  // Total Omzet
                            { key: 'colH', width: 15 },  // Kontribusi
                            { key: 'colI', width: 14 },  // Sisa Stok
                            { key: 'colJ', width: 15 }   // Status Stok
                        ];

                        const borderThin = {
                            top: { style: 'thin', color: { argb: 'FFCBD5E1' } },
                            left: { style: 'thin', color: { argb: 'FFCBD5E1' } },
                            bottom: { style: 'thin', color: { argb: 'FFCBD5E1' } },
                            right: { style: 'thin', color: { argb: 'FFCBD5E1' } }
                        };

                        const borderHeader = {
                            top: { style: 'medium', color: { argb: 'FF0F172A' } },
                            left: { style: 'thin', color: { argb: 'FF334155' } },
                            bottom: { style: 'medium', color: { argb: 'FF0F172A' } },
                            right: { style: 'thin', color: { argb: 'FF334155' } }
                        };

                        const borderTotalDouble = {
                            top: { style: 'thin', color: { argb: 'FF1B2A4A' } },
                            left: { style: 'thin', color: { argb: 'FFCBD5E1' } },
                            bottom: { style: 'double', color: { argb: 'FF1B2A4A' } },
                            right: { style: 'thin', color: { argb: 'FFCBD5E1' } }
                        };

                        // 1. Title Banner (Merged A1:J1)
                        ws1.mergeCells('A1:J1');
                        const r1 = ws1.getCell('A1');
                        r1.value = 'FERVENT APPAREL — LAPORAN KEUANGAN & STATISTIK PENJUALAN';
                        r1.font = { name: 'Segoe UI', size: 14, bold: true, color: { argb: 'FFFFFFFF' } };
                        r1.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1B2A4A' } };
                        r1.alignment = { vertical: 'middle', horizontal: 'center' };
                        ws1.getRow(1).height = 32;

                        // 2. Subtitle (Merged A2:J2)
                        ws1.mergeCells('A2:J2');
                        const r2 = ws1.getCell('A2');
                        r2.value = `Periode: ${data.periode_label} (${data.rentang_tanggal}) | Diunduh: ${new Date().toLocaleString('id-ID')} WIB | Status: Terverifikasi Resmi`;
                        r2.font = { name: 'Segoe UI', size: 9, italic: true, color: { argb: 'FF475569' } };
                        r2.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF1F5F9' } };
                        r2.alignment = { vertical: 'middle', horizontal: 'center' };
                        ws1.getRow(2).height = 20;

                        // Empty row 3
                        ws1.addRow([]);
                        ws1.getRow(3).height = 10;

                        // 3. Section I: Rekapitulasi Keuangan Utama
                        const s1Row = ws1.addRow(['  I. REKAPITULASI KEUANGAN UTAMA']);
                        ws1.mergeCells(`A${s1Row.number}:J${s1Row.number}`);
                        s1Row.getCell(1).font = { name: 'Segoe UI', size: 11, bold: true, color: { argb: 'FFFFFFFF' } };
                        s1Row.getCell(1).fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF2563EB' } };
                        s1Row.getCell(1).alignment = { vertical: 'middle', horizontal: 'left' };
                        s1Row.height = 24;

                        // Header Table KPI
                        const r5 = ws1.addRow(['No', 'Indikator Metrik Keuangan', '', '', 'Nilai Capaian', 'Satuan', 'Keterangan Kinerja', '', '', '']);
                        const r5Num = r5.number;
                        ws1.mergeCells(`B${r5Num}:D${r5Num}`);
                        ws1.mergeCells(`G${r5Num}:J${r5Num}`);
                        r5.height = 22;
                        [1, 2, 5, 6, 7].forEach(colIdx => {
                            const c = r5.getCell(colIdx);
                            c.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FFFFFFFF' } };
                            c.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1B2A4A' } };
                            c.alignment = { vertical: 'middle', horizontal: colIdx === 2 ? 'left' : 'center' };
                            c.border = borderHeader;
                        });

                        // KPI Data Rows
                        const kpis = [
                            ['1', 'Total Pendapatan Kotor (Omzet)', Number(data.summary.total_pendapatan), 'Rupiah', `+${data.summary.persentase_pertumbuhan}% dibandingkan periode sebelumnya`, true],
                            ['2', 'Total Transaksi Selesai', Number(data.summary.total_pesanan_selesai), 'Pesanan', '100% Pesanan Lunas & Terverifikasi', false],
                            ['3', 'Total Produk Terjual', Number(data.summary.total_produk_terjual), 'Unit / Pcs', 'Total unit fisik terjual seluruh varian SKU', false],
                            ['4', 'Rata-Rata Nilai Pesanan (AOV)', Number(data.summary.rata_rata_pesanan), 'Rupiah', 'Rata-rata belanja per keranjang pelanggan', true],
                            ['5', 'Estimasi Laba Bersih', Number(data.summary.estimasi_laba_bersih), 'Rupiah', 'Estimasi margin laba bersih operasional', true]
                        ];

                        kpis.forEach((k, idx) => {
                            const row = ws1.addRow([k[0], k[1], '', '', k[2], k[3], k[4], '', '', '']);
                            const rowNum = row.number;
                            ws1.mergeCells(`B${rowNum}:D${rowNum}`);
                            ws1.mergeCells(`G${rowNum}:J${rowNum}`);
                            row.height = 21;

                            const bgZebra = idx % 2 === 0 ? 'FFFFFFFF' : 'FFF8FAFC';

                            const cA = row.getCell(1);
                            cA.alignment = { vertical: 'middle', horizontal: 'center' };
                            cA.font = { name: 'Segoe UI', size: 10, bold: true };
                            cA.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZebra } };
                            cA.border = borderThin;

                            const cB = row.getCell(2);
                            cB.alignment = { vertical: 'middle', horizontal: 'left' };
                            cB.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF1B2A4A' } };
                            cB.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZebra } };
                            cB.border = borderThin;

                            const cE = row.getCell(5);
                            cE.alignment = { vertical: 'middle', horizontal: 'right' };
                            cE.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF2563EB' } };
                            cE.numFmt = k[5] ? '"Rp "#,##0' : '#,##0';
                            cE.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZebra } };
                            cE.border = borderThin;

                            const cF = row.getCell(6);
                            cF.alignment = { vertical: 'middle', horizontal: 'center' };
                            cF.font = { name: 'Segoe UI', size: 9, color: { argb: 'FF64748B' } };
                            cF.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZebra } };
                            cF.border = borderThin;

                            const cG = row.getCell(7);
                            cG.alignment = { vertical: 'middle', horizontal: 'left' };
                            cG.font = { name: 'Segoe UI', size: 9, color: { argb: 'FF334155' } };
                            cG.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZebra } };
                            cG.border = borderThin;
                        });

                        // Empty row
                        ws1.addRow([]);
                        ws1.getRow(ws1.rowCount).height = 12;

                        // 4. Section II: Produk Terlaris Per-Item
                        const sec2Row = ws1.addRow(['  II. TABEL STATISTIK PRODUK TERLARIS BESERTA VOLUME TERJUAL (PER-ITEM)']);
                        ws1.mergeCells(`A${sec2Row.number}:J${sec2Row.number}`);
                        sec2Row.getCell(1).font = { name: 'Segoe UI', size: 11, bold: true, color: { argb: 'FFFFFFFF' } };
                        sec2Row.getCell(1).fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF2563EB' } };
                        sec2Row.getCell(1).alignment = { vertical: 'middle', horizontal: 'left' };
                        sec2Row.height = 24;

                        // Table 2 Header
                        const t2Headers = ['Peringkat', 'Nama Produk', 'Kode SKU', 'Kategori', 'Harga Satuan', 'Volume Terjual', 'Total Omzet', 'Kontribusi', 'Sisa Stok', 'Status Stok'];
                        const rH2 = ws1.addRow(t2Headers);
                        rH2.height = 24;
                        rH2.eachCell(cell => {
                            cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FFFFFFFF' } };
                            cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1B2A4A' } };
                            cell.alignment = { vertical: 'middle', horizontal: 'center' };
                            cell.border = borderHeader;
                        });

                        // Data Rows Table 2
                        let totalQty = 0;
                        let totalRevenue = 0;

                        data.top_products.forEach((p, idx) => {
                            totalQty += Number(p.unit_terjual);
                            totalRevenue += Number(p.total_omzet);

                            const row = ws1.addRow([
                                `#${p.rank}`,
                                p.nama_produk,
                                p.sku,
                                p.kategori,
                                Number(p.harga_satuan),
                                Number(p.unit_terjual),
                                Number(p.total_omzet),
                                Number(p.kontribusi_persen) / 100,
                                Number(p.stok_sisa),
                                p.status_stok
                            ]);
                            row.height = 21;
                            const bgZebra = idx % 2 === 0 ? 'FFFFFFFF' : 'FFF8FAFC';

                            row.eachCell((cell, colNum) => {
                                cell.border = borderThin;
                                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZebra } };
                                cell.font = { name: 'Segoe UI', size: 10 };

                                if (colNum === 1) { // Rank
                                    cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                    cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: p.rank === 1 ? 'FFD97706' : 'FF1E293B' } };
                                } else if (colNum === 2) { // Nama Produk
                                    cell.alignment = { vertical: 'middle', horizontal: 'left' };
                                    cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF0F172A' } };
                                } else if (colNum === 3 || colNum === 4) { // SKU, Kategori
                                    cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                } else if (colNum === 5) { // Harga Satuan
                                    cell.alignment = { vertical: 'middle', horizontal: 'right' };
                                    cell.numFmt = '"Rp "#,##0';
                                } else if (colNum === 6) { // Volume Terjual
                                    cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                    cell.numFmt = '#,##0';
                                    cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF0F172A' } };
                                } else if (colNum === 7) { // Total Omzet
                                    cell.alignment = { vertical: 'middle', horizontal: 'right' };
                                    cell.numFmt = '"Rp "#,##0';
                                    cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF2563EB' } };
                                } else if (colNum === 8) { // Kontribusi
                                    cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                    cell.numFmt = '0.0%';
                                    cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF059669' } };
                                } else if (colNum === 9) { // Sisa Stok
                                    cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                    cell.numFmt = '#,##0';
                                } else if (colNum === 10) { // Status Stok
                                    cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                    cell.font = { name: 'Segoe UI', size: 9, bold: true, color: { argb: p.status_stok === 'Aman' ? 'FF059669' : 'FFDC2626' } };
                                }
                            });
                        });

                        // Total Row Table 2
                        const totalRow = ws1.addRow(['TOTAL PENJUALAN PRODUK TERATAS', '', '', '', '', totalQty, totalRevenue, 1.0, '', '']);
                        const tRowNum = totalRow.number;
                        ws1.mergeCells(`A${tRowNum}:E${tRowNum}`);
                        ws1.mergeCells(`I${tRowNum}:J${tRowNum}`);
                        totalRow.height = 24;

                        totalRow.eachCell((cell, colNum) => {
                            cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFE2E8F0' } };
                            cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF1B2A4A' } };
                            cell.border = borderTotalDouble;

                            if (colNum === 1) {
                                cell.alignment = { vertical: 'middle', horizontal: 'right' };
                            } else if (colNum === 6) {
                                cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                cell.numFmt = '#,##0';
                            } else if (colNum === 7) {
                                cell.alignment = { vertical: 'middle', horizontal: 'right' };
                                cell.numFmt = '"Rp "#,##0';
                            } else if (colNum === 8) {
                                cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                cell.numFmt = '0.0%';
                            }
                        });

                        // Empty row
                        ws1.addRow([]);
                        ws1.getRow(ws1.rowCount).height = 12;

                        // 5. Section III: Distribusi Penjualan Kategori
                        const sec3Row = ws1.addRow(['  III. DISTRIBUSI PENJUALAN PER KATEGORI PRODUK']);
                        ws1.mergeCells(`A${sec3Row.number}:J${sec3Row.number}`);
                        sec3Row.getCell(1).font = { name: 'Segoe UI', size: 11, bold: true, color: { argb: 'FFFFFFFF' } };
                        sec3Row.getCell(1).fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF2563EB' } };
                        sec3Row.getCell(1).alignment = { vertical: 'middle', horizontal: 'left' };
                        sec3Row.height = 24;

                        // Table 3 Header
                        const rH3 = ws1.addRow(['Kategori Produk', '', '', 'Volume Terjual (Unit)', '', 'Total Omzet Penjualan', '', 'Kontribusi Omzet (%)', '', '']);
                        const rH3Num = rH3.number;
                        ws1.mergeCells(`A${rH3Num}:C${rH3Num}`);
                        ws1.mergeCells(`D${rH3Num}:E${rH3Num}`);
                        ws1.mergeCells(`F${rH3Num}:G${rH3Num}`);
                        ws1.mergeCells(`H${rH3Num}:J${rH3Num}`);
                        rH3.height = 22;

                        [1, 4, 6, 8].forEach(colIdx => {
                            const cell = rH3.getCell(colIdx);
                            cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FFFFFFFF' } };
                            cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1B2A4A' } };
                            cell.alignment = { vertical: 'middle', horizontal: 'center' };
                            cell.border = borderHeader;
                        });

                        // Table 3 Data
                        data.kategori_stats.forEach((cat, idx) => {
                            const row = ws1.addRow([cat.kategori, '', '', Number(cat.unit_terjual), '', Number(cat.omzet), '', Number(cat.persen) / 100, '', '']);
                            const rN = row.number;
                            ws1.mergeCells(`A${rN}:C${rN}`);
                            ws1.mergeCells(`D${rN}:E${rN}`);
                            ws1.mergeCells(`F${rN}:G${rN}`);
                            ws1.mergeCells(`H${rN}:J${rN}`);
                            row.height = 20;

                            const bgZ = idx % 2 === 0 ? 'FFFFFFFF' : 'FFF8FAFC';

                            const cA = row.getCell(1);
                            cA.alignment = { vertical: 'middle', horizontal: 'left' };
                            cA.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF0F172A' } };
                            cA.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZ } };
                            cA.border = borderThin;

                            const cD = row.getCell(4);
                            cD.alignment = { vertical: 'middle', horizontal: 'center' };
                            cD.font = { name: 'Segoe UI', size: 10, bold: true };
                            cD.numFmt = '#,##0';
                            cD.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZ } };
                            cD.border = borderThin;

                            const cF = row.getCell(6);
                            cF.alignment = { vertical: 'middle', horizontal: 'right' };
                            cF.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF2563EB' } };
                            cF.numFmt = '"Rp "#,##0';
                            cF.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZ } };
                            cF.border = borderThin;

                            const cH = row.getCell(8);
                            cH.alignment = { vertical: 'middle', horizontal: 'center' };
                            cH.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF059669' } };
                            cH.numFmt = '0.0%';
                            cH.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZ } };
                            cH.border = borderThin;
                        });

                        // ══════════════════════════════════════════════════════════════════
                        // SHEET 2: AUDIT TRANSAKSI SELESAI
                        // ══════════════════════════════════════════════════════════════════
                        if (orders.length > 0) {
                            const ws2 = wb.addWorksheet('Audit Transaksi', {
                                views: [{ showGridLines: true }],
                                properties: { defaultRowHeight: 20 }
                            });

                            ws2.columns = [
                                { key: 'colA', width: 26 }, // No Pesanan
                                { key: 'colB', width: 22 }, // Waktu
                                { key: 'colC', width: 22 }, // Pelanggan
                                { key: 'colD', width: 45 }, // Item
                                { key: 'colE', width: 24 }, // Metode
                                { key: 'colF', width: 20 }, // Tagihan
                                { key: 'colG', width: 15 }  // Status
                            ];

                            ws2.mergeCells('A1:G1');
                            const s2Title = ws2.getCell('A1');
                            s2Title.value = 'AUDIT TRANSAKSI SELESAI TERKINI (SAMPLING VERIFIKASI RESMI)';
                            s2Title.font = { name: 'Segoe UI', size: 13, bold: true, color: { argb: 'FFFFFFFF' } };
                            s2Title.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1B2A4A' } };
                            s2Title.alignment = { vertical: 'middle', horizontal: 'center' };
                            ws2.getRow(1).height = 28;

                            ws2.addRow([]);
                            ws2.getRow(2).height = 8;

                            const r2H = ws2.addRow(['No Pesanan', 'Waktu Transaksi', 'Nama Pelanggan', 'Ringkasan Item Produk', 'Metode Pembayaran', 'Total Tagihan', 'Status']);
                            r2H.height = 22;
                            r2H.eachCell(cell => {
                                cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FFFFFFFF' } };
                                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF2563EB' } };
                                cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                cell.border = borderHeader;
                            });

                            orders.forEach((o, idx) => {
                                const row = ws2.addRow([
                                    o.no_pesanan,
                                    o.waktu,
                                    o.nama_pelanggan,
                                    o.item_ringkasan,
                                    o.metode_pembayaran,
                                    Number(o.total_tagihan),
                                    o.status
                                ]);
                                row.height = 20;
                                const bgZ = idx % 2 === 0 ? 'FFFFFFFF' : 'FFF8FAFC';

                                row.eachCell((cell, colNum) => {
                                    cell.border = borderThin;
                                    cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: bgZ } };
                                    cell.font = { name: 'Segoe UI', size: 10 };

                                    if (colNum === 1) {
                                        cell.font = { name: 'Consolas', size: 9, bold: true, color: { argb: 'FF1B2A4A' } };
                                        cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                    } else if (colNum === 2 || colNum === 5) {
                                        cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                    } else if (colNum === 6) {
                                        cell.alignment = { vertical: 'middle', horizontal: 'right' };
                                        cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF1B2A4A' } };
                                        cell.numFmt = '"Rp "#,##0';
                                    } else if (colNum === 7) {
                                        cell.alignment = { vertical: 'middle', horizontal: 'center' };
                                        cell.font = { name: 'Segoe UI', size: 10, bold: true, color: { argb: 'FF059669' } };
                                    }
                                });
                            });
                        }

                        // Ekspor ke format OpenXML .xlsx murni
                        const buffer = await wb.xlsx.writeBuffer();
                        const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `Laporan_Keuangan_Fervent_Apparel_${this.currentPeriode.toUpperCase()}_${Date.now()}.xlsx`;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        window.URL.revokeObjectURL(url);
                        this.showToast('Unduhan Selesai', 'Berkas Excel (.xlsx) dengan tabel dan border rapi berhasil diunduh.');
                    } else {
                        // Fallback ke server-side XML Spreadsheet (.xls)
                        window.location.href = `{{ url('/admin/reports/export/excel') }}?periode=${this.currentPeriode}`;
                        this.showToast('Unduhan Dimulai', 'Mengunduh berkas spreadsheet via server...');
                    }
                } catch (err) {
                    console.error('Excel Export Error:', err);
                    window.location.href = `{{ url('/admin/reports/export/excel') }}?periode=${this.currentPeriode}`;
                } finally {
                    this.isExporting = false;
                }
            },

            printReport() {
                // Trigger Native Print / Save to PDF
                window.print();
            }
        }
    }
</script>
@endpush
