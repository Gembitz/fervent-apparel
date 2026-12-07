<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\UlasanProduk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UlasanProdukTest extends TestCase
{
    use RefreshDatabase;

    protected User $buyer;
    protected User $otherUser;
    protected Produk $produk;
    protected VarianSku $varian;

    protected function setUp(): void
    {
        parent::setUp();

        $this->buyer = User::factory()->create([
            'name' => 'Pembeli Terverifikasi',
            'role' => 'pelanggan',
        ]);

        $this->otherUser = User::factory()->create([
            'name' => 'Pengguna Belum Membeli',
            'role' => 'pelanggan',
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => 'Kemeja Men',
            'slug'          => 'kemeja-men',
            'gender'        => 'men',
        ]);

        $this->produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Kemeja Linen Atelier',
            'brand'       => 'FERVENT MEN',
            'sku'         => 'FRV-REV-001',
            'harga_dasar' => 350000,
            'rating'      => 0,
            'status'      => 'active',
        ]);

        $this->varian = VarianSku::create([
            'produk_id'  => $this->produk->id_produk,
            'ukuran'     => 'M',
            'warna'      => '#1B2A4A',
            'stok_fisik' => 10,
        ]);
    }

    protected function createOrderForUser(User $user, string $status = 'selesai', ?VarianSku $varian = null): Pesanan
    {
        $targetVarian = $varian ?? $this->varian;

        $pesanan = Pesanan::create([
            'user_id'                   => $user->id,
            'kode_pesanan'              => 'FRV-ORD-' . uniqid(),
            'tanggal_pesan'             => now(),
            'status_pesanan'            => $status,
            'total_tagihan'             => 350000,
            'metode_pembayaran_dipilih' => 'bca_va',
        ]);

        DetailPesanan::create([
            'pesanan_id'     => $pesanan->id_pesanan,
            'varian_sku_id'  => $targetVarian->id_varian,
            'kuantitas'      => 1,
            'subtotal_harga' => 350000,
        ]);

        return $pesanan;
    }

    /** Kasus Negatif 1: Guest (belum login) harus ditolak saat mengirim ulasan. */
    public function test_guest_cannot_submit_review(): void
    {
        $this->postJson(route('products.reviews.store', $this->produk->id_produk), [
            'rating'   => 5,
            'komentar' => 'Coba ulas tanpa login.',
        ])->assertStatus(401);

        $this->post(route('products.reviews.store', $this->produk->id_produk), [
            'rating'   => 5,
            'komentar' => 'Coba ulas tanpa login.',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('ulasan_produk', 0);
    }

    /** Kasus Negatif 2: User yang sudah login tetapi belum pernah membeli produk ditolak (403). */
    public function test_authenticated_user_without_purchase_cannot_submit_review(): void
    {
        $response = $this->actingAs($this->otherUser)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 5,
                'komentar' => 'Saya belum beli produk ini.',
            ]);

        $response->assertStatus(403)
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('ulasan_produk', 0);
    }

    /** Kasus Negatif 3: Pembelian berstatus pending atau dibatalkan tidak memenuhi syarat ulasan. */
    public function test_buyer_with_pending_or_cancelled_order_cannot_submit_review(): void
    {
        $this->createOrderForUser($this->otherUser, 'pending');
        $this->createOrderForUser($this->otherUser, 'dibatalkan');

        $this->actingAs($this->otherUser)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 4,
                'komentar' => 'Order belum dibayar.',
            ])
            ->assertStatus(403);

        $this->assertDatabaseCount('ulasan_produk', 0);
    }

    /** Nilai Batas Bawah (Invalid): Rating 0 ditolak oleh validasi (422). */
    public function test_boundary_rating_zero_is_rejected(): void
    {
        $this->createOrderForUser($this->buyer, 'selesai');

        $response = $this->actingAs($this->buyer)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 0,
                'komentar' => 'Nilai batas bawah tidak valid.',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['rating']);

        $this->assertDatabaseCount('ulasan_produk', 0);
    }

    /** Nilai Batas Atas (Invalid): Rating 6 ditolak oleh validasi (422). */
    public function test_boundary_rating_six_is_rejected(): void
    {
        $this->createOrderForUser($this->buyer, 'selesai');

        $response = $this->actingAs($this->buyer)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 6,
                'komentar' => 'Nilai batas atas melebihi 5.',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['rating']);

        $this->assertDatabaseCount('ulasan_produk', 0);
    }

    /** Nilai Batas Bawah (Valid): Rating 1 diterima, komentar opsional (null) diperbolehkan. */
    public function test_boundary_rating_one_with_optional_null_comment_is_accepted(): void
    {
        $this->createOrderForUser($this->buyer, 'dibayar');

        $response = $this->actingAs($this->buyer)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 1,
                'komentar' => null,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('product_rating', 1);

        $this->assertDatabaseHas('ulasan_produk', [
            'user_id'   => $this->buyer->id,
            'produk_id' => $this->produk->id_produk,
            'rating'    => 1,
            'komentar'  => null,
        ]);
    }

    /** Nilai Batas Atas (Valid): Rating 5 dan komentar tepat 500 karakter diterima. */
    public function test_boundary_rating_five_with_exact_500_char_comment_is_accepted(): void
    {
        $this->createOrderForUser($this->buyer, 'selesai');
        $comment500 = str_repeat('A', 500);

        $response = $this->actingAs($this->buyer)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 5,
                'komentar' => $comment500,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('product_rating', 5);

        $this->assertDatabaseHas('ulasan_produk', [
            'user_id'   => $this->buyer->id,
            'produk_id' => $this->produk->id_produk,
            'rating'    => 5,
            'komentar'  => $comment500,
        ]);
    }

    /** Kasus Negatif & Batas Komentar: Komentar 501 karakter ditolak validasi (422). */
    public function test_comment_exceeding_500_characters_is_rejected(): void
    {
        $this->createOrderForUser($this->buyer, 'selesai');
        $comment501 = str_repeat('B', 501);

        $response = $this->actingAs($this->buyer)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 4,
                'komentar' => $comment501,
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['komentar']);

        $this->assertDatabaseCount('ulasan_produk', 0);
    }

    /** Kasus Normal: Pembeli terverifikasi mengirim ulasan lewat form web dan tampil di halaman produk. */
    public function test_verified_buyer_can_submit_review_via_web_and_view_it_on_product_page(): void
    {
        $this->createOrderForUser($this->buyer, 'selesai');

        $response = $this->actingAs($this->buyer)
            ->post(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 4,
                'komentar' => 'Jahitan sangat rapi dan bahan linennya adem dipakai.',
            ]);

        $response->assertRedirect(route('products.show', $this->produk->slug) . '#customer-reviews');
        $response->assertSessionHas('success');

        $this->assertEquals(4.0, (float) $this->produk->fresh()->rating);

        $page = $this->actingAs($this->buyer)->get(route('products.show', $this->produk->slug));
        $page->assertStatus(200);
        $page->assertSee('Jahitan sangat rapi dan bahan linennya adem dipakai.');
        $page->assertSee('Anda sudah mengulas produk ini (1 ulasan per produk)');
    }

    /** Kasus Negatif 4 (Duplikasi): Satu pengguna hanya boleh mengirim 1 ulasan per produk. */
    public function test_user_cannot_submit_duplicate_review_for_same_product(): void
    {
        $this->createOrderForUser($this->buyer, 'selesai');

        // Ulasan pertama berhasil
        $this->actingAs($this->buyer)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 5,
                'komentar' => 'Ulasan pertama.',
            ])
            ->assertStatus(201);

        // Ulasan kedua pada produk yang sama oleh user yang sama harus ditolak
        $duplicate = $this->actingAs($this->buyer)
            ->postJson(route('products.reviews.store', $this->produk->id_produk), [
                'rating'   => 2,
                'komentar' => 'Mencoba spam ulasan kedua.',
            ]);

        $duplicate->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertEquals(1, UlasanProduk::where('user_id', $this->buyer->id)->where('produk_id', $this->produk->id_produk)->count());
    }

    /** Halaman profil menampilkan opsi Beri Ulasan untuk produk yang belum diulas dan menandai Sudah Diulas setelahnya. */
    public function test_profile_shows_review_option_for_unreviewed_purchased_product_and_marks_reviewed_after_submit(): void
    {
        $this->createOrderForUser($this->buyer, 'selesai');

        $beforePage = $this->actingAs($this->buyer)->get(route('profile'));
        $beforePage->assertStatus(200);
        $beforePage->assertSee('Beri Ulasan');
        $beforePage->assertSee('"has_reviewed":false', false);

        $submit = $this->actingAs($this->buyer)
            ->post(route('products.reviews.store', $this->produk->id_produk), [
                'rating'      => 5,
                'komentar'    => 'Ulasan langsung dari halaman riwayat pesanan.',
                'redirect_to' => 'profile',
            ]);

        $submit->assertRedirect(route('profile'));
        $submit->assertSessionHas('success');

        $afterPage = $this->actingAs($this->buyer)->get(route('profile'));
        $afterPage->assertStatus(200);
        $afterPage->assertSee('"has_reviewed":true', false);
        $afterPage->assertSee('"user_rating":5', false);
    }
}
