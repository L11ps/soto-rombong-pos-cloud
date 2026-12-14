<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat atau perbarui Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@soto.com'],
            [
                'name' => 'Admin Soto',
                'password' => Hash::make('TelkomJakarta'),
                'role' => 'admin',
            ]
        );

        // Buat atau perbarui Akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@soto.com'],
            [
                'name' => 'Kasir Rombong',
                'password' => Hash::make('TelkomJakarta'),
                'role' => 'kasir',
            ]
        );
    }
}