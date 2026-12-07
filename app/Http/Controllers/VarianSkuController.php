<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\VarianSku;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VarianSkuController extends Controller
{
    /**
     * Mengonversi kode warna (hex atau nama warna) menjadi pasangan [nama_warna, hex_warna].
     */
    private function resolveColorDisplay(?string $rawColor): array
    {
        $val = trim((string) $rawColor);
        if ($val === '') {
            return ['Standar', '#1B2A4A'];
        }

        if (str_starts_with($val, '#')) {
            $hex = strtoupper($val);
            $nameMap = [
                '#111827' => 'Midnight Black',
                '#000000' => 'Black',
                '#1B2A4A' => 'Navy Blue',
                '#2563EB' => 'Azure Blue',
                '#DC2626' => 'Terracotta Red',
                '#0D9488' => 'Sage Green',
                '#F9FAFB' => 'Crisp White',
                '#FFFFFF' => 'White',
                '#6B7280' => 'Slate Gray',
                '#8B5A2B' => 'Cognac Brown',
            ];
            return [$nameMap[$hex] ?? $hex, $hex];
        }

        $lower = strtolower($val);
        $hexMap = [
            'black' => '#111827',
            'hitam' => '#111827',
            'navy' => '#1B2A4A',
            'biru' => '#2563EB',
            'blue' => '#2563EB',
            'merah' => '#DC2626',
            'red' => '#DC2626',
            'hijau' => '#0D9488',
            'green' => '#0D9488',
            'putih' => '#F9FAFB',
            'white' => '#F9FAFB',
            'abu' => '#6B7280',
            'gray' => '#6B7280',
            'coklat' => '#8B5A2B',
            'brown' => '#8B5A2B',
        ];

        $hex = '#1B2A4A';
        foreach ($hexMap as $keyword => $mappedHex) {
            if (str_contains($lower, $keyword)) {
                $hex = $mappedHex;
                break;
            }
        }

        return [$val, $hex];
    }

    /**
     * Mengambil seluruh data varian SKU riil dari database beserta produk & kategorinya.
     */
    private function getRealVariants(): array
    {
        return VarianSku::with(['produk.kategori'])
            ->latest('id_varian')
            ->get()
            ->map(function (VarianSku $v) {
                [$warnaNama, $warnaHex] = $this->resolveColorDisplay($v->warna);
                $baseSku = $v->produk?->sku ?: ('PRD-' . $v->produk_id);
                $sizeCode = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $v->ukuran));
                $skuCode = $baseSku . '-' . ($sizeCode ?: 'VAR') . '-' . $v->id_varian;

                return [
                    'id_varian'   => $v->id_varian,
                    'produk_id'   => $v->produk_id,
                    'nama_produk' => $v->produk?->nama_produk ?? 'Produk #' . $v->produk_id,
                    'sku'         => $skuCode,
                    'warna'       => $warnaNama,
                    'warna_hex'   => $warnaHex,
                    'ukuran'      => $v->ukuran ?? '-',
                    'stok_fisik'  => (int) $v->stok_fisik,
                    'harga'       => (float) ($v->produk?->harga_dasar ?? 0),
                    'kategori'    => $v->produk?->kategori?->nama_kategori ?? 'Umum',
                    'updated_at'  => $v->updated_at ? $v->updated_at->format('Y-m-d H:i') : '-',
                ];
            })
            ->all();
    }

    /**
     * Mengambil daftar produk induk riil dari database untuk dropdown tambah varian.
     */
    private function getRealProductsList(): array
    {
        return Produk::orderByDesc('id_produk')
            ->get(['id_produk', 'nama_produk', 'sku'])
            ->map(fn (Produk $p) => [
                'id_produk'   => $p->id_produk,
                'nama_produk' => $p->nama_produk,
                'kode'        => $p->sku ?: ('PRD-' . $p->id_produk),
            ])
            ->all();
    }

    /**
     * Tampilkan halaman utama Pengelolaan Stok & Varian SKU (Real-Time Database).
     */
    public function index(Request $request): View|JsonResponse
    {
        $variants = $this->getRealVariants();
        $products = $this->getRealProductsList();

        // Hitung statistik riil
        $totalUnits = array_sum(array_column($variants, 'stok_fisik'));
        $totalSkus = count($variants);
        $lowStockCount = count(array_filter($variants, fn ($v) => $v['stok_fisik'] > 0 && $v['stok_fisik'] <= 10));
        $outOfStockCount = count(array_filter($variants, fn ($v) => $v['stok_fisik'] <= 0));

        $stats = [
            'total_units'  => $totalUnits,
            'total_skus'   => $totalSkus,
            'low_stock'    => $lowStockCount,
            'out_of_stock' => $outOfStockCount,
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'data'     => $variants,
                'products' => $products,
                'stats'    => $stats,
            ]);
        }

        return view('admin.variants.index', compact('variants', 'products', 'stats'));
    }

    /**
     * Tampilkan form pembuatan varian baru dengan daftar produk riil dari database.
     */
    public function create(): View
    {
        $products = $this->getRealProductsList();
        return view('admin.variants.create', compact('products'));
    }

    // =========================================================================
    // BACKEND LOGIC: CRUD & Validasi Stok Varian SKU (Database Oriented)
    // Sesuai Task Teknis BE: Manajemen Stok Varian tanpa merubah Frontend
    // =========================================================================

    /**
     * Menyimpan Varian SKU baru ke database.
     * Acceptance Criteria:
     * - Admin dapat menambah varian warna & ukuran per produk.
     * - Sistem menolak input nilai stok berupa angka negatif (min:0).
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'produk_id'  => 'required|exists:produk,id_produk',
            'warna'      => 'required|string|max:50',
            'ukuran'     => 'required|string|max:20',
            'stok_fisik' => 'required|integer|min:0',
        ], [
            'produk_id.required' => 'Produk induk wajib dipilih.',
            'produk_id.exists'   => 'Produk induk tidak valid.',
            'warna.required'     => 'Warna varian wajib diisi.',
            'ukuran.required'    => 'Ukuran varian wajib diisi.',
            'stok_fisik.required'=> 'Jumlah stok fisik wajib diisi.',
            'stok_fisik.integer' => 'Jumlah stok fisik wajib berupa angka.',
            'stok_fisik.min'     => 'Sistem menolak nilai stok berupa angka negatif! Stok fisik minimal bernilai 0.',
        ]);

        $varian = \App\Models\VarianSku::create([
            'produk_id'  => $validated['produk_id'],
            'warna'      => $validated['warna'],
            'ukuran'     => $validated['ukuran'],
            'stok_fisik' => $validated['stok_fisik'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Varian SKU baru berhasil ditambahkan.',
                'data'    => $varian->load('produk.kategori'),
            ], 201);
        }

        return redirect()->back()->with('success', 'Varian SKU berhasil ditambahkan.');
    }

    /**
     * Memperbarui jumlah stok fisik per varian SKU (atau warna & ukuran).
     * Acceptance Criteria:
     * - Admin dapat memperbarui jumlah stok_fisik per varian SKU.
     * - Sistem menolak input nilai stok berupa angka negatif (min:0).
     */
    public function update(\Illuminate\Http\Request $request, $id)
    {
        $varian = \App\Models\VarianSku::findOrFail($id);

        $validated = $request->validate([
            'stok_fisik' => 'required|integer|min:0',
            'warna'      => 'nullable|string|max:50',
            'ukuran'     => 'nullable|string|max:20',
        ], [
            'stok_fisik.required' => 'Jumlah stok fisik wajib diisi.',
            'stok_fisik.integer'  => 'Jumlah stok fisik wajib berupa angka.',
            'stok_fisik.min'      => 'Sistem menolak nilai stok berupa angka negatif! Stok fisik minimal bernilai 0.',
        ]);

        $updateData = ['stok_fisik' => $validated['stok_fisik']];
        if (!empty($validated['warna'])) {
            $updateData['warna'] = $validated['warna'];
        }
        if (!empty($validated['ukuran'])) {
            $updateData['ukuran'] = $validated['ukuran'];
        }

        $varian->update($updateData);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Stok fisik varian SKU berhasil diperbarui.',
                'data'    => $varian->fresh('produk'),
            ]);
        }

        return redirect()->back()->with('success', 'Stok fisik varian SKU berhasil diperbarui.');
    }

    /**
     * Menghapus varian SKU.
     */
    public function destroy(\Illuminate\Http\Request $request, $id)
    {
        $varian = \App\Models\VarianSku::findOrFail($id);
        $varian->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Varian SKU berhasil dihapus.',
            ]);
        }

        return redirect()->back()->with('success', 'Varian SKU berhasil dihapus.');
    }
}

