<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use App\Support\VideoUrlResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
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
     * Test halaman Men (/men) dapat diakses, memiliki tautan langsung ke detail produk,
     * serta kartu bersih tanpa overlay "Lihat Detail" dan "+ Tambah ke Keranjang".
     */
    public function test_men_page_loads_and_has_product_detail_links(): void
    {
        $response = $this->get(route('men.index'));

        $response->assertStatus(200);
        $response->assertSee('Koleksi Pria');
        $response->assertSee('/products/');
        $response->assertDontSee('Lihat Detail');
        $response->assertDontSee('+ Tambah ke Keranjang');
    }

    /**
     * Test halaman New Release (/new-release) dapat diakses dan hanya menampilkan maksimal 10 produk paling baru ditambahkan.
     */
    public function test_new_release_page_loads(): void
    {
        $kategori = Kategori::first() ?? Kategori::create(['nama_kategori' => 'Dresses']);

        // Pastikan ada lebih dari 10 produk di database dan tambahkan 1 produk paling baru
        for ($i = 1; $i <= 11; $i++) {
            Produk::firstOrCreate(
                ['sku' => 'NR-TEST-' . $i],
                [
                    'kategori_id' => $kategori->id_kategori,
                    'nama_produk' => 'Koleksi Lama Ke-' . $i,
                    'brand'       => 'FERVENT ATELIER',
                    'harga_dasar' => 300000 + ($i * 10000),
                    'status'      => 'active',
                ]
            );
        }

        $newestProduk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'sku'         => 'NR-LATEST-999',
            'nama_produk' => 'Jaket Editorial Terbaru Paling Akhir',
            'brand'       => 'FERVENT STUDIO',
            'harga_dasar' => 599000,
            'status'      => 'active',
        ]);

        $response = $this->get(route('new-release.index'));

        $response->assertStatus(200);
        $response->assertSee($newestProduk->nama_produk);
        $productsInView = $response->viewData('products');
        $this->assertLessThanOrEqual(10, count($productsInView));
        $this->assertEquals($newestProduk->id_produk, $productsInView[0]['id']);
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
<<<<<<< HEAD
     * Test toast di halaman utama menggunakan textContent (aman dari injeksi HTML/XSS).
     */
    public function test_homepage_toast_uses_safe_text_content_instead_of_inner_html(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertDontSee('toast.innerHTML', false);
        $response->assertSee('msgSpan.textContent = msg', false);
    }

    /**
     * Test halaman /men, /collections/men, /collections-page, /admin, dan review deterministik di /collections.
     */
    public function test_mvc_routes_and_deterministic_reviews_work(): void
    {
        $menRes = $this->get(route('men.index'));
        $menRes->assertStatus(200);
        $menRes->assertViewHas('menProducts');

        $collectionsMenRes = $this->get('/collections/men');
        $collectionsMenRes->assertStatus(200);
        $collectionsMenRes->assertViewHas('menProducts');

        $collectionsPageRes = $this->get(route('collections.index'));
        $collectionsPageRes->assertStatus(200);

        $admin = User::factory()->create(['role' => 'admin']);
        $adminRes = $this->actingAs($admin)->get('/admin');
        $adminRes->assertRedirect(route('admin.products.index'));

        $firstCollections = $this->get(route('products.index'));
        $secondCollections = $this->get(route('products.index'));
        $firstCollections->assertStatus(200);
        $secondCollections->assertStatus(200);

        $firstProducts = $firstCollections->viewData('products');
        $secondProducts = $secondCollections->viewData('products');
        $this->assertNotEmpty($firstProducts);
        $this->assertSame($firstProducts[0]['reviews'], $secondProducts[0]['reviews']);
=======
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

        // 3. Halaman keranjang guest harus kosong (0 item) dan tidak membocorkan item user sebelumnya
        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Keranjang Anda Kosong')
            ->assertSee('Keranjang Belanja (0)')
            ->assertDontSee($produk->nama_produk);

        // 4. Akun lain yang login tidak melihat keranjang user pertama
        $otherUser = User::factory()->create();
        $this->assertSame(0, \App\Models\Keranjang::where('user_id', $otherUser->id)->count());
        $this->actingAs($otherUser)->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee('Keranjang Anda Kosong')
            ->assertSee('Keranjang Belanja (0)');
        $this->actingAs($otherUser)->post(route('logout'));

        // 5. User pertama login kembali -> isi keranjang tetap tersimpan dari database
        $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $this->get(route('cart.index'))
            ->assertStatus(200)
            ->assertSee($produk->nama_produk)
            ->assertSee('Keranjang Belanja (1)');
    }

    /**
     * Test halaman Women tidak tercampur produk Men dan halaman Men tidak tercampur produk Women.
     */
    public function test_women_and_men_pages_strictly_separate_products_by_gender(): void
    {
        $womenResponse = $this->get('/collections/women');
        $womenResponse->assertStatus(200);
        $womenResponse->assertSee('Structured Azure Wrap Blazer');
        $womenResponse->assertDontSee('Celana Chino Tapered Fit');
        $womenResponse->assertDontSee('Blazer Structured Modern Fit');

        // Verifikasi langsung data produk yang dikirim ke view Women tidak berisi produk Men
        $womenProducts = collect($womenResponse->viewData('products'))->pluck('name')->all();
        $this->assertContains('Structured Azure Wrap Blazer', $womenProducts);
        $this->assertNotContains('Kemeja Oxford Premium Slim Fit', $womenProducts);
        $this->assertNotContains('Celana Chino Tapered Fit', $womenProducts);

        $menResponse = $this->get(route('men.index'));
        $menResponse->assertStatus(200);
        $menResponse->assertSee('Kemeja Oxford Premium Slim Fit');
        $menResponse->assertSee('Kemeja Men');
        $menResponse->assertDontSee('Structured Azure Wrap Blazer');
    }

    /**
     * Test galeri foto produk hanya menampilkan foto utama + foto galeri manual (tanpa foto dummy acak)
     * serta video produk dirender dengan autoplay & loop.
     */
    public function test_product_gallery_uses_manual_images_only_and_video_autoplays_with_loop(): void
    {
        $kategoriMen = Kategori::where('gender', 'men')->firstOrFail();

        $produk = Produk::create([
            'kategori_id'   => $kategoriMen->id_kategori,
            'nama_produk'   => 'Denim Selvedge Manual Gallery',
            'brand'         => 'FERVENT DENIM',
            'sku'           => 'FRV-MEN-999',
            'harga_dasar'   => 499000,
            'status'        => 'active',
            'gambar'        => 'https://example.com/main-jeans.jpg',
            'galeri_gambar' => [
                'https://example.com/back-jeans.jpg',
                'https://example.com/detail-jeans.jpg',
            ],
            'video'         => 'https://example.com/jeans-lookbook.mp4',
        ]);

        // Pastikan gallery_images hanya berisi 3 foto (1 utama + 2 manual), tanpa foto dummy acak
        $this->assertSame([
            'https://example.com/main-jeans.jpg',
            'https://example.com/back-jeans.jpg',
            'https://example.com/detail-jeans.jpg',
        ], $produk->gallery_images);

        $response = $this->get(route('products.show', $produk->slug));
        $response->assertStatus(200);
        $response->assertSee('https://example.com/jeans-lookbook.mp4', false);
        $response->assertSee('autoplay', false);
        $response->assertSee('loop', false);
        $response->assertDontSee('photo-1515886657613-9f3515b0c78f', false);
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
    }

    /**
     * Test kartu katalog bersih dari tombol Virtual Try-On (hanya tersedia di halaman detail produk)
     * dan resolver tautan video Pinterest menghasilkan MP4 langsung.
     */
    public function test_virtual_tryon_only_appears_on_product_detail_and_pinterest_video_resolves_to_mp4(): void
    {
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertDontSee('anywear.decart.ai/widget', false)
            ->assertDontSee('<span>Virtual Try-On</span>', false);

        $this->get('/collections/women')
            ->assertStatus(200)
            ->assertDontSee('<span>Virtual Try-On</span>', false);

        $this->get('/men')
            ->assertStatus(200)
            ->assertDontSee('<span>Virtual Try-On</span>', false);

        $this->get(route('sale.index'))
            ->assertStatus(200)
            ->assertDontSee('<span>Virtual Try-On</span>', false);

        $produk = Produk::where('status', 'active')->firstOrFail();
        $this->get(route('products.show', $produk->slug))
            ->assertStatus(200)
            ->assertSee('<span>Virtual Try-On</span>', false)
            ->assertDontSee('anywear.decart.ai/widget', false);

        Http::fake([
            'pin.it/*' => Http::response(
                '<meta property="og:video" content="https://v1.pinimg.com/videos/iht/expMp4/demo/clip_720w.mp4">',
                200
            ),
        ]);

        $resolved = VideoUrlResolver::resolve('https://pin.it/abc123');
        $this->assertSame('https://v1.pinimg.com/videos/iht/expMp4/demo/clip_720w.mp4', $resolved);
    }

    /**
     * Test drawer menu mobile (#mobile-nav-drawer) berada di luar <header> (agar tidak terpotong backdrop-blur),
     * menggunakan tinggi header valid Tailwind v3, dan tidak menampilkan badge pesanan hardcoded saat belum ada pesanan.
     */
    public function test_mobile_hamburger_drawer_is_outside_header_and_renders_cleanly(): void
    {
        $response = $this->get(route('products.index'));
        $response->assertStatus(200);

        $html = $response->getContent();
        $headerClosePos = strpos($html, '</header>');
        $drawerPos = strpos($html, 'id="mobile-nav-drawer"');

        $this->assertNotFalse($headerClosePos);
        $this->assertNotFalse($drawerPos);
        $this->assertGreaterThan($headerClosePos, $drawerPos, 'Mobile drawer harus berada di luar </header>');

        $response->assertSee('h-16 sm:h-[72px]', false);
        $response->assertDontSee('h-18', false);
        $response->assertSee('overflow-x-clip', false);
        $response->assertDontSee('Dalam Pengiriman', false);
    }
}
