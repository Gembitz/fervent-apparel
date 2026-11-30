<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleAndProductConnectivityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed produk wanita & seeder produk pria
        $kategoriWomen = Kategori::firstOrCreate(['nama_kategori' => 'Dresses']);
        $produkWomen = Produk::firstOrCreate(
            ['sku' => 'FA-BLZ-001'],
            [
                'kategori_id' => $kategoriWomen->id_kategori,
                'nama_produk' => 'Structured Azure Wrap Blazer',
                'brand'       => 'FERVENT ATELIER',
                'deskripsi'   => 'Blazer berstruktur wanita.',
                'harga_dasar' => 489000,
                'harga_coret' => 699000,
                'diskon'      => 30,
                'rating'      => 4.9,
                'status'      => 'active',
            ]
        );

        VarianSku::firstOrCreate(
            ['produk_id' => $produkWomen->id_produk, 'ukuran' => 'M'],
            ['warna' => '#1B2A4A', 'stok_fisik' => 10]
        );

        // Seed produk pria resmi
        $this->seed(\Database\Seeders\MenProductSeeder::class);
    }

    /**
     * Test bahwa saat melihat detail produk pria, yang muncul adalah produk pria (bukan baju wanita).
     */
    public function test_viewing_men_product_shows_men_item_not_women(): void
    {
        $response = $this->get('/products/kemeja-oxford-premium-slim-fit');

        $response->assertStatus(200);
        $response->assertSee('Kemeja Oxford Premium Slim Fit');
        $response->assertDontSee('Structured Azure Wrap Blazer');
    }

    /**
     * Test halaman Flash Sale (/sale) dapat diakses dan memuat komponen utama.
     */
    public function test_sale_page_loads_with_flash_sale_and_vouchers(): void
    {
        $response = $this->get(route('sale.index'));

        $response->assertStatus(200);
        $response->assertSee('FLASH SALE');
        $response->assertSee('Diskon 20%');
        $response->assertSee('Diskon 40%');
        $response->assertSee('Diskon 50%');
        $response->assertSee('Diskon 60%');
        $response->assertSee('Klaim Voucher Toko');
        $response->assertSee('ATELIER60');
        $response->assertSee('STUDIO50');
        $response->assertSee('BASICS40');
        $response->assertSee('MCMLUXE20');
        $response->assertSee('GRATISONGKIR');
    }

    /**
     * Test filter tier diskon di halaman Flash Sale.
     */
    public function test_sale_page_filter_discounts(): void
    {
        $response60 = $this->get(route('sale.index', ['discount' => 60]));
        $response60->assertStatus(200);

        $response50 = $this->get(route('sale.index', ['discount' => 50]));
        $response50->assertStatus(200);

        $response40 = $this->get(route('sale.index', ['discount' => 40]));
        $response40->assertStatus(200);

        $response20 = $this->get(route('sale.index', ['discount' => 20]));
        $response20->assertStatus(200);
    }

    /**
     * Test rute detail produk (/products/{slug}) dapat dibuka dari slug sale.
     */
    public function test_product_detail_can_be_viewed(): void
    {
        $produk = Produk::where('status', 'active')->first();
        $this->assertNotNull($produk);

        $response = $this->get(route('products.show', $produk->slug ?: $produk->id_produk));
        $response->assertStatus(200);
        $response->assertSee($produk->nama_produk);
    }

    /**
     * Test halaman Men (/men) dapat diakses dan memiliki tautan detail produk & keranjang.
     */
    public function test_men_page_loads_and_has_product_detail_links(): void
    {
        $response = $this->get(route('men.index'));

        $response->assertStatus(200);
        $response->assertSee('Koleksi Pria');
        $response->assertSee('Lihat Detail');
        $response->assertSee('addToCartMen');
    }

    /**
     * Test halaman New Release (/new-release) dapat diakses.
     */
    public function test_new_release_page_loads(): void
    {
        $response = $this->get(route('new-release.index'));

        $response->assertStatus(200);
    }

    /**
     * Test menambahkan produk ke keranjang belanja melalui API.
     */
    public function test_add_to_cart_authenticated(): void
    {
        $user = User::first() ?? User::factory()->create();
        $produk = Produk::where('status', 'active')->first();

        $response = $this->actingAs($user)->postJson(route('cart.add'), [
            'produk_id' => $produk->id_produk,
            'quantity'  => 1,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);
    }

    /**
     * Test halaman keranjang belanja otomatis ter-reset (kosong) ketika pengguna logout.
     */
    public function test_cart_resets_when_user_logs_out(): void
    {
        $user = User::factory()->create();
        $produk = Produk::where('status', 'active')->first();

        // 1. User login & tambah produk ke keranjang
        $this->actingAs($user)->postJson(route('cart.add'), [
            'produk_id' => $produk->id_produk,
            'quantity'  => 2,
        ])->assertStatus(200);

        $this->actingAs($user)->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee($produk->nama_produk);

        // 2. User logout
        $this->actingAs($user)->post(route('logout'));

        // 3. Halaman keranjang harus kosong (0 item) dan tidak menyimpan item user sebelumnya
        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Keranjang Anda Kosong')
            ->assertSee('Keranjang Belanja (0)')
            ->assertDontSee($produk->nama_produk);
    }
}
