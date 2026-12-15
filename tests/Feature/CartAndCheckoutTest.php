<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman keranjang belanja dapat diakses oleh pengguna login dengan status 200.
     */
    public function test_cart_page_renders_successfully(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $response = $this->actingAs($user)->get(route('cart.index'));

        $response->assertStatus(200);
        $response->assertSee('Keranjang Belanja');
    }

    /**
     * Test halaman checkout dapat diakses dengan status 200 dan memuat seluruh metode pembayaran & voucher.
     */
    public function test_checkout_page_renders_all_payment_methods(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);

        $kategori = Kategori::create([
            'nama_kategori' => 'Women Apparel',
            'trend_style' => 'Formal Chic',
            'bahan' => 'Silk & Wool',
        ]);

        $produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Structured Azure Wrap Blazer',
            'brand' => 'FERVENT ATELIER',
            'sku' => 'FA-BLZ-001',
            'harga_dasar' => 489000,
            'status' => 'active',
        ]);

        $varian = VarianSku::create([
            'produk_id' => $produk->id_produk,
            'ukuran' => 'M',
            'warna' => '#1B2A4A',
            'stok_fisik' => 10,
        ]);

        Keranjang::create([
            'user_id' => $user->id,
            'produk_id' => $produk->id_produk,
            'varian_sku_id' => $varian->id_varian,
            'kuantitas' => 1,
        ]);

        $response = $this->actingAs($user)->get(route('checkout'));
        $response->assertStatus(200);
        $response->assertSee('Metode Pembayaran');
        $response->assertSee('Virtual Account');
        $response->assertSee('BCA Virtual Account');
        $response->assertSee('Mandiri Bill Payment');
        $response->assertSee('BNI Virtual Account');
        $response->assertSee('BRI BRIVA');
        $response->assertSee('Permata Virtual Account');
        $response->assertSee('QRIS');
        $response->assertSee('Kartu Kredit / Debit Online');
        $response->assertSee('Bayar di Tempat (COD)');
        $response->assertSee('FERVENTVIP');
        $response->assertSee('GRATISONGKIR');
        $response->assertSee('Biaya Layanan &amp; Asuransi', false);
    }

    /**
     * Test proses submit order checkout membuat record pesanan dan pembayaran di database.
     */
    public function test_checkout_store_creates_order_and_payment(): void
    {
        $this->mock(MidtransService::class, function ($mock) {
            $mock->shouldReceive('chargeCoreApi')
                ->once()
                ->andReturn((object) [
                    'transaction_id' => 'trx-test-bca-001',
                    'va_numbers' => [
                        (object) ['bank' => 'bca', 'va_number' => '8277081234567890'],
                    ],
                ]);
        });

        $user = User::factory()->create(['role' => 'pelanggan']);
        $this->actingAs($user);

        $kategori = Kategori::create([
            'nama_kategori' => 'Women Apparel',
            'trend_style' => 'Formal Chic',
            'bahan' => 'Silk & Wool',
        ]);

        $produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Structured Azure Wrap Blazer',
            'brand' => 'FERVENT ATELIER',
            'sku' => 'FA-BLZ-001',
            'harga_dasar' => 489000,
            'status' => 'active',
        ]);

        VarianSku::create([
            'produk_id' => $produk->id_produk,
            'ukuran' => 'M',
            'warna' => '#1B2A4A',
            'stok_fisik' => 10,
        ]);

        $payload = [
            'items' => [
                [
                    'id' => $produk->id_produk,
                    'name' => $produk->nama_produk,
                    'price' => 489000,
                    'quantity' => 1,
                    'size' => 'M',
                    'color' => '#1B2A4A',
                ],
            ],
            'recipient_name'      => 'Jessica Pratama',
            'recipient_phone'     => '081234567890',
            'shipping_address'    => 'Jl. Senopati No. 42B',
            'city'                => 'Jakarta Selatan',
            'postal_code'         => '12160',
            'destination_city_id' => 151,
            'courier'             => 'jne',
            'courier_service'     => 'jne_reg',
            'shipping_cost'       => 19000,
            'payment_method'      => 'bca_va',
            'voucher_code'        => 'FERVENTVIP',
            'discount_amount'     => 73350,
            'notes'               => 'Tolong dipacking kayu jika memungkinkan',
        ];

        $response = $this->postJson(route('checkout.process'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'order_id',
            'invoice_number',
            'redirect_url',
        ]);

        $orderId = $response->json('order_id');

        // Test halaman sukses konfirmasi pembayaran
        $successResponse = $this->get(route('checkout.success', ['id' => $orderId]));
        $successResponse->assertStatus(200);
        $successResponse->assertSee('Menunggu Pembayaran');
        $successResponse->assertSee('BCA Virtual Account');
        $successResponse->assertSee('8277081234567890');
    }

    /**
     * Test checkout dengan metode pembayaran COD.
     */
    public function test_checkout_store_with_cod(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $this->actingAs($user);

        $kategori = Kategori::create([
            'nama_kategori' => 'Luxury Bags',
            'trend_style' => 'Street Luxury',
            'bahan' => 'Visetos Canvas',
        ]);

        $produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'MCM Stark Backpack',
            'brand' => 'MCM',
            'sku' => 'MCM-STK-4239575',
            'harga_dasar' => 18500000,
            'status' => 'active',
        ]);

        VarianSku::create([
            'produk_id' => $produk->id_produk,
            'ukuran' => 'Medium',
            'warna' => '#111827',
            'stok_fisik' => 5,
        ]);

        $payload = [
            'items' => [
                [
                    'id' => $produk->id_produk,
                    'name' => $produk->nama_produk,
                    'price' => 18500000,
                    'quantity' => 1,
                    'size' => 'Medium',
                    'color' => '#111827',
                ],
            ],
            'recipient_name'      => 'Jessica Pratama',
            'recipient_phone'     => '081234567890',
            'shipping_address'    => 'Jl. Senopati No. 42B',
            'city'                => 'Jakarta Selatan',
            'postal_code'         => '12160',
            'destination_city_id' => 151,
            'courier'             => 'jne',
            'courier_service'     => 'jne_reg',
            'shipping_cost'       => 19000,
            'payment_method'      => 'cod',
            'voucher_code'        => null,
            'discount_amount'     => 0,
        ];

        $response = $this->postJson(route('checkout.process'), $payload);
        $response->assertStatus(200);
        $orderId = $response->json('order_id');

        $successResponse = $this->get(route('checkout.success', ['id' => $orderId]));
        $successResponse->assertStatus(200);
        $successResponse->assertSee('Pesanan COD Berhasil Dibuat');
        $successResponse->assertSee('Siapkan Pembayaran Tunai Saat Kurir Tiba');
        $successResponse->assertDontSee('Pembayaran Terverifikasi');
        $successResponse->assertDontSee('Pembayaran Anda telah kami terima secara instan');
        $successResponse->assertSee('Diproses');

        $statusResponse = $this->getJson(route('checkout.status', ['id' => $orderId]));
        $statusResponse->assertStatus(200)
            ->assertJson([
                'is_paid'        => false,
                'status_pesanan' => 'diproses',
                'status_bayar'   => 'pending_cod',
            ]);

        // Pastikan resi tidak diisi dummy FRV... dan halaman profil menampilkan "Menunggu Resi"
        $this->assertDatabaseHas('pengiriman', [
            'id_pesanan' => $orderId,
            'nomor_resi' => null,
        ]);

        $profileResponse = $this->get(route('profile'));
        $profileResponse->assertStatus(200);
        $profileResponse->assertSee('Menunggu Resi');
    }

    /**
     * Test produk tanpa varian SKU memiliki stok 0 (tidak fallback ke 20).
     */
    public function test_add_to_cart_rejects_product_without_variant_sku(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $kategori = Kategori::create(['nama_kategori' => 'Accessories']);
        $produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Produk Tanpa Varian',
            'sku' => 'NO-VAR-001',
            'harga_dasar' => 150000,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->postJson(route('cart.add'), [
            'produk_id' => $produk->id_produk,
            'quantity'  => 1,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('keranjang', [
            'user_id'   => $user->id,
            'produk_id' => $produk->id_produk,
        ]);
    }

    /**
     * Test gambar produk hasil upload (path relatif products/uuid.webp)
     * menggunakan gambar_url (/storage/products/uuid.webp) di /collections, /cart, /checkout, dan /profile.
     */
    public function test_uploaded_product_image_uses_storage_url_across_pages(): void
    {
        $user = User::factory()->create(['role' => 'pelanggan']);
        $kategori = Kategori::create(['nama_kategori' => 'Outerwear']);

        $produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Uploaded Trench Coat',
            'sku'         => 'UPL-COAT-001',
            'harga_dasar' => 599000,
            'gambar'      => 'products/test-upload-uuid.webp',
            'status'      => 'active',
        ]);

        $varian = VarianSku::create([
            'produk_id'  => $produk->id_produk,
            'ukuran'     => 'L',
            'warna'      => '#1B2A4A',
            'stok_fisik' => 5,
        ]);

        Keranjang::create([
            'user_id'       => $user->id,
            'produk_id'     => $produk->id_produk,
            'varian_sku_id' => $varian->id_varian,
            'kuantitas'     => 1,
        ]);

        $pesanan = \App\Models\Pesanan::create([
            'user_id'              => $user->id,
            'kode_pesanan'         => 'ORD-IMG-001',
            'subtotal_produk'      => 599000,
            'ongkos_kirim'         => 18000,
            'total_tagihan'        => 618000,
            'status_pesanan'       => 'pending',
            'alamat_pengiriman_id' => null,
        ]);

        \App\Models\DetailPesanan::create([
            'pesanan_id'     => $pesanan->id_pesanan,
            'varian_sku_id'  => $varian->id_varian,
            'kuantitas'      => 1,
            'subtotal_harga' => 599000,
        ]);

        $expectedUrl = '/storage/products/test-upload-uuid.webp';

        $collectionsRes = $this->get(route('products.index'));
        $collectionsRes->assertStatus(200);
        $collectionsRes->assertSee($expectedUrl);

        $cartRes = $this->actingAs($user)->get(route('cart.index'));
        $cartRes->assertStatus(200);
        $cartRes->assertViewHas('cartItems', function ($items) use ($expectedUrl) {
            return collect($items)->contains(fn ($item) => ($item['image'] ?? null) === $expectedUrl);
        });

        $checkoutRes = $this->actingAs($user)->get(route('checkout'));
        $checkoutRes->assertStatus(200);
        $checkoutRes->assertViewHas('checkoutItems', function ($items) use ($expectedUrl) {
            return collect($items)->contains(fn ($item) => ($item['image'] ?? null) === $expectedUrl);
        });

        $profileRes = $this->actingAs($user)->get(route('profile'));
        $profileRes->assertStatus(200);
        $profileRes->assertSee("x-text=\"'• ' + order.date\"", false);
        $profileRes->assertDontSee('&bull; \' + order.date', false);
        $profileRes->assertViewHas('formattedOrders', function ($orders) use ($expectedUrl) {
            return collect($orders)->contains(function ($order) use ($expectedUrl) {
                return collect($order['items'] ?? [])->contains(function ($item) use ($expectedUrl) {
                    return ($item['image'] ?? null) === $expectedUrl
                        && ($item['category'] ?? null) === 'Outerwear';
                });
            });
        });
    }
}
