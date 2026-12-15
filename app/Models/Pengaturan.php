<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Pengaturan extends Model
{
    protected $table = 'pengaturans';

    protected $fillable = [
        'kunci',
        'nilai',
        'grup',
    ];

    /**
     * Daftar nilai bawaan pengaturan toko Fervent Apparel.
     */
    public static function defaults(): array
    {
        return [
            'store_name'                 => 'FERVENT APPAREL',
            'store_tagline'              => 'Contemporary Luxury Fashion',
            'support_email'              => 'fervenfapparel@gmail.com',
            'support_phone'              => '0812-3456-7890',
            'store_address'              => 'Jl. Pandanaran No. 58, Semarang Tengah, Jawa Tengah 50135',
            'announcement_bar_text'      => 'GRATIS ONGKIR SELURUH INDONESIA DENGAN BELANJA MIN. RP500.000 | KODE: FERVENTVIP',
            'free_shipping_min'          => '500000',
            'default_shipping_cost'      => '20000',
            'points_per_10k_spend'       => '100',
            'return_window_days'         => '30',
            'maintenance_mode'           => '0',
            'flash_sale_enabled'         => '1',
            'flash_sale_title'           => 'FLASH SALE SPESIAL HARI INI',
            'flash_sale_start_at'        => null,
            'flash_sale_end_at'          => null,
        ];
    }

    /**
     * Ambil semua pengaturan digabung dengan nilai default.
     */
    public static function allWithDefaults(): array
    {
        $defaults = self::defaults();

        try {
            if (! Schema::hasTable('pengaturans')) {
                return $defaults;
            }

            $stored = self::pluck('nilai', 'kunci')->all();

            return array_merge($defaults, $stored);
        } catch (\Throwable $e) {
            return $defaults;
        }
    }

    /**
     * Ambil satu nilai pengaturan dengan fallback default.
     */
    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = self::allWithDefaults();

        return $all[$key] ?? $default;
    }

    /**
     * Simpan atau perbarui pasangan kunci-nilai pengaturan.
     */
    public static function setValue(string $key, mixed $value, string $group = 'general'): self
    {
        return self::updateOrCreate(
            ['kunci' => $key],
            [
                'nilai' => $value === null ? null : (string) $value,
                'grup'  => $group,
            ]
        );
    }
}
