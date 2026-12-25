<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\VarianSku;
use Illuminate\Database\Seeder;

class MenProductSeeder extends Seeder
{
    /**
     * Run the database seeds for Men's Collection.
     */
    public function run(): void
    {
        $kategoriKemejaMen = Kategori::updateOrCreate(
            ['nama_kategori' => 'Kemeja Men'],
            [
                'slug'        => 'kemeja-men',
                'gender'      => 'men',
                'trend_style' => 'Tailored Masculine / Smart Casual',
                'bahan'       => 'Oxford Cotton / Flannel',
            ]
        );
        $kategoriBlazerMen = Kategori::updateOrCreate(
            ['nama_kategori' => 'Blazer Men'],
            [
                'slug'        => 'blazer-men',
                'gender'      => 'men',
                'trend_style' => 'Old Money / Tailored Masculine',
                'bahan'       => 'Wool Blend',
            ]
        );
        $kategoriCelanaMen = Kategori::updateOrCreate(
            ['nama_kategori' => 'Celana Men'],
            [
                'slug'        => 'celana-men',
                'gender'      => 'men',
                'trend_style' => 'Smart Casual / Streetwear',
                'bahan'       => 'Twill Chino / Selvedge Denim',
            ]
        );
        $kategoriKaosMen = Kategori::updateOrCreate(
            ['nama_kategori' => 'Kaos & Polo Men'],
            [
                'slug'        => 'kaos-polo-men',
                'gender'      => 'men',
                'trend_style' => 'Streetwear / Smart Casual',
                'bahan'       => 'Pique Cotton / Heavy Combed Cotton',
            ]
        );
        $kategoriOuterwearMen = Kategori::updateOrCreate(
            ['nama_kategori' => 'Outerwear Men'],
            [
                'slug'        => 'outerwear-men',
                'gender'      => 'men',
                'trend_style' => 'Streetwear / Workwear',
                'bahan'       => 'Corduroy / Water-Repellent Nylon',
            ]
        );

        $skuCategoryMap = [
            'FRV-MEN-001' => $kategoriKemejaMen->id_kategori,
            'FRV-MEN-002' => $kategoriBlazerMen->id_kategori,
            'FRV-MEN-003' => $kategoriCelanaMen->id_kategori,
            'FRV-MEN-004' => $kategoriKaosMen->id_kategori,
            'FRV-MEN-005' => $kategoriOuterwearMen->id_kategori,
            'FRV-MEN-006' => $kategoriKaosMen->id_kategori,
            'FRV-MEN-007' => $kategoriKemejaMen->id_kategori,
            'FRV-MEN-008' => $kategoriCelanaMen->id_kategori,
        ];

        $menProducts = [
            [
                'sku'           => 'FRV-MEN-001',
                'nama_produk'   => 'Kemeja Oxford Premium Slim Fit',
                'brand'         => 'FERVENT MEN',
                'deskripsi'     => 'Kemeja Oxford esensial pria berbahan 100% katun oxford tenun premium. Didesain dengan kerah button-down berstruktur tegas dan potongan slim fit yang memberikan kenyamanan maksimal untuk busana kerja maupun kasual akhir pekan.',
                'harga_dasar'   => 349000,
                'harga_coret'   => 499000,
                'diskon'        => 30,
                'rating'        => 4.8,
                'badge'         => 'SALE',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 12],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 20],
                    ['ukuran' => 'L', 'warna' => '#FFFFFF', 'stok_fisik' => 15],
                    ['ukuran' => 'XL', 'warna' => '#94A3B8', 'stok_fisik' => 10],
                    ['ukuran' => 'XXL', 'warna' => '#374151', 'stok_fisik' => 8],
                ]
            ],
            [
                'sku'           => 'FRV-MEN-002',
                'nama_produk'   => 'Blazer Structured Modern Fit',
                'brand'         => 'FERVENT MEN',
                'deskripsi'     => 'Blazer pria berstruktur modern dengan konstruksi bahu ringan khas tailoring Eropa. Menggunakan material wool-blend premium yang jatuh rapi tanpa mudah kusut, dilengkapi lapel notched klasik dan saku flap fungsional.',
                'harga_dasar'   => 879000,
                'harga_coret'   => 1299000,
                'diskon'        => 32,
                'rating'        => 4.9,
                'badge'         => 'TRENDING',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => 'S', 'warna' => '#1E1E1E', 'stok_fisik' => 8],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 14],
                    ['ukuran' => 'L', 'warna' => '#4B5563', 'stok_fisik' => 10],
                    ['ukuran' => 'XL', 'warna' => '#1B2A4A', 'stok_fisik' => 6],
                ]
            ],
            [
                'sku'           => 'FRV-MEN-003',
                'nama_produk'   => 'Celana Chino Tapered Fit',
                'brand'         => 'FERVENT MEN',
                'deskripsi'     => 'Celana chino pria berpotongan tapered fit yang ramping dari pinggul hingga pergelangan kaki. Dibuat dari kain katun stretch twill elastis yang mengikuti pergerakan tubuh aktif sepanjang hari dengan ketahanan serat tinggi.',
                'harga_dasar'   => 429000,
                'harga_coret'   => null,
                'diskon'        => null,
                'rating'        => 4.7,
                'badge'         => 'NEW',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => '28', 'warna' => '#78716C', 'stok_fisik' => 10],
                    ['ukuran' => '30', 'warna' => '#1E1E1E', 'stok_fisik' => 16],
                    ['ukuran' => '32', 'warna' => '#F5F5DC', 'stok_fisik' => 18],
                    ['ukuran' => '34', 'warna' => '#374151', 'stok_fisik' => 12],
                    ['ukuran' => '36', 'warna' => '#78716C', 'stok_fisik' => 8],
                ]
            ],
            [
                'sku'           => 'FRV-MEN-004',
                'nama_produk'   => 'Polo Shirt Pique Essential',
                'brand'         => 'FERVENT SPORT',
                'deskripsi'     => 'Kaos polo esensial berbahan katun pique double-knit bertekstur sarang lebah yang bernapas dan menyerap keringat optimal. Dilengkapi kerah rajut anti-melar dan plaket dua kancing mutiara berlogo FERVENT.',
                'harga_dasar'   => 259000,
                'harga_coret'   => 329000,
                'diskon'        => 21,
                'rating'        => 4.6,
                'badge'         => 'SALE',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => 'S', 'warna' => '#1B2A4A', 'stok_fisik' => 15],
                    ['ukuran' => 'M', 'warna' => '#DC2626', 'stok_fisik' => 22],
                    ['ukuran' => 'L', 'warna' => '#059669', 'stok_fisik' => 18],
                    ['ukuran' => 'XL', 'warna' => '#FFFFFF', 'stok_fisik' => 14],
                    ['ukuran' => 'XXL', 'warna' => '#1B2A4A', 'stok_fisik' => 9],
                ]
            ],
            [
                'sku'           => 'FRV-MEN-005',
                'nama_produk'   => 'Jaket Bomber Utility Reversible',
                'brand'         => 'FERVENT OUTERWEAR',
                'deskripsi'     => 'Jaket bomber multifungsi pria dengan kemampuan dua sisi pemakaian (reversible). Lapisan luar tahan gerimis angin (windproof water-repellent) dan lapisan dalam bermotif quilted hangat berkarakter tangguh.',
                'harga_dasar'   => 749000,
                'harga_coret'   => null,
                'diskon'        => null,
                'rating'        => 4.8,
                'badge'         => 'NEW',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => 'S', 'warna' => '#1E1E1E', 'stok_fisik' => 7],
                    ['ukuran' => 'M', 'warna' => '#78350F', 'stok_fisik' => 11],
                    ['ukuran' => 'L', 'warna' => '#1B2A4A', 'stok_fisik' => 10],
                    ['ukuran' => 'XL', 'warna' => '#1E1E1E', 'stok_fisik' => 5],
                ]
            ],
            [
                'sku'           => 'FRV-MEN-006',
                'nama_produk'   => 'Kaos Oversize Editorial Print',
                'brand'         => 'FERVENT STUDIO',
                'deskripsi'     => 'Kaos streetwear pria berpotongan drop-shoulder oversize. Dibuat dari kain katun combed 20s heavy-cotton 220 GSM tebal dan kokoh dengan grafis tipografi editorial minimalis di dada dan punggung.',
                'harga_dasar'   => 199000,
                'harga_coret'   => null,
                'diskon'        => null,
                'rating'        => 4.5,
                'badge'         => 'FAST DELIVERY',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => 'S', 'warna' => '#FFFFFF', 'stok_fisik' => 20],
                    ['ukuran' => 'M', 'warna' => '#1E1E1E', 'stok_fisik' => 25],
                    ['ukuran' => 'L', 'warna' => '#94A3B8', 'stok_fisik' => 18],
                    ['ukuran' => 'XL', 'warna' => '#FFFFFF', 'stok_fisik' => 12],
                ]
            ],
            [
                'sku'           => 'FRV-MEN-007',
                'nama_produk'   => 'Kemeja Flannel Lumber Premium',
                'brand'         => 'FERVENT MEN',
                'deskripsi'     => 'Kemeja flanel pria bermotif kotak klasik dengan teknik brushed cotton lembut ganda di kedua sisi. Memberikan kehangatan sempurna saat cuaca dingin sekaligus gaya layering kasual yang maskulin.',
                'harga_dasar'   => 389000,
                'harga_coret'   => 519000,
                'diskon'        => 25,
                'rating'        => 4.7,
                'badge'         => 'SALE',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1608234807905-4466023792f5?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => 'S', 'warna' => '#DC2626', 'stok_fisik' => 10],
                    ['ukuran' => 'M', 'warna' => '#1B2A4A', 'stok_fisik' => 15],
                    ['ukuran' => 'L', 'warna' => '#78350F', 'stok_fisik' => 14],
                    ['ukuran' => 'XL', 'warna' => '#DC2626', 'stok_fisik' => 8],
                ]
            ],
            [
                'sku'           => 'FRV-MEN-008',
                'nama_produk'   => 'Celana Denim Slim Raw Edge',
                'brand'         => 'FERVENT DENIM',
                'deskripsi'     => 'Celana jeans pria berbahan selvedge denim 13.5 oz murni berkualitas tinggi. Potongan slim fit tegas dengan aksen jahitan kontras dan finishing raw look yang akan membentuk karakter pudar alami seiring pemakaian.',
                'harga_dasar'   => 499000,
                'harga_coret'   => null,
                'diskon'        => null,
                'rating'        => 4.8,
                'badge'         => 'TRENDING',
                'status'        => 'active',
                'gambar'        => 'https://images.unsplash.com/photo-1542272604-780c96856592?auto=format&fit=crop&w=800&q=80',
                'variants'      => [
                    ['ukuran' => '29', 'warna' => '#1B2A4A', 'stok_fisik' => 8],
                    ['ukuran' => '30', 'warna' => '#1B2A4A', 'stok_fisik' => 14],
                    ['ukuran' => '32', 'warna' => '#1E1E1E', 'stok_fisik' => 16],
                    ['ukuran' => '34', 'warna' => '#1B2A4A', 'stok_fisik' => 10],
                ]
            ],
        ];

        foreach ($menProducts as $data) {
            $variants = $data['variants'] ?? [];
            unset($data['variants']);

            $data['kategori_id'] = $skuCategoryMap[$data['sku']] ?? $kategoriKemejaMen->id_kategori;

            $product = Produk::updateOrCreate(
                ['sku' => $data['sku']],
                $data
            );

            foreach ($variants as $var) {
                VarianSku::firstOrCreate(
                    [
                        'produk_id' => $product->id_produk,
                        'ukuran'    => $var['ukuran'],
                        'warna'     => $var['warna'],
                    ],
                    [
                        'stok_fisik' => $var['stok_fisik'],
                    ]
                );
            }
        }
    }
}
