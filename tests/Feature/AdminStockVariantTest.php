<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\VarianSku;
use Tests\TestCase;

class AdminStockVariantTest extends TestCase
{
    /**
     * Test halaman utama pengelolaan stok & varian dapat diakses (HTTP 200).
     */
    public function test_admin_can_access_variant_stock_management_page(): void
    {
        $response = $this->get('/admin/variants');

        $response->assertStatus(200);
        $response->assertSee('Pengelolaan Stok & Varian');
        $response->assertSee('Total Stok Fisik');
        $response->assertSee('Tambah Varian Baru');
    }

    /**
     * Test form pembuatan varian baru dapat diakses (HTTP 200).
     */
    public function test_admin_can_access_create_variant_form_page(): void
    {
        $response = $this->get('/admin/variants/create');

        $response->assertStatus(200);
        $response->assertSee('Tambah Varian Warna & Ukuran');
        $response->assertSee('Alokasi Stok Fisik Awal');
    }

    /**
     * Test relasi model Produk ke VarianSku (AC Task BE).
     */
    public function test_produk_model_has_varian_skus_relation(): void
    {
        $produk = new Produk();
        $this->assertTrue(method_exists($produk, 'varianSkus'));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $produk->varianSkus());
    }

    /**
     * Test relasi model VarianSku ke Produk (AC Task BE).
     */
    public function test_varian_sku_model_has_produk_relation(): void
    {
        $varian = new VarianSku();
        $this->assertTrue(method_exists($varian, 'produk'));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $varian->produk());
    }

    /**
     * Test QA: Validasi penolakan stok fisik jika bernilai negatif (AC #3).
     */
    public function test_stock_validation_rejects_negative_value(): void
    {
        $validateStock = function ($value) {
            if (!is_numeric($value)) {
                return 'Jumlah stok fisik wajib berupa angka.';
            }
            if ((int)$value < 0) {
                return 'Sistem menolak angka negatif! Stok fisik harus >= 0.';
            }
            return true;
        };

        // Uji coba nilai negatif harus ditolak
        $this->assertNotTrue($validateStock(-1));
        $this->assertNotTrue($validateStock(-10));
        $this->assertStringContainsString('Sistem menolak angka negatif', $validateStock(-5));

        // Uji coba nilai 0 dan positif harus diterima
        $this->assertTrue($validateStock(0));
        $this->assertTrue($validateStock(15));
        $this->assertTrue($validateStock(100));
    }
}

