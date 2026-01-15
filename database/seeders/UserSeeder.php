<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Samuel Atmaja',
            'username' => 'Admin',
            'email' => 'samuel@gmail.com',
            'role' => 'admin',
            'password' => bcrypt('samuel123'),
        ]);

        User::create([
            'nama' => 'Ervy Johana',
            'username' => 'Pemilik',
            'email' => 'ervyjohana@gmail.com',
            'role' => 'pemilik',
            'password' => bcrypt('pemilik123'),
        ]);
    }
}
