<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // User::create([
        //     'name' => 'Admin PortaFighter',
        //     'email' => 'admin@example.com',
        //     'password' => Hash::make('password123'), // Ganti dengan password yang diinginkan
        //     'email_verified_at' => now(),
        // ]);

        // User::create([
        //     'name' => 'Kasir',
        //     'email' => 'kasir@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'kasir',
        //     'email_verified_at' => now(),
        // ]);
    }
}
