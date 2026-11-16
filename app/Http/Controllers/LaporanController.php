<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * DOKUMENTASI QUERY AGREGASI DATABASE (Tugas Teknis 1):
     * 
     * Saat dihubungkan dengan database aktif (PostgreSQL/MySQL),
     * logika query agregasi menggunakan Eloquent ORM adalah sebagai berikut:
     * 
     * 1. Total Pendapatan & Total Pesanan Selesai:
     *    $summary = \App\Models\Pesanan::where('status_pesanan', 'selesai')
     *        ->whereBetween('tanggal_pesan', [$startDate, $endDate])
     *        ->selectRaw('COALESCE(SUM(total_tagihan), 0) as total_pendapatan, COUNT(id_pesanan) as total_pesanan')
     *        ->first();
     * 
     * 2. Total Unit Produk Terjual:
     *    $totalQty = \App\Models\DetailPesanan::whereHas('pesanan', function($q) use ($startDate, $endDate) {
     *        $q->where('status_pesanan', 'selesai')->whereBetween('tanggal_pesan', [$startDate, $endDate]);
     *    })->sum('kuantitas');
     * 
     * 3. Statistik Produk Terlaris Per-Item (Top Selling Products):
     *    $topProducts = \App\Models\DetailPesanan::join('varian_skus', 'detail_pesanan.varian_sku_id', '=', 'varian_skus.id_varian')
     *        ->join('produk', 'varian_skus.produk_id', '=', 'produk.id_produk')
     *        ->join('pesanan', 'detail_pesanan.pesanan_id', '=', 'pesanan.id_pesanan')
     *        ->where('pesanan.status_pesanan', 'selesai')
     *        ->whereBetween('pesanan.tanggal_pesan', [$startDate, $endDate])
     *        ->groupBy('produk.id_produk', 'produk.nama_produk', 'produk.sku', 'produk.kategori_id', 'produk.harga_dasar')
     *        ->selectRaw('
     *            produk.id_produk,
     *            produk.nama_produk,
     *            produk.sku,
     *            produk.harga_dasar,
     *            SUM(detail_pesanan.kuantitas) as total_unit_terjual,
     *            SUM(detail_pesanan.subtotal_harga) as total_omzet
     *        ')
     *        ->orderByDesc('total_unit_terjual')
     *        ->get();
     * 
     * 4. Sinkronisasi ke Tabel `laporan` (opsional untuk snapshot):
     *    \App\Models\Laporan::updateOrCreate(
     *        ['periode' => $periodeLabel],
     *        [
     *            'user_id' => auth()->id() ?? 1,
     *            'total_pendapatan' => $summary->total_pendapatan,
     *            'total_pesanan_selesai' => $summary->total_pesanan,
     *            'total_produk_terjual' => $totalQty,
     *        ]
     *    );
     */

    /**
     * Sumber data agregasi per-periode (Dummy Data terstruktur untuk kebutuhan Frontend).
     */
    private function getReportsData(): array
    {
        return [
            'mingguan' => [
                'periode_key' => 'mingguan',
                'periode_label' => 'Minggu Ini (10 Nov – 16 Nov 2026)',
                'rentang_tanggal' => '10/11/2026 - 16/11/2026',
                'summary' => [
                    'total_pendapatan' => 38450000,
                    'total_pesanan_selesai' => 88,
                    'total_produk_terjual' => 285,
                    'rata_rata_pesanan' => 436931,
                    'estimasi_laba_bersih' => 16149000,
                    'persentase_pertumbuhan' => 12.5,
                    'status_pertumbuhan' => 'positive',
                ],
                'chart' => [
                    'labels' => ['Senin (10)', 'Selasa (11)', 'Rabu (12)', 'Kamis (13)', 'Jumat (14)', 'Sabtu (15)', 'Minggu (16)'],
                    'revenue' => [4200000, 5100000, 3900000, 6800000, 5950000, 7200000, 5300000],
                    'units' => [31, 38, 29, 50, 44, 53, 40],
                ],
                'top_products' => [
                    [
                        'rank' => 1,
                        'id_produk' => 1,
                        'nama_produk' => 'Structured Azure Wrap Blazer',
                        'sku' => 'FA-BLZ-001',
                        'kategori' => 'Outerwear',
                        'harga_satuan' => 489000,
                        'unit_terjual' => 74,
                        'total_omzet' => 36186000,
                        'kontribusi_persen' => 26.2,
                        'stok_sisa' => 45,
                        'status_stok' => 'Aman',
                        'badge' => '⭐ Best Seller #1',
                    ],
                    [
                        'rank' => 2,
                        'id_produk' => 2,
                        'nama_produk' => 'Draped Poplin Midi Dress',
                        'sku' => 'ST-DRS-002',
                        'kategori' => 'Dresses',
                        'harga_satuan' => 349000,
                        'unit_terjual' => 62,
                        'total_omzet' => 21638000,
                        'kontribusi_persen' => 15.6,
                        'stok_sisa' => 32,
                        'status_stok' => 'Aman',
                        'badge' => '🔥 High Demand',
                    ],
                    [
                        'rank' => 3,
                        'id_produk' => 3,
                        'nama_produk' => 'Bias-Cut Terracotta Silk Skirt',
                        'sku' => 'FA-SKR-003',
                        'kategori' => 'Skirts',
                        'harga_satuan' => 545000,
                        'unit_terjual' => 45,
                        'total_omzet' => 24525000,
                        'kontribusi_persen' => 17.7,
                        'stok_sisa' => 18,
                        'status_stok' => 'Aman',
                        'badge' => '✨ Trending',
                    ],
                    [
                        'rank' => 4,
                        'id_produk' => 5,
                        'nama_produk' => 'Midnight Velvet Evening Gown',
                        'sku' => 'FA-GWN-005',
                        'kategori' => 'Dresses',
                        'harga_satuan' => 1250000,
                        'unit_terjual' => 21,
                        'total_omzet' => 26250000,
                        'kontribusi_persen' => 19.0,
                        'stok_sisa' => 12,
                        'status_stok' => 'Menipis',
                        'badge' => '💎 Luxury Pick',
                    ],
                    [
                        'rank' => 5,
                        'id_produk' => 4,
                        'nama_produk' => 'Sage Relaxed Linen Jumpsuit',
                        'sku' => 'FB-JMP-004',
                        'kategori' => 'Tops & Blouses',
                        'harga_satuan' => 299000,
                        'unit_terjual' => 43,
                        'total_omzet' => 12857000,
                        'kontribusi_persen' => 9.3,
                        'stok_sisa' => 70,
                        'status_stok' => 'Aman',
                        'badge' => '🌿 Eco Favorite',
                    ],
                    [
                        'rank' => 6,
                        'id_produk' => 6,
                        'nama_produk' => 'Coastal Breeze Knit Top',
                        'sku' => 'FB-TOP-006',
                        'kategori' => 'Tops & Blouses',
                        'harga_satuan' => 249000,
                        'unit_terjual' => 40,
                        'total_omzet' => 9960000,
                        'kontribusi_persen' => 7.2,
                        'stok_sisa' => 55,
                        'status_stok' => 'Aman',
                        'badge' => ' Casual Daily',
                    ],
                ],
                'kategori_stats' => [
                    ['kategori' => 'Outerwear', 'unit_terjual' => 92, 'omzet' => 44988000, 'persen' => 32.5],
                    ['kategori' => 'Dresses', 'unit_terjual' => 83, 'omzet' => 47888000, 'persen' => 34.6],
                    ['kategori' => 'Skirts & Pants', 'unit_terjual' => 52, 'omzet' => 27179000, 'persen' => 19.7],
                    ['kategori' => 'Tops & Blouses', 'unit_terjual' => 58, 'omzet' => 18275000, 'persen' => 13.2],
                ],
            ],

            'bulanan' => [
                'periode_key' => 'bulanan',
                'periode_label' => 'Bulan Ini (November 2026)',
                'rentang_tanggal' => '01/11/2026 - 30/11/2026',
                'summary' => [
                    'total_pendapatan' => 148850000,
                    'total_pesanan_selesai' => 342,
                    'total_produk_terjual' => 1120,
                    'rata_rata_pesanan' => 435234,
                    'estimasi_laba_bersih' => 62517000,
                    'persentase_pertumbuhan' => 18.4,
                    'status_pertumbuhan' => 'positive',
                ],
                'chart' => [
                    'labels' => ['Minggu 1 (01-07 Nov)', 'Minggu 2 (08-14 Nov)', 'Minggu 3 (15-21 Nov)', 'Minggu 4 (22-28 Nov)', 'Akhir Bulan (29-30 Nov)'],
                    'revenue' => [34500000, 42800000, 38450000, 24100000, 9000000],
                    'units' => [260, 322, 285, 183, 70],
                ],
                'top_products' => [
                    [
                        'rank' => 1,
                        'id_produk' => 1,
                        'nama_produk' => 'Structured Azure Wrap Blazer',
                        'sku' => 'FA-BLZ-001',
                        'kategori' => 'Outerwear',
                        'harga_satuan' => 489000,
                        'unit_terjual' => 312,
                        'total_omzet' => 152568000,
                        'kontribusi_persen' => 24.2,
                        'stok_sisa' => 45,
                        'status_stok' => 'Aman',
                        'badge' => '⭐ Best Seller #1',
                    ],
                    [
                        'rank' => 2,
                        'id_produk' => 5,
                        'nama_produk' => 'Midnight Velvet Evening Gown',
                        'sku' => 'FA-GWN-005',
                        'kategori' => 'Dresses',
                        'harga_satuan' => 1250000,
                        'unit_terjual' => 84,
                        'total_omzet' => 105000000,
                        'kontribusi_persen' => 16.6,
                        'stok_sisa' => 12,
                        'status_stok' => 'Menipis',
                        'badge' => '🔥 High Revenue',
                    ],
                    [
                        'rank' => 3,
                        'id_produk' => 3,
                        'nama_produk' => 'Bias-Cut Terracotta Silk Skirt',
                        'sku' => 'FA-SKR-003',
                        'kategori' => 'Skirts',
                        'harga_satuan' => 545000,
                        'unit_terjual' => 165,
                        'total_omzet' => 89925000,
                        'kontribusi_persen' => 14.3,
                        'stok_sisa' => 18,
                        'status_stok' => 'Aman',
                        'badge' => '✨ Trending',
                    ],
                    [
                        'rank' => 4,
                        'id_produk' => 2,
                        'nama_produk' => 'Draped Poplin Midi Dress',
                        'sku' => 'ST-DRS-002',
                        'kategori' => 'Dresses',
                        'harga_satuan' => 349000,
                        'unit_terjual' => 240,
                        'total_omzet' => 83760000,
                        'kontribusi_persen' => 13.3,
                        'stok_sisa' => 32,
                        'status_stok' => 'Aman',
                        'badge' => ' Popular',
                    ],
                    [
                        'rank' => 5,
                        'id_produk' => 4,
                        'nama_produk' => 'Sage Relaxed Linen Jumpsuit',
                        'sku' => 'FB-JMP-004',
                        'kategori' => 'Tops & Blouses',
                        'harga_satuan' => 299000,
                        'unit_terjual' => 195,
                        'total_omzet' => 58305000,
                        'kontribusi_persen' => 9.2,
                        'stok_sisa' => 70,
                        'status_stok' => 'Aman',
                        'badge' => '🌿 Eco Favorite',
                    ],
                    [
                        'rank' => 6,
                        'id_produk' => 7,
                        'nama_produk' => 'Tailored Wool Trench Coat',
                        'sku' => 'ST-OUT-007',
                        'kategori' => 'Outerwear',
                        'harga_satuan' => 890000,
                        'unit_terjual' => 58,
                        'total_omzet' => 51620000,
                        'kontribusi_persen' => 8.2,
                        'stok_sisa' => 9,
                        'status_stok' => 'Menipis',
                        'badge' => '🧥 Luxury',
                    ],
                    [
                        'rank' => 7,
                        'id_produk' => 6,
                        'nama_produk' => 'Coastal Breeze Knit Top',
                        'sku' => 'FB-TOP-006',
                        'kategori' => 'Tops & Blouses',
                        'harga_satuan' => 249000,
                        'unit_terjual' => 180,
                        'total_omzet' => 44820000,
                        'kontribusi_persen' => 7.1,
                        'stok_sisa' => 55,
                        'status_stok' => 'Aman',
                        'badge' => ' Summer Hit',
                    ],
                    [
                        'rank' => 8,
                        'id_produk' => 8,
                        'nama_produk' => 'Wide Leg Palazzo Pants',
                        'sku' => 'FB-PNT-008',
                        'kategori' => 'Skirts',
                        'harga_satuan' => 379000,
                        'unit_terjual' => 118,
                        'total_omzet' => 44722000,
                        'kontribusi_persen' => 7.1,
                        'stok_sisa' => 24,
                        'status_stok' => 'Aman',
                        'badge' => ' Chic Style',
                    ],
                ],
                'kategori_stats' => [
                    ['kategori' => 'Outerwear', 'unit_terjual' => 370, 'omzet' => 204188000, 'persen' => 32.4],
                    ['kategori' => 'Dresses', 'unit_terjual' => 324, 'omzet' => 188760000, 'persen' => 29.9],
                    ['kategori' => 'Skirts & Pants', 'unit_terjual' => 283, 'omzet' => 134647000, 'persen' => 21.3],
                    ['kategori' => 'Tops & Blouses', 'unit_terjual' => 375, 'omzet' => 103125000, 'persen' => 16.4],
                ],
            ],

            'tahunan' => [
                'periode_key' => 'tahunan',
                'periode_label' => 'Tahun Berjalan (Tahun 2026)',
                'rentang_tanggal' => '01/01/2026 - 31/12/2026',
                'summary' => [
                    'total_pendapatan' => 1624500000,
                    'total_pesanan_selesai' => 3840,
                    'total_produk_terjual' => 12450,
                    'rata_rata_pesanan' => 423046,
                    'estimasi_laba_bersih' => 682290000,
                    'persentase_pertumbuhan' => 24.8,
                    'status_pertumbuhan' => 'positive',
                ],
                'chart' => [
                    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov (Berjalan)', 'Des (Proyeksi)'],
                    'revenue' => [112000000, 108000000, 125000000, 140000000, 138000000, 149000000, 155000000, 162000000, 158000000, 168000000, 148850000, 160650000],
                    'units' => [860, 830, 960, 1070, 1050, 1140, 1190, 1240, 1210, 1290, 1120, 1490],
                ],
                'top_products' => [
                    [
                        'rank' => 1,
                        'id_produk' => 1,
                        'nama_produk' => 'Structured Azure Wrap Blazer',
                        'sku' => 'FA-BLZ-001',
                        'kategori' => 'Outerwear',
                        'harga_satuan' => 489000,
                        'unit_terjual' => 3450,
                        'total_omzet' => 1687050000,
                        'kontribusi_persen' => 25.1,
                        'stok_sisa' => 45,
                        'status_stok' => 'Aman',
                        'badge' => '⭐ All-Time Best Seller',
                    ],
                    [
                        'rank' => 2,
                        'id_produk' => 2,
                        'nama_produk' => 'Draped Poplin Midi Dress',
                        'sku' => 'ST-DRS-002',
                        'kategori' => 'Dresses',
                        'harga_satuan' => 349000,
                        'unit_terjual' => 2680,
                        'total_omzet' => 935320000,
                        'kontribusi_persen' => 13.9,
                        'stok_sisa' => 32,
                        'status_stok' => 'Aman',
                        'badge' => ' Popular Demand',
                    ],
                    [
                        'rank' => 3,
                        'id_produk' => 5,
                        'nama_produk' => 'Midnight Velvet Evening Gown',
                        'sku' => 'FA-GWN-005',
                        'kategori' => 'Dresses',
                        'harga_satuan' => 1250000,
                        'unit_terjual' => 890,
                        'total_omzet' => 1112500000,
                        'kontribusi_persen' => 16.5,
                        'stok_sisa' => 12,
                        'status_stok' => 'Menipis',
                        'badge' => '💎 High Revenue Champion',
                    ],
                    [
                        'rank' => 4,
                        'id_produk' => 3,
                        'nama_produk' => 'Bias-Cut Terracotta Silk Skirt',
                        'sku' => 'FA-SKR-003',
                        'kategori' => 'Skirts',
                        'harga_satuan' => 545000,
                        'unit_terjual' => 1820,
                        'total_omzet' => 991900000,
                        'kontribusi_persen' => 14.7,
                        'stok_sisa' => 18,
                        'status_stok' => 'Aman',
                        'badge' => '✨ Viral Favorite',
                    ],
                    [
                        'rank' => 5,
                        'id_produk' => 4,
                        'nama_produk' => 'Sage Relaxed Linen Jumpsuit',
                        'sku' => 'FB-JMP-004',
                        'kategori' => 'Tops & Blouses',
                        'harga_satuan' => 299000,
                        'unit_terjual' => 2100,
                        'total_omzet' => 627900000,
                        'kontribusi_persen' => 9.3,
                        'stok_sisa' => 70,
                        'status_stok' => 'Aman',
                        'badge' => '🌿 Everyday Comfort',
                    ],
                    [
                        'rank' => 6,
                        'id_produk' => 7,
                        'nama_produk' => 'Tailored Wool Trench Coat',
                        'sku' => 'ST-OUT-007',
                        'kategori' => 'Outerwear',
                        'harga_satuan' => 890000,
                        'unit_terjual' => 640,
                        'total_omzet' => 569600000,
                        'kontribusi_persen' => 8.5,
                        'stok_sisa' => 9,
                        'status_stok' => 'Menipis',
                        'badge' => '🧥 Winter Staple',
                    ],
                ],
                'kategori_stats' => [
                    ['kategori' => 'Outerwear', 'unit_terjual' => 4090, 'omzet' => 2256650000, 'persen' => 33.6],
                    ['kategori' => 'Dresses', 'unit_terjual' => 3570, 'omzet' => 2047820000, 'persen' => 30.5],
                    ['kategori' => 'Skirts & Pants', 'unit_terjual' => 3120, 'omzet' => 1435200000, 'persen' => 21.4],
                    ['kategori' => 'Tops & Blouses', 'unit_terjual' => 3870, 'omzet' => 978330000, 'persen' => 14.5],
                ],
            ],
        ];
    }

    /**
     * Daftar transaksi selesai terkini untuk audit rekapitulasi.
     */
    private function getRecentCompletedOrders(): array
    {
        return [
            [
                'no_pesanan' => 'FA-ORD-20261116-0942',
                'waktu' => '16 Nov 2026, 10:45',
                'nama_pelanggan' => 'Jessica Laurent',
                'item_ringkasan' => 'Structured Azure Wrap Blazer (S), Bias-Cut Silk Skirt (M)',
                'total_tagihan' => 1034000,
                'metode_pembayaran' => 'BCA Virtual Account',
                'status' => 'Selesai',
            ],
            [
                'no_pesanan' => 'FA-ORD-20261116-0938',
                'waktu' => '16 Nov 2026, 09:20',
                'nama_pelanggan' => 'Raymond Tan',
                'item_ringkasan' => 'Midnight Velvet Evening Gown (M)',
                'total_tagihan' => 1250000,
                'metode_pembayaran' => 'Credit Card (Visa)',
                'status' => 'Selesai',
            ],
            [
                'no_pesanan' => 'FA-ORD-20261115-0912',
                'waktu' => '15 Nov 2026, 18:30',
                'nama_pelanggan' => 'Clara Anindita',
                'item_ringkasan' => 'Draped Poplin Midi Dress (XS), Sage Linen Jumpsuit (L)',
                'total_tagihan' => 648000,
                'metode_pembayaran' => 'QRIS',
                'status' => 'Selesai',
            ],
            [
                'no_pesanan' => 'FA-ORD-20261115-0895',
                'waktu' => '15 Nov 2026, 14:15',
                'nama_pelanggan' => 'Kevin Pratama',
                'item_ringkasan' => 'Tailored Wool Trench Coat (L), Coastal Knit Top (M)',
                'total_tagihan' => 1139000,
                'metode_pembayaran' => 'Mandiri Virtual Account',
                'status' => 'Selesai',
            ],
            [
                'no_pesanan' => 'FA-ORD-20261114-0871',
                'waktu' => '14 Nov 2026, 16:50',
                'nama_pelanggan' => 'Nadya Salsabila',
                'item_ringkasan' => 'Structured Azure Wrap Blazer (M), Wide Leg Palazzo Pants (M)',
                'total_tagihan' => 868000,
                'metode_pembayaran' => 'BCA Virtual Account',
                'status' => 'Selesai',
            ],
            [
                'no_pesanan' => 'FA-ORD-20261114-0860',
                'waktu' => '14 Nov 2026, 11:10',
                'nama_pelanggan' => 'Devina Aurelia',
                'item_ringkasan' => 'Sage Relaxed Linen Jumpsuit (XL), Coastal Knit Top (S)',
                'total_tagihan' => 548000,
                'metode_pembayaran' => 'GoPay / QRIS',
                'status' => 'Selesai',
            ],
        ];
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
     * Fitur Ekspor Excel / Spreadsheet Resmi (.xls / XML Spreadsheet) (Tugas Teknis 2)
     * Menghasilkan berkas spreadsheet Microsoft Excel asli dengan tabel rapi,
     * sel multi-kolom terpisah, styling warna, border, dan format angka/mata uang.
     * Tidak menggunakan format CSV agar tampilan tidak berantakan saat dibuka Owner.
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
        $xml .= '<Column ss:Width="45"/>' . "\n"; // Rank
        $xml .= '<Column ss:Width="230"/>' . "\n"; // Nama Produk
        $xml .= '<Column ss:Width="110"/>' . "\n"; // SKU
        $xml .= '<Column ss:Width="105"/>' . "\n"; // Kategori
        $xml .= '<Column ss:Width="115"/>' . "\n"; // Harga Satuan
        $xml .= '<Column ss:Width="100"/>' . "\n"; // Volume Terjual
        $xml .= '<Column ss:Width="130"/>' . "\n"; // Total Omzet
        $xml .= '<Column ss:Width="85"/>' . "\n"; // Kontribusi
        $xml .= '<Column ss:Width="75"/>' . "\n"; // Sisa Stok
        $xml .= '<Column ss:Width="85"/>' . "\n"; // Status Stok

        // Title & Info
        $xml .= '<Row ss:Height="28"><Cell ss:MergeAcross="9" ss:StyleID="Title"><Data ss:Type="String">FERVENT APPAREL — LAPORAN KEUANGAN &amp; STATISTIK PENJUALAN</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="18"><Cell ss:MergeAcross="9" ss:StyleID="Subtitle"><Data ss:Type="String">Periode: ' . htmlspecialchars($data['periode_label']) . ' (' . htmlspecialchars($data['rentang_tanggal']) . ') | Diunduh: ' . date('d F Y, H:i') . ' WIB</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="10"/>' . "\n";

        // I. REKAPITULASI KEUANGAN
        $xml .= '<Row ss:Height="24"><Cell ss:MergeAcross="9" ss:StyleID="SectionHeader"><Data ss:Type="String">  I. REKAPITULASI KEUANGAN UTAMA</Data></Cell></Row>' . "\n";
        $xml .= '<Row ss:Height="22">' . "\n";
        $xml .= '<Cell ss:MergeAcross="1" ss:StyleID="TableHeader"><Data ss:Type="String">Indikator Metrik</Data></Cell>' . "\n";
        $xml .= '<Cell ss:MergeAcross="2" ss:StyleID="TableHeader"><Data ss:Type="String">Nilai Capaian</Data></Cell>' . "\n";
        $xml .= '<Cell ss:MergeAcross="4" ss:StyleID="TableHeader"><Data ss:Type="String">Keterangan / Catatan</Data></Cell>' . "\n";
        $xml .= '</Row>' . "\n";

        $kpis = [
            ['Total Pendapatan (Gross Revenue)', $data['summary']['total_pendapatan'], 'CurrencyBold', '+' . $data['summary']['persentase_pertumbuhan'] . '% dibandingkan periode sebelumnya'],
            ['Total Transaksi Selesai', $data['summary']['total_pesanan_selesai'], 'Number', '100% Pesanan Lunas & Terverifikasi'],
            ['Total Produk Terjual', $data['summary']['total_produk_terjual'], 'Number', 'Total unit fisik dari seluruh varian SKU'],
            ['Rata-Rata Nilai Pesanan (AOV)', $data['summary']['rata_rata_pesanan'], 'Currency', 'Rata-rata belanja per keranjang pelanggan'],
            ['Estimasi Laba Bersih', $data['summary']['estimasi_laba_bersih'], 'CurrencyBold', 'Estimasi margin laba bersih operasional'],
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
        $xml .= '<Column ss:Width="160"/>' . "\n"; // No Pesanan
        $xml .= '<Column ss:Width="130"/>' . "\n"; // Waktu
        $xml .= '<Column ss:Width="130"/>' . "\n"; // Pelanggan
        $xml .= '<Column ss:Width="280"/>' . "\n"; // Item Ringkasan
        $xml .= '<Column ss:Width="140"/>' . "\n"; // Metode Pembayaran
        $xml .= '<Column ss:Width="120"/>' . "\n"; // Total Tagihan
        $xml .= '<Column ss:Width="90"/>' . "\n";  // Status

        $xml .= '<Row ss:Height="26"><Cell ss:MergeAcross="6" ss:StyleID="Title"><Data ss:Type="String">AUDIT TRANSAKSI SELESAI TERKINI (SAMPLING VERIFIKASI)</Data></Cell></Row>' . "\n";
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
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Fitur Cetak / Export PDF (Tugas Teknis 2)
     * Mengarahkan ke tampilan print stylesheet yang siap dicetak ke PDF secara bersih.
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
