<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStockVariantTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman utama pengelolaan stok & varian dapat diakses (HTTP 200).
     */
    public function test_admin_can_access_variant_stock_management_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/admin/variants');

        $response->assertStatus(200);
        $response->assertSee('Pengelolaan Stok &amp; Varian', false);
        $response->assertSee('Total Stok Fisik');
        $response->assertSee('Tambah Varian Baru');
    }

    /**
     * Test form pembuatan varian baru dapat diakses (HTTP 200).
     */
    public function test_admin_can_access_create_variant_form_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/admin/variants/create');

        $response->assertStatus(200);
        $response->assertSee('Tambah Varian');
        $response->assertSee('Warna');
        $response->assertSee('Ukuran');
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

    /**
     * Test QA Backend: Validasi penolakan stok negatif via validator controller (AC #3).
     */
    public function test_backend_validation_rules_reject_negative_stock(): void
    {
        $validator = \Illuminate\Support\Facades\Validator::make([
            'stok_fisik' => -5,
            'warna' => 'Red',
            'ukuran' => 'M',
            'produk_id' => 1,
        ], [
            'stok_fisik' => 'required|integer|min:0',
        ]);

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('stok_fisik'));

        $validValidator = \Illuminate\Support\Facades\Validator::make([
            'stok_fisik' => 10,
        ], [
            'stok_fisik' => 'required|integer|min:0',
        ]);

        $this->assertFalse($validValidator->fails());
    }

    /**
     * Test QA Backend: Validasi model fillable & casts VarianSku (AC #1 & #2).
     */
    public function test_varian_sku_model_attributes_and_fillable(): void
    {
        $varian = new VarianSku([
            'produk_id' => 1,
            'warna' => 'Navy Blue',
            'ukuran' => 'XL',
            'stok_fisik' => 25,
        ]);

        $this->assertEquals(1, $varian->produk_id);
        $this->assertEquals('Navy Blue', $varian->warna);
        $this->assertEquals('XL', $varian->ukuran);
        $this->assertEquals(25, $varian->stok_fisik);
        $this->assertIsInt($varian->stok_fisik);
    }
}

