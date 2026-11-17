<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja (Shopping Bag).
     */
    public function index(Request $request)
    {
        // Ambil produk rekomendasi pilihan untuk cross-selling
        $recommendedProducts = Produk::with(['kategori', 'varianSkus'])
            ->where('status', 'active')
            ->orderByDesc('rating')
            ->take(4)
            ->get();

        // Daftar voucher diskon resmi yang tersedia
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

        return view('cart.index', compact('recommendedProducts', 'availableVouchers'));
    }
}
