<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use App\Models\Produk;
use App\Models\VarianSku;
use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Helper untuk mendapatkan keranjang belanja dari session.
     */
    protected function getSessionCart(): array
    {
        $cart = session()->get('cart', null);

        // Jika keranjang di session masih kosong, inisialisasi dengan 2 item default dari database
        if ($cart === null) {
            $products = Produk::with('varianSkus')->where('status', 'active')->take(2)->get();
            $cart = [];

            foreach ($products as $idx => $p) {
                $variant = $p->varianSkus->first();
                $cartKey = $p->id_produk . '_' . ($variant ? $variant->id_varian : 'default');

                $cart[$cartKey] = [
                    'id' => $p->id_produk,
                    'variant_id' => $variant ? $variant->id_varian : null,
                    'name' => $p->nama_produk,
                    'sku' => $p->sku,
                    'price' => (float) $p->harga_dasar,
                    'formatted_price' => 'Rp' . number_format($p->harga_dasar, 0, ',', '.'),
                    'image' => $p->gambar ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=600&q=80',
                    'size' => $variant ? $variant->ukuran : ($idx === 0 ? 'M' : 'L'),
                    'color' => $variant ? $variant->warna : '#1B2A4A',
                    'quantity' => 1,
                    'stock' => $variant ? $variant->stok_fisik : 20,
                    'weight' => 500, // 500 gram per item
                ];
            }

            session()->put('cart', $cart);
        }

        return $cart;
    }

    /**
     * Tampilkan halaman keranjang belanja (Wajib Login).
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk ke akun Anda terlebih dahulu untuk melihat dan mengelola keranjang belanja.');
        }

        $cart = $this->getSessionCart();
        $cartItems = array_values($cart);

        return view('cart.index', compact('cartItems'));
    }

    /**
     * Tambah item ke keranjang belanja (Wajib Login).
     */
    public function addToCart(Request $request): JsonResponse|RedirectResponse
    {
        if (!Auth::check()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'unauthenticated',
                    'message' => 'Silakan masuk ke akun Anda terlebih dahulu untuk menambahkan produk ke keranjang.',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login')->with('error', 'Silakan masuk ke akun Anda terlebih dahulu untuk menambahkan produk ke keranjang.');
        }

        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id_produk',
            'variant_id' => 'nullable|exists:varian_skus,id_varian',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Produk::with('varianSkus')->findOrFail($validated['produk_id']);
        $variant = null;

        if (!empty($validated['variant_id'])) {
            $variant = $product->varianSkus->firstWhere('id_varian', $validated['variant_id']);
        }
        if (!$variant) {
            $variant = $product->varianSkus->first();
        }

        $stock = $variant ? $variant->stok_fisik : 20;
        $qtyToAdd = (int) ($validated['quantity'] ?? 1);

        $cart = $this->getSessionCart();
        $cartKey = $product->id_produk . '_' . ($variant ? $variant->id_varian : 'default');

        $currentQty = isset($cart[$cartKey]) ? $cart[$cartKey]['quantity'] : 0;
        $newQty = $currentQty + $qtyToAdd;

        if ($newQty > $stock) {
            $message = "Maaf, stok pakaian '{$product->nama_produk}' hanya tersedia {$stock} buah.";
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        $cart[$cartKey] = [
            'id' => $product->id_produk,
            'variant_id' => $variant ? $variant->id_varian : null,
            'name' => $product->nama_produk,
            'sku' => $product->sku,
            'price' => (float) $product->harga_dasar,
            'formatted_price' => 'Rp' . number_format($product->harga_dasar, 0, ',', '.'),
            'image' => $product->gambar ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=600&q=80',
            'size' => $variant ? $variant->ukuran : 'M',
            'color' => $variant ? $variant->warna : '#1B2A4A',
            'quantity' => $newQty,
            'stock' => $stock,
            'weight' => 500,
        ];

        session()->put('cart', $cart);

        $successMsg = "'{$product->nama_produk}' berhasil ditambahkan ke keranjang belanja!";
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $successMsg,
                'cart_count' => count($cart),
            ]);
        }

        return redirect()->route('cart.index')->with('success', $successMsg);
    }

    /**
     * Update quantity item di keranjang belanja / checkout.
     */
    public function updateCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_key' => 'required|string',
            'action' => 'required|in:increment,decrement,set',
            'quantity' => 'nullable|integer',
        ]);

        $cart = $this->getSessionCart();
        $key = $validated['item_key'];

        if (!isset($cart[$key])) {
            return response()->json(['status' => 'error', 'message' => 'Item produk tidak ditemukan di keranjang.'], 404);
        }

        $item = &$cart[$key];
        $stock = $item['stock'] ?? 20;
        $currentQty = $item['quantity'];

        if ($validated['action'] === 'increment') {
            if ($currentQty >= $stock) {
                return response()->json([
                    'status' => 'limit_reached',
                    'message' => "Jumlah tidak dapat ditambah. Stok maksimal yang tersedia adalah {$stock} produk.",
                    'quantity' => $currentQty,
                ], 422);
            }
            $item['quantity']++;
        } elseif ($validated['action'] === 'decrement') {
            if ($currentQty <= 1) {
                return response()->json([
                    'status' => 'minimum_reached',
                    'message' => "Jumlah minimal adalah 1 produk. Gunakan tombol hapus jika ingin membatalkan item ini.",
                    'quantity' => $currentQty,
                ], 422);
            }
            $item['quantity']--;
        } elseif ($validated['action'] === 'set') {
            $target = (int) $validated['quantity'];
            if ($target < 1) {
                return response()->json([
                    'status' => 'minimum_reached',
                    'message' => "Jumlah minimal adalah 1 produk.",
                    'quantity' => $currentQty,
                ], 422);
            }
            if ($target > $stock) {
                return response()->json([
                    'status' => 'limit_reached',
                    'message' => "Jumlah melebihi stok yang tersedia ({$stock} produk).",
                    'quantity' => $currentQty,
                ], 422);
            }
            $item['quantity'] = $target;
        }

        session()->put('cart', $cart);

        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $totalWeight = collect($cart)->sum(fn ($i) => ($i['weight'] ?? 500) * $i['quantity']);

        return response()->json([
            'status' => 'success',
            'item' => $item,
            'subtotal' => $subtotal,
            'formatted_subtotal' => 'Rp' . number_format($subtotal, 0, ',', '.'),
            'total_weight' => $totalWeight,
            'items' => array_values($cart),
        ]);
    }

    /**
     * Hapus item dari keranjang belanja.
     */
    public function removeFromCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'item_key' => 'required|string',
        ]);

        $cart = $this->getSessionCart();
        $key = $validated['item_key'];

        if (isset($cart[$key])) {
            $name = $cart[$key]['name'];
            unset($cart[$key]);
            session()->put('cart', $cart);

            $msg = "'{$name}' berhasil dihapus dari keranjang.";
            if ($request->wantsJson()) {
                $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
                $totalWeight = collect($cart)->sum(fn ($i) => ($i['weight'] ?? 500) * $i['quantity']);

                return response()->json([
                    'status' => 'success',
                    'message' => $msg,
                    'cart_count' => count($cart),
                    'subtotal' => $subtotal,
                    'formatted_subtotal' => 'Rp' . number_format($subtotal, 0, ',', '.'),
                    'total_weight' => $totalWeight,
                    'items' => array_values($cart),
                ]);
            }

            return back()->with('success', $msg);
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => 'error', 'message' => 'Item tidak ditemukan.'], 404);
        }

        return back();
    }

    /**
     * Tampilkan halaman checkout pemesanan (Wajib Login & Ambil Alamat Profil).
     */
    public function checkout(RajaOngkirService $rajaOngkir)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk ke akun Anda terlebih dahulu untuk melanjutkan ke proses checkout.');
        }

        $user = Auth::user();

        // Ambil semua alamat yang tersimpan di profil pengguna
        $savedAddresses = AlamatPengiriman::where('user_id', $user->id)
            ->orderBy('is_utama', 'desc')
            ->orderBy('id_alamat', 'desc')
            ->get();

        // Jika belum ada alamat di tabel alamat_pengiriman, buatkan alamat default dari data profil
        if ($savedAddresses->isEmpty()) {
            $defaultAddress = AlamatPengiriman::create([
                'user_id' => $user->id,
                'label' => 'Rumah Utama',
                'nama_penerima' => $user->name,
                'nomor_telepon' => $user->nomor_telepon ?? '081234567890',
                'provinsi' => 'Jawa Tengah',
                'kota' => 'Semarang',
                'kecamatan' => 'Semarang Tengah',
                'kode_pos' => '50135',
                'alamat_lengkap' => 'Jl. Pandanaran No. 58, RT 02 / RW 04',
                'catatan_patokan' => 'Pagar putih dekat minimarket',
                'is_utama' => true,
            ]);
            $savedAddresses = collect([$defaultAddress]);
        }

        // Ambil item dari session keranjang
        $cart = $this->getSessionCart();
        
        // Buat format checkoutItems dengan key session
        $checkoutItems = [];
        foreach ($cart as $key => $val) {
            $val['cart_key'] = (string) $key;
            $checkoutItems[] = $val;
        }

        $subtotal = collect($checkoutItems)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $totalWeight = collect($checkoutItems)->sum(fn ($i) => ($i['weight'] ?? 500) * $i['quantity']);

        // Data provinsi untuk fallback RajaOngkir
        $provinces = $rajaOngkir->getProvinces();

        return view('cart.checkout', compact('user', 'savedAddresses', 'provinces', 'checkoutItems', 'subtotal', 'totalWeight'));
    }
}
