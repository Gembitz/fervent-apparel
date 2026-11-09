<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class VarianSkuController extends Controller
{
    /**
     * Sumber data tiruan (dummy data) untuk kebutuhan frontend
     * tanpa memerlukan koneksi database aktif.
     */
    private function getDummyVariants(): array
    {
        return [
            [
                'id_varian' => 1,
                'produk_id' => 1,
                'nama_produk' => 'Structured Azure Wrap Blazer',
                'sku' => 'FA-BLZ-001-NVY-S',
                'warna' => 'Navy Blue',
                'warna_hex' => '#1B2A4A',
                'ukuran' => 'S',
                'stok_fisik' => 24,
                'harga' => 489000,
                'kategori' => 'Outerwear',
                'updated_at' => '2026-11-09 14:20',
            ],
            [
                'id_varian' => 2,
                'produk_id' => 1,
                'nama_produk' => 'Structured Azure Wrap Blazer',
                'sku' => 'FA-BLZ-001-NVY-M',
                'warna' => 'Navy Blue',
                'warna_hex' => '#1B2A4A',
                'ukuran' => 'M',
                'stok_fisik' => 15,
                'harga' => 489000,
                'kategori' => 'Outerwear',
                'updated_at' => '2026-11-09 11:15',
            ],
            [
                'id_varian' => 3,
                'produk_id' => 1,
                'nama_produk' => 'Structured Azure Wrap Blazer',
                'sku' => 'FA-BLZ-001-AZR-L',
                'warna' => 'Azure Blue',
                'warna_hex' => '#2563EB',
                'ukuran' => 'L',
                'stok_fisik' => 6, // Low stock
                'harga' => 489000,
                'kategori' => 'Outerwear',
                'updated_at' => '2026-11-08 16:45',
            ],
            [
                'id_varian' => 4,
                'produk_id' => 2,
                'nama_produk' => 'Draped Poplin Midi Dress',
                'sku' => 'ST-DRS-002-WHT-XS',
                'warna' => 'Crisp White',
                'warna_hex' => '#F9FAFB',
                'ukuran' => 'XS',
                'stok_fisik' => 0, // Out of stock
                'harga' => 349000,
                'kategori' => 'Dresses',
                'updated_at' => '2026-11-09 09:30',
            ],
            [
                'id_varian' => 5,
                'produk_id' => 2,
                'nama_produk' => 'Draped Poplin Midi Dress',
                'sku' => 'ST-DRS-002-WHT-M',
                'warna' => 'Crisp White',
                'warna_hex' => '#F9FAFB',
                'ukuran' => 'M',
                'stok_fisik' => 32,
                'harga' => 349000,
                'kategori' => 'Dresses',
                'updated_at' => '2026-11-07 13:00',
            ],
            [
                'id_varian' => 6,
                'produk_id' => 3,
                'nama_produk' => 'Bias-Cut Terracotta Silk Skirt',
                'sku' => 'FA-SKR-003-TER-S',
                'warna' => 'Terracotta',
                'warna_hex' => '#DC2626',
                'ukuran' => 'S',
                'stok_fisik' => 8, // Low stock
                'harga' => 545000,
                'kategori' => 'Skirts',
                'updated_at' => '2026-11-09 08:00',
            ],
            [
                'id_varian' => 7,
                'produk_id' => 3,
                'nama_produk' => 'Bias-Cut Terracotta Silk Skirt',
                'sku' => 'FA-SKR-003-TER-M',
                'warna' => 'Terracotta',
                'warna_hex' => '#DC2626',
                'ukuran' => 'M',
                'stok_fisik' => 4, // Low stock
                'harga' => 545000,
                'kategori' => 'Skirts',
                'updated_at' => '2026-11-08 19:10',
            ],
            [
                'id_varian' => 8,
                'produk_id' => 4,
                'nama_produk' => 'Sage Relaxed Linen Jumpsuit',
                'sku' => 'FB-JMP-004-SAG-L',
                'warna' => 'Sage Green',
                'warna_hex' => '#0D9488',
                'ukuran' => 'L',
                'stok_fisik' => 50,
                'harga' => 299000,
                'kategori' => 'Tops & Blouses',
                'updated_at' => '2026-11-06 10:20',
            ],
            [
                'id_varian' => 9,
                'produk_id' => 4,
                'nama_produk' => 'Sage Relaxed Linen Jumpsuit',
                'sku' => 'FB-JMP-004-SAG-XL',
                'warna' => 'Sage Green',
                'warna_hex' => '#0D9488',
                'ukuran' => 'XL',
                'stok_fisik' => 20,
                'harga' => 299000,
                'kategori' => 'Tops & Blouses',
                'updated_at' => '2026-11-05 14:00',
            ],
            [
                'id_varian' => 10,
                'produk_id' => 5,
                'nama_produk' => 'Midnight Velvet Evening Gown',
                'sku' => 'FA-GWN-005-BLK-M',
                'warna' => 'Midnight Black',
                'warna_hex' => '#111827',
                'ukuran' => 'M',
                'stok_fisik' => 0, // Out of stock
                'harga' => 1250000,
                'kategori' => 'Dresses',
                'updated_at' => '2026-11-09 15:00',
            ],
        ];
    }

    /**
     * Daftar produk induk untuk pilihan dropdown tambah varian
     */
    private function getDummyProductsList(): array
    {
        return [
            ['id_produk' => 1, 'nama_produk' => 'Structured Azure Wrap Blazer', 'kode' => 'FA-BLZ-001'],
            ['id_produk' => 2, 'nama_produk' => 'Draped Poplin Midi Dress', 'kode' => 'ST-DRS-002'],
            ['id_produk' => 3, 'nama_produk' => 'Bias-Cut Terracotta Silk Skirt', 'kode' => 'FA-SKR-003'],
            ['id_produk' => 4, 'nama_produk' => 'Sage Relaxed Linen Jumpsuit', 'kode' => 'FB-JMP-004'],
            ['id_produk' => 5, 'nama_produk' => 'Midnight Velvet Evening Gown', 'kode' => 'FA-GWN-005'],
            ['id_produk' => 6, 'nama_produk' => 'Coastal Breeze Knit Top', 'kode' => 'FB-TOP-006'],
            ['id_produk' => 7, 'nama_produk' => 'Tailored Wool Trench Coat', 'kode' => 'ST-OUT-007'],
            ['id_produk' => 8, 'nama_produk' => 'Wide Leg Palazzo Pants', 'kode' => 'FB-PNT-008'],
        ];
    }

    /**
     * Tampilkan halaman utama Pengelolaan Stok & Varian SKU.
     */
    public function index(): View
    {
        $variants = $this->getDummyVariants();
        $products = $this->getDummyProductsList();

        // Hitung statistik
        $totalUnits = array_sum(array_column($variants, 'stok_fisik'));
        $totalSkus = count($variants);
        $lowStockCount = count(array_filter($variants, fn($v) => $v['stok_fisik'] > 0 && $v['stok_fisik'] <= 10));
        $outOfStockCount = count(array_filter($variants, fn($v) => $v['stok_fisik'] <= 0));

        $stats = [
            'total_units' => $totalUnits,
            'total_skus' => $totalSkus,
            'low_stock' => $lowStockCount,
            'out_of_stock' => $outOfStockCount,
        ];

        return view('admin.variants.index', compact('variants', 'products', 'stats'));
    }

    /**
     * Tampilkan form pembuatan varian baru (jika diakses via halaman khusus).
     */
    public function create(): View
    {
        $products = $this->getDummyProductsList();
        return view('admin.variants.create', compact('products'));
    }
}

