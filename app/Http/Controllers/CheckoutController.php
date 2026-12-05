<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use App\Models\DetailPesanan;
use App\Models\Keranjang;
use App\Models\Pembayaran;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use App\Services\MidtransService;
use App\Services\RewardPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }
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
            'use_points'       => 'nullable|boolean',
            'points_used'      => 'nullable|integer|min:0',
            'notes'            => 'nullable|string|max:500',
            'address_id'       => 'nullable|integer',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                // Tentukan user: jika sedang login pakai user_id
                $user = Auth::user();
                if (!$user) {
                    $user = User::where('role', 'pelanggan')->first() ?? User::first();
                }

                $items = $validated['items'];
                $subtotal = 0;
                $midtransItems = [];

                // Hitung subtotal produk menggunakan integer Rupiah presisi agar cocok 100% dengan Midtrans
                foreach ($items as $item) {
                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                    $price = max(0, (int) round((float) ($item['price'] ?? 0)));
                    $subtotal += ($qty * $price);

                    $midtransItems[] = [
                        'id'       => (string) ($item['id'] ?? 'PROD'),
                        'price'    => $price,
                        'quantity' => $qty,
                        'name'     => mb_substr((string) ($item['name'] ?? 'Produk Fervent'), 0, 50),
                    ];
                }

                $shippingCost = max(0, (int) round((float) $validated['shipping_cost']));
                $rawDiscount = max(0, (int) round((float) ($validated['discount_amount'] ?? 0)));
                $discount = min($rawDiscount, $subtotal + $shippingCost);
                $totalBeforePoints = max(0, $subtotal + $shippingCost - $discount);

                // Pemakaian Poin Belanja (1 Poin = Rp1)
                $pointsToRedeem = 0;
                $pointsDiscount = 0;
                $requestedPoints = (int) ($validated['points_used'] ?? 0);
                if ($request->boolean('use_points') || $requestedPoints > 0) {
                    if (! Auth::check() || ! $user) {
                        throw new \RuntimeException('Silakan login terlebih dahulu untuk menggunakan Poin Belanja.');
                    }

                    $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();
                    $availablePoints = (int) $lockedUser->poin_reward;

                    if ($requestedPoints === 0 && $request->boolean('use_points')) {
                        $requestedPoints = min($availablePoints, $totalBeforePoints);
                    }

                    if ($requestedPoints > $availablePoints) {
                        throw new \RuntimeException("Saldo Poin Belanja Anda tidak mencukupi (tersedia {$availablePoints} poin).");
                    }

                    $pointsToRedeem = min($requestedPoints, $totalBeforePoints);
                    $pointsDiscount = $pointsToRedeem * RewardPointService::POINT_VALUE_IDR;
                }

                $grandTotal = max(0, $totalBeforePoints - $pointsDiscount);

                // Tambahkan ongkos kirim & diskon ke rincian item Midtrans (total item_details === gross_amount)
                if ($shippingCost > 0) {
                    $midtransItems[] = [
                        'id'       => 'SHIPPING',
                        'price'    => $shippingCost,
                        'quantity' => 1,
                        'name'     => 'Ongkos Kirim (' . strtoupper($validated['courier']) . ')',
                    ];
                }

                if ($discount > 0) {
                    $midtransItems[] = [
                        'id'       => 'DISCOUNT',
                        'price'    => -$discount,
                        'quantity' => 1,
                        'name'     => 'Potongan Diskon Voucher',
                    ];
                }

                if ($pointsDiscount > 0) {
                    $midtransItems[] = [
                        'id'       => 'DISCOUNT_POINTS',
                        'price'    => -$pointsDiscount,
                        'quantity' => 1,
                        'name'     => 'Potongan Poin Belanja (' . number_format($pointsToRedeem, 0, ',', '.') . ' Poin)',
                    ];
                }

                // Kode unik pesanan resmi untuk database dan Midtrans
                $kodePesanan = 'FRV-' . date('YmdHis') . '-' . strtoupper(Str::random(4));
                $paidFullyWithPoints = ($grandTotal === 0 && $pointsToRedeem > 0);
                $chosenMethod = $paidFullyWithPoints ? 'poin_belanja' : $validated['payment_method'];

                // 1. Buat Header Pesanan di database
                $pesanan = Pesanan::create([
                    'user_id'                   => $user?->id ?? 1,
                    'alamat_pengiriman_id'      => $validated['address_id'] ?? null,
                    'kode_pesanan'              => $kodePesanan,
                    'tanggal_pesan'             => now(),
                    'status_pesanan'            => ($paidFullyWithPoints || $chosenMethod === 'cod') ? 'diproses' : 'pending',
                    'total_tagihan'             => $grandTotal,
                    'poin_digunakan'            => $pointsToRedeem,
                    'potongan_poin'             => $pointsDiscount,
                    'metode_pembayaran_dipilih' => $chosenMethod,
                    'catatan_pesanan'           => $validated['notes'] ?? null,
                ]);

                // Potong Poin Belanja & catat riwayat mutasi secara atomik
                if ($pointsToRedeem > 0 && $user) {
                    app(RewardPointService::class)->redeemForOrder($user, $pesanan, $pointsToRedeem);
                }

                // 2. Buat Detail Pesanan (Rincian Barang yang Dipesan)
                foreach ($items as $item) {
                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                    $price = (float) ($item['price'] ?? 0);
                    $subtotalItem = $qty * $price;
                    $productId = (int) ($item['id'] ?? 1);

                    // Cari varian_sku_id yang cocok jika ada
                    $varianId = null;
                    if (!empty($item['size']) || !empty($item['color'])) {
                        $varian = VarianSku::where('produk_id', $productId)
                            ->when(!empty($item['size']), fn($q) => $q->where('ukuran', $item['size']))
                            ->first();
                        if ($varian) {
                            $varianId = $varian->id_varian;
                            // Kurangi stok fisik di varian
                            VarianSku::where('id_varian', $varianId)->where('stok_fisik', '>=', $qty)->decrement('stok_fisik', $qty);
                        }
                    }

                    if (!$varianId) {
                        $varianFirst = VarianSku::where('produk_id', $productId)->first();
                        $varianId = $varianFirst?->id_varian ?? VarianSku::first()?->id_varian ?? 1;
                        if ($varianFirst) {
                            VarianSku::where('id_varian', $varianId)->where('stok_fisik', '>=', $qty)->decrement('stok_fisik', $qty);
                        }
                    }

                    DetailPesanan::create([
                        'pesanan_id'     => $pesanan->id_pesanan,
                        'varian_sku_id'  => $varianId,
                        'kuantitas'      => $qty,
                        'subtotal_harga' => $subtotalItem,
                    ]);
                }

                // Simpan nomor VA atau detail pembayaran awal ke tabel pembayaran
                $initialVaNumber = null;
                $initialBank = null;

                if (! $paidFullyWithPoints && (str_contains($chosenMethod, 'va') || $chosenMethod === 'echannel')) {
                    if (str_contains($chosenMethod, 'bca')) {
                        $initialBank = 'bca';
                        $initialVaNumber = '8277' . str_pad((string) $pesanan->id_pesanan, 8, '0', STR_PAD_LEFT);
                    } elseif (str_contains($chosenMethod, 'bni')) {
                        $initialBank = 'bni';
                        $initialVaNumber = '8241' . str_pad((string) $pesanan->id_pesanan, 8, '0', STR_PAD_LEFT);
                    } elseif (str_contains($chosenMethod, 'bri')) {
                        $initialBank = 'bri';
                        $initialVaNumber = '8881' . str_pad((string) $pesanan->id_pesanan, 8, '0', STR_PAD_LEFT);
                    } elseif (str_contains($chosenMethod, 'mandiri')) {
                        $initialBank = 'mandiri';
                        $initialVaNumber = '8870' . str_pad((string) $pesanan->id_pesanan, 8, '0', STR_PAD_LEFT);
                    } elseif (str_contains($chosenMethod, 'permata')) {
                        $initialBank = 'permata';
                        $initialVaNumber = '8528' . str_pad((string) $pesanan->id_pesanan, 8, '0', STR_PAD_LEFT);
                    }
                }

                // 3. Buat Catatan Pembayaran Awal
                $statusBayar = $paidFullyWithPoints
                    ? 'paid'
                    : ($chosenMethod === 'cod' ? 'pending_cod' : 'unpaid');
                $pembayaran = Pembayaran::create([
                    'pesanan_id'   => $pesanan->id_pesanan,
                    'kode_pesanan' => $kodePesanan,
                    'tgl_bayar'    => $paidFullyWithPoints ? now() : null,
                    'metode_bayar' => $chosenMethod,
                    'bank'         => $initialBank,
                    'va_number'    => $initialVaNumber,
                    'bill_key'     => $initialBank === 'mandiri' ? $initialVaNumber : null,
                    'biller_code'  => $initialBank === 'mandiri' ? '70012' : null,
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

                // 5. Jika bukan COD, jalankan Midtrans Charge via Core API (Langsung tanpa popup)
                $snapToken = null;
                $redirectUrl = null;

                if ($validated['payment_method'] !== 'cod' && $grandTotal > 0) {
                    $transactionDetails = [
                        'order_id'     => $kodePesanan,
                        'gross_amount' => (int) $grandTotal,
                    ];

                    $customerDetails = [
                        'first_name' => $validated['recipient_name'],
                        'email'      => $user?->email ?? 'customer@ferventapparel.com',
                        'phone'      => $validated['recipient_phone'],
                        'billing_address' => [
                            'first_name'   => $validated['recipient_name'],
                            'phone'        => $validated['recipient_phone'],
                            'address'      => $validated['shipping_address'],
                        ],
                        'shipping_address' => [
                            'first_name'   => $validated['recipient_name'],
                            'phone'        => $validated['recipient_phone'],
                            'address'      => $validated['shipping_address'],
                        ],
                    ];

                    $method = $validated['payment_method'];

                    try {
                        if ($method === 'qris') {
                            // Direct QRIS via Core API
                            $chargeRes = $this->midtransService->chargeCoreApi('qris', $transactionDetails, $customerDetails, $midtransItems);
                            
                            $qrString = $chargeRes->qr_string ?? null;
                            $qrCodeUrl = null;
                            if (!empty($chargeRes->actions)) {
                                foreach ($chargeRes->actions as $action) {
                                    if ($action->name === 'generate-qr-code') {
                                        $qrCodeUrl = $action->url;
                                        break;
                                    }
                                }
                            }

                            $pembayaran->update([
                                'transaction_id'     => $chargeRes->transaction_id ?? null,
                                'bank'               => 'qris',
                                'qr_string'          => $qrString,
                                'qr_code_url'        => $qrCodeUrl,
                                'payload_notifikasi' => (array) $chargeRes,
                            ]);
                        } elseif (str_contains($method, 'va') || $method === 'echannel') {
                            // Direct Bank VA via Core API
                            $bankCode = 'bca';
                            if (str_contains($method, 'bni')) $bankCode = 'bni';
                            elseif (str_contains($method, 'bri')) $bankCode = 'bri';
                            elseif (str_contains($method, 'permata')) $bankCode = 'permata';
                            elseif (str_contains($method, 'mandiri') || $method === 'echannel') $bankCode = 'echannel';

                            $chargeRes = $this->midtransService->chargeCoreApi('bank_transfer', $transactionDetails, $customerDetails, $midtransItems, $bankCode);

                            $realVaNumber = null;
                            $realBillKey = null;
                            $realBillerCode = null;

                            if (isset($chargeRes->va_numbers[0])) {
                                $realVaNumber = $chargeRes->va_numbers[0]->va_number;
                            } elseif (isset($chargeRes->permata_va_number)) {
                                $realVaNumber = $chargeRes->permata_va_number;
                            } elseif (isset($chargeRes->bill_key)) {
                                $realBillKey = $chargeRes->bill_key;
                                $realBillerCode = $chargeRes->biller_code ?? '70012';
                            }

                            $pembayaran->update([
                                'transaction_id'     => $chargeRes->transaction_id ?? null,
                                'bank'               => $bankCode,
                                'va_number'          => $realVaNumber ?? $pembayaran->va_number,
                                'bill_key'           => $realBillKey ?? $pembayaran->bill_key,
                                'biller_code'        => $realBillerCode ?? $pembayaran->biller_code,
                                'payload_notifikasi' => (array) $chargeRes,
                            ]);
                        } else {
                            // Fallback jika Credit Card / Debit / Cicilan: pakai Snap dengan channel valid Midtrans
                            $snapChannel = str_contains($method, 'credit_card') || str_contains($method, 'debit')
                                ? 'credit_card'
                                : $method;
                            $snap = $this->midtransService->createSnapTransaction($transactionDetails, $customerDetails, $midtransItems, [$snapChannel]);
                            $snapToken = $snap['token'];
                            $pesanan->update(['snap_token' => $snapToken]);
                        }
                    } catch (\Exception $midtransException) {
                        \Illuminate\Support\Facades\Log::error('Midtrans charge error: ' . $midtransException->getMessage(), [
                            'trace' => $midtransException->getTraceAsString()
                        ]);
                        throw new \Exception('Midtrans Gagal: ' . $midtransException->getMessage());
                    }
                }

                // 6. Kosongkan / Hapus Item yang Dibeli dari Keranjang Belanja User di Database & Session
                if ($user) {
                    Keranjang::where('user_id', $user->id)->delete();
                }
                session()->forget('cart');

                // Generate Kode Invoice Estetik
                $invoiceNumber = $kodePesanan;

                return response()->json([
                    'success'        => true,
                    'message'        => 'Pesanan berhasil dibuat.',
                    'order_id'       => $pesanan->id_pesanan,
                    'kode_pesanan'   => $kodePesanan,
                    'invoice_number' => $invoiceNumber,
                    'snap_token'     => $snapToken,
                    'redirect_url'   => route('checkout.success', ['id' => $pesanan->id_pesanan]),
                ]);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Checkout store error: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pesanan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cek status pembayaran pesanan secara real-time via AJAX polling.
     * Jika database lokal masih unpaid/pending, sinkronkan langsung ke API Midtrans.
     */
    public function checkStatus($id)
    {
        $pesanan = Pesanan::with('pembayaran')->find($id);

        if (!$pesanan) {
            return response()->json(['status' => 'not_found'], 404);
        }

        $statusBayar = strtolower($pesanan->pembayaran?->status_bayar ?? 'unpaid');
        $statusPesanan = strtolower($pesanan->status_pesanan ?? 'pending');

        $isPaid = in_array($statusBayar, ['paid', 'settlement']) || in_array($statusPesanan, ['diproses', 'selesai']);

        // Jika di database lokal belum lunas, langsung verifikasi status terbaru ke server Midtrans API
        if (!$isPaid && $pesanan->kode_pesanan) {
            try {
                $statusRes = $this->midtransService->getTransactionStatus($pesanan->kode_pesanan);
                if ($statusRes && isset($statusRes->transaction_status)) {
                    $midtransStatus = strtolower($statusRes->transaction_status);
                    if ($midtransStatus === 'settlement' || ($midtransStatus === 'capture' && ($statusRes->fraud_status ?? '') === 'accept')) {
                        // Jalankan sinkronisasi status ke database lokal
                        app(\App\Services\PaymentService::class)->handleNotification((array) $statusRes);
                        $isPaid = true;
                        $statusPesanan = 'diproses';
                        $statusBayar = 'paid';
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning("Gagal auto-sync status Midtrans untuk order {$pesanan->kode_pesanan}: " . $e->getMessage());
            }
        }

        return response()->json([
            'is_paid'        => $isPaid,
            'status_pesanan' => $statusPesanan,
            'status_bayar'   => $statusBayar,
        ]);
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

        if ($pesanan && $pesanan->kode_pesanan) {
            $statusBayar = strtolower($pesanan->pembayaran?->status_bayar ?? 'unpaid');
            $statusPesanan = strtolower($pesanan->status_pesanan ?? 'pending');
            $isPaid = in_array($statusBayar, ['paid', 'settlement']) || in_array($statusPesanan, ['diproses', 'selesai']);

            if (!$isPaid) {
                try {
                    $statusRes = $this->midtransService->getTransactionStatus($pesanan->kode_pesanan);
                    if ($statusRes && isset($statusRes->transaction_status)) {
                        $midtransStatus = strtolower($statusRes->transaction_status);
                        if ($midtransStatus === 'settlement' || ($midtransStatus === 'capture' && ($statusRes->fraud_status ?? '') === 'accept')) {
                            app(\App\Services\PaymentService::class)->handleNotification((array) $statusRes);
                            $pesanan->refresh();
                        }
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning("Gagal auto-sync di halaman success: " . $e->getMessage());
                }
            }
        }

        $invoiceNumber = $pesanan
            ? ('FA-ORD-' . date('Ymd', strtotime($pesanan->tanggal_pesan ?? now())) . '-' . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT))
            : ('FA-ORD-' . date('Ymd') . '-0001');

        $metode = $pesanan?->pembayaran?->metode_bayar ?? 'bca_va';

        return view('checkout.success', compact('pesanan', 'invoiceNumber', 'metode'));
    }
}
