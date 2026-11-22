<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDiscountTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $this->customer = User::create([
            'name' => 'Customer Test',
            'email' => 'customer@test.com',
            'password' => bcrypt('password123'),
            'role' => 'pelanggan',
        ]);

        $this->kategori = Kategori::create([
            'nama_kategori' => 'Atasan Pria',
            'trend_style' => 'Casual',
            'bahan' => 'Katun',
        ]);
    }

    /**
     * Test admin dapat mengatur diskon persentase dan harga coret terhitung otomatis.
     */
    public function test_admin_can_set_discount_percentage_and_calculate_strike_price(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Kemeja Katun Casual',
            'harga_dasar' => 200000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin)->patchJson("/admin/products/{$produk->id_produk}/discount", [
            'diskon' => 25,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'id_produk' => $produk->id_produk,
                'diskon' => 25,
                'harga_dasar' => 150000,
                'harga_coret' => 200000,
                'nominal_diskon' => 50000,
            ],
        ]);

        $this->assertDatabaseHas('produk', [
            'id_produk' => $produk->id_produk,
            'diskon' => 25,
            'harga_dasar' => 150000,
            'harga_coret' => 200000,
        ]);
    }

    /**
     * Test diskon 0% menghapus harga coret dan mengembalikan harga dasar asli.
     */
    public function test_setting_discount_to_zero_resets_pricing(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Jaket Denim',
            'harga_dasar' => 300000,
            'status' => 'active',
        ]);

        // Beri diskon 50%
        $produk->setDiscountPercentage(50);
        $produk->save();
        $this->assertEquals(150000, $produk->harga_dasar);
        $this->assertEquals(300000, $produk->harga_coret);

        // Reset diskon ke 0%
        $response = $this->actingAs($this->admin)->patchJson("/admin/products/{$produk->id_produk}/discount", [
            'diskon' => 0,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'diskon' => 0,
                'harga_dasar' => 300000,
                'harga_coret' => null,
                'nominal_diskon' => 0,
            ],
        ]);
    }

    /**
     * Test sistem menolak diskon tidak valid (negatif atau > 100%).
     */
    public function test_system_rejects_invalid_discount_percentage(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Celana Chino',
            'harga_dasar' => 250000,
            'status' => 'active',
        ]);

        // Diskon negatif
        $resNegative = $this->actingAs($this->admin)->patchJson("/admin/products/{$produk->id_produk}/discount", [
            'diskon' => -10,
        ]);
        $resNegative->assertStatus(422);

        // Diskon lebih dari 100%
        $resExceed = $this->actingAs($this->admin)->patchJson("/admin/products/{$produk->id_produk}/discount", [
            'diskon' => 105,
        ]);
        $resExceed->assertStatus(422);
    }

    /**
     * Test user non-admin tidak dapat mengubah diskon produk.
     */
    public function test_non_admin_cannot_update_discount(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Kaos Polos',
            'harga_dasar' => 100000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->customer)->patchJson("/admin/products/{$produk->id_produk}/discount", [
            'diskon' => 20,
        ]);

        // Non-admin dilarang akses (redirect / 403)
        $this->assertTrue(in_array($response->status(), [302, 403]));
    }

    /**
     * Test produk berdiskon tampil dengan harga coret dan diskon di katalog backend controller.
     */
    public function test_discounted_product_appears_with_strike_price_in_catalog(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Sepatu Kulit Formal',
            'harga_dasar' => 500000,
            'status' => 'active',
        ]);

        $produk->setDiscountPercentage(20);
        $produk->save();

        // Panggil endpoint katalog produk
        $response = $this->get('/collections');

        $response->assertStatus(200);
        $response->assertViewHas('products', function ($products) use ($produk) {
            $item = collect($products)->firstWhere('id', $produk->id_produk);
            return $item !== null 
                && $item['price'] == 400000 
                && $item['originalPrice'] == 500000 
                && $item['discount'] == 20;
        });
    }

    /**
     * Test produk yang memiliki diskon otomatis muncul di menu / filter SALE.
     */
    public function test_discounted_product_automatically_appears_in_sale_menu(): void
    {
        // 1. Produk tanpa diskon
        $normalProduct = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Baju Normal Non Diskon',
            'harga_dasar' => 150000,
            'status' => 'active',
        ]);

        // 2. Produk dengan diskon
        $saleProduct = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Baju Promo Diskon Besar',
            'harga_dasar' => 200000,
            'status' => 'active',
        ]);
        $saleProduct->setDiscountPercentage(30);
        $saleProduct->save();

        // Akses menu SALE
        $response = $this->get('/collections?badge=SALE');

        $response->assertStatus(200);
        $response->assertViewHas('products', function ($products) use ($normalProduct, $saleProduct) {
            $collection = collect($products);
            $hasSaleProduct = $collection->contains('id', $saleProduct->id_produk);
            $hasNormalProduct = $collection->contains('id', $normalProduct->id_produk);

            // Harus ada produk diskon dan TIDAK ada produk non-diskon
            return $hasSaleProduct && !$hasNormalProduct;
        });
    }

    /**
     * Test produk yang diskonnya sudah dicabut/dihapus (0%) otomatis hilang dari menu SALE.
     */
    public function test_product_with_removed_discount_does_not_appear_in_sale_menu(): void
    {
        $product = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Baju Eks Diskon',
            'harga_dasar' => 200000,
            'badge' => 'SALE',
            'status' => 'active',
        ]);

        // Beri diskon awal
        $product->setDiscountPercentage(20);
        $product->save();

        // Pastikan muncul di sale saat diskon aktif
        $resBefore = $this->get('/collections?badge=SALE');
        $resBefore->assertViewHas('products', function ($products) use ($product) {
            return collect($products)->contains('id', $product->id_produk);
        });

        // Hapus diskon produk (set ke 0%)
        $product->setDiscountPercentage(0);
        $product->save();

        // Verifikasi TIDAK muncul lagi di menu SALE
        $resAfter = $this->get('/collections?badge=SALE');
        $resAfter->assertViewHas('products', function ($products) use ($product) {
            return !collect($products)->contains('id', $product->id_produk);
        });
    }
}
