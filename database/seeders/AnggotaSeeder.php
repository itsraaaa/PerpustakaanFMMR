<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Alya Putri',
                'email' => 'alya@perpustakaan.com',
                'nis' => '2026001',
                'nama' => 'Alya Putri',
                'kelas' => 'X RPL 1',
                'no_hp' => '081234567801',
                'alamat' => 'Tangerang Selatan',
            ],
            [
                'name' => 'Nadia Safitri',
                'email' => 'nadia@perpustakaan.com',
                'nis' => '2026002',
                'nama' => 'Nadia Safitri',
                'kelas' => 'X RPL 2',
                'no_hp' => '081234567802',
                'alamat' => 'Pondok Aren',
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky@perpustakaan.com',
                'nis' => '2026003',
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI RPL 1',
                'no_hp' => '081234567803',
                'alamat' => 'Ciputat',
            ],
            [
                'name' => 'Dinda Maharani',
                'email' => 'dinda@perpustakaan.com',
                'nis' => '2026004',
                'nama' => 'Dinda Maharani',
                'kelas' => 'XI RPL 2',
                'no_hp' => '081234567804',
                'alamat' => 'Pamulang',
            ],
            [
                'name' => 'Fajar Ramadhan',
                'email' => 'fajar@perpustakaan.com',
                'nis' => '2026005',
                'nama' => 'Fajar Ramadhan',
                'kelas' => 'XII RPL 1',
                'no_hp' => '081234567805',
                'alamat' => 'Serpong',
            ],
        ];

        foreach ($data as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'email' => $item['email'],
                    'password' => bcrypt('anggota123'),
                    'role' => 'anggota',
                ]
            );

            Anggota::updateOrCreate(
                ['nis' => $item['nis']],
                [
                    'user_id' => $user->id,
                    'nama' => $item['nama'],
                    'kelas' => $item['kelas'],
                    'no_hp' => $item['no_hp'],
                    'alamat' => $item['alamat'],
                    'status' => 'aktif',
                ]
            );
        }
    }
}
