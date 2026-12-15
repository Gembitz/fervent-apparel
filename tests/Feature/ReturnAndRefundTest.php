<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\ReturPesanan;
use App\Models\User;
use App\Models\VarianSku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReturnAndRefundTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected User $admin;
    protected Produk $produk;
    protected VarianSku $varian;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create([
            'role'        => 'pelanggan',
            'poin_reward' => 0,
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => 'Kemeja Men',
            'slug'          => 'kemeja-men',
            'gender'        => 'men',
        ]);

        $this->produk = Produk::create([
            'kategori_id' => $kategori->id_kategori,
            'nama_produk' => 'Kemeja Oxford Premium',
            'brand'       => 'FERVENT MEN',
            'sku'         => 'FRV-RTR-001',
            'harga_dasar' => 300000,
            'status'      => 'active',
        ]);

        $this->varian = VarianSku::create([
            'produk_id'  => $this->produk->id_produk,
            'ukuran'     => 'L',
            'warna'      => '#1B2A4A',
            'stok_fisik' => 5,
        ]);
    }

    protected function createCompletedOrder(int $qty = 1): Pesanan
    {
        $subtotal = 300000 * $qty;
        $ongkir = 20000;

        $pesanan = Pesanan::create([
            'user_id'                   => $this->customer->id,
            'kode_pesanan'              => 'FRV-TEST-' . uniqid(),
            'tanggal_pesan'             => now(),
            'status_pesanan'            => 'selesai',
            'total_tagihan'             => $subtotal + $ongkir,
            'metode_pembayaran_dipilih' => 'bca_va',
        ]);

        DetailPesanan::create([
            'pesanan_id'     => $pesanan->id_pesanan,
            'varian_sku_id'  => $this->varian->id_varian,
            'kuantitas'      => $qty,
            'subtotal_harga' => $subtotal,
        ]);

        Pembayaran::create([
            'pesanan_id'   => $pesanan->id_pesanan,
            'kode_pesanan' => $pesanan->kode_pesanan,
            'metode_bayar' => 'bca_va',
            'jumlah_bayar' => $subtotal + $ongkir,
            'status_bayar' => 'paid',
            'tgl_bayar'    => now(),
        ]);

        Pengiriman::create([
            'id_pesanan'        => $pesanan->id_pesanan,
            'nama_kurir'        => 'JNE Reguler',
            'ongkos_kirim'      => $ongkir,
            'nomor_resi'        => 'JNE123456',
            'status_pengiriman' => 'terkirim',
        ]);

        return $pesanan;
    }

    public function test_customer_can_request_return_with_bank_transfer_and_admin_completes_refund(): void
    {
        $pesanan = $this->createCompletedOrder(1);

        $response = $this->actingAs($this->customer)->postJson(
            route('orders.return.store', $pesanan->id_pesanan),
            [
                'alasan'          => 'Ukuran Tidak Sesuai',
                'deskripsi'       => 'Ukuran L terlalu besar, ingin refund dana.',
                'metode_refund'   => 'bank',
                'tujuan_penyedia' => 'BCA',
                'tujuan_nomor'    => '8270192837',
                'tujuan_nama'     => $this->customer->name,
            ]
        );

        $response->assertStatus(201)->assertJson(['success' => true]);

        $retur = ReturPesanan::where('pesanan_id', $pesanan->id_pesanan)->firstOrFail();
        $this->assertSame('bank', $retur->metode_refund);
        $this->assertSame('BCA', $retur->tujuan_penyedia);
        $this->assertSame(300000.0, (float) $retur->nominal_refund);
        $this->assertSame('pengembalian', $pesanan->fresh()->status_pesanan);

        // Admin menyetujui retur terlebih dahulu
        $this->actingAs($this->admin)->patchJson(
            route('admin.returns.update-status', $retur->id_retur),
            ['status_retur' => 'disetujui', 'catatan_admin' => 'Silakan kirim balik ke gudang.']
        )->assertStatus(200);

        // Pembeli mengisi resi pengiriman balik barang retur
        $this->actingAs($this->customer)->patchJson(
            route('returns.tracking.update', $retur->id_retur),
            ['kurir_retur' => 'JNE', 'resi_retur' => 'RTR99887766']
        )->assertStatus(200);
        $this->assertSame('barang_dikirim', $retur->fresh()->status_retur);

        // Admin menyelesaikan refund bank dan mengembalikan stok ke gudang (+1)
        $this->actingAs($this->admin)->patchJson(
            route('admin.returns.update-status', $retur->id_retur),
            [
                'status_retur'     => 'refund_selesai',
                'referensi_refund' => 'TRF-BCA-001',
                'restore_stock'    => true,
            ]
        )->assertStatus(200);

        $retur->refresh();
        $this->assertSame('refund_selesai', $retur->status_retur);
        $this->assertTrue($retur->stok_dikembalikan);
        $this->assertSame(6, $this->varian->fresh()->stok_fisik);
        $this->assertSame('refunded', $pesanan->pembayaran->fresh()->status_bayar);
    }

    public function test_customer_can_request_return_with_ewallet(): void
    {
        $pesanan = $this->createCompletedOrder(1);

        $response = $this->actingAs($this->customer)->postJson(
            route('orders.return.store', $pesanan->id_pesanan),
            [
                'alasan'          => 'Barang Cacat / Rusak',
                'metode_refund'   => 'ewallet',
                'tujuan_penyedia' => 'GoPay',
                'tujuan_nomor'    => '081234567890',
                'tujuan_nama'     => $this->customer->name,
            ]
        );

        $response->assertStatus(201)->assertJson(['success' => true]);

        $this->assertDatabaseHas('retur_pesanan', [
            'pesanan_id'      => $pesanan->id_pesanan,
            'metode_refund'   => 'ewallet',
            'tujuan_penyedia' => 'GoPay',
            'tujuan_nomor'    => '081234567890',
            'nominal_refund'  => 300000,
        ]);
    }

    public function test_customer_can_refund_to_points_and_spend_them_again_at_checkout(): void
    {
        $pesanan = $this->createCompletedOrder(1);

        // 1. Pelanggan ajukan retur dengan pengembalian dana via Poin Belanja
        $this->actingAs($this->customer)->postJson(
            route('orders.return.store', $pesanan->id_pesanan),
            [
                'alasan'        => 'Kualitas Tidak Sesuai Ekspektasi',
                'metode_refund' => 'poin',
            ]
        )->assertStatus(201);

        $retur = ReturPesanan::where('pesanan_id', $pesanan->id_pesanan)->firstOrFail();

        // 2. Admin selesaikan retur -> Poin (300.000 Poin = Rp300.000) otomatis masuk ke akun
        $this->actingAs($this->admin)->patchJson(
            route('admin.returns.update-status', $retur->id_retur),
            [
                'status_retur'  => 'refund_selesai',
                'restore_stock' => true,
            ]
        )->assertStatus(200);

        // Panggil ulang sekali lagi untuk memastikan idempoten (tidak kredit ganda)
        $this->actingAs($this->admin)->patchJson(
            route('admin.returns.update-status', $retur->id_retur),
            ['status_retur' => 'refund_selesai', 'restore_stock' => true]
        )->assertStatus(200);

        $this->customer->refresh();
        $this->assertSame(300000, (int) $this->customer->poin_reward);

        // 3. Pelanggan belanja produk baru & membayar penuh menggunakan Poin hasil refund
        // Harga 290.000 + ongkir Semarang 9.000 + serviceFee 1.000 = 300.000 -> 100% terbayar pakai 300.000 poin!
        $this->produk->update(['harga_dasar' => 290000]);

        $checkoutRes = $this->actingAs($this->customer)->postJson(route('checkout.process'), [
            'items'               => [[
                'id'       => $this->produk->id_produk,
                'name'     => $this->produk->nama_produk,
                'price'    => 290000,
                'quantity' => 1,
                'size'     => 'L',
                'color'    => '#1B2A4A',
            ]],
            'recipient_name'      => $this->customer->name,
            'recipient_phone'     => '081234567890',
            'shipping_address'    => 'Jl. Pandanaran No. 58, Semarang',
            'city'                => 'Semarang',
            'destination_city_id' => 399,
            'courier'             => 'jne',
            'courier_service'     => 'jne_reg',
            'shipping_cost'       => 9000,
            'payment_method'      => 'qris',
            'use_points'          => true,
            'points_used'         => 300000,
        ]);

        $checkoutRes->assertStatus(200)->assertJson(['success' => true]);

        $newOrderId = $checkoutRes->json('order_id');
        $this->assertDatabaseHas('pesanan', [
            'id_pesanan'                => $newOrderId,
            'total_tagihan'             => 0,
            'poin_digunakan'            => 300000,
            'potongan_poin'             => 300000,
            'metode_pembayaran_dipilih' => 'poin_belanja',
            'status_pesanan'            => 'diproses',
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'pesanan_id'   => $newOrderId,
            'metode_bayar' => 'poin_belanja',
            'status_bayar' => 'paid',
        ]);

        // Saldo poin pelanggan habis terpakai 0 & stok berkurang 1
        $this->assertSame(0, (int) $this->customer->fresh()->poin_reward);
        $this->assertSame(5, (int) $this->varian->fresh()->stok_fisik); // 5 -> +1 (retur) -> -1 (checkout) = 5
    }

    public function test_rejected_return_restores_previous_order_status(): void
    {
        $pesanan = $this->createCompletedOrder(1);

        $this->actingAs($this->customer)->postJson(
            route('orders.return.store', $pesanan->id_pesanan),
            [
                'alasan'        => 'Lainnya',
                'metode_refund' => 'poin',
            ]
        )->assertStatus(201);

        $retur = ReturPesanan::where('pesanan_id', $pesanan->id_pesanan)->firstOrFail();

        $this->actingAs($this->admin)->patchJson(
            route('admin.returns.update-status', $retur->id_retur),
            [
                'status_retur'  => 'ditolak',
                'catatan_admin' => 'Hang tag sudah dilepas pembeli.',
            ]
        )->assertStatus(200);

        $this->assertSame('ditolak', $retur->fresh()->status_retur);
        $this->assertSame('selesai', $pesanan->fresh()->status_pesanan);
    }

    public function test_profile_and_admin_return_pages_render_without_errors(): void
    {
        $pesanan = $this->createCompletedOrder(1);

        $this->actingAs($this->customer)->postJson(
            route('orders.return.store', $pesanan->id_pesanan),
            [
                'alasan'        => 'Ukuran Tidak Sesuai',
                'metode_refund' => 'poin',
            ]
        )->assertStatus(201);

        $retur = ReturPesanan::where('pesanan_id', $pesanan->id_pesanan)->firstOrFail();

        $this->actingAs($this->customer)
            ->get(route('profile'))
            ->assertStatus(200)
            ->assertSee($retur->kode_retur)
            ->assertSee('Poin Belanja');

        $this->actingAs($this->admin)
            ->get(route('admin.returns.index'))
            ->assertStatus(200)
            ->assertSee($retur->kode_retur);

        $this->actingAs($this->admin)
            ->get(route('admin.returns.show', $retur->id_retur))
            ->assertStatus(200)
            ->assertSee($retur->kode_retur);

        $this->actingAs($this->admin)
            ->get(route('admin.orders.show', $pesanan->id_pesanan))
            ->assertStatus(200)
            ->assertSee($retur->kode_retur);
    }
}
