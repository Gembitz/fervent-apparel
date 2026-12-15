<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\VarianSku;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Status pesanan yang diakui secara resmi dalam Laporan Keuangan:
     * HANYA pesanan berstatus 'selesai' (telah diterima pelanggan & final, bukan dikirim/retur/batal).
     */
    private const FINAL_ORDER_STATUS = 'selesai';

    /**
     * Mengambil seluruh data agregasi laporan keuangan secara real-time dari database
     * untuk periode mingguan, bulanan, dan tahunan.
     */
    private function getReportsData(): array
    {
        $now = Carbon::now();

        // 1. Mingguan: 7 hari terakhir (termasuk hari ini)
        $weekStart     = $now->copy()->subDays(6)->startOfDay();
        $weekEnd       = $now->copy()->endOfDay();
        $prevWeekStart = $weekStart->copy()->subDays(7);
        $prevWeekEnd   = $weekStart->copy()->subSecond();

        // 2. Bulanan: Bulan berjalan
        $monthStart     = $now->copy()->startOfMonth();
        $monthEnd       = $now->copy()->endOfMonth();
        $prevMonthStart = $monthStart->copy()->subMonth()->startOfMonth();
        $prevMonthEnd   = $monthStart->copy()->subMonth()->endOfMonth();

        // 3. Tahunan: Tahun berjalan
        $yearStart     = $now->copy()->startOfYear();
        $yearEnd       = $now->copy()->endOfYear();
        $prevYearStart = $yearStart->copy()->subYear()->startOfYear();
        $prevYearEnd   = $yearStart->copy()->subYear()->endOfYear();

        return [
            'mingguan' => $this->buildPeriodReport(
                'mingguan',
                '7 Hari Terakhir (' . $weekStart->translatedFormat('d M') . ' – ' . $weekEnd->translatedFormat('d M Y') . ')',
                $weekStart,
                $weekEnd,
                $prevWeekStart,
                $prevWeekEnd
            ),
            'bulanan' => $this->buildPeriodReport(
                'bulanan',
                'Bulan ' . $now->translatedFormat('F Y'),
                $monthStart,
                $monthEnd,
                $prevMonthStart,
                $prevMonthEnd
            ),
            'tahunan' => $this->buildPeriodReport(
                'tahunan',
                'Tahun ' . $now->format('Y'),
                $yearStart,
                $yearEnd,
                $prevYearStart,
                $prevYearEnd
            ),
        ];
    }

    /**
     * Membangun struktur laporan lengkap untuk satu periode dari pesanan berstatus 'selesai'.
     */
    private function buildPeriodReport(
        string $periodeKey,
        string $periodeLabel,
        Carbon $startDate,
        Carbon $endDate,
        Carbon $prevStart,
        Carbon $prevEnd
    ): array {
        // HANYA ambil pesanan berstatus 'selesai' (final, tidak bisa diretur/refund)
        $orders = Pesanan::with(['detailPesanan.varianSku.produk.kategori'])
            ->where('status_pesanan', self::FINAL_ORDER_STATUS)
            ->whereBetween(DB::raw('COALESCE(tanggal_pesan, created_at)'), [$startDate, $endDate])
            ->get();

        $totalPendapatan = (float) $orders->sum('total_tagihan');
        $totalPesanan    = $orders->count();
        $totalProduk     = (int) $orders->sum(fn ($o) => $o->detailPesanan->sum('kuantitas'));
        $rataRata        = $totalPesanan > 0 ? (int) round($totalPendapatan / $totalPesanan) : 0;
        $estimasiLaba    = (int) round($totalPendapatan * 0.34);

        // Hitung pertumbuhan dibanding periode sebelumnya
        $prevPendapatan = (float) Pesanan::where('status_pesanan', self::FINAL_ORDER_STATUS)
            ->whereBetween(DB::raw('COALESCE(tanggal_pesan, created_at)'), [$prevStart, $prevEnd])
            ->sum('total_tagihan');

        if ($prevPendapatan > 0) {
            $growth = round((($totalPendapatan - $prevPendapatan) / $prevPendapatan) * 100, 1);
        } else {
            $growth = $totalPendapatan > 0 ? 100.0 : 0.0;
        }

        // Bangun data grafik tren
        $chart = $this->buildChartData($periodeKey, $startDate, $endDate, $orders);

        // Agregasi Top Produk & Statistik Kategori dari pesanan selesai
        $productMap  = [];
        $categoryMap = [];

        foreach ($orders as $order) {
            foreach ($order->detailPesanan as $detail) {
                $produk   = $detail->varianSku?->produk;
                $prodId   = $produk?->id_produk ?? 0;
                $prodName = $produk?->nama_produk ?? 'Produk Fervent';
                $prodSku  = $produk?->sku ?? '-';
                $katName  = $produk?->kategori?->nama_kategori ?? 'Umum';
                $qty      = (int) ($detail->kuantitas ?? 0);
                $omzet    = (float) ($detail->subtotal_harga ?? (($produk?->harga_dasar ?? 0) * $qty));

                if (! isset($productMap[$prodId])) {
                    $stokSisa = $prodId > 0 ? (int) VarianSku::where('produk_id', $prodId)->sum('stok_fisik') : 0;
                    $productMap[$prodId] = [
                        'id_produk'    => $prodId,
                        'nama_produk'  => $prodName,
                        'sku'          => $prodSku,
                        'kategori'     => $katName,
                        'harga_satuan' => (float) ($produk?->harga_dasar ?? 0),
                        'unit_terjual' => 0,
                        'total_omzet'  => 0.0,
                        'stok_sisa'    => $stokSisa,
                    ];
                }
                $productMap[$prodId]['unit_terjual'] += $qty;
                $productMap[$prodId]['total_omzet']  += $omzet;

                if (! isset($categoryMap[$katName])) {
                    $categoryMap[$katName] = [
                        'kategori'     => $katName,
                        'unit_terjual' => 0,
                        'omzet'        => 0.0,
                    ];
                }
                $categoryMap[$katName]['unit_terjual'] += $qty;
                $categoryMap[$katName]['omzet']        += $omzet;
            }
        }

        // Urutkan Top Products berdasarkan total omzet tertinggi
        usort($productMap, fn ($a, $b) => $b['total_omzet'] <=> $a['total_omzet']);
        $totalItemOmzet = array_sum(array_column($productMap, 'total_omzet'));

        $topProducts = [];
        foreach (array_slice($productMap, 0, 10) as $idx => $item) {
            $rank = $idx + 1;
            $stok = $item['stok_sisa'];
            $statusStok = $stok <= 0 ? 'Habis' : ($stok <= 10 ? 'Menipis' : 'Aman');
            $badge = $rank === 1 ? 'Best Seller #1' : ($rank <= 3 ? 'Top Performer' : 'Stabil');

            $topProducts[] = [
                'rank'              => $rank,
                'id_produk'         => $item['id_produk'],
                'nama_produk'       => $item['nama_produk'],
                'sku'               => $item['sku'],
                'kategori'          => $item['kategori'],
                'harga_satuan'      => $item['harga_satuan'],
                'unit_terjual'      => $item['unit_terjual'],
                'total_omzet'       => $item['total_omzet'],
                'kontribusi_persen' => $totalItemOmzet > 0 ? round(($item['total_omzet'] / $totalItemOmzet) * 100, 1) : 0,
                'stok_sisa'         => $stok,
                'status_stok'       => $statusStok,
                'badge'             => $badge,
            ];
        }

        // Urutkan Kategori Stats berdasarkan omzet tertinggi
        usort($categoryMap, fn ($a, $b) => $b['omzet'] <=> $a['omzet']);
        $kategoriStats = array_map(function ($cat) use ($totalItemOmzet) {
            return [
                'kategori'     => $cat['kategori'],
                'unit_terjual' => $cat['unit_terjual'],
                'omzet'        => $cat['omzet'],
                'persen'       => $totalItemOmzet > 0 ? round(($cat['omzet'] / $totalItemOmzet) * 100, 1) : 0,
            ];
        }, $categoryMap);

        return [
            'periode_key'     => $periodeKey,
            'periode_label'   => $periodeLabel,
            'rentang_tanggal' => $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y'),
            'summary'         => [
                'total_pendapatan'       => $totalPendapatan,
                'total_pesanan_selesai'  => $totalPesanan,
                'total_produk_terjual'   => $totalProduk,
                'rata_rata_pesanan'      => $rataRata,
                'estimasi_laba_bersih'   => $estimasiLaba,
                'persentase_pertumbuhan' => $growth,
                'status_pertumbuhan'     => $growth >= 0 ? 'positive' : 'negative',
            ],
            'chart'          => $chart,
            'top_products'   => $topProducts,
            'kategori_stats' => $kategoriStats,
        ];
    }

    /**
     * Membangun array labels, revenue, dan units untuk Chart.js sesuai periode.
     */
    private function buildChartData(string $periodeKey, Carbon $startDate, Carbon $endDate, $orders): array
    {
        $labels  = [];
        $revenue = [];
        $units   = [];

        if ($periodeKey === 'mingguan') {
            for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
                $key = $d->format('Y-m-d');
                $labels[] = $d->translatedFormat('D (d)');
                $dayOrders = $orders->filter(fn ($o) => Carbon::parse($o->tanggal_pesan ?? $o->created_at)->format('Y-m-d') === $key);
                $revenue[] = (float) $dayOrders->sum('total_tagihan');
                $units[]   = (int) $dayOrders->sum(fn ($o) => $o->detailPesanan->sum('kuantitas'));
            }
        } elseif ($periodeKey === 'bulanan') {
            $buckets = [
                'Minggu 1' => [1, 7],
                'Minggu 2' => [8, 14],
                'Minggu 3' => [15, 21],
                'Minggu 4' => [22, 31],
            ];
            foreach ($buckets as $label => [$minDay, $maxDay]) {
                $labels[] = $label;
                $weekOrders = $orders->filter(function ($o) use ($minDay, $maxDay) {
                    $day = (int) Carbon::parse($o->tanggal_pesan ?? $o->created_at)->format('j');
                    return $day >= $minDay && $day <= $maxDay;
                });
                $revenue[] = (float) $weekOrders->sum('total_tagihan');
                $units[]   = (int) $weekOrders->sum(fn ($o) => $o->detailPesanan->sum('kuantitas'));
            }
        } else {
            for ($m = 1; $m <= 12; $m++) {
                $labels[] = Carbon::createFromDate($startDate->year, $m, 1)->translatedFormat('M');
                $monthOrders = $orders->filter(fn ($o) => (int) Carbon::parse($o->tanggal_pesan ?? $o->created_at)->format('n') === $m);
                $revenue[] = (float) $monthOrders->sum('total_tagihan');
                $units[]   = (int) $monthOrders->sum(fn ($o) => $o->detailPesanan->sum('kuantitas'));
            }
        }

        return compact('labels', 'revenue', 'units');
    }

    /**
     * Daftar transaksi SELESAI terkini dari database untuk audit rekapitulasi.
     */
    private function getRecentCompletedOrders(): array
    {
        return Pesanan::with(['user', 'detailPesanan.varianSku.produk', 'pembayaran'])
            ->where('status_pesanan', self::FINAL_ORDER_STATUS)
            ->latest('id_pesanan')
            ->limit(15)
            ->get()
            ->map(function ($order) {
                $itemSummary = $order->detailPesanan->map(function ($d) {
                    $nama = $d->varianSku?->produk?->nama_produk ?? 'Produk';
                    $size = $d->varianSku?->ukuran ? " ({$d->varianSku->ukuran})" : '';
                    $qty  = $d->kuantitas > 1 ? " x{$d->kuantitas}" : '';
                    return $nama . $size . $qty;
                })->implode(', ');

                $metode = strtoupper(str_replace('_', ' ', $order->pembayaran?->metode_bayar ?? $order->metode_pembayaran_dipilih ?? 'Transfer'));

                return [
                    'no_pesanan'        => $order->kode_pesanan,
                    'waktu'             => Carbon::parse($order->tanggal_pesan ?? $order->created_at)->translatedFormat('d M Y, H:i'),
                    'nama_pelanggan'    => $order->user?->name ?? 'Pelanggan',
                    'item_ringkasan'    => $itemSummary ?: '-',
                    'total_tagihan'     => (float) $order->total_tagihan,
                    'metode_pembayaran' => $metode,
                    'status'            => 'Selesai',
                ];
            })
            ->all();
    }

    /**
     * Tampilkan Halaman Dashboard Laporan Keuangan & Statistik Penjualan Owner.
     */
    public function index(Request $request): View
    {
        $allData = $this->getReportsData();
        $periode = $request->query('periode', 'bulanan');

        // Pastikan fallback ke 'bulanan' jika nilai tidak valid
        if (!array_key_exists($periode, $allData)) {
            $periode = 'bulanan';
        }

        $activeReport = $allData[$periode];
        $recentOrders = $this->getRecentCompletedOrders();

        return view('admin.reports.index', compact('allData', 'activeReport', 'periode', 'recentOrders'));
    }

    /**
     * Fitur Ekspor Excel / Spreadsheet Resmi (.xls / XML Spreadsheet)
     */
    public function exportExcel(Request $request): Response
    {
        $allData = $this->getReportsData();
        $periode = $request->query('periode', 'bulanan');
        $data = $allData[$periode] ?? $allData['bulanan'];
        $recentOrders = $this->getRecentCompletedOrders();

        $filename = "Laporan_Keuangan_Fervent_Apparel_" . ucfirst($periode) . "_" . date('Ymd_His') . ".xls";

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n";
        $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n";
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";

        // Styles
        $xml .= '<Styles>' . "\n";
        $xml .= '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/><Font ss:FontName="Segoe UI" ss:Size="10" ss:Color="#1E293B"/></Style>' . "\n";
        $xml .= '<Style ss:ID="Title"><Font ss:FontName="Segoe UI" ss:Size="14" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#1B2A4A" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/></Style>' . "\n";
        $xml .= '<Style ss:ID="Subtitle"><Font ss:FontName="Segoe UI" ss:Size="9" ss:Italic="1" ss:Color="#475569"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/></Style>' . "\n";
        $xml .= '<Style ss:ID="SectionHeader"><Font ss:FontName="Segoe UI" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#2563EB" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1D4ED8"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="TableHeader"><Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#1B2A4A" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0F172A"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0F172A"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#334155"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#334155"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="Cell"><Alignment ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="CellCenter"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="CellBold"><Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#1E293B"/><Alignment ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="Currency"><NumberFormat ss:Format="&quot;Rp &quot;#,##0"/><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="CurrencyBold"><Font ss:FontName="Segoe UI" ss:Size="10" ss:Bold="1" ss:Color="#1B2A4A"/><NumberFormat ss:Format="&quot;Rp &quot;#,##0"/><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="Number"><NumberFormat ss:Format="#,##0"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
        $xml .= '<Style ss:ID="Percent"><NumberFormat ss:Format="0.0%"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>' . "\n";
        $xml .= '</Styles>' . "\n";

        // ─── WORKSHEET 1: LAPORAN KEUANGAN & PRODUK TERLARIS ───
        $xml .= '<Worksheet ss:Name="Laporan Keuangan">' . "\n";
        $xml .= '<Table ss:DefaultRowHeight="20">' . "\n";
        $xml .= '<Column ss:Width="45"/>' . "\n";
        $xml .= '<Column ss:Width="230"/>' . "\n";
        $xml .= '<Column ss:Width="110"/>' . "\n";
        $xml .= '<Column ss:Width="105"/>' . "\n";
        $xml .= '<Column ss:Width="115"/>' . "\n";
        $xml .= '<Column ss:Width="100"/>' . "\n";
        $xml .= '<Column ss:Width="130"/>' . "\n";
        $xml .= '<Column ss:Width="85"/>' . "\n";
        $xml .= '<Column ss:Width="75"/>' . "\n";
        $xml .= '<Column ss:Width="85"/>' . "\n";

        $xml .= '<Row ss:Height="28"><Cell ss:MergeAcross="9" ss:StyleID="Title"><Data ss:Type="String">FERVENT APPAREL — LAPORAN KEUANGAN &amp; STATISTIK PENJUALAN</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="18"><Cell ss:MergeAcross="9" ss:StyleID="Subtitle"><Data ss:Type="String">Periode: ' . htmlspecialchars($data['periode_label']) . ' (' . htmlspecialchars($data['rentang_tanggal']) . ') | Hanya Pesanan Selesai | Diunduh: ' . date('d F Y, H:i') . ' WIB</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="10"/>' . "\n";

        // I. REKAPITULASI KEUANGAN
        $xml .= '<Row ss:Height="24"><Cell ss:MergeAcross="9" ss:StyleID="SectionHeader"><Data ss:Type="String">  I. REKAPITULASI KEUANGAN UTAMA</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="22">' . "\n";
        $xml .= '<Cell ss:MergeAcross="1" ss:StyleID="TableHeader"><Data ss:Type="String">Indikator Metrik</Data></Cell>' . "\n";
        $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="TableHeader"><Data ss:Type="String">Nilai Capaian</Data></Cell>' . "\n";
        $xml .= '<Cell ss:MergeAcross="4" ss:StyleID="TableHeader"><Data ss:Type="String">Keterangan / Catatan</Data></Cell>' . "\n";
        $xml .= '</Row>' . "\n";

        $kpis = [
            ['Total Pendapatan (Gross Revenue)', $data['summary']['total_pendapatan'], 'CurrencyBold', ($data['summary']['persentase_pertumbuhan'] >= 0 ? '+' : '') . $data['summary']['persentase_pertumbuhan'] . '% dibandingkan periode sebelumnya'],
            ['Total Transaksi Selesai', $data['summary']['total_pesanan_selesai'], 'Number', '100% Pesanan Selesai & Final (Bukan Dikirim/Retur)'],
            ['Total Produk Terjual', $data['summary']['total_produk_terjual'], 'Number', 'Total unit fisik dari seluruh varian SKU'],
            ['Rata-Rata Nilai Pesanan (AOV)', $data['summary']['rata_rata_pesanan'], 'Currency', 'Rata-rata belanja per transaksi selesai'],
            ['Estimasi Laba Bersih', $data['summary']['estimasi_laba_bersih'], 'CurrencyBold', 'Estimasi margin laba bersih operasional (34%)'],
        ];

        foreach ($kpis as $kpi) {
            $xml .= '<Row ss:Height="20">' . "\n";
            $xml .= '<Cell ss:MergeAcross="1" ss:StyleID="CellBold"><Data ss:Type="String">' . htmlspecialchars($kpi[0]) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="' . $kpi[2] . '"><Data ss:Type="Number">' . $kpi[1] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:MergeAcross="4" ss:StyleID="Cell"><Data ss:Type="String">' . htmlspecialchars($kpi[3]) . '</Data></Cell>' . "\n";
            $xml .= '</Row>' . "\n";
        }

        $xml .= '<Row ss:Height="14"/>' . "\n";

        // II. STATISTIK PRODUK TERLARIS PER-ITEM
        $xml .= '<Row ss:Height="24"><Cell ss:MergeAcross="9" ss:StyleID="SectionHeader"><Data ss:Type="String">  II. STATISTIK PRODUK TERLARIS BESERTA VOLUME TERJUAL (PER-ITEM)</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="22">' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Peringkat</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nama Produk</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Kode SKU</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Kategori</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Harga Satuan</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Volume Terjual</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Total Omzet</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Kontribusi</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Sisa Stok</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status Stok</Data></Cell>' . "\n";
        $xml .= '</Row>' . "\n";

        foreach ($data['top_products'] as $item) {
            $xml .= '<Row ss:Height="20">' . "\n";
            $xml .= '<Cell ss:StyleID="CellCenter"><Data ss:Type="String">#' . $item['rank'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="CellBold"><Data ss:Type="String">' . htmlspecialchars($item['nama_produk']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="CellCenter"><Data ss:Type="String">' . htmlspecialchars($item['sku']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . htmlspecialchars($item['kategori']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Currency"><Data ss:Type="Number">' . $item['harga_satuan'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Number"><Data ss:Type="Number">' . $item['unit_terjual'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="CurrencyBold"><Data ss:Type="Number">' . $item['total_omzet'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Percent"><Data ss:Type="Number">' . ($item['kontribusi_persen'] / 100) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Number"><Data ss:Type="Number">' . $item['stok_sisa'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="CellCenter"><Data ss:Type="String">' . htmlspecialchars($item['status_stok']) . '</Data></Cell>' . "\n";
            $xml .= '</Row>' . "\n";
        }

        $xml .= '<Row ss:Height="14"/>' . "\n";

        // III. DISTRIBUSI KATEGORI
        $xml .= '<Row ss:Height="24"><Cell ss:MergeAcross="9" ss:StyleID="SectionHeader"><Data ss:Type="String">  III. DISTRIBUSI PENJUALAN PER KATEGORI PRODUK</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="22">' . "\n";
        $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="TableHeader"><Data ss:Type="String">Kategori</Data></Cell>' . "\n";
        $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="TableHeader"><Data ss:Type="String">Volume Terjual (Unit)</Data></Cell>' . "\n";
        $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="TableHeader"><Data ss:Type="String">Total Omzet Penjualan</Data></Cell>' . "\n";
        $xml .= '<Cell ss:MergeAcross="1" ss:StyleID="TableHeader"><Data ss:Type="String">Kontribusi Omzet</Data></Cell>' . "\n";
        $xml .= '</Row>' . "\n";

        foreach ($data['kategori_stats'] as $cat) {
            $xml .= '<Row ss:Height="20">' . "\n";
            $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="CellBold"><Data ss:Type="String">' . htmlspecialchars($cat['kategori']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="Number"><Data ss:Type="Number">' . $cat['unit_terjual'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="CurrencyBold"><Data ss:Type="Number">' . $cat['omzet'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:MergeAcross="1" ss:StyleID="Percent"><Data ss:Type="Number">' . ($cat['persen'] / 100) . '</Data></Cell>' . "\n";
            $xml .= '</Row>' . "\n";
        }

        $xml .= '</Table>' . "\n";
        $xml .= '</Worksheet>' . "\n";

        // ─── WORKSHEET 2: AUDIT TRANSAKSI SELESAI ───
        $xml .= '<Worksheet ss:Name="Audit Transaksi">' . "\n";
        $xml .= '<Table ss:DefaultRowHeight="20">' . "\n";
        $xml .= '<Column ss:Width="160"/>' . "\n";
        $xml .= '<Column ss:Width="130"/>' . "\n";
        $xml .= '<Column ss:Width="130"/>' . "\n";
        $xml .= '<Column ss:Width="280"/>' . "\n";
        $xml .= '<Column ss:Width="140"/>' . "\n";
        $xml .= '<Column ss:Width="120"/>' . "\n";
        $xml .= '<Column ss:Width="90"/>' . "\n";

        $xml .= '<Row ss:Height="26"><Cell ss:MergeAcross="6" ss:StyleID="Title"><Data ss:Type="String">AUDIT TRANSAKSI SELESAI TERKINI (VERIFIKASI DATABASE)</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="10"/>' . "\n";

        $xml .= '<Row ss:Height="22">' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">No Pesanan</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Waktu Transaksi</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Nama Pelanggan</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Item Pesanan</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Metode Pembayaran</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Total Tagihan</Data></Cell>' . "\n";
        $xml .= '<Cell ss:StyleID="TableHeader"><Data ss:Type="String">Status</Data></Cell>' . "\n";
        $xml .= '</Row>' . "\n";

        foreach ($recentOrders as $order) {
            $xml .= '<Row ss:Height="20">' . "\n";
            $xml .= '<Cell ss:StyleID="CellBold"><Data ss:Type="String">' . htmlspecialchars($order['no_pesanan']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . htmlspecialchars($order['waktu']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . htmlspecialchars($order['nama_pelanggan']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="Cell"><Data ss:Type="String">' . htmlspecialchars($order['item_ringkasan']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="CellCenter"><Data ss:Type="String">' . htmlspecialchars($order['metode_pembayaran']) . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="CurrencyBold"><Data ss:Type="Number">' . $order['total_tagihan'] . '</Data></Cell>' . "\n";
            $xml .= '<Cell ss:StyleID="CellCenter"><Data ss:Type="String">' . htmlspecialchars($order['status']) . '</Data></Cell>' . "\n";
            $xml .= '</Row>' . "\n";
        }

        $xml .= '</Table>' . "\n";
        $xml .= '</Worksheet>' . "\n";
        $xml .= '</Workbook>' . "\n";

        return response($xml, 200, [
            'Content-Type'        => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Fitur Cetak / Export PDF
     */
    public function exportPdf(Request $request): View
    {
        $allData = $this->getReportsData();
        $periode = $request->query('periode', 'bulanan');
        $activeReport = $allData[$periode] ?? $allData['bulanan'];
        $recentOrders = $this->getRecentCompletedOrders();

        return view('admin.reports.pdf', compact('activeReport', 'periode', 'recentOrders'));
    }
}
