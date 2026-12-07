<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->customer = User::factory()->create([
            'role' => 'pelanggan',
        ]);

        $this->kategori = Kategori::create([
            'nama_kategori' => 'T-Shirt & Tops',
            'trend_style' => 'Casual',
            'bahan' => 'Katun Combed 30s',
            'diskon' => 0,
        ]);
    }

    public function test_guest_cannot_access_produk_crud(): void
    {
        $response = $this->getJson(route('admin.produk.index'));
        $response->assertStatus(401);

        $response = $this->postJson(route('admin.produk.store'), []);
        $response->assertStatus(401);
    }

    public function test_non_admin_cannot_access_produk_crud(): void
    {
        $response = $this->actingAs($this->customer)->getJson(route('admin.produk.index'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->customer)->postJson(route('admin.produk.store'), [
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Baju Test Non Admin',
            'harga_dasar' => 150000,
        ]);
        $response->assertStatus(403);
    }

    public function test_admin_can_read_produk_list(): void
    {
        Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Oversized Cotton Tee',
            'harga_dasar' => 125000,
            'deskripsi' => 'Kaos nyaman dan lembut',
            'rating' => 4.8,
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.produk.index'));

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.nama_produk', 'Oversized Cotton Tee');
    }

    public function test_admin_can_create_produk_with_varian_skus(): void
    {
        $payload = [
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Fervent Signature Hoodie',
            'deskripsi' => 'Hoodie fleece tebal berkualitas tinggi',
            'harga_dasar' => 350000,
            'rating' => 5.0,
            'varian' => [
                [
                    'ukuran' => 'M',
                    'warna' => 'Black',
                    'stok_fisik' => 20,
                ],
                [
                    'ukuran' => 'L',
                    'warna' => 'Navy',
                    'stok_fisik' => 15,
                ],
            ],
        ];

        $response = $this->actingAs($this->admin)->postJson(route('admin.produk.store'), $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_produk', 'Fervent Signature Hoodie');

        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Fervent Signature Hoodie',
            'harga_dasar' => 350000,
        ]);

        $this->assertDatabaseHas('varian_skus', [
            'ukuran' => 'M',
            'warna' => 'Black',
            'stok_fisik' => 20,
        ]);

        $this->assertDatabaseHas('varian_skus', [
            'ukuran' => 'L',
            'warna' => 'Navy',
            'stok_fisik' => 15,
        ]);
    }

    public function test_admin_can_read_single_produk_detail(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Denim Jacket Classic',
            'harga_dasar' => 450000,
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.produk.show', $produk->id_produk));

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id_produk', $produk->id_produk)
            ->assertJsonPath('data.nama_produk', 'Denim Jacket Classic');
    }

    public function test_admin_can_update_produk_and_its_varians(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Linen Shirt',
            'harga_dasar' => 200000,
        ]);

        $varian1 = $produk->varianSkus()->create([
            'ukuran' => 'S',
            'warna' => 'Putih',
            'stok_fisik' => 10,
        ]);

        $varian2 = $produk->varianSkus()->create([
            'ukuran' => 'M',
            'warna' => 'Putih',
            'stok_fisik' => 5,
        ]);

        $updatePayload = [
            'nama_produk' => 'Premium Linen Shirt',
            'harga_dasar' => 225000,
            'varian' => [
                [
                    'id_varian' => $varian1->id_varian,
                    'ukuran' => 'S',
                    'warna' => 'Broken White',
                    'stok_fisik' => 12,
                ],
                [
                    'ukuran' => 'XL',
                    'warna' => 'Beige',
                    'stok_fisik' => 8,
                ],
            ],
        ];

        $response = $this->actingAs($this->admin)->putJson(route('admin.produk.update', $produk->id_produk), $updatePayload);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_produk', 'Premium Linen Shirt');

        $this->assertDatabaseHas('produk', [
            'id_produk' => $produk->id_produk,
            'nama_produk' => 'Premium Linen Shirt',
            'harga_dasar' => 225000,
        ]);

        // Varian1 terupdate
        $this->assertDatabaseHas('varian_skus', [
            'id_varian' => $varian1->id_varian,
            'warna' => 'Broken White',
            'stok_fisik' => 12,
        ]);

        // Varian baru bertambah
        $this->assertDatabaseHas('varian_skus', [
            'ukuran' => 'XL',
            'warna' => 'Beige',
            'stok_fisik' => 8,
        ]);

        // Varian2 yang tidak disertakan terhapus
        $this->assertDatabaseMissing('varian_skus', [
            'id_varian' => $varian2->id_varian,
        ]);
    }

    public function test_deleting_produk_automatically_cascades_delete_to_varian_skus(): void
    {
        $produk = Produk::create([
            'kategori_id' => $this->kategori->id_kategori,
            'nama_produk' => 'Produk Akan Dihapus',
            'harga_dasar' => 100000,
        ]);

        $varian = $produk->varianSkus()->create([
            'ukuran' => 'M',
            'warna' => 'Merah',
            'stok_fisik' => 10,
        ]);

        $this->assertDatabaseHas('produk', ['id_produk' => $produk->id_produk]);
        $this->assertDatabaseHas('varian_skus', ['id_varian' => $varian->id_varian]);

        $response = $this->actingAs($this->admin)->deleteJson(route('admin.produk.destroy', $produk->id_produk));

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        // Pastikan produk terhapus
        $this->assertDatabaseMissing('produk', [
            'id_produk' => $produk->id_produk,
        ]);

        // Pastikan varian SKU terkait ikut terhapus via cascade
        $this->assertDatabaseMissing('varian_skus', [
            'id_varian' => $varian->id_varian,
            'produk_id' => $produk->id_produk,
        ]);
    }
}

