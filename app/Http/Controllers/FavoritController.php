<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use App\Models\Produk;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FavoritController extends Controller
{
    /**
     * Menampilkan halaman daftar produk favorit (Wishlist) milik pengguna yang login.
     */
    public function index(): View
    {
        $user = Auth::user();

        $favoritRows = Favorit::with(['produk.kategori', 'produk.varianSkus', 'produk.ulasanProduks'])
            ->where('user_id', $user->id)
            ->latest('id_favorit')
            ->get()
            ->filter(fn (Favorit $fav) => $fav->produk !== null && $fav->produk->status === 'active');

        $favoriteProducts = $favoritRows->map(function (Favorit $fav): array {
            /** @var Produk $p */
            $p = $fav->produk;
            $colors = $p->varianSkus->pluck('warna')->filter()->unique()->values()->all();
            $sizes = $p->varianSkus->pluck('ukuran')->filter()->unique()->values()->all();
            $reviewsCount = $p->ulasanProduks->count();
            $ratingAvg = $reviewsCount > 0
                ? round((float) $p->ulasanProduks->avg('rating'), 1)
                : ($p->rating > 0 ? round((float) $p->rating, 1) : 0.0);

            return [
                'id'            => $p->id_produk,
                'name'          => $p->nama_produk,
                'slug'          => Str::slug($p->nama_produk) . '-' . $p->id_produk,
                'brand'         => $p->brand ?: 'FERVENT ATELIER',
                'price'         => (int) round($p->harga_dasar),
                'originalPrice' => ($p->harga_coret && $p->harga_coret > 0) ? (int) round($p->harga_coret) : null,
                'discount'      => ($p->diskon && $p->diskon > 0) ? (int) $p->diskon : null,
                'rating'        => $ratingAvg,
                'reviews'       => $reviewsCount,
                'colors'        => ! empty($colors) ? $colors : ['#1B2A4A'],
                'badge'         => $p->badge,
                'category'      => $p->kategori?->nama_kategori ?? 'Collections',
                'sizes'         => ! empty($sizes) ? $sizes : ['S', 'M', 'L'],
                'image'         => $p->gambar_url ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=800&q=80',
                'favorited_at'  => $fav->created_at?->translatedFormat('d M Y'),
            ];
        })->values()->all();

        return view('favorites.index', compact('favoriteProducts'));
    }

    /**
     * Menambahkan atau menghapus produk dari daftar favorit pengguna (Toggle).
     */
    public function toggle(Request $request, int $produkId): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $produk = Produk::findOrFail($produkId);

        $wishlisted = DB::transaction(function () use ($user, $produk): bool {
            $existing = Favorit::where('user_id', $user->id)
                ->where('produk_id', $produk->id_produk)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                $existing->delete();

                return false;
            }

            Favorit::create([
                'user_id'   => $user->id,
                'produk_id' => $produk->id_produk,
            ]);

            return true;
        });

        $favoriteCount = Favorit::where('user_id', $user->id)->count();
        $message = $wishlisted
            ? "'{$produk->nama_produk}' ditambahkan ke daftar favorit."
            : "'{$produk->nama_produk}' dihapus dari daftar favorit.";

        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success'        => true,
                'wishlisted'     => $wishlisted,
                'favorite_count' => $favoriteCount,
                'produk_id'      => $produk->id_produk,
                'message'        => $message,
            ], 200);
        }

        return back()->with('success', $message);
    }

    /**
     * Menghapus produk tertentu dari daftar favorit.
     */
    public function destroy(Request $request, int $produkId): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        Favorit::where('user_id', $user->id)
            ->where('produk_id', $produkId)
            ->delete();

        $favoriteCount = Favorit::where('user_id', $user->id)->count();
        $message = 'Produk dihapus dari daftar favorit.';

        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success'        => true,
                'wishlisted'     => false,
                'favorite_count' => $favoriteCount,
                'message'        => $message,
            ], 200);
        }

        return back()->with('success', $message);
    }
}
