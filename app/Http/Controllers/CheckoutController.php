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
            'courier'             => 'required|string|max:50',
            'courier_service'     => 'nullable|string|max:50',
            'destination_city_id' => 'nullable|integer|min:1',
            'shipping_cost'       => 'required|numeric|min:0',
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
                $user = Auth::user();
                if (! $user) {
                    abort(401, 'Silakan masuk terlebih dahulu.');
                }

                // 0. Validasi kepemilikan address_id (Anti-IDOR)
                $verifiedAddress = null;
                if (! empty($validated['address_id'])) {
                    $addressCandidate = AlamatPengiriman::find((int) $validated['address_id']);
                    if (! $addressCandidate) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'address_id' => ['Alamat pengiriman tidak ditemukan.'],
                        ]);
                    }
                    if ((int) $addressCandidate->user_id !== (int) $user->id) {
                        abort(403, 'Anda tidak memiliki akses ke alamat pengiriman tersebut.');
                    }
                    $verifiedAddress = $addressCandidate;
                }

                $items = $validated['items'];
                $subtotal = 0;
                $totalQty = 0;
                $midtransItems = [];
                $resolvedItems = [];

<<<<<<< HEAD
                // 1. Validasi & hitung harga + status aktif + stok SECARA OTORITATIF dari database
                foreach ($items as $item) {
                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                    $productId = (int) ($item['id'] ?? $item['produk_id'] ?? 0);
                    $variantIdInput = ! empty($item['variant_id']) ? (int) $item['variant_id'] : (! empty($item['varian_sku_id']) ? (int) $item['varian_sku_id'] : null);

                    $produk = Produk::find($productId);
                    if (! $produk) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => ["Produk dengan ID {$productId} tidak ditemukan di katalog."],
                        ]);
                    }

                    // Tolak produk berstatus draft / inactive / archived
                    if (strtolower((string) $produk->status) !== 'active') {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => ["Produk \"{$produk->nama_produk}\" sedang tidak aktif dan tidak dapat dibeli."],
                        ]);
                    }

                    // Harga WAJIB diambil dari database, abaikan field 'price' dari klien
                    $price = (float) $produk->harga_dasar;

                    // Lock varian SKU untuk mencegah race-condition & overselling
                    $varian = null;
                    if ($variantIdInput) {
                        $varian = VarianSku::where('id_varian', $variantIdInput)
                            ->where('produk_id', $produk->id_produk)
                            ->lockForUpdate()
                            ->first();
                    }
                    if (! $varian && (! empty($item['size']) || ! empty($item['color']))) {
                        $varian = VarianSku::where('produk_id', $produk->id_produk)
                            ->when(! empty($item['size']), fn ($q) => $q->where('ukuran', $item['size']))
                            ->when(! empty($item['color']), fn ($q) => $q->where('warna', $item['color']))
                            ->lockForUpdate()
                            ->first();
                    }
                    if (! $varian) {
                        $varian = VarianSku::where('produk_id', $produk->id_produk)
                            ->lockForUpdate()
                            ->first();
                    }

                    if (! $varian || (int) $varian->stok_fisik < $qty) {
                        $available = $varian ? (int) $varian->stok_fisik : 0;
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'items' => ["Stok produk \"{$produk->nama_produk}\" tidak mencukupi (tersedia: {$available}, diminta: {$qty})."],
                        ]);
                    }

                    // Kurangi stok fisik secara atomik di dalam transaksi & lock
                    $varian->stok_fisik = (int) $varian->stok_fisik - $qty;
                    $varian->save();

                    $subtotalItem = $qty * $price;
                    $subtotal += $subtotalItem;
                    $totalQty += $qty;

                    $resolvedItems[] = [
                        'varian_sku_id'  => $varian->id_varian,
                        'kuantitas'      => $qty,
                        'subtotal_harga' => $subtotalItem,
                    ];

                    $midtransItems[] = [
                        'id'       => (string) $produk->id_produk,
                        'price'    => (int) round($price),
                        'quantity' => $qty,
                        'name'     => mb_substr($produk->nama_produk, 0, 50),
                    ];
                }

                // 2. Hitung ongkos kirim SECARA OTORITATIF di server (konsisten 500g/item & cocokkan courier_service)
                $courierRaw = strtolower(trim((string) $validated['courier']));
                $courierServiceRaw = strtolower(trim((string) ($validated['courier_service'] ?? '')));
                $combinedCourier = trim($courierRaw . ' ' . $courierServiceRaw);
                $courierCode = str_contains($combinedCourier, 'pos') ? 'pos' : (str_contains($combinedCourier, 'tiki') ? 'tiki' : 'jne');

                $destCity = $verifiedAddress?->kota ?: ($validated['city'] ?? null);
                $destProvince = $verifiedAddress?->provinsi ?: null;
                $destCityId = (int) ($validated['destination_city_id'] ?? 0);
                $weightGram = max(500, $totalQty * 500); // Konsisten 500g per item dengan CartController

                $serverRates = app(\App\Services\RajaOngkirService::class)->calculateCost(
                    $destCityId,
                    $weightGram,
                    $courierCode,
                    $destProvince,
                    $destCity
                );

                // Cocokkan layanan spesifik (mis. jne_yes / YES / OKE / REG) dari courier_service atau courier
                $serviceTarget = $courierServiceRaw !== '' ? $courierServiceRaw : $courierRaw;
                $serviceTokens = array_values(array_filter(preg_split('/[_\-\s]+/', $serviceTarget) ?: []));
                $selectedServiceName = '';
                $serverShippingCost = 15000.0;

                if (! empty($serverRates)) {
                    $matchedRate = collect($serverRates)->first(function ($r) use ($serviceTokens) {
                        $svc = strtolower((string) ($r['service'] ?? ''));
                        return $svc !== '' && in_array($svc, $serviceTokens, true);
                    }) ?? collect($serverRates)->first(function ($r) use ($serviceTarget) {
                        $svc = strtolower((string) ($r['service'] ?? ''));
                        return $svc !== '' && str_contains($serviceTarget, $svc);
                    });

                    $chosen = $matchedRate ?? $serverRates[0];
                    $serverShippingCost = (float) ($chosen['cost'] ?? 15000);
                    $selectedServiceName = strtoupper((string) ($chosen['service'] ?? ''));
                }
                $shippingCost = $serverShippingCost;
                $shippingCourierLabel = trim(strtoupper($courierCode) . ($selectedServiceName ? ' ' . $selectedServiceName : ''));

                // 3. Hitung diskon voucher SECARA OTORITATIF di server (termasuk voucher promo halaman /sale)
                $voucherCode = strtoupper(trim((string) ($validated['voucher_code'] ?? '')));
                $discount = $this->calculateVoucherDiscount($voucherCode, $subtotal, $shippingCost);

                $serviceFee = 1000; // Biaya penanganan sistem
                $grandTotal = max(1000, $subtotal + $shippingCost + $serviceFee - $discount);
=======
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
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e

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
<<<<<<< HEAD
                        'price'    => (int) round($shippingCost),
=======
                        'price'    => $shippingCost,
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
                        'quantity' => 1,
                        'name'     => 'Ongkos Kirim (' . $shippingCourierLabel . ')',
                    ];
                }

                if ($discount > 0) {
                    $midtransItems[] = [
                        'id'       => 'DISCOUNT',
<<<<<<< HEAD
                        'price'    => -((int) round($discount)),
=======
                        'price'    => -$discount,
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
                        'quantity' => 1,
                        'name'     => 'Potongan Diskon Voucher (' . $voucherCode . ')',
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

                // 4. Buat Header Pesanan di database
                $pesanan = Pesanan::create([
                    'user_id'                   => $user?->id ?? 1,
                    'alamat_pengiriman_id'      => $verifiedAddress?->id_alamat,
                    'kode_pesanan'              => $kodePesanan,
                    'tanggal_pesan'             => now(),
                    'status_pesanan'            => ($paidFullyWithPoints || $chosenMethod === 'cod') ? 'diproses' : 'pending',
                    'total_tagihan'             => $grandTotal,
                    'poin_digunakan'            => $pointsToRedeem,
                    'potongan_poin'             => $pointsDiscount,
                    'metode_pembayaran_dipilih' => $chosenMethod,
                    'catatan_pesanan'           => $validated['notes'] ?? null,
                ]);

<<<<<<< HEAD
                // 5. Buat Detail Pesanan dari item yang telah terverifikasi dari database
                foreach ($resolvedItems as $resolved) {
=======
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

>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
                    DetailPesanan::create([
                        'pesanan_id'     => $pesanan->id_pesanan,
                        'varian_sku_id'  => $resolved['varian_sku_id'],
                        'kuantitas'      => $resolved['kuantitas'],
                        'subtotal_harga' => $resolved['subtotal_harga'],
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

                // 4. Buat Catatan Pengiriman (nomor resi diisi oleh admin/kurir saat status menjadi dikirim)
                Pengiriman::create([
                    'id_pesanan'        => $pesanan->id_pesanan,
                    'nama_kurir'        => $shippingCourierLabel,
                    'ongkos_kirim'      => $shippingCost,
                    'nomor_resi'        => null,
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
        } catch (\Illuminate\Validation\ValidationException|\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            throw $e;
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
        $user = Auth::user();
        $pesanan = Pesanan::with('pembayaran')->find($id);

        if (!$pesanan) {
            return response()->json(['status' => 'not_found', 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        // Security (Anti-IDOR): Hanya pemilik pesanan atau admin yang boleh melihat status pesanan
        if (!$user || ((int) $pesanan->user_id !== (int) $user->id && ! $user->isAdmin())) {
            return response()->json([
                'status'  => 'forbidden',
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        $statusBayar = strtolower($pesanan->pembayaran?->status_bayar ?? 'unpaid');
        $statusPesanan = strtolower($pesanan->status_pesanan ?? 'pending');

        $isPendingCod = ($statusBayar === 'pending_cod');
        $isPaid = !$isPendingCod && (in_array($statusBayar, ['paid', 'settlement']) || in_array($statusPesanan, ['diproses', 'selesai']));

        // Jika di database lokal belum lunas (dan bukan COD), langsung verifikasi status terbaru ke server Midtrans API
        if (!$isPaid && !$isPendingCod && $pesanan->kode_pesanan) {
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
            } catch (\Illuminate\Validation\ValidationException|\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            throw $e;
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
        $user = Auth::user();
        if (! $user) {
            abort(403, 'Anda harus masuk terlebih dahulu.');
        }

        $pesanan = null;

        if ($id) {
            $pesanan = Pesanan::with([
                'detailPesanan.varianSku.produk',
                'pembayaran',
                'pengiriman',
                'user'
            ])->find($id);

            if (! $pesanan) {
                abort(404, 'Pesanan tidak ditemukan.');
            }

            // Security (Anti-IDOR): Tolak jika pesanan bukan milik user yang sedang login (kecuali admin)
            if ((int) $pesanan->user_id !== (int) $user->id && ! $user->isAdmin()) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        } else {
            // Hanya ambil pesanan terbaru milik user yang sedang login
            $pesanan = Pesanan::with([
                'detailPesanan.varianSku.produk',
                'pembayaran',
                'pengiriman',
                'user'
            ])->where('user_id', $user->id)->latest('id_pesanan')->first();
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
                } catch (\Illuminate\Validation\ValidationException|\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e) {
            throw $e;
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

    /**
     * Daftar voucher resmi yang tersedia (sinkron antara /sale, checkout UI, dan kalkulasi server).
     */
    public function getAvailableVouchers(): array
    {
        return [
            [
                'code' => 'ATELIER60',
                'name' => 'FERVENT ATELIER Official (60%)',
                'type' => 'percent',
                'value' => 60,
                'max_discount' => 150000,
                'min_spend' => 250000,
                'badge' => 'DISKON 60%',
                'description' => 'Diskon 60% hingga Rp 150.000 dengan min. belanja Rp 250.000',
            ],
            [
                'code' => 'STUDIO50',
                'name' => 'Studio 94 Contemporary (50%)',
                'type' => 'percent',
                'value' => 50,
                'max_discount' => 200000,
                'min_spend' => 300000,
                'badge' => 'DISKON 50%',
                'description' => 'Diskon 50% hingga Rp 200.000 dengan min. belanja Rp 300.000',
            ],
            [
                'code' => 'BASICS40',
                'name' => 'FERVENT Basics Everyday (40%)',
                'type' => 'percent',
                'value' => 40,
                'max_discount' => 100000,
                'min_spend' => 150000,
                'badge' => 'DISKON 40%',
                'description' => 'Diskon 40% hingga Rp 100.000 dengan min. belanja Rp 150.000',
            ],
            [
                'code' => 'MCMLUXE20',
                'name' => 'MCM Luxury Corner (20%)',
                'type' => 'percent',
                'value' => 20,
                'max_discount' => 1000000,
                'min_spend' => 2000000,
                'badge' => 'DISKON 20%',
                'description' => 'Diskon 20% hingga Rp 1.000.000 dengan min. belanja Rp 2.000.000',
            ],
            [
                'code' => 'FERVENTVIP',
                'name' => 'Diskon Eksklusif Member VIP',
                'type' => 'percent',
                'value' => 15,
                'max_discount' => 100000,
                'min_spend' => 200000,
                'badge' => 'POPULER',
                'description' => 'Diskon 15% hingga Rp 100.000 dengan min. belanja Rp 200.000',
            ],
            [
                'code' => 'GRATISONGKIR',
                'name' => 'Bebas Ongkir Seluruh Indonesia',
                'type' => 'shipping',
                'value' => 25000,
                'max_discount' => 25000,
                'min_spend' => 100000,
                'badge' => 'GRATIS ONGKIR',
                'description' => 'Potongan ongkos kirim hingga Rp 25.000 dengan min. belanja Rp 100.000',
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
    }

    /**
     * Menghitung potongan diskon voucher secara otoritatif di sisi server.
     */
    public function calculateVoucherDiscount(string $voucherCode, float $subtotal, float $shippingCost): int
    {
        $code = strtoupper(trim($voucherCode));
        if ($code === '') {
            return 0;
        }

        $voucher = collect($this->getAvailableVouchers())->firstWhere('code', $code);
        if (! $voucher || $subtotal < ($voucher['min_spend'] ?? 0)) {
            return 0;
        }

        return match ($voucher['type']) {
            'percent'  => min((int) $voucher['max_discount'], (int) round($subtotal * ($voucher['value'] / 100))),
            'fixed'    => min((int) $subtotal, (int) $voucher['value']),
            'shipping' => min((int) round($shippingCost), (int) $voucher['max_discount']),
            default    => 0,
        };
    }
}
