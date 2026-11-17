<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman keranjang belanja dapat diakses dengan status 200.
     */
    public function test_cart_page_renders_successfully(): void
    {
        $response = $this->get(route('cart.index'));
        $response->assertStatus(200);
        $response->assertSee('Keranjang Belanja');
        $response->assertSee('FERVENTVIP');
        $response->assertSee('GRATISONGKIR');
    }

    /**
     * Test halaman checkout dapat diakses dengan status 200 dan memuat seluruh metode pembayaran.
     */
    public function test_checkout_page_renders_all_payment_methods(): void
    {
        $response = $this->get(route('checkout.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengiriman &amp; Pembayaran', false);
        $response->assertSee('Virtual Account');
        $response->assertSee('BCA Virtual Account');
        $response->assertSee('Mandiri Virtual Account');
        $response->assertSee('BNI Virtual Account');
        $response->assertSee('BRI BRIVA');
        $response->assertSee('Permata Virtual Account');
        $response->assertSee('QRIS');
        $response->assertSee('Kartu Debit');
        $response->assertSee('COD (Bayar Tunai)');
        $response->assertSee('FERVENTVIP');
    }

    /**
     * Test proses submit order checkout membuat record pesanan dan pembayaran di database.
     */
    public function test_checkout_store_creates_order_and_payment(): void
    {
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

        $varian = VarianSku::create([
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
            'recipient_name'   => 'Jessica Pratama',
            'recipient_phone'  => '081234567890',
            'shipping_address' => 'Jl. Senopati No. 42B',
            'city'             => 'Jakarta Selatan',
            'postal_code'      => '12160',
            'courier'          => 'jne_reg',
            'shipping_cost'    => 18000,
            'payment_method'   => 'bca_va',
            'voucher_code'     => 'FERVENTVIP',
            'discount_amount'  => 50000,
            'notes'            => 'Tolong dipacking kayu jika memungkinkan',
        ];

        $response = $this->postJson(route('checkout.store'), $payload);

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
        $successResponse->assertSee('8277 0812 3456 7890');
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

        $varian = VarianSku::create([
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
            'recipient_name'   => 'Jessica Pratama',
            'recipient_phone'  => '081234567890',
            'shipping_address' => 'Jl. Senopati No. 42B',
            'city'             => 'Jakarta Selatan',
            'postal_code'      => '12160',
            'courier'          => 'sicepat',
            'shipping_cost'    => 20000,
            'payment_method'   => 'cod',
            'voucher_code'     => null,
            'discount_amount'  => 0,
        ];

        $response = $this->postJson(route('checkout.store'), $payload);
        $response->assertStatus(200);
        $orderId = $response->json('order_id');

        $successResponse = $this->get(route('checkout.success', ['id' => $orderId]));
        $successResponse->assertStatus(200);
        $successResponse->assertSee('Pesanan COD Berhasil Dikonfirmasi!');
    }
}
