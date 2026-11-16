<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\VarianSku;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $dresses = Kategori::where('nama_kategori', 'Dresses')->first();
        $tops = Kategori::where('nama_kategori', 'Tops & Blouses')->first();
        $outerwear = Kategori::where('nama_kategori', 'Outerwear')->first();
        $pants = Kategori::where('nama_kategori', 'Pants & Trousers')->first();
        $skirts = Kategori::where('nama_kategori', 'Skirts')->first();

        $items = [
            [
                'kategori_id' => $outerwear?->id_kategori ?? 3,
                'nama_produk' => 'Structured Azure Wrap Blazer',
                'brand' => 'FERVENT ATELIER',
                'sku' => 'FRV-BLZ-001',
                'deskripsi' => 'A beautifully structured blazer in azure blue with wrap-front detailing. Perfect for office-to-evening transitions.',
                'harga_dasar' => 489000,
                'harga_coret' => 699000,
                'diskon' => 30,
                'rating' => 4.9,
                'badge' => 'TRENDING',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 15],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 20],
                    ['ukuran' => 'L', 'warna' => '#2563EB', 'stok_fisik' => 12],
                ]
            ],
            [
                'kategori_id' => $dresses?->id_kategori ?? 1,
                'nama_produk' => 'Draped Poplin Midi Dress',
                'brand' => 'STUDIO 94',
                'sku' => 'FRV-DRS-002',
                'deskripsi' => 'Effortlessly elegant midi dress in crisp poplin fabric with draped front detail.',
                'harga_dasar' => 349000,
                'harga_coret' => null,
                'diskon' => null,
                'rating' => 4.8,
                'badge' => 'NEW',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 25],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 30],
                    ['ukuran' => 'L', 'warna' => '#111827', 'stok_fisik' => 18],
                ]
            ],
            [
                'kategori_id' => $skirts?->id_kategori ?? 5,
                'nama_produk' => 'Bias-Cut Terracotta Silk Skirt',
                'brand' => 'FERVENT ATELIER',
                'sku' => 'FRV-SKT-003',
                'deskripsi' => 'Luxurious silk skirt with a flattering bias cut in warm terracotta.',
                'harga_dasar' => 545000,
                'harga_coret' => 780000,
                'diskon' => 30,
                'rating' => 5.0,
                'badge' => 'SALE',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'S', 'warna' => '#DC2626', 'stok_fisik' => 10],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 15],
                ]
            ],
            [
                'kategori_id' => $tops?->id_kategori ?? 2,
                'nama_produk' => 'Sage Relaxed Linen Jumpsuit',
                'brand' => 'FERVENT BASICS',
                'sku' => 'FRV-TOP-004',
                'deskripsi' => 'Relaxed-fit linen jumpsuit in calming sage green. Weekend-ready comfort.',
                'harga_dasar' => 299000,
                'harga_coret' => null,
                'diskon' => null,
                'rating' => 4.7,
                'badge' => null,
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'M', 'warna' => '#6B7280', 'stok_fisik' => 14],
                    ['ukuran' => 'L', 'warna' => '#1B2A4A', 'stok_fisik' => 8],
                ]
            ],
            [
                'kategori_id' => $dresses?->id_kategori ?? 1,
                'nama_produk' => 'Midnight Velvet Evening Gown',
                'brand' => 'FERVENT ATELIER',
                'sku' => 'FRV-DRS-005',
                'deskripsi' => 'Show-stopping velvet gown in deepest midnight. Floor-length with subtle train.',
                'harga_dasar' => 1250000,
                'harga_coret' => null,
                'diskon' => null,
                'rating' => 4.9,
                'badge' => 'NEW',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'S', 'warna' => '#111827', 'stok_fisik' => 5],
                    ['ukuran' => 'M', 'warna' => '#111827', 'stok_fisik' => 7],
                ]
            ],
            [
                'kategori_id' => $tops?->id_kategori ?? 2,
                'nama_produk' => 'Coastal Breeze Knit Top',
                'brand' => 'FERVENT BASICS',
                'sku' => 'FRV-TOP-006',
                'deskripsi' => 'Lightweight knit top in soft cotton blend. Perfect for coastal getaways.',
                'harga_dasar' => 199000,
                'harga_coret' => 299000,
                'diskon' => 33,
                'rating' => 4.5,
                'badge' => 'SALE',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'S', 'warna' => '#FFFFFF', 'stok_fisik' => 20],
                    ['ukuran' => 'M', 'warna' => '#2563EB', 'stok_fisik' => 25],
                    ['ukuran' => 'L', 'warna' => '#F3F4F6', 'stok_fisik' => 15],
                ]
            ],
            [
                'kategori_id' => $outerwear?->id_kategori ?? 3,
                'nama_produk' => 'Tailored Wool Trench Coat',
                'brand' => 'STUDIO 94',
                'sku' => 'FRV-OUT-007',
                'deskripsi' => 'Impeccably tailored trench coat in premium wool blend.',
                'harga_dasar' => 899000,
                'harga_coret' => null,
                'diskon' => null,
                'rating' => 4.8,
                'badge' => 'TRENDING',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'S', 'warna' => '#78716C', 'stok_fisik' => 8],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 12],
                    ['ukuran' => 'L', 'warna' => '#78716C', 'stok_fisik' => 6],
                ]
            ],
            [
                'kategori_id' => $pants?->id_kategori ?? 4,
                'nama_produk' => 'Wide Leg Palazzo Pants',
                'brand' => 'FERVENT BASICS',
                'sku' => 'FRV-PNT-008',
                'deskripsi' => 'Flowy palazzo pants with a flattering wide-leg silhouette.',
                'harga_dasar' => 329000,
                'harga_coret' => null,
                'diskon' => null,
                'rating' => 4.6,
                'badge' => 'FAST DELIVERY',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',
                'variants' => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 18],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 22],
                    ['ukuran' => 'L', 'warna' => '#F9FAFB', 'stok_fisik' => 14],
                ]
            ],
        ];

        foreach ($items as $itemData) {
            $variants = $itemData['variants'] ?? [];
            unset($itemData['variants']);

            $product = Produk::updateOrCreate(
                ['sku' => $itemData['sku']],
                $itemData
            );

            foreach ($variants as $var) {
                VarianSku::firstOrCreate(
                    [
                        'produk_id' => $product->id_produk,
                        'ukuran' => $var['ukuran'],
                        'warna' => $var['warna'],
                    ],
                    [
                        'stok_fisik' => $var['stok_fisik'],
                    ]
                );
            }
        }
    }
}

