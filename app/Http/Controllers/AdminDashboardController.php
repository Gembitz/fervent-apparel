<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ReturPesanan;
use App\Models\UlasanProduk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman Dashboard ringkasan operasional toko untuk Admin.
     */
    public function index(): View
    {
        $totalProducts = Produk::count();
        $activeProducts = Produk::where('status', 'active')->count();
        $lowStockCount = VarianSku::where('stok_fisik', '<=', 5)->count();
        $outOfStockCount = VarianSku::where('stok_fisik', '<=', 0)->count();

        $totalOrders = Pesanan::count();
        $pendingPaymentOrders = Pesanan::where('status_pesanan', 'pending')->count();
        $ordersToProcess = Pesanan::whereIn('status_pesanan', ['dibayar', 'diproses'])->count();
        $shippingOrders = Pesanan::where('status_pesanan', 'dikirim')->count();
        $completedOrders = Pesanan::where('status_pesanan', 'selesai')->count();

        $pendingReturns = ReturPesanan::where('status_retur', 'menunggu_konfirmasi')->count();
        $activeReturns = ReturPesanan::whereIn('status_retur', ['menunggu_konfirmasi', 'disetujui', 'barang_dikirim'])->count();

        $totalCustomers = User::where('role', 'pelanggan')->count();
        $totalReviews = UlasanProduk::count();
        $avgRating = $totalReviews > 0 ? round((float) UlasanProduk::avg('rating'), 1) : 0.0;
        $totalFavorites = Favorit::count();

        $totalRevenue = (float) Pesanan::where('status_pesanan', 'selesai')->sum('total_tagihan');
        $todayRevenue = (float) Pesanan::where('status_pesanan', 'selesai')
            ->whereDate('created_at', today())
            ->sum('total_tagihan');

        $recentOrders = Pesanan::with(['user', 'pembayaran'])
            ->latest('id_pesanan')
            ->limit(6)
            ->get();

        $lowStockVariants = VarianSku::with('produk')
            ->where('stok_fisik', '<=', 5)
            ->orderBy('stok_fisik', 'asc')
            ->limit(6)
            ->get();

        $metrics = [
            'total_products'         => $totalProducts,
            'active_products'        => $activeProducts,
            'low_stock_count'        => $lowStockCount,
            'out_of_stock_count'     => $outOfStockCount,
            'total_orders'           => $totalOrders,
            'pending_payment_orders' => $pendingPaymentOrders,
            'orders_to_process'      => $ordersToProcess,
            'shipping_orders'        => $shippingOrders,
            'completed_orders'       => $completedOrders,
            'pending_returns'        => $pendingReturns,
            'active_returns'         => $activeReturns,
            'total_customers'        => $totalCustomers,
            'total_reviews'          => $totalReviews,
            'avg_rating'             => $avgRating,
            'total_favorites'        => $totalFavorites,
            'total_revenue'          => $totalRevenue,
            'today_revenue'          => $todayRevenue,
        ];

        return view('admin.dashboard', compact('metrics', 'recentOrders', 'lowStockVariants'));
    }
}
