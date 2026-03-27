<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@iphone.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_hp' => '081234567890',
            'is_active' => true,
        ]);

        // User / Petugas
        User::create([
            'name' => 'Petugas Satu',
            'email' => 'user@iphone.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'no_hp' => '081987654321',
            'is_active' => true,
        ]);
    }
}
