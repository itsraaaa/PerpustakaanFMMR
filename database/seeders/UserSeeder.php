<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@perpustakaan.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Perpustakaan',
                'email' => 'petugas@perpustakaan.com',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
            ],
            [
                'name' => 'Anggota Perpustakaan',
                'email' => 'anggota@perpustakaan.com',
                'password' => Hash::make('anggota123'),
                'role' => 'anggota',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
