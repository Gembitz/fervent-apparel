<?php

namespace Tests\Feature;

use App\Models\Favorit;
use App\Models\Kategori;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ReturPesanan;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritAndAdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected User $admin;
    protected Produk $produk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'name' => 'Pelanggan Uji',
            'role' => 'pelanggan',
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Admin Uji',
            'role' => 'admin',
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => 'Kemeja Men',
            'slug'          => 'kemeja-men',
            'gender'        => 'men',
        ]);

        $this->produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Kemeja Wool Heritage',
            'brand'       => 'FERVENT MEN',
            'sku'         => 'FRV-FAV-001',
            'harga_dasar' => 450000,
            'status'      => 'active',
        ]);

        VarianSku::create([
            'produk_id'  => $this->produk->id_produk,
            'ukuran'     => 'L',
            'warna'      => '#1B2A4A',
            'stok_fisik' => 2,
        ]);
    }

    public function test_guest_is_blocked_from_favorites_routes(): void
    {
        $this->get(route('favorites.index'))
            ->assertRedirect(route('login'));

        $this->postJson(route('favorites.toggle', $this->produk->id_produk))
            ->assertStatus(401);
    }

    public function test_authenticated_customer_can_toggle_view_and_remove_favorites(): void
    {
        // Tambah ke favorit
        $addResponse = $this->actingAs($this->customer)
            ->postJson(route('favorites.toggle', $this->produk->id_produk));

        $addResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('wishlisted', true)
            ->assertJsonPath('favorite_count', 1);

        $this->assertDatabaseHas('favorits', [
            'user_id'   => $this->customer->id,
            'produk_id' => $this->produk->id_produk,
        ]);

        // Cek tampil di halaman /favorites
        $page = $this->actingAs($this->customer)->get(route('favorites.index'));
        $page->assertStatus(200);
        $page->assertSee('Kemeja Wool Heritage');
        $page->assertSee('1 Produk Tersimpan');

        // Toggle lagi untuk menghapus dari favorit
        $removeResponse = $this->actingAs($this->customer)
            ->postJson(route('favorites.toggle', $this->produk->id_produk));

        $removeResponse->assertStatus(200)
            ->assertJsonPath('wishlisted', false)
            ->assertJsonPath('favorite_count', 0);

        $this->assertEquals(0, Favorit::count());
    }

    public function test_admin_can_view_dashboard_with_live_metrics_and_non_admin_is_blocked(): void
    {
        Pesanan::create([
            'user_id'                   => $this->customer->id,
            'kode_pesanan'              => 'FRV-DASH-001',
            'tanggal_pesan'             => now(),
            'status_pesanan'            => 'selesai',
            'total_tagihan'             => 450000,
            'metode_pembayaran_dipilih' => 'qris',
        ]);

        ReturPesanan::create([
            'kode_retur'         => 'RTR-DASH-001',
            'pesanan_id'         => 1,
            'user_id'            => $this->customer->id,
            'alasan'             => 'Ukuran Tidak Sesuai',
            'metode_refund'      => 'bank',
            'nominal_refund'     => 450000,
            'status_retur'       => 'menunggu_konfirmasi',
            'status_pesanan_awal'=> 'selesai',
        ]);

        $this->actingAs($this->customer)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');

        $dashboard = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('Dashboard Operasional');
        $dashboard->assertSee('FRV-DASH-001');
        $dashboard->assertSee('Rp450.000');
        $dashboard->assertSee('Kemeja Wool Heritage');
    }

    public function test_admin_can_view_and_update_store_settings_and_reflects_on_storefront(): void
    {
        $this->actingAs($this->customer)
            ->get(route('admin.settings.index'))
            ->assertRedirect(route('home'))
            ->assertSessionHas('error');

        $this->actingAs($this->customer)
            ->put(route('admin.settings.update'), ['store_name' => 'Hack'])
            ->assertRedirect(route('home'));

        $this->actingAs($this->admin)
            ->get(route('admin.settings.index'))
            ->assertStatus(200)
            ->assertSee('Pengaturan Toko');

        $update = $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'store_name'            => 'FERVENT ATELIER',
                'store_tagline'         => 'Editorial Fashion House',
                'support_email'         => 'cs@fervent.id',
                'support_phone'         => '0811-9988-7766',
                'store_address'         => 'Jl. Pemuda No. 10, Semarang',
                'announcement_bar_text' => 'PROMO AKHIR TAHUN GRATIS ONGKIR MIN RP400.000',
                'free_shipping_min'     => 400000,
                'default_shipping_cost' => 15000,
                'points_per_10k_spend'  => 150,
                'return_window_days'    => 14,
            ]);

        $update->assertRedirect(route('admin.settings.index'));
        $update->assertSessionHas('success');

        $this->assertEquals('PROMO AKHIR TAHUN GRATIS ONGKIR MIN RP400.000', Pengaturan::getValue('announcement_bar_text'));
        $this->assertEquals('14', Pengaturan::getValue('return_window_days'));

        // Pastikan navbar halaman depan menampilkan teks pengumuman baru
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('PROMO AKHIR TAHUN GRATIS ONGKIR MIN RP400.000');
    }

    public function test_admin_settings_validation_rejects_invalid_values(): void
    {
        $response = $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'store_name'            => '',
                'support_email'         => 'bukan-email',
                'support_phone'         => '0812',
                'store_address'         => 'Alamat',
                'free_shipping_min'     => -100,
                'default_shipping_cost' => 0,
                'points_per_10k_spend'  => 0,
                'return_window_days'    => 0,
            ]);

        $response->assertSessionHasErrors([
            'store_name',
            'support_email',
            'free_shipping_min',
            'return_window_days',
        ]);
    }
}
