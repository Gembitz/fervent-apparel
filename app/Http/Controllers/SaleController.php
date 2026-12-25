<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Menampilkan halaman Flash Sale dengan tier diskon 20%, 40%, 50%, dan 60%,
     * countdown timer real-time, serta bagian klaim voucher toko eksklusif.
     */
    public function index(Request $request): View
    {
        // 1. Ambil produk dari database untuk melengkapi data riil
        $dbProducts = Produk::with(['kategori', 'varianSkus'])
            ->where('status', 'active')
            ->get();

        // 2. Data Kurasi Flash Sale Produk dengan Tier Diskon Khusus: 20%, 40%, 50%, dan 60%
        // Setiap produk terhubung ke ID database riil dan slug detail produk yang valid
        $flashSaleCatalog = [
            // ===== TIER 60% =====
            [
                'id'               => $dbProducts->get(0)?->id_produk ?? 1,
                'name'             => 'Structured Azure Wrap Blazer Haute Edition',
                'slug'             => 'structured-azure-wrap-blazer-' . ($dbProducts->get(0)?->id_produk ?? 1),
                'brand'            => 'FERVENT ATELIER',
                'store_name'       => 'FERVENT ATELIER Official',
                'category'         => 'Outerwear',
                'original_price'   => 1299000,
                'discount_percent' => 60,
                'price'            => 519600,
                'rating'           => 4.9,
                'reviews'          => 184,
                'sold_percent'     => 88,
                'sold_count'       => 44,
                'stock_left'       => 6,
                'image'            => 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#1B2A4A', '#2563EB', '#111827'],
                'sizes'            => ['S', 'M', 'L'],
                'badge'            => 'SUPER DEAL 60%',
            ],
            [
                'id'               => $dbProducts->get(2)?->id_produk ?? 3,
                'name'             => 'Bias-Cut Terracotta Silk Maxi Skirt',
                'slug'             => 'bias-cut-terracotta-silk-skirt-' . ($dbProducts->get(2)?->id_produk ?? 3),
                'brand'            => 'FERVENT ATELIER',
                'store_name'       => 'FERVENT ATELIER Official',
                'category'         => 'Skirts',
                'original_price'   => 950000,
                'discount_percent' => 60,
                'price'            => 380000,
                'rating'           => 5.0,
                'reviews'          => 129,
                'sold_percent'     => 92,
                'sold_count'       => 46,
                'stock_left'       => 4,
                'image'            => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#DC2626', '#1B2A4A', '#8B5A2B'],
                'sizes'            => ['S', 'M'],
                'badge'            => 'CLEARANCE 60%',
            ],

            // ===== TIER 50% =====
            [
                'id'               => $dbProducts->get(1)?->id_produk ?? 2,
                'name'             => 'Draped Poplin Pleated Midi Dress',
                'slug'             => 'draped-poplin-midi-dress-' . ($dbProducts->get(1)?->id_produk ?? 2),
                'brand'            => 'STUDIO 94',
                'store_name'       => 'Studio 94 Contemporary',
                'category'         => 'Dresses',
                'original_price'   => 699000,
                'discount_percent' => 50,
                'price'            => 349500,
                'rating'           => 4.8,
                'reviews'          => 215,
                'sold_percent'     => 75,
                'sold_count'       => 30,
                'stock_left'       => 10,
                'image'            => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#1B2A4A', '#F9FAFB', '#6B7280'],
                'sizes'            => ['XS', 'S', 'M', 'L'],
                'badge'            => 'HALF PRICE 50%',
            ],
            [
                'id'               => $dbProducts->get(6)?->id_produk ?? 7,
                'name'             => 'Tailored Cashmere Wool Trench Coat',
                'slug'             => 'tailored-wool-trench-coat-' . ($dbProducts->get(6)?->id_produk ?? 7),
                'brand'            => 'STUDIO 94',
                'store_name'       => 'Studio 94 Contemporary',
                'category'         => 'Outerwear',
                'original_price'   => 1799000,
                'discount_percent' => 50,
                'price'            => 899500,
                'rating'           => 4.9,
                'reviews'          => 94,
                'sold_percent'     => 68,
                'sold_count'       => 17,
                'stock_left'       => 8,
                'image'            => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#1B2A4A', '#111827', '#8B5A2B'],
                'sizes'            => ['S', 'M', 'L'],
                'badge'            => 'FLASH DEAL 50%',
            ],

            // ===== TIER 40% =====
            [
                'id'               => $dbProducts->get(3)?->id_produk ?? 4,
                'name'             => 'Sage Relaxed Premium Linen Jumpsuit',
                'slug'             => 'sage-relaxed-linen-jumpsuit-' . ($dbProducts->get(3)?->id_produk ?? 4),
                'brand'            => 'FERVENT BASICS',
                'store_name'       => 'FERVENT Basics Everyday',
                'category'         => 'Tops & Blouses',
                'original_price'   => 499000,
                'discount_percent' => 40,
                'price'            => 299400,
                'rating'           => 4.7,
                'reviews'          => 167,
                'sold_percent'     => 64,
                'sold_count'       => 32,
                'stock_left'       => 18,
                'image'            => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#6B7280', '#1B2A4A', '#2563EB'],
                'sizes'            => ['M', 'L', 'XL'],
                'badge'            => 'SAVE 40%',
            ],
            [
                'id'               => $dbProducts->get(7)?->id_produk ?? 8,
                'name'             => 'Wide Leg Crepe Flowing Palazzo Pants',
                'slug'             => 'wide-leg-palazzo-pants-' . ($dbProducts->get(7)?->id_produk ?? 8),
                'brand'            => 'FERVENT BASICS',
                'store_name'       => 'FERVENT Basics Everyday',
                'category'         => 'Pants & Trousers',
                'original_price'   => 549000,
                'discount_percent' => 40,
                'price'            => 329400,
                'rating'           => 4.6,
                'reviews'          => 142,
                'sold_percent'     => 58,
                'sold_count'       => 29,
                'stock_left'       => 21,
                'image'            => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#1B2A4A', '#F9FAFB', '#111827'],
                'sizes'            => ['S', 'M', 'L'],
                'badge'            => 'BEST VALUE 40%',
            ],

            // ===== TIER 20% =====
            [
                'id'               => $dbProducts->get(8)?->id_produk ?? 9,
                'name'             => 'MCM Stark Side Studs Backpack Visetos Luxe',
                'slug'             => 'mcm-stark-side-studs-backpack-in-visetos-black-' . ($dbProducts->get(8)?->id_produk ?? 9),
                'brand'            => 'MCM',
                'store_name'       => 'MCM Luxury Corner',
                'category'         => 'Accessories',
                'original_price'   => 28000000,
                'discount_percent' => 20,
                'price'            => 22400000,
                'rating'           => 4.9,
                'reviews'          => 88,
                'sold_percent'     => 85,
                'sold_count'       => 17,
                'stock_left'       => 3,
                'image'            => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#111827', '#8B5A2B'],
                'sizes'            => ['Medium (40cm)', 'Large (45cm)'],
                'badge'            => 'LUXURY SALE 20%',
            ],
            [
                'id'               => $dbProducts->get(4)?->id_produk ?? 5,
                'name'             => 'Midnight Velvet Floor-Length Evening Gown',
                'slug'             => 'midnight-velvet-evening-gown-' . ($dbProducts->get(4)?->id_produk ?? 5),
                'brand'            => 'FERVENT ATELIER',
                'store_name'       => 'FERVENT ATELIER Official',
                'category'         => 'Dresses',
                'original_price'   => 1550000,
                'discount_percent' => 20,
                'price'            => 1240000,
                'rating'           => 4.9,
                'reviews'          => 76,
                'sold_percent'     => 70,
                'sold_count'       => 14,
                'stock_left'       => 6,
                'image'            => 'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#111827', '#1B2A4A'],
                'sizes'            => ['XS', 'S', 'M'],
                'badge'            => 'LIMITED 20%',
            ],
            [
                'id'               => $dbProducts->get(5)?->id_produk ?? 6,
                'name'             => 'Coastal Breeze Fine Lightweight Knit Top',
                'slug'             => 'coastal-breeze-knit-top-' . ($dbProducts->get(5)?->id_produk ?? 6),
                'brand'            => 'FERVENT BASICS',
                'store_name'       => 'FERVENT Basics Everyday',
                'category'         => 'Tops & Blouses',
                'original_price'   => 250000,
                'discount_percent' => 20,
                'price'            => 200000,
                'rating'           => 4.5,
                'reviews'          => 110,
                'sold_percent'     => 50,
                'sold_count'       => 20,
                'stock_left'       => 20,
                'image'            => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=700&h=933&q=85',
                'colors'           => ['#F9FAFB', '#2563EB'],
                'sizes'            => ['S', 'M', 'L'],
                'badge'            => 'FLASH 20%',
            ],
        ];

        // 3. Filter berdasarkan parameter diskon (hanya boleh 20, 40, 50, 60, atau all)
        $selectedDiscount = $request->query('discount');
        $validDiscounts = [20, 40, 50, 60];

        if ($selectedDiscount && in_array((int) $selectedDiscount, $validDiscounts)) {
            $filteredProducts = array_values(array_filter($flashSaleCatalog, function ($item) use ($selectedDiscount) {
                return (int) $item['discount_percent'] === (int) $selectedDiscount;
            }));
        } else {
            $filteredProducts = $flashSaleCatalog;
            $selectedDiscount = 'all';
        }

        // 4. Hitung jumlah item per tier diskon
        $discountCounts = [
            'all' => count($flashSaleCatalog),
            20    => count(array_filter($flashSaleCatalog, fn($p) => $p['discount_percent'] === 20)),
            40    => count(array_filter($flashSaleCatalog, fn($p) => $p['discount_percent'] === 40)),
            50    => count(array_filter($flashSaleCatalog, fn($p) => $p['discount_percent'] === 50)),
            60    => count(array_filter($flashSaleCatalog, fn($p) => $p['discount_percent'] === 60)),
        ];

        // 5. Daftar Voucher Toko Tertentu (Store Vouchers)
        $storeVouchers = [
            [
                'id'            => 'voucher_atelier_60',
                'code'          => 'ATELIER60',
                'store_name'    => 'FERVENT ATELIER Official',
                'store_logo'    => 'FA',
                'discount_type' => 'percentage',
                'discount_val'  => 60,
                'discount_label'=> 'DISKON 60%',
                'max_discount'  => 'Maks. Rp 150.000',
                'min_spend'     => 250000,
                'min_spend_label'=> 'Min. belanja Rp 250.000',
                'expiry'        => 'Berakhir dalam 3 hari',
                'remaining'     => 14,
                'badge'         => 'TOKO RESMI • TERBATAS',
                'theme'         => 'navy',
                'terms'         => [
                    'Diskon 60% dengan potongan maksimal senilai Rp 150.000.',
                    'Minimal transaksi belanja Rp 250.000 pada FERVENT ATELIER Official.',
                    'Berlaku untuk semua produk busana & blazer haute edition.',
                    'Voucher dapat digunakan untuk 1 kali transaksi per akun pelanggan.',
                    'Dapat digabungkan dengan promo potongan harga Flash Sale.',
                    'Masa berlaku hingga 3 hari ke depan atau selama kuota masih tersedia.',
                ],
            ],
            [
                'id'            => 'voucher_studio_50',
                'code'          => 'STUDIO50',
                'store_name'    => 'Studio 94 Contemporary',
                'store_logo'    => 'S94',
                'discount_type' => 'percentage',
                'discount_val'  => 50,
                'discount_label'=> 'DISKON 50%',
                'max_discount'  => 'Maks. Rp 200.000',
                'min_spend'     => 300000,
                'min_spend_label'=> 'Min. belanja Rp 300.000',
                'expiry'        => 'Berakhir dalam 5 hari',
                'remaining'     => 22,
                'badge'         => 'CONTEMPORARY CHIC',
                'theme'         => 'indigo',
                'terms'         => [
                    'Diskon 50% dengan potongan maksimal senilai Rp 200.000.',
                    'Minimal transaksi belanja Rp 300.000 pada koleksi Studio 94 Contemporary.',
                    'Berlaku untuk seluruh koleksi dress, trench coat, dan pleated skirt.',
                    'Potongan langsung memotong subtotal belanja pada saat checkout.',
                    'Masa berlaku aktif selama 5 hari sejak voucher diklaim.',
                ],
            ],
            [
                'id'            => 'voucher_basics_40',
                'code'          => 'BASICS40',
                'store_name'    => 'FERVENT Basics Everyday',
                'store_logo'    => 'FB',
                'discount_type' => 'percentage',
                'discount_val'  => 40,
                'discount_label'=> 'DISKON 40%',
                'max_discount'  => 'Maks. Rp 100.000',
                'min_spend'     => 150000,
                'min_spend_label'=> 'Min. belanja Rp 150.000',
                'expiry'        => 'Berakhir dalam 7 hari',
                'remaining'     => 45,
                'badge'         => 'ESSENTIAL WEAR',
                'theme'         => 'amber',
                'terms'         => [
                    'Diskon 40% dengan potongan maksimal senilai Rp 100.000.',
                    'Minimal transaksi belanja Rp 150.000 pada FERVENT Basics Everyday.',
                    'Berlaku untuk polo shirt, kemeja flanel, celana chino, dan pakaian kasual.',
                    'Dapat digunakan bersama metode pembayaran COD (Bayar di Tempat) atau Transfer.',
                    'Masa berlaku aktif selama 7 hari.',
                ],
            ],
            [
                'id'            => 'voucher_mcm_20',
                'code'          => 'MCMLUXE20',
                'store_name'    => 'MCM Luxury Corner',
                'store_logo'    => 'MCM',
                'discount_type' => 'percentage',
                'discount_val'  => 20,
                'discount_label'=> 'DISKON 20%',
                'max_discount'  => 'Maks. Rp 1.000.000',
                'min_spend'     => 2000000,
                'min_spend_label'=> 'Min. belanja Rp 2.000.000',
                'expiry'        => 'Berakhir dalam 2 hari',
                'remaining'     => 8,
                'badge'         => 'LUXURY AUTHENTIC',
                'theme'         => 'rose',
                'terms'         => [
                    'Diskon 20% dengan potongan maksimal hingga Rp 1.000.000.',
                    'Minimal transaksi belanja Rp 2.000.000 untuk koleksi MCM Luxury Corner.',
                    'Jaminan 100% keaslian dengan kartu garansi dan sertifikat autentikasi resmi.',
                    'Berlaku untuk produk ransel MCM Park Avenue, tas kulit, dan aksesoris mewah.',
                    'Kuota eksklusif terbatas untuk member resmi FERVENT.',
                ],
            ],
            [
                'id'            => 'voucher_ongkir_free',
                'code'          => 'GRATISONGKIR',
                'store_name'    => 'Official Express Logistics',
                'store_logo'    => 'EXP',
                'discount_type' => 'shipping',
                'discount_val'  => 25000,
                'discount_label'=> 'GRATIS ONGKIR',
                'max_discount'  => 'Potongan Rp 25.000',
                'min_spend'     => 100000,
                'min_spend_label'=> 'Min. belanja Rp 100.000',
                'expiry'        => 'Berlaku sepanjang bulan',
                'remaining'     => 99,
                'badge'         => 'BEBAS ONGKIR NASIONAL',
                'theme'         => 'emerald',
                'terms'         => [
                    'Gratis ongkos kirim dengan subsidi ongkir hingga Rp 25.000.',
                    'Minimal transaksi belanja hanya Rp 100.000 di seluruh toko FERVENT.',
                    'Berlaku untuk semua kurir pengiriman reguler maupun ekspres ke seluruh Indonesia.',
                    'Dapat digabungkan secara bersamaan dengan voucher diskon toko lainnya.',
                    'Dapat digunakan berulang kali selama kuota bulanan masih tersedia.',
                ],
            ],
        ];

        // 6. Data sesi & jadwal Flash Sale Real-time dari Pengaturan Admin (Zona Waktu WIB / Asia/Jakarta)
        $settings = Pengaturan::allWithDefaults();
        $tz = 'Asia/Jakarta';
        $now = Carbon::now($tz);

        $flashSaleEnabled = ($settings['flash_sale_enabled'] ?? '1') === '1';
        $flashSaleTitle = trim((string) ($settings['flash_sale_title'] ?? 'FLASH SALE SPESIAL HARI INI'));
        if ($flashSaleTitle === '') {
            $flashSaleTitle = 'FLASH SALE SPESIAL HARI INI';
        }

        $parseSchedule = static function (?string $raw) use ($tz): ?Carbon {
            $val = trim((string) $raw);
            if ($val === '') {
                return null;
            }
            try {
                return Carbon::parse($val, $tz);
            } catch (\Throwable $e) {
                return null;
            }
        };

        $startAt = $parseSchedule($settings['flash_sale_start_at'] ?? null);
        $endAt = $parseSchedule($settings['flash_sale_end_at'] ?? null);
        $hasCustomSchedule = ($startAt !== null || $endAt !== null);

        if (! $flashSaleEnabled) {
            $saleStatus = 'inactive';
            $targetAt = null;
        } elseif ($startAt && $now->lt($startAt)) {
            $saleStatus = 'upcoming';
            $targetAt = $startAt;
        } elseif ($endAt && $now->gte($endAt)) {
            $saleStatus = 'ended';
            $targetAt = $endAt;
        } else {
            $saleStatus = 'active';
            $targetAt = $endAt ?? $now->copy()->addHours(6)->addMinutes(42)->addSeconds(18);
        }

        $flashSaleSession = [
            'title'               => $flashSaleTitle,
            'subtitle'            => 'Penawaran kilat diskon terbatas 20%, 40%, 50%, dan 60%. Stok bergerak sangat cepat!',
            'status'              => $saleStatus,
            'enabled'             => $flashSaleEnabled,
            'has_custom_schedule' => $hasCustomSchedule,
            'starts_at'           => $startAt?->toIso8601String(),
            'ends_at'             => ($endAt ?? $targetAt)?->toIso8601String(),
            'start_label'         => $startAt ? $startAt->format('d M Y, H:i') . ' WIB' : null,
            'end_label'           => $endAt ? $endAt->format('d M Y, H:i') . ' WIB' : null,
            'target_timestamp_ms' => $targetAt ? ($targetAt->getTimestamp() * 1000) : null,
            'end_timestamp_ms'    => $endAt ? ($endAt->getTimestamp() * 1000) : null,
            'server_now_ms'       => $now->getTimestamp() * 1000,
            'total_items'         => count($flashSaleCatalog),
        ];

        return view('sale.index', compact(
            'filteredProducts',
            'flashSaleCatalog',
            'selectedDiscount',
            'discountCounts',
            'storeVouchers',
            'flashSaleSession'
        ));
    }
}
