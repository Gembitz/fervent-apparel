<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan Keuangan & Statistik Penjualan — FERVENT APPAREL</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @page {
            size: A4 portrait;
            margin: 1.5cm;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 p-4 sm:p-8">

    {{-- Floating Action Bar (Hanya tampil di layar) --}}
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
        <div>
            <h2 class="text-sm font-bold text-slate-800">Pratinjau Cetak Lembar Dokumen PDF (A4)</h2>
            <p class="text-xs text-slate-500">Klik tombol di kanan untuk mencetak langsung atau simpan sebagai file PDF.</p>
        </div>
        <div class="flex items-center gap-2">
            <button
                onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1B2A4A] hover:bg-slate-900 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition shadow-sm"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak / Simpan PDF
            </button>
            <a
                href="{{ url('/admin/reports') }}?periode={{ $periode }}"
                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition"
            >
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    {{-- Kertas A4 Container --}}
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-2xl shadow-md border border-slate-200 print:shadow-none print:border-none print:p-0 print:m-0">

        {{-- 1. KOP SURAT RESMI PERUSAHAAN --}}
        <div class="border-b-2 border-[#1B2A4A] pb-6 mb-6 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-black tracking-wider text-[#1B2A4A] uppercase">FERVENT APPAREL</h1>
                <p class="text-[11px] font-bold text-[#2563EB] tracking-widest uppercase mt-0.5">Luxury Contemporary Couture</p>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Menara Satrio Lt. 18, Kawasan Mega Kuningan, Jakarta Selatan 12950<br>
                    Email: executive@ferventapparel.com • Telp: (021) 5890-4422
                </p>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-[#1B2A4A] text-white text-[10px] font-extrabold uppercase tracking-widest rounded-md">
                    DOKUMEN EKSEKUTIF OWNER
                </span>
                <p class="text-xs font-bold text-slate-700 mt-2">LAPORAN KEUANGAN & PENJUALAN</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Tanggal Cetak: {{ date('d F Y, H:i') }} WIB</p>
                <p class="text-[11px] text-slate-500 font-mono">Ref: FA-FIN-{{ date('Ymd') }}-{{ strtoupper($periode) }}</p>
            </div>
        </div>

        {{-- 2. INFORMASI PERIODE LAPORAN --}}
        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mb-6 flex flex-col sm:flex-row sm:items-center justify-between text-xs">
            <div>
                <span class="text-slate-400 font-medium">Periode Analisis:</span>
                <strong class="text-[#1B2A4A] ml-1 text-sm">{{ $activeReport['periode_label'] }}</strong>
            </div>
            <div class="mt-2 sm:mt-0">
                <span class="text-slate-400 font-medium">Rentang Tanggal Efektif:</span>
                <strong class="text-slate-700 ml-1">{{ $activeReport['rentang_tanggal'] }}</strong>
            </div>
        </div>

        {{-- 3. REKAPITULASI KEUANGAN UTAMA (RINGKASAN KPI) --}}
        <div class="mb-8">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A] mb-3">I. Rekapitulasi Keuangan & Transaksi</h2>
            <div class="grid grid-cols-4 gap-3">
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pendapatan</span>
                    <p class="text-base font-extrabold text-[#1B2A4A] mt-1">Rp {{ number_format($activeReport['summary']['total_pendapatan'], 0, ',', '.') }}</p>
                    <span class="text-[10px] text-emerald-600 font-bold mt-0.5 block">+{{ $activeReport['summary']['persentase_pertumbuhan'] }}% vs periode lalu</span>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Transaksi Selesai</span>
                    <p class="text-base font-extrabold text-[#1B2A4A] mt-1">{{ number_format($activeReport['summary']['total_pesanan_selesai'], 0, ',', '.') }} Pesanan</p>
                    <span class="text-[10px] text-slate-500 font-medium mt-0.5 block">100% Terverifikasi</span>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Produk Terjual</span>
                    <p class="text-base font-extrabold text-[#1B2A4A] mt-1">{{ number_format($activeReport['summary']['total_produk_terjual'], 0, ',', '.') }} Unit</p>
                    <span class="text-[10px] text-slate-500 font-medium mt-0.5 block">Seluruh SKU Varian</span>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Estimasi Laba Bersih</span>
                    <p class="text-base font-extrabold text-emerald-700 mt-1">Rp {{ number_format($activeReport['summary']['estimasi_laba_bersih'], 0, ',', '.') }}</p>
                    <span class="text-[10px] text-slate-500 font-medium mt-0.5 block">AOV: Rp {{ number_format($activeReport['summary']['rata_rata_pesanan'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- 4. TABEL STATISTIK PRODUK TERLARIS PER-ITEM --}}
        <div class="mb-8">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A] mb-3">II. Statistik Produk Terlaris Beserta Volume Unit Terjual (Per-Item)</h2>
            <table class="w-full text-left text-xs border border-slate-300 border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-[10px] font-bold uppercase text-slate-600 border-b border-slate-300">
                        <th class="py-2.5 px-3 border-r border-slate-300 text-center w-12">No</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Nama Produk</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Kode SKU</th>
                        <th class="py-2.5 px-3 border-r border-slate-300">Kategori</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 text-right">Harga Satuan</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 text-center">Volume Terjual</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 text-right">Total Omzet</th>
                        <th class="py-2.5 px-3 border-r border-slate-300 text-center">Kontribusi</th>
                        <th class="py-2.5 px-3 text-center">Sisa Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($activeReport['top_products'] as $item)
                        <tr class="{{ $loop->iteration % 2 === 0 ? 'bg-slate-50/50' : 'bg-white' }}">
                            <td class="py-2 px-3 border-r border-slate-200 text-center font-bold">{{ $item['rank'] }}</td>
                            <td class="py-2 px-3 border-r border-slate-200 font-semibold text-slate-900">{{ $item['nama_produk'] }}</td>
                            <td class="py-2 px-3 border-r border-slate-200 font-mono text-[11px] text-slate-500">{{ $item['sku'] }}</td>
                            <td class="py-2 px-3 border-r border-slate-200 text-slate-600">{{ $item['kategori'] }}</td>
                            <td class="py-2 px-3 border-r border-slate-200 text-right">Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}</td>
                            <td class="py-2 px-3 border-r border-slate-200 text-center font-bold text-slate-900">{{ $item['unit_terjual'] }} pcs</td>
                            <td class="py-2 px-3 border-r border-slate-200 text-right font-bold text-[#1B2A4A]">Rp {{ number_format($item['total_omzet'], 0, ',', '.') }}</td>
                            <td class="py-2 px-3 border-r border-slate-200 text-center font-semibold text-blue-700">{{ $item['kontribusi_persen'] }}%</td>
                            <td class="py-2 px-3 text-center text-slate-700">{{ $item['stok_sisa'] }} ({{ $item['status_stok'] }})</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- 5. KONTRIBUSI PER KATEGORI --}}
        <div class="mb-8">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#1B2A4A] mb-3">III. Distribusi Penjualan Kategori</h2>
            <div class="grid grid-cols-4 gap-3">
                @foreach($activeReport['kategori_stats'] as $cat)
                    <div class="p-3 border border-slate-200 rounded-xl bg-slate-50/80 text-xs">
                        <strong class="text-slate-800 block">{{ $cat['kategori'] }}</strong>
                        <p class="text-[#2563EB] font-bold mt-1">Rp {{ number_format($cat['omzet'], 0, ',', '.') }}</p>
                        <p class="text-[10px] text-slate-500 mt-0.5">{{ $cat['unit_terjual'] }} unit ({{ $cat['persen'] }}%)</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 6. LEMBAR PENGESAHAN & TANDA TANGAN (EXECUTIVE APPROVAL) --}}
        <div class="pt-8 border-t border-slate-300 mt-12">
            <div class="grid grid-cols-2 gap-12 text-center text-xs">
                <div>
                    <p class="font-bold text-slate-500 uppercase tracking-wider">Disusun & Dilaporkan Oleh:</p>
                    <div class="h-24 flex items-end justify-center">
                        <div class="w-56 border-b border-slate-800"></div>
                    </div>
                    <p class="font-bold text-[#1B2A4A] mt-2">Finance & Operations Manager</p>
                    <p class="text-[10px] text-slate-400">FERVENT APPAREL HQ JAKARTA</p>
                </div>
                <div>
                    <p class="font-bold text-slate-500 uppercase tracking-wider">Disetujui & Divalidasi Oleh:</p>
                    <div class="h-24 flex items-end justify-center">
                        <div class="w-56 border-b border-slate-800"></div>
                    </div>
                    <p class="font-bold text-[#1B2A4A] mt-2">Owner & Executive Director</p>
                    <p class="text-[10px] text-slate-400">FERVENT APPAREL</p>
                </div>
            </div>
        </div>

    </div>

    @if(request()->query('print') == '1')
    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 300);
        });
    </script>
    @endif
</body>
</html>
