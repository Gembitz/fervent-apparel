<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\UlasanProduk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    /**
     * Status pesanan yang diakui sebagai pembelian sah untuk mengulas produk.
     * Pesanan berstatus pending (belum bayar) atau dibatalkan tidak memenuhi syarat.
     */
    public const ELIGIBLE_ORDER_STATUSES = [
        'dibayar',
        'diproses',
        'dikirim',
        'selesai',
    ];

    /**
     * Menyimpan ulasan baru untuk sebuah produk oleh pembeli terverifikasi.
     */
    public function store(Request $request, int $produkId): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $produk = Produk::findOrFail($produkId);

        // 1. Validasi ketat input: rating wajib integer 1..5, komentar opsional maks 500 karakter
        $validated = $request->validate([
            'rating'   => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Rating bintang wajib dipilih.',
            'rating.integer'  => 'Rating harus berupa bilangan bulat antara 1 sampai 5.',
            'rating.min'      => 'Rating minimal adalah 1 bintang.',
            'rating.max'      => 'Rating maksimal adalah 5 bintang.',
            'komentar.max'    => 'Komentar ulasan maksimal 500 karakter.',
        ]);

        // 2. Verifikasi pembelian sah (Verified Purchase): user harus pernah membeli produk ini
        $verifiedOrder = Pesanan::where('user_id', $user->id)
            ->whereIn('status_pesanan', self::ELIGIBLE_ORDER_STATUSES)
            ->whereHas('detailPesanan.varianSku', function ($query) use ($produk) {
                $query->where('produk_id', $produk->id_produk);
            })
            ->latest('id_pesanan')
            ->first();

        if (! $verifiedOrder) {
            $message = 'Anda hanya dapat memberikan ulasan setelah membeli dan membayar produk ini.';

            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $message], 403)
                : back()->with('error', $message);
        }

        // 3. Sanitasi komentar opsional (null jika kosong, trim whitespace agar aman terhadap 500 karakter)
        $cleanComment = isset($validated['komentar']) && trim($validated['komentar']) !== ''
            ? trim($validated['komentar'])
            : null;

        // 4. Transaksi atomik + cek duplikasi (1 pengguna = maksimal 1 ulasan per produk)
        try {
            $ulasan = DB::transaction(function () use ($user, $produk, $verifiedOrder, $validated, $cleanComment) {
                $alreadyReviewed = UlasanProduk::where('user_id', $user->id)
                    ->where('produk_id', $produk->id_produk)
                    ->lockForUpdate()
                    ->exists();

                if ($alreadyReviewed) {
                    throw new \RuntimeException('Anda sudah memberikan ulasan untuk produk ini.');
                }

                $created = UlasanProduk::create([
                    'user_id'    => $user->id,
                    'produk_id'  => $produk->id_produk,
                    'pesanan_id' => $verifiedOrder->id_pesanan,
                    'rating'     => (int) $validated['rating'],
                    'komentar'   => $cleanComment,
                ]);

                // Hitung ulang rata-rata rating produk secara akurat di tabel produk
                $avgRating = UlasanProduk::where('produk_id', $produk->id_produk)->avg('rating');
                $produk->rating = $avgRating !== null ? round((float) $avgRating, 1) : 0;
                $produk->save();

                return $created;
            });
        } catch (\RuntimeException $e) {
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $e->getMessage()], 422)
                : back()->with('error', $e->getMessage());
        }

        $successMessage = 'Terima kasih! Ulasan Anda berhasil disimpan.';

        if ($request->wantsJson()) {
            return response()->json([
                'success'        => true,
                'message'        => $successMessage,
                'data'           => $ulasan,
                'product_rating' => (float) $produk->fresh()->rating,
            ], 201);
        }

        if ($request->input('redirect_to') === 'profile') {
            return redirect()
                ->route('profile')
                ->with('success', $successMessage);
        }

        return redirect()
            ->to(route('products.show', $produk->slug) . '#customer-reviews')
            ->with('success', $successMessage);
    }
}
