<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\VarianSku;
use App\Services\ImageService;
use App\Support\VideoUrlResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdukController extends Controller
{
    /**
     * Mengarahkan rute root admin ke halaman manajemen produk.
     */
    public function dashboard(): RedirectResponse
    {
        return redirect()->route('admin.products.index');
    }

    /**
     * Menampilkan halaman dashboard list produk (Web) atau JSON (API).
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Produk::with(['kategori', 'varianSkus'])->latest('id_produk');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categoryName = $request->query('category');
            $query->whereHas('kategori', function ($q) use ($categoryName) {
                $q->where('nama_kategori', $categoryName);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $produks = $query->paginate(10)->withQueryString();
        $categories = Kategori::all();

        // Hitung statistik produk
        $totalProduk = Produk::count();
        $totalStok = VarianSku::sum('stok_fisik');
        $produkDiskon = Produk::where(function ($q) {
            $q->where('diskon', '>', 0)->orWhere('harga_coret', '>', 0);
        })->count();
        $stokHabis = Produk::whereDoesntHave('varianSkus', function ($q) {
            $q->where('stok_fisik', '>', 0);
        })->count();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Daftar produk berhasil diambil',
                'data' => $produks,
                'stats' => compact('totalProduk', 'totalStok', 'produkDiskon', 'stokHabis'),
            ]);
        }

        return view('admin.products.index', compact('produks', 'categories', 'totalProduk', 'totalStok', 'produkDiskon', 'stokHabis'));
    }

    /**
     * Tampilkan form pembuatan produk baru (Web).
     */
    public function create(): View
    {
        $categories = Kategori::all();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Menyimpan produk baru beserta upload gambar (WebP) & varian SKU.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        // Jika admin menginput nama kategori baru secara langsung
        if ($request->filled('new_kategori_nama')) {
            $newNama = trim($request->input('new_kategori_nama'));
            $newGender = in_array($request->input('new_kategori_gender'), ['women', 'men', 'unisex'], true)
                ? $request->input('new_kategori_gender')
                : 'women';
            $newKategori = Kategori::firstOrCreate(
                ['nama_kategori' => $newNama],
                [
                    'gender' => $newGender,
                    'slug'   => \Illuminate\Support\Str::slug($newNama),
                ]
            );
            $request->merge(['kategori_id' => $newKategori->id_kategori]);
        }

        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:255',
            'brand' => 'nullable|string|max:100',
            'sku' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga_dasar' => 'required|numeric|min:0',
            'harga_coret' => 'nullable|numeric|min:0',
            'diskon' => 'nullable|integer|min:0|max:100',
            'rating' => 'nullable|numeric|min:0|max:5',
            'badge' => 'nullable|string|max:50',
            'status' => 'nullable|string|in:active,draft,archived',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'gambar_url' => 'nullable|url|max:500',
            'galeri_files' => 'nullable|array|max:10',
            'galeri_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'galeri_urls' => 'nullable|array|max:10',
            'galeri_urls.*' => 'nullable|url|max:500',
            'video' => 'nullable|file|mimes:mp4,webm,mov,ogg|max:51200',
            'video_url' => 'nullable|url|max:500',
            'sizes' => 'nullable|array',
            'colors' => 'nullable|array',
            'stock' => 'nullable|integer|min:0',
            'varian' => 'nullable|array',
            'varian.*.ukuran' => 'required_with:varian|string|max:50',
            'varian.*.warna' => 'required_with:varian|string|max:50',
            'varian.*.stok_fisik' => 'nullable|integer|min:0',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = ImageService::convertAndStoreAsWebp($request->file('gambar'), 'products');
        } elseif ($request->filled('gambar_url')) {
            $gambarPath = trim($request->input('gambar_url'));
        }

        // Kumpulkan gambar galeri tambahan manual (file upload + URL)
        $galeriPaths = [];
        if ($request->hasFile('galeri_files')) {
            foreach ($request->file('galeri_files') as $file) {
                if ($file && $file->isValid()) {
                    $galeriPaths[] = ImageService::convertAndStoreAsWebp($file, 'products/gallery');
                }
            }
        }
        foreach ((array) $request->input('galeri_urls', []) as $gUrl) {
            $trimmedUrl = trim((string) $gUrl);
            if ($trimmedUrl !== '' && filter_var($trimmedUrl, FILTER_VALIDATE_URL)) {
                $galeriPaths[] = $trimmedUrl;
            }
        }
        $galeriPaths = array_values(array_unique($galeriPaths));

        $videoPath = null;
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('products/videos', 'public');
        } elseif ($request->filled('video_url')) {
            $videoPath = VideoUrlResolver::resolve($request->input('video_url'));
        }

        $produk = DB::transaction(function () use ($validated, $gambarPath, $galeriPaths, $videoPath) {
            $diskon = isset($validated['diskon']) ? (int) $validated['diskon'] : 0;
            $hargaDasar = (float) $validated['harga_dasar'];
            $hargaCoret = !empty($validated['harga_coret']) ? (float) $validated['harga_coret'] : null;

            // Jika admin memasukkan persentase diskon > 0 dan harga coret belum diisi secara manual:
            // Otomatis jadikan harga awal sebagai harga coret, dan harga_dasar menjadi harga setelah diskon
            if ($diskon > 0 && empty($hargaCoret)) {
                $hargaCoret = $hargaDasar;
                $hargaDasar = round($hargaCoret * (1 - ($diskon / 100)), 2);
            }

            $produk = Produk::create([
                'kategori_id' => $validated['kategori_id'],
                'nama_produk' => $validated['nama_produk'],
                'brand' => $validated['brand'] ?? 'FERVENT ATELIER',
                'sku' => $validated['sku'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'harga_dasar' => $hargaDasar,
                'harga_coret' => $hargaCoret,
                'diskon' => $diskon,
                'rating' => $validated['rating'] ?? 0,
                'badge' => $validated['badge'] ?? ($diskon > 0 ? 'SALE' : null),
                'status' => $validated['status'] ?? 'active',
                'gambar' => $gambarPath,
                'galeri_gambar' => ! empty($galeriPaths) ? $galeriPaths : null,
                'video' => $videoPath,
            ]);

            // Jika ada varian array eksplisit
            if (! empty($validated['varian'])) {
                foreach ($validated['varian'] as $item) {
                    $produk->varianSkus()->create([
                        'ukuran' => $item['ukuran'],
                        'warna' => $item['warna'],
                        'stok_fisik' => $item['stok_fisik'] ?? 0,
                    ]);
                }
            } elseif (! empty($validated['sizes']) || ! empty($validated['colors'])) {
                // Kombinasi sizes & colors dari form dashboard admin
                $sizes = ! empty($validated['sizes']) ? $validated['sizes'] : ['ALL'];
                $colors = ! empty($validated['colors']) ? $validated['colors'] : ['Default'];
                $stokPerVarian = ! empty($validated['stock']) ? (int) floor($validated['stock'] / (count($sizes) * count($colors))) : 0;

                foreach ($sizes as $size) {
                    foreach ($colors as $color) {
                        $produk->varianSkus()->create([
                            'ukuran' => $size,
                            'warna' => $color,
                            'stok_fisik' => $stokPerVarian,
                        ]);
                    }
                }
            } else {
                // Default varian minimal
                $produk->varianSkus()->create([
                    'ukuran' => 'ALL',
                    'warna' => 'Default',
                    'stok_fisik' => $validated['stock'] ?? 0,
                ]);
            }

            return $produk->load(['kategori', 'varianSkus']);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan',
                'data' => $produk,
            ], 201);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk "' . $produk->nama_produk . '" berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail satu produk (Web & API).
     */
    public function show(Request $request, $id): View|JsonResponse
    {
        $product = Produk::with(['kategori', 'varianSkus'])->findOrFail($id);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Detail produk berhasil diambil',
                'data' => $product,
            ]);
        }

        return view('admin.products.show', compact('product'));
    }

    /**
     * Tampilkan form edit produk (Web).
     */
    public function edit($id): View
    {
        $product = Produk::with(['kategori', 'varianSkus'])->findOrFail($id);
        $categories = Kategori::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Mengubah data produk & varian SKU, serta opsi upload gambar baru (format WebP).
     */
    public function update(Request $request, $id): RedirectResponse|JsonResponse
    {
        $produk = Produk::findOrFail($id);

        // Jika admin menginput nama kategori baru secara langsung saat edit
        if ($request->filled('new_kategori_nama')) {
            $newNama = trim($request->input('new_kategori_nama'));
            $newGender = in_array($request->input('new_kategori_gender'), ['women', 'men', 'unisex'], true)
                ? $request->input('new_kategori_gender')
                : 'women';
            $newKategori = Kategori::firstOrCreate(
                ['nama_kategori' => $newNama],
                [
                    'gender' => $newGender,
                    'slug'   => \Illuminate\Support\Str::slug($newNama),
                ]
            );
            $request->merge(['kategori_id' => $newKategori->id_kategori]);
        }

        $validated = $request->validate([
            'kategori_id' => 'sometimes|required|exists:kategori,id_kategori',
            'nama_produk' => 'sometimes|required|string|max:255',
            'brand' => 'nullable|string|max:100',
            'sku' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga_dasar' => 'sometimes|required|numeric|min:0',
            'harga_coret' => 'nullable|numeric|min:0',
            'diskon' => 'nullable|integer|min:0|max:100',
            'rating' => 'nullable|numeric|min:0|max:5',
            'badge' => 'nullable|string|max:50',
            'status' => 'nullable|string|in:active,draft,archived',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'gambar_url' => 'nullable|url|max:500',
            'existing_galeri' => 'nullable|array',
            'existing_galeri.*' => 'nullable|string|max:500',
            'galeri_files' => 'nullable|array|max:10',
            'galeri_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'galeri_urls' => 'nullable|array|max:10',
            'galeri_urls.*' => 'nullable|url|max:500',
            'video' => 'nullable|file|mimes:mp4,webm,mov,ogg|max:51200',
            'video_url' => 'nullable|url|max:500',
            'sizes' => 'nullable|array',
            'colors' => 'nullable|array',
            'stock' => 'nullable|integer|min:0',
            'varian' => 'nullable|array',
            'varian.*.id_varian' => 'nullable|integer|exists:varian_skus,id_varian',
            'varian.*.ukuran' => 'required_with:varian|string|max:50',
            'varian.*.warna' => 'required_with:varian|string|max:50',
            'varian.*.stok_fisik' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada di storage lokal
            if ($produk->gambar && ! str_starts_with($produk->gambar, 'http') && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $validated['gambar'] = ImageService::convertAndStoreAsWebp($request->file('gambar'), 'products');
        } elseif ($request->filled('gambar_url')) {
            $newGambarUrl = trim($request->input('gambar_url'));
            if ($produk->gambar && ! str_starts_with($produk->gambar, 'http') && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $validated['gambar'] = $newGambarUrl;
        }

        // Kelola galeri gambar tambahan manual saat update
        $galeriUpdated = $request->has('galeri_sync') || $request->hasFile('galeri_files') || $request->has('galeri_urls');
        $finalGaleri = null;
        if ($galeriUpdated) {
            $oldGaleri = is_array($produk->galeri_gambar) ? $produk->galeri_gambar : [];
            $keptGaleri = array_values(array_filter(
                (array) $request->input('existing_galeri', []),
                fn ($p) => is_string($p) && trim($p) !== ''
            ));

            // Hapus file storage lokal yang dihapus oleh admin dari galeri
            foreach (array_diff($oldGaleri, $keptGaleri) as $removedPath) {
                if (is_string($removedPath) && ! str_starts_with($removedPath, 'http') && Storage::disk('public')->exists($removedPath)) {
                    Storage::disk('public')->delete($removedPath);
                }
            }

            $newGaleri = $keptGaleri;
            if ($request->hasFile('galeri_files')) {
                foreach ($request->file('galeri_files') as $file) {
                    if ($file && $file->isValid()) {
                        $newGaleri[] = ImageService::convertAndStoreAsWebp($file, 'products/gallery');
                    }
                }
            }
            foreach ((array) $request->input('galeri_urls', []) as $gUrl) {
                $trimmedUrl = trim((string) $gUrl);
                if ($trimmedUrl !== '' && filter_var($trimmedUrl, FILTER_VALIDATE_URL)) {
                    $newGaleri[] = $trimmedUrl;
                }
            }
            $finalGaleri = array_values(array_unique($newGaleri));
        }

        if ($request->hasFile('video')) {
            if ($produk->video && ! str_starts_with($produk->video, 'http') && Storage::disk('public')->exists($produk->video)) {
                Storage::disk('public')->delete($produk->video);
            }
            $validated['video'] = $request->file('video')->store('products/videos', 'public');
        } elseif ($request->filled('video_url')) {
            $validated['video'] = VideoUrlResolver::resolve($request->input('video_url'));
        } elseif ($request->boolean('remove_video')) {
            if ($produk->video && ! str_starts_with($produk->video, 'http') && Storage::disk('public')->exists($produk->video)) {
                Storage::disk('public')->delete($produk->video);
            }
            $validated['video'] = null;
        }

        $produk = DB::transaction(function () use ($produk, $validated, $request, $galeriUpdated, $finalGaleri) {
            $dataToUpdate = collect($validated)->only([
                'kategori_id',
                'nama_produk',
                'brand',
                'sku',
                'deskripsi',
                'harga_dasar',
                'harga_coret',
                'diskon',
                'rating',
                'badge',
                'status',
                'gambar',
                'video',
            ])->filter(fn ($val) => ! is_null($val))->all();

            if ($galeriUpdated) {
                $dataToUpdate['galeri_gambar'] = ! empty($finalGaleri) ? $finalGaleri : null;
            }

            if ($request->boolean('remove_video')) {
                $dataToUpdate['video'] = null;
            }

            // Otomatisasi diskon & harga coret jika diubah
            if (array_key_exists('diskon', $dataToUpdate)) {
                $diskon = (int) $dataToUpdate['diskon'];
                if ($diskon > 0) {
                    $hargaAwal = (float) ($dataToUpdate['harga_coret'] ?? $produk->harga_coret ?? $dataToUpdate['harga_dasar'] ?? $produk->harga_dasar);
                    $dataToUpdate['harga_coret'] = $hargaAwal;
                    $dataToUpdate['harga_dasar'] = round($hargaAwal * (1 - ($diskon / 100)), 2);
                    if (empty($dataToUpdate['badge']) && empty($produk->badge)) {
                        $dataToUpdate['badge'] = 'SALE';
                    }
                } else {
                    $dataToUpdate['diskon'] = 0;
                    if ($produk->harga_coret && $produk->harga_coret > $produk->harga_dasar) {
                        $dataToUpdate['harga_dasar'] = $produk->harga_coret;
                    }
                    $dataToUpdate['harga_coret'] = null;
                    if (($dataToUpdate['badge'] ?? $produk->badge) === 'SALE') {
                        $dataToUpdate['badge'] = null;
                    }
                }
            }

            $produk->update($dataToUpdate);

            // Update varian jika dikirim
            if (isset($validated['varian'])) {
                $submittedIds = [];
                foreach ($validated['varian'] as $item) {
                    if (! empty($item['id_varian'])) {
                        $varian = VarianSku::where('id_varian', $item['id_varian'])
                            ->where('produk_id', $produk->id_produk)
                            ->first();

                        if ($varian) {
                            $varian->update([
                                'ukuran' => $item['ukuran'],
                                'warna' => $item['warna'],
                                'stok_fisik' => $item['stok_fisik'] ?? $varian->stok_fisik,
                            ]);
                            $submittedIds[] = $varian->id_varian;
                        }
                    } else {
                        $newVarian = $produk->varianSkus()->create([
                            'ukuran' => $item['ukuran'],
                            'warna' => $item['warna'],
                            'stok_fisik' => $item['stok_fisik'] ?? 0,
                        ]);
                        $submittedIds[] = $newVarian->id_varian;
                    }
                }
                $produk->varianSkus()->whereNotIn('id_varian', $submittedIds)->delete();
            }

            return $produk->fresh(['kategori', 'varianSkus']);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diperbarui',
                'data' => $produk,
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk "' . $produk->nama_produk . '" berhasil diperbarui!');
    }

    /**
     * Menghapus produk (otomatis cascade ke varian SKU).
     */
    public function destroy(Request $request, $id): RedirectResponse|JsonResponse
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar && ! str_starts_with($produk->gambar, 'http') && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        if (is_array($produk->galeri_gambar)) {
            foreach ($produk->galeri_gambar as $gPath) {
                if (is_string($gPath) && ! str_starts_with($gPath, 'http') && Storage::disk('public')->exists($gPath)) {
                    Storage::disk('public')->delete($gPath);
                }
            }
        }

        if ($produk->video && ! str_starts_with($produk->video, 'http') && Storage::disk('public')->exists($produk->video)) {
            Storage::disk('public')->delete($produk->video);
        }

        $namaProduk = $produk->nama_produk;
        $produk->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus beserta semua varian SKU terkait',
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk "' . $namaProduk . '" berhasil dihapus!');
    }

    /**
     * Endpoint API / Backend untuk mengatur persentase diskon per produk secara cepat.
     * Otomatis mengkalkulasi harga_coret (harga asli) dan harga_dasar (setelah diskon).
     */
    public function updateDiscount(Request $request, $id): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'diskon' => 'required|integer|min:0|max:100',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->setDiscountPercentage((int) $validated['diskon']);
        $produk->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Diskon produk berhasil diperbarui',
                'data' => [
                    'id_produk' => $produk->id_produk,
                    'nama_produk' => $produk->nama_produk,
                    'diskon' => $produk->diskon,
                    'harga_dasar' => (float) $produk->harga_dasar,
                    'harga_coret' => $produk->harga_coret ? (float) $produk->harga_coret : null,
                    'nominal_diskon' => $produk->nominal_diskon,
                ],
            ]);
        }

        return redirect()->back()->with('success', "Diskon {$produk->nama_produk} berhasil diubah menjadi {$produk->diskon}%");
    }
}
