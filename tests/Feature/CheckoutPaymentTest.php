<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class CheckoutPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Produk $produk;
    protected VarianSku $varian;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $kategori = Kategori::create([
            'nama_kategori' => 'Kemeja Men',
            'slug'          => 'kemeja-men',
            'gender'        => 'men',
        ]);
        $this->produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Kemeja Oxford Premium',
            'brand'       => 'FERVENT MEN',
            'sku'         => 'FRV-CHK-001',
            'harga_dasar' => 349000,
            'status'      => 'active',
        ]);
        $this->varian = VarianSku::create([
            'produk_id'  => $this->produk->id_produk,
            'ukuran'     => 'M',
            'warna'      => '#1B2A4A',
            'stok_fisik' => 10,
        ]);

        Keranjang::create([
            'user_id'       => $this->user->id,
            'produk_id'     => $this->produk->id_produk,
            'varian_sku_id' => $this->varian->id_varian,
            'kuantitas'     => 1,
        ]);
    }

    public function test_checkout_cod_succeeds_and_matches_exact_total(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('checkout.process'), [
            'items'            => [[
                'id'       => $this->produk->id_produk,
                'name'     => $this->produk->nama_produk,
                'price'    => 349000,
                'quantity' => 1,
                'size'     => 'M',
                'color'    => '#1B2A4A',
            ]],
            'recipient_name'   => 'Budi Santoso',
            'recipient_phone'  => '081234567890',
            'shipping_address' => 'Jl. Pandanaran No. 58, Semarang',
            'courier'          => 'jne',
            'shipping_cost'    => 18000,
            'payment_method'   => 'cod',
            'discount_amount'  => 52350,
            'voucher_code'     => 'FERVENTVIP',
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        // Total tagihan harus persis 349000 + 18000 - 52350 = 314650 (tanpa biaya tersembunyi)
        $this->assertDatabaseHas('pesanan', [
            'user_id'                   => $this->user->id,
            'total_tagihan'             => 314650,
            'metode_pembayaran_dipilih' => 'cod',
            'status_pesanan'            => 'diproses',
        ]);
    }

    public function test_checkout_qris_sends_matching_gross_amount_and_item_details(): void
    {
        $mock = Mockery::mock(MidtransService::class);
        $mock->shouldReceive('chargeCoreApi')
            ->once()
            ->withArgs(function ($paymentType, $transactionDetails, $customerDetails, $itemDetails) {
                $sumItems = collect($itemDetails)->sum(fn ($i) => $i['price'] * $i['quantity']);
                return $paymentType === 'qris'
                    && $transactionDetails['gross_amount'] === $sumItems
                    && $transactionDetails['gross_amount'] === 314650;
            })
            ->andReturn((object) [
                'transaction_id' => 'trx-qris-001',
                'qr_string'      => '000201010212MOCKQRIS',
                'actions'        => [
                    (object) ['name' => 'generate-qr-code', 'url' => 'https://api.sandbox.midtrans.com/v2/qris/mock/qr-code'],
                ],
            ]);
        $this->app->instance(MidtransService::class, $mock);

        $response = $this->actingAs($this->user)->postJson(route('checkout.process'), [
            'items'            => [[
                'id'       => $this->produk->id_produk,
                'name'     => $this->produk->nama_produk,
                'price'    => 349000,
                'quantity' => 1,
                'size'     => 'M',
                'color'    => '#1B2A4A',
            ]],
            'recipient_name'   => 'Budi Santoso',
            'recipient_phone'  => '081234567890',
            'shipping_address' => 'Jl. Pandanaran No. 58, Semarang',
            'courier'          => 'jne',
            'shipping_cost'    => 18000,
            'payment_method'   => 'qris',
            'discount_amount'  => 52350.4, // Desimal dibulatkan presisi ke integer
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('pembayaran', [
            'transaction_id' => 'trx-qris-001',
            'qr_code_url'    => 'https://api.sandbox.midtrans.com/v2/qris/mock/qr-code',
            'jumlah_bayar'   => 314650,
        ]);
    }

    public function test_checkout_credit_card_cicilan_maps_to_valid_midtrans_credit_card_channel(): void
    {
        $mock = Mockery::mock(MidtransService::class);
        $mock->shouldReceive('createSnapTransaction')
            ->once()
            ->withArgs(function ($transactionDetails, $customerDetails, $itemDetails, $enabledPayments) {
                return $enabledPayments === ['credit_card']
                    && $transactionDetails['gross_amount'] === 367000;
            })
            ->andReturn([
                'token'        => 'snap-token-mock-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/mock',
            ]);
        $this->app->instance(MidtransService::class, $mock);

        $response = $this->actingAs($this->user)->postJson(route('checkout.process'), [
            'items'            => [[
                'id'       => $this->produk->id_produk,
                'name'     => $this->produk->nama_produk,
                'price'    => 349000,
                'quantity' => 1,
            ]],
            'recipient_name'   => 'Budi Santoso',
            'recipient_phone'  => '081234567890',
            'shipping_address' => 'Jl. Pandanaran No. 58, Semarang',
            'courier'          => 'jne',
            'shipping_cost'    => 18000,
            'payment_method'   => 'credit_card_cicilan',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success'    => true,
                'snap_token' => 'snap-token-mock-123',
            ]);
    }
}
