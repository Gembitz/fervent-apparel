<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryGenderSeeder extends Seeder
{
    /**
     * Memisahkan kategori secara eksplisit antara koleksi Pria (Men) dan Wanita (Women)
     * serta memetakan ulang produk yang sudah ada agar tidak tercampur.
     */
    public function run(): void
    {
        // 1. Renaming kategori existing agar jelas membedakan Women vs Men
        $renameMap = [
            'Dresses'               => ['nama' => 'Dresses Women', 'gender' => 'women'],
            'Tops & Blouses'        => ['nama' => 'Atasan & Blouse Women', 'gender' => 'women'],
            'Outerwear'             => ['nama' => 'Outerwear Women', 'gender' => 'women'],
            'Pants & Trousers'      => ['nama' => 'Celana Women', 'gender' => 'women'],
            'Skirts'                => ['nama' => 'Skirts Women', 'gender' => 'women'],
            'Suits & Blazers'       => ['nama' => 'Blazer Women', 'gender' => 'women'],
            'Loungewear & Knitwear' => ['nama' => 'Knitwear Women', 'gender' => 'women'],
            'Accessories'           => ['nama' => 'Accessories Unisex', 'gender' => 'unisex'],
            "Men's Collection"      => ['nama' => 'Kemeja Men', 'gender' => 'men'],
        ];

        foreach ($renameMap as $oldName => $target) {
            $existing = Kategori::where('nama_kategori', $oldName)->first();
            if ($existing) {
                // Pastikan tidak duplikat jika nama target sudah ada
                $alreadyTarget = Kategori::where('nama_kategori', $target['nama'])
                    ->where('id_kategori', '!=', $existing->id_kategori)
                    ->first();

                if ($alreadyTarget) {
                    Produk::where('kategori_id', $existing->id_kategori)
                        ->update(['kategori_id' => $alreadyTarget->id_kategori]);
                    $alreadyTarget->update([
                        'gender' => $target['gender'],
                        'slug'   => Str::slug($target['nama']),
                    ]);
                    $existing->delete();
                } else {
                    $existing->update([
                        'nama_kategori' => $target['nama'],
                        'slug'          => Str::slug($target['nama']),
                        'gender'        => $target['gender'],
                    ]);
                }
            }
        }

        // 2. Pastikan seluruh kategori Women & Men yang spesifik tersedia lengkap
        $masterCategories = [
            // Kategori Khusus Wanita (Women)
            [
                'nama_kategori' => 'Kemeja Women',
                'gender'        => 'women',
                'trend_style'   => 'Minimalist / Smart Casual',
                'bahan'         => 'Katun Poplin / Linen / Sutra',
            ],
            [
                'nama_kategori' => 'Atasan & Blouse Women',
                'gender'        => 'women',
                'trend_style'   => 'Casual Chic / Minimalist',
                'bahan'         => 'Katun / Linen / Ribbed Knit',
            ],
            [
                'nama_kategori' => 'Dresses Women',
                'gender'        => 'women',
                'trend_style'   => 'Old Money / Evening Editorial',
                'bahan'         => 'Chiffon / Velvet / Silk',
            ],
            [
                'nama_kategori' => 'Skirts Women',
                'gender'        => 'women',
                'trend_style'   => 'Minimalist / Casual Chic',
                'bahan'         => 'Sutra / Pleated Satin',
            ],
            [
                'nama_kategori' => 'Blazer Women',
                'gender'        => 'women',
                'trend_style'   => 'Old Money / Tailored',
                'bahan'         => 'Wool Blend / Crepe',
            ],
            [
                'nama_kategori' => 'Outerwear Women',
                'gender'        => 'women',
                'trend_style'   => 'Old Money / Classic',
                'bahan'         => 'Wool Blend / Trench Gabardine',
            ],
            [
                'nama_kategori' => 'Celana Women',
                'gender'        => 'women',
                'trend_style'   => 'Minimalist / Tailored',
                'bahan'         => 'Crepe / Linen / Wide-Leg Twill',
            ],
            [
                'nama_kategori' => 'Knitwear Women',
                'gender'        => 'women',
                'trend_style'   => 'Casual Chic / Loungewear',
                'bahan'         => 'Katun Rajut / Cashmere Blend',
            ],

            // Kategori Khusus Pria (Men)
            [
                'nama_kategori' => 'Kemeja Men',
                'gender'        => 'men',
                'trend_style'   => 'Tailored Masculine / Smart Casual',
                'bahan'         => 'Oxford Cotton / Flannel',
            ],
            [
                'nama_kategori' => 'Kaos & Polo Men',
                'gender'        => 'men',
                'trend_style'   => 'Streetwear / Smart Casual',
                'bahan'         => 'Pique Cotton / Heavy Combed Cotton',
            ],
            [
                'nama_kategori' => 'Blazer Men',
                'gender'        => 'men',
                'trend_style'   => 'Old Money / Tailored Masculine',
                'bahan'         => 'Wool Blend / Suiting Fabric',
            ],
            [
                'nama_kategori' => 'Outerwear Men',
                'gender'        => 'men',
                'trend_style'   => 'Streetwear / Workwear',
                'bahan'         => 'Corduroy / Canvas / Water-Repellent Nylon',
            ],
            [
                'nama_kategori' => 'Celana Men',
                'gender'        => 'men',
                'trend_style'   => 'Smart Casual / Streetwear',
                'bahan'         => 'Stretch Twill Chino / Selvedge Denim',
            ],
            [
                'nama_kategori' => 'Knitwear Men',
                'gender'        => 'men',
                'trend_style'   => 'Minimalist / Old Money',
                'bahan'         => 'Merino Wool / Cotton Knit',
            ],

            // Kategori Unisex
            [
                'nama_kategori' => 'Accessories Unisex',
                'gender'        => 'unisex',
                'trend_style'   => 'Luxury / Editorial',
                'bahan'         => 'Leather / Coated Canvas',
            ],
        ];

        $categoryByName = [];
        foreach ($masterCategories as $catData) {
            $kat = Kategori::updateOrCreate(
                ['nama_kategori' => $catData['nama_kategori']],
                [
                    'slug'        => Str::slug($catData['nama_kategori']),
                    'gender'      => $catData['gender'],
                    'trend_style' => $catData['trend_style'],
                    'bahan'       => $catData['bahan'],
                ]
            );
            $categoryByName[$catData['nama_kategori']] = $kat->id_kategori;
        }

        // 3. Petakan ulang produk yang sudah ada di database ke kategori gender yang benar
        $allProducts = Produk::all();
        foreach ($allProducts as $produk) {
            $nameLower = strtolower((string) $produk->nama_produk);
            $skuUpper  = strtoupper((string) $produk->sku);
            $targetCat = null;

            // Produk Wanita spesifik
            if (Str::contains($nameLower, ['blouse', 'jumpsuit'])) {
                $targetCat = 'Atasan & Blouse Women';
                // Perbaiki SKU jika masih memakai prefix FRV-MEN padahal blouse wanita
                if (str_starts_with($skuUpper, 'FRV-MEN-')) {
                    $produk->sku = 'FA-BLS-' . str_pad((string) $produk->id_produk, 3, '0', STR_PAD_LEFT);
                }
            } elseif (Str::contains($nameLower, ['dress', 'gown'])) {
                $targetCat = 'Dresses Women';
            } elseif (Str::contains($nameLower, ['skirt', 'rok'])) {
                $targetCat = 'Skirts Women';
            } elseif (Str::contains($nameLower, ['palazzo'])) {
                $targetCat = 'Celana Women';
            } elseif (Str::contains($nameLower, ['trench coat'])) {
                $targetCat = 'Outerwear Women';
            } elseif (Str::contains($nameLower, ['knit top'])) {
                $targetCat = 'Knitwear Women';
            } elseif (Str::contains($nameLower, ['wrap blazer'])) {
                $targetCat = 'Blazer Women';
            } elseif (Str::contains($nameLower, ['backpack', 'bag', 'tas', 'mcm'])) {
                $targetCat = 'Accessories Unisex';
            }
            // Produk Pria spesifik (berdasarkan nama atau SKU FRV-MEN)
            elseif (Str::contains($nameLower, ['kemeja'])) {
                $targetCat = 'Kemeja Men';
            } elseif (Str::contains($nameLower, ['polo', 'kaos', 't-shirt'])) {
                $targetCat = 'Kaos & Polo Men';
            } elseif (Str::contains($nameLower, ['chino', 'denim jeans', 'celana denim'])) {
                $targetCat = 'Celana Men';
            } elseif (Str::contains($nameLower, ['jacket', 'jaket', 'bomber', 'workwear'])) {
                $targetCat = 'Outerwear Men';
            } elseif (Str::contains($nameLower, ['double-breasted blazer', 'structured modern fit']) || str_starts_with($skuUpper, 'FRV-MEN-')) {
                $targetCat = Str::contains($nameLower, 'blazer') ? 'Blazer Men' : 'Kemeja Men';
            }

            if ($targetCat && isset($categoryByName[$targetCat])) {
                $produk->kategori_id = $categoryByName[$targetCat];
                $produk->save();
            }
        }
    }
}
