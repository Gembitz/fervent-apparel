<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\VarianSku;
use App\Services\RajaOngkirService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Pemetaan kode warna HEX ke nama warna tampilan.
     *
     * @var array<string, string>
     */
    private const COLOR_NAMES = [
        '#1B2A4A' => 'Navy Blue',
        '#2563EB' => 'Azure Blue',
        '#111827' => 'Jet Black',
        '#1E1E1E' => 'Charcoal Black',
        '#FFFFFF' => 'Pure White',
        '#F9FAFB' => 'Ivory White',
        '#F3F4F6' => 'Pearl Grey',
        '#F5F5DC' => 'Warm Cream',
        '#6B7280' => 'Slate Grey',
        '#78716C' => 'Warm Taupe',
        '#78350F' => 'Cognac Brown',
        '#DC2626' => 'Crimson Red',
        '#059669' => 'Emerald Green',
    ];

    /**
     * Tentukan kategori slot Combine Fashion (upper, lower, atau accessory).
     */
    private function resolveCombineSlot(string $productName, string $categoryName): string
    {
        $haystack = strtolower($productName . ' ' . $categoryName);

        foreach (['pant', 'celana', 'skirt', 'rok', 'trouser', 'chino', 'denim', 'jeans', 'palazzo'] as $kw) {
            if (str_contains($haystack, $kw)) {
                return 'lower';
            }
        }

        foreach (['bag', 'tas', 'backpack', 'heel', 'shoe', 'sepatu', 'belt', 'scarf', 'sunglass', 'aksesoris', 'accessories'] as $kw) {
            if (str_contains($haystack, $kw)) {
                return 'accessory';
            }
        }

        return 'upper';
    }

    /**
     * Helper untuk mengambil data keranjang belanja milik pengguna yang sedang login dari Database.
     * Mengembalikan array dengan key 'produk_id_varian_id' agar kompatibel penuh dengan view dan alpine.
     */
    protected function getUserCart(): array
    {
        $user = Auth::user();
        if (! $user) {
            session()->forget('cart');

            return [];
        }

        $cartRecords = Keranjang::with(['produk.kategori', 'produk.varianSkus', 'varianSku'])
            ->where('user_id', $user->id)
            ->get();

        $cart = [];
        foreach ($cartRecords as $record) {
            $product = $record->produk;
            if (! $product) {
                continue;
            }

            $variant = $record->varianSku;
<<<<<<< HEAD
            $stock = $variant ? (int) $variant->stok_fisik : 0;
=======
            $stock = $variant
                ? (int) $variant->stok_fisik
                : ($product->varianSkus->isNotEmpty() ? (int) $product->varianSkus->sum('stok_fisik') : 20);
            $isAvailable = ($product->status === 'active') && ($stock > 0);
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
            $cartKey = $record->produk_id . '_' . ($record->varian_sku_id ?: 'default');
            $colorHex = $variant ? $variant->warna : '#1B2A4A';
            $catName = $product->kategori?->nama_kategori ?? 'Editorial Collection';
            $slot = $this->resolveCombineSlot($product->nama_produk, $catName);

            $cart[$cartKey] = [
                'id_keranjang'    => $record->id_keranjang,
                'id'              => $product->id_produk,
                'variant_id'      => $variant ? $variant->id_varian : null,
                'name'            => $product->nama_produk,
                'brand'           => $product->brand ?: 'FERVENT ATELIER',
                'category'        => $catName,
                'slot'            => $slot,
                'sku'             => $product->sku,
                'price'           => (float) $product->harga_dasar,
                'formatted_price' => 'Rp' . number_format($product->harga_dasar, 0, ',', '.'),
<<<<<<< HEAD
                'image'           => $product->gambar_url ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=600&q=80',
=======
                'image'           => $product->gambar_url ?: ($product->gambar ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=600&q=80'),
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
                'size'            => $variant ? $variant->ukuran : 'M',
                'color'           => $colorHex,
                'color_name'      => self::COLOR_NAMES[strtoupper($colorHex)] ?? 'Signature Tone',
                'quantity'        => $record->kuantitas,
                'stock'           => $stock,
                'is_available'    => $isAvailable,
                'weight'          => 500,
                'cart_key'        => $cartKey,
            ];
        }

        session()->put('cart', $cart);

        return $cart;
    }

    /**
     * Tampilkan halaman keranjang belanja.
     * Jika pengguna sudah logout / belum login, keranjang dipastikan kosong (0 item).
     */
    public function index(Request $request): Response
    {
        if (!Auth::check()) {
            $request->session()->forget('cart');
            $cartItems = [];
            $recommendedProducts = [];

            return response()
                ->view('cart.index', compact('cartItems', 'recommendedProducts'))
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache');
        }

        $cart = $this->getUserCart();
        $cartItems = array_values($cart);
        $inCartProductIds = collect($cartItems)->pluck('id')->unique()->all();

        // Ambil produk nyata yang tersedia (status active & stok > 0) sebagai rekomendasi pelengkap
        $recommendedProducts = Produk::with(['kategori', 'varianSkus'])
            ->where('status', 'active')
            ->when(!empty($inCartProductIds), fn ($q) => $q->whereNotIn('id_produk', $inCartProductIds))
            ->get()
            ->filter(function (Produk $p) {
                $totalStok = $p->varianSkus->isNotEmpty() ? (int) $p->varianSkus->sum('stok_fisik') : 10;
                return $totalStok > 0;
            })
            ->take(4)
            ->map(function (Produk $p) {
                $totalStok = $p->varianSkus->isNotEmpty() ? (int) $p->varianSkus->sum('stok_fisik') : 10;
                return [
                    'id'         => $p->id_produk,
                    'name'       => $p->nama_produk,
                    'brand'      => $p->brand ?: 'FERVENT ATELIER',
                    'category'   => $p->kategori?->nama_kategori ?? 'Koleksi Tersedia',
                    'badge'      => 'STOK: ' . $totalStok,
                    'stock'      => $totalStok,
                    'price'      => (float) $p->harga_dasar,
                    'image'      => $p->gambar_url ?: ($p->gambar ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=600&q=80'),
                ];
            })
            ->values()
            ->all();

        return response()
            ->view('cart.index', compact('cartItems', 'recommendedProducts'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Tambah item ke keranjang belanja di Database (Wajib Login).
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
            'produk_id'  => 'required|exists:produk,id_produk',
            'variant_id' => 'nullable|exists:varian_skus,id_varian',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        $user = Auth::user();
        $product = Produk::with('varianSkus')->findOrFail($validated['produk_id']);

        if (strtolower((string) $product->status) !== 'active') {
            $message = "Produk '{$product->nama_produk}' sedang tidak aktif dan tidak dapat ditambahkan ke keranjang.";
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        $variant = null;

        if (!empty($validated['variant_id'])) {
            $variant = $product->varianSkus->firstWhere('id_varian', $validated['variant_id']);
        }
        if (!$variant) {
            $variant = $product->varianSkus->first();
        }

        $stock = $variant ? (int) $variant->stok_fisik : 0;
        $qtyToAdd = (int) ($validated['quantity'] ?? 1);
        $variantId = $variant ? $variant->id_varian : null;

        // Ambil atau buat record di tabel keranjang
        $cartItem = Keranjang::firstOrNew([
            'user_id'       => $user->id,
            'produk_id'     => $product->id_produk,
            'varian_sku_id' => $variantId,
        ]);

        $currentQty = $cartItem->exists ? $cartItem->kuantitas : 0;
        $newQty = $currentQty + $qtyToAdd;

        if ($newQty > $stock) {
            $message = "Maaf, stok pakaian '{$product->nama_produk}' hanya tersedia {$stock} buah.";
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        $cartItem->kuantitas = $newQty;
        $cartItem->save();

        $cart = $this->getUserCart();
        $totalItemsCount = array_sum(array_column($cart, 'quantity'));

        $successMsg = "'{$product->nama_produk}' berhasil ditambahkan ke keranjang belanja!";
        if ($request->wantsJson()) {
            return response()->json([
                'status'     => 'success',
                'message'    => $successMsg,
                'cart_count' => $totalItemsCount,
                'items'      => array_values($cart),
            ]);
        }

        return redirect()->route('cart.index')->with('success', $successMsg);
    }

    /**
     * Update quantity item di keranjang belanja / checkout (Database).
     */
    public function updateCart(Request $request): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'unauthenticated', 'message' => 'Silakan login terlebih dahulu.'], 401);
        }

        $validated = $request->validate([
            'item_key' => 'required|string',
            'action'   => 'required|in:increment,decrement,set',
            'quantity' => 'nullable|integer',
        ]);

        $user = Auth::user();
        $key = $validated['item_key'];
        $parts = explode('_', $key);
        $productId = (int) $parts[0];
        $variantId = (isset($parts[1]) && $parts[1] !== 'default') ? (int) $parts[1] : null;

        $cartItem = Keranjang::where('user_id', $user->id)
            ->where('produk_id', $productId)
            ->where('varian_sku_id', $variantId)
            ->first();

        if (!$cartItem) {
            return response()->json(['status' => 'error', 'message' => 'Item produk tidak ditemukan di keranjang.'], 404);
        }

        $variant = VarianSku::find($variantId);
        $stock = $variant ? (int) $variant->stok_fisik : 0;
        $currentQty = $cartItem->kuantitas;

        if ($validated['action'] === 'increment') {
            if ($currentQty >= $stock) {
                return response()->json([
                    'status'   => 'limit_reached',
                    'message'  => "Jumlah tidak dapat ditambah. Stok maksimal yang tersedia adalah {$stock} produk.",
                    'quantity' => $currentQty,
                ], 422);
            }
            $cartItem->kuantitas++;
            $cartItem->save();
        } elseif ($validated['action'] === 'decrement') {
            if ($currentQty <= 1) {
                return response()->json([
                    'status'   => 'minimum_reached',
                    'message'  => "Jumlah minimal adalah 1 produk. Gunakan tombol hapus jika ingin membatalkan item ini.",
                    'quantity' => $currentQty,
                ], 422);
            }
            $cartItem->kuantitas--;
            $cartItem->save();
        } elseif ($validated['action'] === 'set') {
            $target = (int) $validated['quantity'];
            if ($target < 1) {
                return response()->json([
                    'status'   => 'minimum_reached',
                    'message'  => "Jumlah minimal adalah 1 produk.",
                    'quantity' => $currentQty,
                ], 422);
            }
            if ($target > $stock) {
                return response()->json([
                    'status'   => 'limit_reached',
                    'message'  => "Jumlah melebihi stok yang tersedia ({$stock} produk).",
                    'quantity' => $currentQty,
                ], 422);
            }
            $cartItem->kuantitas = $target;
            $cartItem->save();
        }

        $cart = $this->getUserCart();
        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $totalWeight = collect($cart)->sum(fn ($i) => ($i['weight'] ?? 500) * $i['quantity']);

        return response()->json([
            'status'             => 'success',
            'item'               => $cart[$key] ?? null,
            'subtotal'           => $subtotal,
            'formatted_subtotal' => 'Rp' . number_format($subtotal, 0, ',', '.'),
            'total_weight'       => $totalWeight,
            'items'              => array_values($cart),
        ]);
    }

    /**
     * Hapus item dari keranjang belanja di Database.
     */
    public function removeFromCart(Request $request): JsonResponse|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'item_key' => 'required|string',
        ]);

        $user = Auth::user();
        $key = $validated['item_key'];
        $parts = explode('_', $key);
        $productId = (int) $parts[0];
        $variantId = (isset($parts[1]) && $parts[1] !== 'default') ? (int) $parts[1] : null;

        $cartItem = Keranjang::where('user_id', $user->id)
            ->where('produk_id', $productId)
            ->where('varian_sku_id', $variantId)
            ->first();

        if ($cartItem) {
            $name = $cartItem->produk?->nama_produk ?? 'Produk';
            $cartItem->delete();

            $cart = $this->getUserCart();
            $msg = "'{$name}' berhasil dihapus dari keranjang.";

            if ($request->wantsJson()) {
                $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);
                $totalWeight = collect($cart)->sum(fn ($i) => ($i['weight'] ?? 500) * $i['quantity']);

                return response()->json([
                    'status'             => 'success',
                    'message'            => $msg,
                    'cart_count'         => count($cart),
                    'subtotal'           => $subtotal,
                    'formatted_subtotal' => 'Rp' . number_format($subtotal, 0, ',', '.'),
                    'total_weight'       => $totalWeight,
                    'items'              => array_values($cart),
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

        // Ambil item dari Database keranjang milik user
        $cart = $this->getUserCart();

        // Jika keranjang kosong, redirect kembali ke keranjang
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }
        
        $checkoutItems = array_values($cart);
        $subtotal = collect($checkoutItems)->sum(fn ($i) => $i['price'] * $i['quantity']);
        $totalWeight = collect($checkoutItems)->sum(fn ($i) => ($i['weight'] ?? 500) * $i['quantity']);

        // Data provinsi untuk fallback RajaOngkir
        $provinces = $rajaOngkir->getProvinces();

        return view('cart.checkout', compact('user', 'savedAddresses', 'provinces', 'checkoutItems', 'subtotal', 'totalWeight'));
    }
}
