<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminKategoriController extends Controller
{
    /**
     * Daftar preset style fashion yang umum digunakan di Fervent Apparel.
     */
    public const STYLE_PRESETS = [
        'Vintage',
        'Punk',
        'Cyberpunk',
        'Koboy / Western',
        'Streetwear',
        'Minimalist',
        'Old Money',
        'Y2K',
        'Gothic',
        'Casual Chic',
    ];

    /**
     * Menampilkan dashboard kategori style, rekomendasi, dan pengelompokan produk.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Kategori::query()
            ->withCount('produks')
            ->with(['produks' => fn ($q) => $q->select('id_produk', 'kategori_id', 'nama_produk', 'sku', 'harga_dasar', 'gambar')->limit(6)]);

        // Filter berdasarkan pencarian nama kategori / style / bahan (cross-DB: PostgreSQL, MySQL, SQLite)
        if ($request->filled('search')) {
<<<<<<< HEAD
            $searchLike = '%' . strtolower(trim($request->query('search'))) . '%';
            $query->where(function ($q) use ($searchLike) {
                $q->whereRaw('LOWER(nama_kategori) LIKE ?', [$searchLike])
                  ->orWhereRaw('LOWER(trend_style) LIKE ?', [$searchLike])
                  ->orWhereRaw('LOWER(bahan) LIKE ?', [$searchLike]);
=======
            $search = trim($request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_kategori', 'LIKE', "%{$search}%")
                  ->orWhere('trend_style', 'LIKE', "%{$search}%")
                  ->orWhere('bahan', 'LIKE', "%{$search}%");
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
            });
        }

        // Filter berdasarkan gender (women / men / unisex)
        if ($request->filled('gender') && in_array($request->query('gender'), ['women', 'men', 'unisex'], true)) {
            $query->where('gender', $request->query('gender'));
        }

        // Filter berdasarkan jenis style
        if ($request->filled('style') && $request->query('style') !== 'all') {
<<<<<<< HEAD
            $styleLike = '%' . strtolower(trim($request->query('style'))) . '%';
            $query->whereRaw('LOWER(trend_style) LIKE ?', [$styleLike]);
=======
            $query->where('trend_style', 'LIKE', '%' . trim($request->query('style')) . '%');
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
        }

        // Filter status rekomendasi
        $rec = $request->query('recommended', 'all');
        if ($rec === 'yes') {
            $query->where('is_recommended', true);
        } elseif ($rec === 'no') {
            $query->where('is_recommended', false);
        }

        $kategoris = $query
            ->orderByDesc('is_recommended')
            ->orderBy('urutan_rekomendasi', 'asc')
            ->orderByDesc('id_kategori')
            ->get();

        // Daftar semua produk untuk modal pengelompokan produk ke kategori
        $allProducts = Produk::select('id_produk', 'kategori_id', 'nama_produk', 'sku', 'harga_dasar', 'gambar')
            ->orderBy('nama_produk')
            ->get();

        $stats = [
            'total_kategori'       => Kategori::count(),
            'total_rekomendasi'    => Kategori::where('is_recommended', true)->count(),
            'produk_terkelompok'   => Produk::whereNotNull('kategori_id')->count(),
            'produk_tanpa_kategori' => Produk::whereNull('kategori_id')->count(),
        ];

        $stylePresets = self::STYLE_PRESETS;

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data'    => $kategoris,
                'stats'   => $stats,
            ]);
        }

        return view('admin.categories.index', compact('kategoris', 'allProducts', 'stats', 'stylePresets'));
    }

    /**
     * Menyimpan kategori style baru.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'nama_kategori'      => ['required', 'string', 'max:120'],
            'gender'             => ['required', 'string', 'in:women,men,unisex'],
            'trend_style'        => ['required', 'string', 'max:100'],
            'bahan'              => ['nullable', 'string', 'max:120'],
            'diskon'             => ['nullable', 'numeric', 'min:0', 'max:100'],
            'voucher'            => ['nullable', 'string', 'max:50'],
            'deskripsi'          => ['nullable', 'string', 'max:500'],
            'is_recommended'     => ['nullable', 'boolean'],
            'urutan_rekomendasi' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'gender.required'        => 'Target gender (Women / Men / Unisex) wajib dipilih.',
            'trend_style.required'   => 'Jenis style wajib dipilih atau diisi.',
        ]);

        $slugBase = Str::slug($validated['nama_kategori']);
        $slug = $slugBase;
        $counter = 1;
        while (Kategori::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $counter++;
        }

        $kategori = Kategori::create([
            'nama_kategori'      => trim($validated['nama_kategori']),
            'slug'               => $slug,
            'gender'             => $validated['gender'],
            'trend_style'        => trim($validated['trend_style']),
            'bahan'              => $validated['bahan'] ?? null,
            'diskon'             => $validated['diskon'] ?? 0,
            'voucher'            => ! empty($validated['voucher']) ? strtoupper(trim($validated['voucher'])) : null,
            'deskripsi'          => $validated['deskripsi'] ?? null,
            'is_recommended'     => (bool) ($validated['is_recommended'] ?? false),
            'urutan_rekomendasi' => (int) ($validated['urutan_rekomendasi'] ?? 0),
        ]);

        $message = "Kategori style \"{$kategori->nama_kategori}\" ({$kategori->trend_style}) berhasil ditambahkan.";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message, 'data' => $kategori], 201);
        }

        return redirect()->route('admin.categories.index')->with('success', $message);
    }

    /**
     * Memperbarui kategori style dan pengaturan rekomendasinya.
     */
    public function update(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori'      => ['required', 'string', 'max:120'],
            'gender'             => ['required', 'string', 'in:women,men,unisex'],
            'trend_style'        => ['required', 'string', 'max:100'],
            'bahan'              => ['nullable', 'string', 'max:120'],
            'diskon'             => ['nullable', 'numeric', 'min:0', 'max:100'],
            'voucher'            => ['nullable', 'string', 'max:50'],
            'deskripsi'          => ['nullable', 'string', 'max:500'],
            'is_recommended'     => ['nullable', 'boolean'],
            'urutan_rekomendasi' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $kategori->update([
            'nama_kategori'      => trim($validated['nama_kategori']),
            'gender'             => $validated['gender'],
            'trend_style'        => trim($validated['trend_style']),
            'bahan'              => $validated['bahan'] ?? null,
            'diskon'             => $validated['diskon'] ?? 0,
            'voucher'            => ! empty($validated['voucher']) ? strtoupper(trim($validated['voucher'])) : null,
            'deskripsi'          => $validated['deskripsi'] ?? null,
            'is_recommended'     => (bool) ($validated['is_recommended'] ?? false),
            'urutan_rekomendasi' => (int) ($validated['urutan_rekomendasi'] ?? 0),
        ]);

        $message = "Kategori \"{$kategori->nama_kategori}\" berhasil diperbarui.";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message, 'data' => $kategori->fresh()]);
        }

        return redirect()->route('admin.categories.index')->with('success', $message);
    }

    /**
     * Toggle cepat status rekomendasi kategori untuk ditampilkan di etalase rekomendasi.
     */
    public function toggleRecommendation(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->is_recommended = ! $kategori->is_recommended;
        $kategori->save();

        $statusText = $kategori->is_recommended ? 'ditambahkan ke daftar Rekomendasi' : 'dihapus dari daftar Rekomendasi';
        $message = "Kategori \"{$kategori->nama_kategori}\" {$statusText}.";

        if ($request->wantsJson()) {
            return response()->json([
                'success'        => true,
                'message'        => $message,
                'is_recommended' => $kategori->is_recommended,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Mengelompokkan produk secara massal ke dalam kategori style ini.
     */
    public function assignProducts(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'produk_ids'   => ['nullable', 'array'],
            'produk_ids.*' => ['integer', 'exists:produk,id_produk'],
        ]);

        $selectedIds = $validated['produk_ids'] ?? [];

        DB::transaction(function () use ($kategori, $selectedIds) {
            // Lepas produk yang sebelumnya ada di kategori ini tetapi tidak lagi dicentang
            Produk::where('kategori_id', $kategori->id_kategori)
                ->whereNotIn('id_produk', $selectedIds)
                ->update(['kategori_id' => null]);

            // Masukkan produk yang dicentang ke kategori ini
            if (! empty($selectedIds)) {
                Produk::whereIn('id_produk', $selectedIds)
                    ->update(['kategori_id' => $kategori->id_kategori]);
            }
        });

        $count = count($selectedIds);
        $message = "{$count} produk berhasil dikelompokkan ke kategori \"{$kategori->nama_kategori}\" ({$kategori->trend_style}).";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message, 'assigned_count' => $count]);
        }

        return redirect()->route('admin.categories.index')->with('success', $message);
    }

    /**
     * Menghapus kategori dengan aman (produk terkait dilepas dari kategori, tidak ikut terhapus).
     */
    public function destroy(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $kategori = Kategori::findOrFail($id);
        $nama = $kategori->nama_kategori;

        DB::transaction(function () use ($kategori) {
            Produk::where('kategori_id', $kategori->id_kategori)->update(['kategori_id' => null]);
            $kategori->delete();
        });

        $message = "Kategori \"{$nama}\" berhasil dihapus. Produk terkait tetap aman (tanpa kategori).";

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->route('admin.categories.index')->with('success', $message);
    }
}

