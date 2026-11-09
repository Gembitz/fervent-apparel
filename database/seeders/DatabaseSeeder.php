<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder Kategori Katalog Produk
        $categories = [
            ['nama_kategori' => 'Dresses', 'trend_style' => 'Elegant & Formal', 'bahan' => 'Silk / Chiffon / Velvet'],
            ['nama_kategori' => 'Tops & Blouses', 'trend_style' => 'Casual Chic', 'bahan' => 'Cotton / Linen / Satin'],
            ['nama_kategori' => 'Outerwear', 'trend_style' => 'Modern Tailored', 'bahan' => 'Wool / Twill / Denim'],
            ['nama_kategori' => 'Pants & Trousers', 'trend_style' => 'Smart Casual', 'bahan' => 'Poly-blend / Crepe'],
            ['nama_kategori' => 'Skirts', 'trend_style' => 'Feminine Elegance', 'bahan' => 'Pleated / Satin Silk'],
            ['nama_kategori' => 'Suits & Blazers', 'trend_style' => 'Executive Power', 'bahan' => 'Italian Wool / Gabardine'],
            ['nama_kategori' => 'Loungewear & Knitwear', 'trend_style' => 'Relaxed Minimalist', 'bahan' => 'Cashmere / Ribbed Knit'],
            ['nama_kategori' => 'Accessories', 'trend_style' => 'Luxury Accents', 'bahan' => 'Leather / Metal Alloy'],
        ];

        foreach ($categories as $cat) {
            Kategori::firstOrCreate(
                ['nama_kategori' => $cat['nama_kategori']],
                $cat
            );
        }

        // Buat akun Admin utama
        User::updateOrCreate(
            ['email' => 'admin@fervent.com'],
            [
                'name' => 'Administrator Fervent',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'poin_reward' => 0,
            ]
        );

        // Buat contoh akun Pelanggan untuk testing
        User::updateOrCreate(
            ['email' => 'pelanggan@fervent.com'],
            [
                'name' => 'Customer Fervent',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
                'poin_reward' => 100,
            ]
        );
    }
}
