<?php

namespace Tests\Feature;

use App\Models\AlamatPengiriman;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;
    protected Pesanan $orderPaid;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Buat User Admin & Customer
        $this->admin = User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@gudang.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $this->customer = User::create([
            'name' => 'Budi Pelanggan',
            'email' => 'budi@example.com',
            'password' => bcrypt('password123'),
            'role' => 'pelanggan',
        ]);

        // 2. Buat Data Produk & Varian
        $kategori = Kategori::create([
            'nama_kategori' => 'Kemeja',
        ]);

        $produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Kemeja Oxford Luxury',
            'harga_dasar' => 350000,
            'status' => 'active',
        ]);

        $varian = VarianSku::create([
            'produk_id' => $produk->id_produk,
            'ukuran' => 'L',
            'warna' => 'Navy',
            'stok_fisik' => 20,
        ]);

        // 3. Buat Alamat & Pesanan Berstatus Dibayar
        $alamat = AlamatPengiriman::create([
            'user_id' => $this->customer->id,
            'label' => 'Rumah',
            'nama_penerima' => 'Budi Pelanggan',
            'nomor_telepon' => '081234567890',
            'provinsi' => 'DKI Jakarta',
            'kota' => 'Jakarta Selatan',
            'kecamatan' => 'Kebayoran Baru',
            'kode_pos' => '12110',
            'alamat_lengkap' => 'Jl. Senopati No. 12',
            'is_utama' => true,
        ]);

        $this->orderPaid = Pesanan::create([
            'user_id' => $this->customer->id,
            'alamat_pengiriman_id' => $alamat->id_alamat,
            'kode_pesanan' => 'FRV-TEST-999',
            'status_pesanan' => 'dibayar',
            'total_tagihan' => 370000,
            'metode_pembayaran_dipilih' => 'bank_transfer',
        ]);

        $this->orderPaid->detailPesanan()->create([
            'varian_sku_id' => $varian->id_varian,
            'kuantitas' => 1,
            'subtotal_harga' => 350000,
        ]);

        Pembayaran::create([
            'pesanan_id' => $this->orderPaid->id_pesanan,
            'kode_pesanan' => $this->orderPaid->kode_pesanan,
            'status_bayar' => 'paid',
            'jumlah_bayar' => 370000,
            'metode_bayar' => 'bank_transfer',
        ]);

        Pengiriman::create([
            'id_pesanan' => $this->orderPaid->id_pesanan,
            'nama_kurir' => 'JNE Reguler',
            'ongkos_kirim' => 20000,
            'status_pengiriman' => 'pending',
        ]);
    }

    /**
     * AC 1: Admin dapat melihat daftar pesanan yang berstatus lunas dibayar.
     */
    public function test_admin_can_view_paid_orders_list(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/orders?status=dibayar');

        $response->assertStatus(200);
        $response->assertSee('FRV-TEST-999');
        $response->assertSee('Budi Pelanggan');
        $response->assertSee('LUNAS DIBAYAR');
        $response->assertSee('Rp370.000');
    }

    /**
     * AC 2: Admin dapat memperbarui status pesanan dari "Dibayar" -> "Diproses".
     */
    public function test_admin_can_update_order_status_to_processing(): void
    {
        $response = $this->actingAs($this->admin)->patchJson("/admin/orders/{$this->orderPaid->id_pesanan}/status", [
            'status_pesanan' => 'diproses',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('pesanan', [
            'id_pesanan' => $this->orderPaid->id_pesanan,
            'status_pesanan' => 'diproses',
        ]);
    }

    /**
     * AC 3: Admin dapat memperbarui status pesanan menjadi "Dikirim" (+ input nomor resi).
     */
    public function test_admin_can_update_order_status_to_shipped_with_tracking_number(): void
    {
        $response = $this->actingAs($this->admin)->patchJson("/admin/orders/{$this->orderPaid->id_pesanan}/status", [
            'status_pesanan' => 'dikirim',
            'nama_kurir'     => 'JNE YES',
            'nomor_resi'     => 'JNE9876543210',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('pesanan', [
            'id_pesanan' => $this->orderPaid->id_pesanan,
            'status_pesanan' => 'dikirim',
        ]);

        $this->assertDatabaseHas('pengiriman', [
            'id_pesanan' => $this->orderPaid->id_pesanan,
            'nama_kurir' => 'JNE YES',
            'nomor_resi' => 'JNE9876543210',
            'status_pengiriman' => 'dikirim',
        ]);
    }

    /**
     * Validasi: Sistem menolak jika status "Dikirim" tanpa nomor resi.
     */
    public function test_system_requires_tracking_number_when_status_is_shipped(): void
    {
        $response = $this->actingAs($this->admin)->patchJson("/admin/orders/{$this->orderPaid->id_pesanan}/status", [
            'status_pesanan' => 'dikirim',
            'nomor_resi'     => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['nomor_resi']);
    }

    /**
     * Hak Akses: User pelanggan dilarang mengakses halaman kelola pesanan admin.
     */
    public function test_non_admin_cannot_access_order_management(): void
    {
        $response = $this->actingAs($this->customer)->get('/admin/orders');

        $this->assertTrue(in_array($response->status(), [302, 403]));
    }
}
