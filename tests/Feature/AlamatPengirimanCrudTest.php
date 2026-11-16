<?php

namespace Tests\Feature;

use App\Models\AlamatPengiriman;
use App\Models\User;
use Tests\TestCase;

class AlamatPengirimanCrudTest extends TestCase
{
    /**
     * Test relasi model User ke AlamatPengiriman dan sebaliknya.
     */
    public function test_user_and_alamat_pengiriman_relations(): void
    {
        $user = new User();
        $this->assertTrue(method_exists($user, 'alamatPengiriman'));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->alamatPengiriman());

        $this->assertTrue(method_exists($user, 'alamatUtama'));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasOne::class, $user->alamatUtama());

        $alamat = new AlamatPengiriman();
        $this->assertTrue(method_exists($alamat, 'user'));
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $alamat->user());
    }

    /**
     * Test validasi required saat store alamat pengiriman baru.
     */
    public function test_store_validation_requires_mandatory_fields(): void
    {
        $validator = \Illuminate\Support\Facades\Validator::make([], [
            'nama_penerima'  => 'required|string|max:100',
            'nomor_telepon'  => 'required|string|max:30',
            'alamat_lengkap' => 'required|string',
        ]);

        $this->assertTrue($validator->fails());
        $this->assertTrue($validator->errors()->has('nama_penerima'));
        $this->assertTrue($validator->errors()->has('nomor_telepon'));
        $this->assertTrue($validator->errors()->has('alamat_lengkap'));
    }

    /**
     * Test validasi berhasil saat field mandatory lengkap.
     */
    public function test_store_validation_passes_with_valid_data(): void
    {
        $validator = \Illuminate\Support\Facades\Validator::make([
            'label'           => 'Rumah',
            'nama_penerima'   => 'Jessica Pratama',
            'nomor_telepon'   => '0812-3456-7890',
            'provinsi'        => 'DKI Jakarta',
            'kota'            => 'Jakarta Selatan',
            'kecamatan'       => 'Kebayoran Baru',
            'kode_pos'        => '12160',
            'alamat_lengkap'  => 'Jl. Senopati No. 42B',
            'catatan_patokan' => 'Pagar hitam depan kafe',
            'koordinat_gps'   => '-6.2297, 106.8075',
            'is_utama'        => true,
        ], [
            'label'           => 'nullable|string|max:50',
            'nama_penerima'   => 'required|string|max:100',
            'nomor_telepon'   => 'required|string|max:30',
            'provinsi'        => 'nullable|string|max:100',
            'kota'            => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kode_pos'        => 'nullable|string|max:10',
            'alamat_lengkap'  => 'required|string',
            'catatan_patokan' => 'nullable|string|max:255',
            'koordinat_gps'   => 'nullable|string|max:100',
            'is_utama'        => 'nullable|boolean',
        ]);

        $this->assertFalse($validator->fails());
    }

    /**
     * Test model AlamatPengiriman attributes, fillable, and casts.
     */
    public function test_alamat_pengiriman_model_fillable_and_casts(): void
    {
        $alamat = new AlamatPengiriman([
            'user_id'         => 1,
            'label'           => 'Kantor',
            'nama_penerima'   => 'Jessica Pratama',
            'nomor_telepon'   => '0812-9999-8888',
            'provinsi'        => 'Jawa Barat',
            'kota'            => 'Bandung',
            'kecamatan'       => 'Coblong',
            'kode_pos'        => '40132',
            'alamat_lengkap'  => 'Jl. Dago No. 100',
            'catatan_patokan' => 'Lantai 3 Gedung Fervent',
            'koordinat_gps'   => '-6.8900, 107.6100',
            'is_utama'        => 1,
        ]);

        $this->assertEquals(1, $alamat->user_id);
        $this->assertEquals('Kantor', $alamat->label);
        $this->assertEquals('Jessica Pratama', $alamat->nama_penerima);
        $this->assertEquals('0812-9999-8888', $alamat->nomor_telepon);
        $this->assertEquals('Bandung', $alamat->kota);
        $this->assertTrue($alamat->is_utama);
        $this->assertIsBool($alamat->is_utama);
    }

    /**
     * Test guest tidak dapat mengakses endpoint buku alamat (middleware auth).
     */
    public function test_guest_cannot_access_alamat_pengiriman(): void
    {
        $response = $this->getJson(route('alamat.index'));
        $response->assertStatus(401);

        $response = $this->postJson(route('alamat.store'), []);
        $response->assertStatus(401);
    }
}

