<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Tampilkan formulir checkout & pembayaran.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil alamat tersimpan jika user sudah login
        $savedAddresses = [];
        if ($user) {
            $savedAddresses = AlamatPengiriman::where('user_id', $user->id)
                ->orderByDesc('is_utama')
                ->latest('id_alamat')
                ->get();
        }

        // Layanan Pengiriman / Kurir
        $couriers = [
            [
                'id' => 'jne_reg',
                'name' => 'JNE Reguler',
                'service' => 'Layanan Standar Terpercaya',
                'etd' => '2-3 hari kerja',
                'cost' => 18000,
                'badge' => 'POPULER',
            ],
            [
                'id' => 'sicepat',
                'name' => 'SiCepat REG',
                'service' => 'Pengiriman Cepat Aman',
                'etd' => '1-2 hari kerja',
                'cost' => 20000,
                'badge' => 'REKOMENDASI',
            ],
            [
                'id' => 'jnt',
                'name' => 'J&T Express',
                'service' => 'Jangkauan Luas ke Pelosok',
                'etd' => '2-3 hari kerja',
                'cost' => 19000,
                'badge' => null,
            ],
            [
                'id' => 'express',
                'name' => 'JNE YES (Next Day)',
                'service' => 'Tiba Esok Hari Dijamin',
                'etd' => '1 hari kerja',
                'cost' => 35000,
                'badge' => 'KILAT',
            ],
        ];

        // Daftar Metode Pembayaran
        $paymentMethods = [
            'va' => [
                'title' => 'Bank Virtual Account (Verifikasi Otomatis 24 Jam)',
                'description' => 'Tidak perlu upload bukti transfer. Pembayaran dicek otomatis dalam 1 menit.',
                'options' => [
                    [
                        'id' => 'bca_va',
                        'name' => 'BCA Virtual Account',
                        'bank_code' => '014',
                        'prefix' => '8277',
                        'fee' => 0,
                        'logo' => 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg',
                        'badge' => 'BEBAS BIAYA',
                    ],
                    [
                        'id' => 'mandiri_va',
                        'name' => 'Mandiri Virtual Account',
                        'bank_code' => '008',
                        'prefix' => '8870',
                        'fee' => 0,
                        'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg',
                        'badge' => 'BEBAS BIAYA',
                    ],
                    [
                        'id' => 'bni_va',
                        'name' => 'BNI Virtual Account',
                        'bank_code' => '009',
                        'prefix' => '8241',
                        'fee' => 0,
                        'logo' => 'https://upload.wikimedia.org/wikipedia/id/5/55/BNI_logo.svg',
                        'badge' => 'BEBAS BIAYA',
                    ],
                    [
                        'id' => 'bri_va',
                        'name' => 'BRI BRIVA',
                        'bank_code' => '002',
                        'prefix' => '8881',
                        'fee' => 0,
                        'logo' => 'https://upload.wikimedia.org/wikipedia/commons/6/68/BANK_BRI_logo.svg',
                        'badge' => 'BEBAS BIAYA',
                    ],
                    [
                        'id' => 'permata_va',
                        'name' => 'Permata Virtual Account',
                        'bank_code' => '013',
                        'prefix' => '8528',
                        'fee' => 0,
                        'logo' => 'https://upload.wikimedia.org/wikipedia/commons/c/cd/PermataBank_logo.svg',
                        'badge' => 'BEBAS BIAYA',
                    ],
                ],
            ],
            'qris' => [
                'title' => 'QRIS Real-Time (Semua Pembayaran Digital)',
                'description' => 'Scan QRIS menggunakan GoPay, OVO, DANA, ShopeePay, BCA Mobile, Livin, atau semua Mobile Banking.',
                'id' => 'qris',
                'name' => 'QRIS Instant Payment',
                'fee' => 0,
                'badge' => 'INSTAN',
            ],
            'debit' => [
                'title' => 'Kartu Debit / Kartu Kredit Online',
                'description' => 'Pembayaran aman 3D-Secure berstandar enkripsi perbankan 256-bit SSL.',
                'id' => 'debit',
                'name' => 'Kartu Debit / Kredit (Visa, Mastercard, JCB, GPN)',
                'fee' => 0,
                'badge' => 'AMAN 3D-SECURE',
            ],
            'cod' => [
                'title' => 'COD (Cash on Delivery / Bayar di Tempat)',
                'description' => 'Bayar tunai kepada kurir saat paket Anda tiba di depan pintu rumah.',
                'id' => 'cod',
                'name' => 'Bayar di Tempat (COD)',
                'fee' => 0,
                'badge' => 'BAYAR DI TEMPAT',
            ],
        ];

        // Voucher Diskon
        $availableVouchers = [
            [
                'code' => 'FERVENTVIP',
                'name' => 'Diskon Eksklusif Member VIP',
                'type' => 'percent',
                'value' => 15,
                'max_discount' => 100000,
                'min_spend' => 300000,
                'badge' => 'POPULER',
                'description' => 'Diskon 15% hingga Rp 100.000 dengan min. belanja Rp 300.000',
            ],
            [
                'code' => 'GRATISONGKIR',
                'name' => 'Bebas Ongkir Seluruh Indonesia',
                'type' => 'shipping',
                'value' => 20000,
                'max_discount' => 20000,
                'min_spend' => 150000,
                'badge' => 'GRATIS ONGKIR',
                'description' => 'Potongan ongkos kirim Rp 20.000 dengan min. belanja Rp 150.000',
            ],
            [
                'code' => 'NEWLOOK',
                'name' => 'Potongan Langsung Koleksi Baru',
                'type' => 'fixed',
                'value' => 50000,
                'max_discount' => 50000,
                'min_spend' => 250000,
                'badge' => 'HEMAT Rp50RB',
                'description' => 'Potongan langsung Rp 50.000 untuk transaksi min. Rp 250.000',
            ],
            [
                'code' => 'LUXURY10',
                'name' => 'Diskon Spesial Koleksi Luxury',
                'type' => 'percent',
                'value' => 10,
                'max_discount' => 250000,
                'min_spend' => 500000,
                'badge' => 'LUXURY',
                'description' => 'Diskon 10% hingga Rp 250.000 untuk tas & busana mewah',
            ],
        ];

        return view('checkout.index', compact(
            'user',
            'savedAddresses',
            'couriers',
            'paymentMethods',
            'availableVouchers'
        ));
    }

    /**
     * Proses pembuatan pesanan dan transaksi checkout ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items'            => 'required|array|min:1',
            'recipient_name'   => 'required|string|max:100',
            'recipient_phone'  => 'required|string|max:30',
            'shipping_address' => 'required|string',
            'city'             => 'nullable|string|max:100',
            'postal_code'      => 'nullable|string|max:10',
            'courier'          => 'required|string|max:50',
            'shipping_cost'    => 'required|numeric|min:0',
            'payment_method'   => 'required|string|max:50',
            'voucher_code'     => 'nullable|string|max:50',
            'discount_amount'  => 'nullable|numeric|min:0',
            'notes'            => 'nullable|string|max:500',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // Tentukan user: jika sedang login pakai user_id, jika guest gunakan akun user pertama atau buat fallback
                $user = Auth::user();
                if (!$user) {
                    $user = User::where('role', 'pelanggan')->first() ?? User::first();
                }

                $items = $validated['items'];
                $subtotal = 0;

                // Hitung subtotal produk
                foreach ($items as $item) {
                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                    $price = (float) ($item['price'] ?? 0);
                    $subtotal += ($qty * $price);
                }

                $shippingCost = (float) $validated['shipping_cost'];
                $discount = (float) ($validated['discount_amount'] ?? 0);
                $serviceFee = 1000; // Biaya penanganan / asuransi proteksi produk
                $grandTotal = max(0, $subtotal + $shippingCost + $serviceFee - $discount);

                // 1. Buat Header Pesanan di database
                $pesanan = Pesanan::create([
                    'user_id'        => $user?->id ?? 1,
                    'tanggal_pesan'  => now(),
                    'status_pesanan' => ($validated['payment_method'] === 'cod') ? 'diproses' : 'menunggu_pembayaran',
                    'total_tagihan'  => $grandTotal,
                ]);

                // 2. Buat Detail Pesanan (Rincian Barang yang Dipesan)
                foreach ($items as $item) {
                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                    $price = (float) ($item['price'] ?? 0);
                    $subtotalItem = $qty * $price;
                    $productId = (int) ($item['id'] ?? 1);

                    // Cari varian_sku_id yang cocok jika ada, atau fallback ke varian pertama produk
                    $varianId = null;
                    if (!empty($item['size']) || !empty($item['color'])) {
                        $varian = VarianSku::where('produk_id', $productId)
                            ->when(!empty($item['size']), fn($q) => $q->where('ukuran', $item['size']))
                            ->first();
                        $varianId = $varian?->id_varian;
                    }

                    if (!$varianId) {
                        $varianFirst = VarianSku::where('produk_id', $productId)->first();
                        $varianId = $varianFirst?->id_varian ?? VarianSku::first()?->id_varian ?? 1;
                    }

                    DetailPesanan::create([
                        'pesanan_id'     => $pesanan->id_pesanan,
                        'varian_sku_id'  => $varianId,
                        'kuantitas'      => $qty,
                        'subtotal_harga' => $subtotalItem,
                    ]);
                }

                // 3. Buat Catatan Pembayaran
                $statusBayar = ($validated['payment_method'] === 'cod') ? 'pending_cod' : 'unpaid';
                Pembayaran::create([
                    'pesanan_id'   => $pesanan->id_pesanan,
                    'tgl_bayar'    => null,
                    'metode_bayar' => $validated['payment_method'],
                    'jumlah_bayar' => $grandTotal,
                    'status_bayar' => $statusBayar,
                ]);

                // 4. Buat Catatan Pengiriman
                Pengiriman::create([
                    'id_pesanan'        => $pesanan->id_pesanan,
                    'nama_kurir'        => strtoupper($validated['courier']),
                    'ongkos_kirim'      => $shippingCost,
                    'nomor_resi'        => 'FRV' . date('Ymd') . rand(1000, 9999),
                    'status_pengiriman' => 'pending',
                ]);

                // Generate Kode Invoice Estetik
                $invoiceNumber = 'FA-ORD-' . date('Ymd') . '-' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT);

                return response()->json([
                    'success'        => true,
                    'message'        => 'Pesanan berhasil dibuat.',
                    'order_id'       => $pesanan->id_pesanan,
                    'invoice_number' => $invoiceNumber,
                    'redirect_url'   => route('checkout.success', ['id' => $pesanan->id_pesanan]),
                ]);
            });
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pesanan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Tampilkan halaman konfirmasi pembayaran & rincian pesanan berhasil.
     */
    public function success(Request $request, $id = null)
    {
        $pesanan = null;

        if ($id) {
            $pesanan = Pesanan::with([
                'detailPesanan.varianSku.produk',
                'pembayaran',
                'pengiriman',
                'user'
            ])->find($id);
        }

        if (!$pesanan) {
            $pesanan = Pesanan::with([
                'detailPesanan.varianSku.produk',
                'pembayaran',
                'pengiriman',
                'user'
            ])->latest('id_pesanan')->first();
        }

        $invoiceNumber = $pesanan
            ? ('FA-ORD-' . date('Ymd', strtotime($pesanan->tanggal_pesan ?? now())) . '-' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT))
            : ('FA-ORD-' . date('Ymd') . '-0001');

        $metode = $pesanan?->pembayaran?->metode_bayar ?? 'bca_va';

        return view('checkout.success', compact('pesanan', 'invoiceNumber', 'metode'));
    }
}
