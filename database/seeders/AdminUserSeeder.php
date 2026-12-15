<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed default administrator account for FERVENT APPAREL.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@fervent.com'],
            [
                'name'              => 'Administrator Fervent',
                'password'          => Hash::make('password123'),
                'role'              => 'admin',
                'poin_reward'       => 0,
                'email_verified_at' => now(),
            ]
        );
    }
}
