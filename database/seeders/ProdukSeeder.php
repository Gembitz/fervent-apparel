<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'kategori' => 'Dresses',
                'nama_produk' => 'Structured Azure Wrap Blazer',
                'brand' => 'FERVENT ATELIER',
                'sku' => 'FA-BLZ-001',
                'deskripsi' => 'Blazer berstruktur warna azure dengan potongan wrap-front modern. Dirancang untuk transisi mulus dari agenda kantor hingga acara malam.',
                'harga_dasar' => 489000,
                'harga_coret' => 699000,
                'diskon' => 30,
                'rating' => 4.9,
                'badge' => 'TRENDING',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 12],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 18],
                    ['ukuran' => 'L', 'warna' => '#2563EB', 'stok_fisik' => 10],
                ],
            ],
            [
                'kategori' => 'Dresses',
                'nama_produk' => 'Draped Poplin Midi Dress',
                'brand' => 'STUDIO 94',
                'sku' => 'FA-DRS-002',
                'deskripsi' => 'Midi dress elegan berbahan katun poplin premium dengan detail lipatan drape di bagian depan untuk siluet ringan namun tegas.',
                'harga_dasar' => 349000,
                'harga_coret' => null,
                'diskon' => 0,
                'rating' => 4.8,
                'badge' => 'NEW',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'XS', 'warna' => '#1B2A4A', 'stok_fisik' => 8],
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 15],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 14],
                    ['ukuran' => 'L', 'warna' => '#1B2A4A', 'stok_fisik' => 9],
                ],
            ],
            [
                'kategori' => 'Skirts',
                'nama_produk' => 'Bias-Cut Terracotta Silk Skirt',
                'brand' => 'FERVENT ATELIER',
                'sku' => 'FA-SKT-003',
                'deskripsi' => 'Rok berpotongan bias-cut dari material silk halus dengan nuansa terracotta hangat yang jatuh mengikuti gerak tubuh secara natural.',
                'harga_dasar' => 545000,
                'harga_coret' => 780000,
                'diskon' => 30,
                'rating' => 5.0,
                'badge' => 'SALE',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'S', 'warna' => '#DC2626', 'stok_fisik' => 7],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 11],
                ],
            ],
            [
                'kategori' => 'Tops & Blouses',
                'nama_produk' => 'Sage Relaxed Linen Jumpsuit',
                'brand' => 'FERVENT BASICS',
                'sku' => 'FA-TOP-004',
                'deskripsi' => 'Jumpsuit linen berpotongan relaxed dalam rona sage lembut yang sejuk dipakai sepanjang hari untuk gaya kasual berkelas.',
                'harga_dasar' => 299000,
                'harga_coret' => null,
                'diskon' => 0,
                'rating' => 4.7,
                'badge' => null,
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'M', 'warna' => '#6B7280', 'stok_fisik' => 16],
                    ['ukuran' => 'L', 'warna' => '#1B2A4A', 'stok_fisik' => 12],
                    ['ukuran' => 'XL', 'warna' => '#1B2A4A', 'stok_fisik' => 6],
                ],
            ],
            [
                'kategori' => 'Dresses',
                'nama_produk' => 'Midnight Velvet Evening Gown',
                'brand' => 'FERVENT ATELIER',
                'sku' => 'FA-GWN-005',
                'deskripsi' => 'Gaun malam floor-length berbahan beludru midnight pekat dengan potongan bahu anggun dan ekor halus yang memukau.',
                'harga_dasar' => 1250000,
                'harga_coret' => null,
                'diskon' => 0,
                'rating' => 4.9,
                'badge' => 'LIMITED EDITION',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'XS', 'warna' => '#111827', 'stok_fisik' => 4],
                    ['ukuran' => 'S', 'warna' => '#111827', 'stok_fisik' => 6],
                    ['ukuran' => 'M', 'warna' => '#111827', 'stok_fisik' => 5],
                ],
            ],
            [
                'kategori' => 'Tops & Blouses',
                'nama_produk' => 'Coastal Breeze Knit Top',
                'brand' => 'FERVENT BASICS',
                'sku' => 'FA-KNT-006',
                'deskripsi' => 'Atasan rajut ringan berbahan campuran katun lembut dan bernapas, ideal untuk gaya harian maupun liburan akhir pekan.',
                'harga_dasar' => 199000,
                'harga_coret' => 299000,
                'diskon' => 33,
                'rating' => 4.5,
                'badge' => 'SALE',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'S', 'warna' => '#F9FAFB', 'stok_fisik' => 20],
                    ['ukuran' => 'M', 'warna' => '#F9FAFB', 'stok_fisik' => 25],
                    ['ukuran' => 'L', 'warna' => '#2563EB', 'stok_fisik' => 14],
                ],
            ],
            [
                'kategori' => 'Outerwear',
                'nama_produk' => 'Tailored Wool Trench Coat',
                'brand' => 'STUDIO 94',
                'sku' => 'FA-OUT-007',
                'deskripsi' => 'Trench coat berpotongan tailored dengan campuran wool premium, kerah klasik tegas, dan ikat pinggang yang mempertegas siluet.',
                'harga_dasar' => 899000,
                'harga_coret' => null,
                'diskon' => 0,
                'rating' => 4.8,
                'badge' => 'TRENDING',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 7],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 10],
                    ['ukuran' => 'L', 'warna' => '#111827', 'stok_fisik' => 8],
                ],
            ],
            [
                'kategori' => 'Pants & Trousers',
                'nama_produk' => 'Wide Leg Palazzo Pants',
                'brand' => 'FERVENT BASICS',
                'sku' => 'FA-PNT-008',
                'deskripsi' => 'Celana palazzo wide-leg dengan bahan crepe ringan berjatuhan elegan yang memberikan kenyamanan maksimal sekaligus siluet jenjang.',
                'harga_dasar' => 329000,
                'harga_coret' => null,
                'diskon' => 0,
                'rating' => 4.6,
                'badge' => 'FAST DELIVERY',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',
                'varian' => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 15],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 22],
                    ['ukuran' => 'L', 'warna' => '#F9FAFB', 'stok_fisik' => 11],
                ],
            ],
            [
                'kategori' => 'Accessories',
                'nama_produk' => 'MCM Stark Side Studs Backpack in Visetos Black',
                'brand' => 'MCM',
                'sku' => 'MCM-STK-4239575',
                'deskripsi' => 'Ransel Stark ikonik dari MCM dibuat dari kanvas berlapis Visetos legendaris dengan motif monogram khas dan aksen stud logam di bagian samping. Menghadirkan siluet mewah kontemporer yang memadukan fungsi utilitas dan estetika streetwear high-end. Dilengkapi kompartemen laptop berlapis busa empuk, saku depan beritsleting, saku samping ganda, tali bahu empuk yang dapat disesuaikan, serta aksen perangkat keras gunmetal dan emas antik.',
                'harga_dasar' => 22450000,
                'harga_coret' => 26400000,
                'diskon' => 15,
                'rating' => 4.9,
                'badge' => 'EXCLUSIVE',
                'status' => 'active',
                'gambar' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1000&q=80',
                'varian' => [
                    ['ukuran' => 'Small (33cm)', 'warna' => '#111827', 'stok_fisik' => 5],
                    ['ukuran' => 'Medium (40cm)', 'warna' => '#111827', 'stok_fisik' => 8],
                    ['ukuran' => 'Medium (40cm)', 'warna' => '#8B5A2B', 'stok_fisik' => 4],
                    ['ukuran' => 'Large (45cm)', 'warna' => '#111827', 'stok_fisik' => 3],
                ],
            ],
        ];

        foreach ($products as $item) {
            $kategori = Kategori::firstOrCreate(['nama_kategori' => $item['kategori']]);

            $produk = Produk::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'kategori_id' => $kategori->id_kategori,
                    'nama_produk' => $item['nama_produk'],
                    'brand' => $item['brand'],
                    'deskripsi' => $item['deskripsi'],
                    'harga_dasar' => $item['harga_dasar'],
                    'harga_coret' => $item['harga_coret'],
                    'diskon' => $item['diskon'],
                    'rating' => $item['rating'],
                    'badge' => $item['badge'],
                    'status' => $item['status'],
                    'gambar' => $item['gambar'],
                ]
            );

            foreach ($item['varian'] as $v) {
                $produk->varianSkus()->updateOrCreate(
                    [
                        'ukuran' => $v['ukuran'],
                        'warna' => $v['warna'],
                    ],
                    [
                        'stok_fisik' => $v['stok_fisik'],
                    ]
                );
            }
        }
    }
}

