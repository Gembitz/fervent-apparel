<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna beserta buku alamat dan riwayat pesanan.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $userAddresses = AlamatPengiriman::where('user_id', $user->id)
            ->orderByDesc('is_utama')
            ->orderBy('id_alamat', 'asc')
            ->get();

        // Inisialisasi 1 alamat utama jika user belum punya alamat sama sekali
        if ($userAddresses->isEmpty()) {
            $default = AlamatPengiriman::create([
                'user_id' => $user->id,
                'label' => 'Rumah Utama',
                'nama_penerima' => $user->name,
                'nomor_telepon' => $user->nomor_telepon ?? '0812-3456-7890',
                'provinsi' => 'Jawa Tengah',
                'kota' => 'Semarang',
                'kecamatan' => 'Semarang Tengah',
                'kode_pos' => '50135',
                'alamat_lengkap' => 'Jl. Pandanaran No. 58, RT 02 / RW 04',
                'catatan_patokan' => 'Pagar putih dekat minimarket',
                'koordinat_gps' => '-6.9904, 110.4229',
                'is_utama' => true,
            ]);
            $userAddresses = collect([$default]);
        }

        // Ambil riwayat pesanan riil milik user yang sedang login beserta seluruh relasinya
        $ordersRaw = Pesanan::with([
            'detailPesanan.varianSku.produk.kategori',
            'pembayaran',
            'pengiriman',
            'alamatPengiriman',
        ])
            ->where('user_id', $user->id)
            ->latest('id_pesanan')
            ->get();

        $formattedOrders = $ordersRaw->map(function ($order) {
            $statusPesanan = strtolower($order->status_pesanan ?? 'pending');
            $statusBayar = strtolower($order->pembayaran?->status_bayar ?? 'unpaid');

            // Pemetaan Kategori Tab Shopee: unpaid, packed, shipping, delivered, return, cancelled
            $category = 'packed';
            $statusLabel = 'Dikemas (Sedang Disiapkan)';

            if (in_array($statusPesanan, ['dibatalkan', 'cancelled', 'kadaluarsa', 'expire'])) {
                $category = 'cancelled';
                $statusLabel = 'Dibatalkan';
            } elseif (in_array($statusPesanan, ['pengembalian', 'return', 'refund'])) {
                $category = 'return';
                $statusLabel = 'Pengembalian Barang / Dana';
            } elseif ($statusPesanan === 'selesai' || in_array($statusBayar, ['selesai', 'completed'])) {
                $category = 'delivered';
                $statusLabel = 'Pesanan Selesai';
            } elseif ($statusPesanan === 'dikirim' || in_array($order->pengiriman?->status_pengiriman, ['shipping', 'dikirim', 'on_delivery'])) {
                $category = 'shipping';
                $statusLabel = 'Sedang Dikirim';
            } elseif ($statusPesanan === 'diproses' || in_array($statusBayar, ['paid', 'settlement'])) {
                $category = 'packed';
                $statusLabel = 'Dikemas (Siap Dikirim)';
            } else {
                $category = 'unpaid';
                $statusLabel = 'Belum Bayar (Menunggu Pembayaran)';
            }

            $items = $order->detailPesanan->map(function ($detail) {
                $prod = $detail->varianSku?->produk;
                $var = $detail->varianSku;
                return [
                    'name'           => $prod?->nama_produk ?? 'Pakaian Fervent',
                    'category'       => $prod?->kategori?->nama_kategori ?? 'Koleksi Fervent',
                    'color'          => $var?->warna ?? '#1B2A4A',
                    'size'           => $var?->ukuran ?? 'All Size',
                    'qty'            => (int) $detail->kuantitas,
                    'price'          => (float) ($prod?->harga_dasar ?? 0),
                    'priceFormatted' => 'Rp' . number_format($detail->subtotal_harga ?: (($prod?->harga_dasar ?? 0) * $detail->kuantitas), 0, ',', '.'),
                    'image'          => $prod?->gambar_url ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=300&q=80',
                ];
            })->values()->all();

            $metode = strtoupper(str_replace('_', ' ', $order->pembayaran?->metode_bayar ?? $order->metode_pembayaran_dipilih ?? 'QRIS'));

            return [
                'id'               => $order->id_pesanan,
                'kode_pesanan'     => $order->kode_pesanan,
                'date'             => $order->created_at ? $order->created_at->translatedFormat('d M Y, H:i') . ' WIB' : date('d M Y, H:i') . ' WIB',
                'status'           => $category,
                'statusPesanan'    => $statusPesanan,
                'statusBayar'      => $statusBayar,
                'statusLabel'      => $statusLabel,
                'courier'          => $order->pengiriman?->nama_kurir ?: 'JNE Express',
                'trackingNumber'   => ! empty($order->pengiriman?->nomor_resi) ? $order->pengiriman->nomor_resi : 'Menunggu Resi',
                'estimatedArrival' => 'Estimasi 2-3 hari kerja',
                'total'            => (float) $order->total_tagihan,
                'totalFormatted'   => 'Rp' . number_format($order->total_tagihan, 0, ',', '.'),
                'paymentMethod'    => $metode,
                'vaNumber'         => $order->pembayaran?->va_number ?: ($order->pembayaran?->bill_key ?? null),
                'qrCodeUrl'        => $order->pembayaran?->qr_code_url ?? null,
                'paymentUrl'       => route('checkout.success', ['id' => $order->id_pesanan]),
                'items'            => $items,
            ];
        })->values()->all();

        return view('auth.profile', compact('userAddresses', 'formattedOrders'));
    }
}

