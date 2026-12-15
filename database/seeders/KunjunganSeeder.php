<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kunjungan;
use App\Models\Anggota;
use App\Models\User;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::where('role', 'petugas')->firstOrFail();

        $data = [
            [
                'nis' => '2026001',
                'tanggal_kunjungan' => now()->toDateString(),
                'keperluan' => 'Membaca buku',
                'keterangan' => 'Membaca buku di ruang perpustakaan.',
            ],
            [
                'nis' => '2026002',
                'tanggal_kunjungan' => now()->subDay()->toDateString(),
                'keperluan' => 'Mencari referensi',
                'keterangan' => 'Mencari referensi tugas sekolah.',
            ],
            [
                'nis' => '2026003',
                'tanggal_kunjungan' => now()->subDays(2)->toDateString(),
                'keperluan' => 'Belajar',
                'keterangan' => 'Belajar bersama di perpustakaan.',
            ],
            [
                'nis' => '2026004',
                'tanggal_kunjungan' => now()->subDays(3)->toDateString(),
                'keperluan' => 'Membaca buku',
                'keterangan' => 'Membaca buku cerita.',
            ],
            [
                'nis' => '2026005',
                'tanggal_kunjungan' => now()->subDays(4)->toDateString(),
                'keperluan' => 'Mengerjakan tugas',
                'keterangan' => 'Mengerjakan tugas sekolah.',
            ],
        ];

        foreach ($data as $item) {
            $anggota = Anggota::where('nis', $item['nis'])->firstOrFail();

            Kunjungan::firstOrCreate(
                [
                    'anggota_id' => $anggota->id,
                    'tanggal_kunjungan' => $item['tanggal_kunjungan'],
                    'keperluan' => $item['keperluan'],
                ],
                [
                    'petugas_id' => $petugas->id,
                    'keterangan' => $item['keterangan'],
                ]
            );
        }
    }
}
