<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rak;

class RakSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_rak' => 'R001',
                'nama_rak' => 'Rak Fiksi',
                'lokasi' => 'Ruang A',
                'keterangan' => 'Tempat buku fiksi dan novel.',
            ],
            [
                'kode_rak' => 'R002',
                'nama_rak' => 'Rak Pendidikan',
                'lokasi' => 'Ruang A',
                'keterangan' => 'Tempat buku pelajaran.',
            ],
            [
                'kode_rak' => 'R003',
                'nama_rak' => 'Rak Teknologi',
                'lokasi' => 'Ruang B',
                'keterangan' => 'Tempat buku komputer dan teknologi.',
            ],
            [
                'kode_rak' => 'R004',
                'nama_rak' => 'Rak Sejarah',
                'lokasi' => 'Ruang B',
                'keterangan' => 'Tempat buku sejarah.',
            ],
            [
                'kode_rak' => 'R005',
                'nama_rak' => 'Rak Agama',
                'lokasi' => 'Ruang C',
                'keterangan' => 'Tempat buku keagamaan.',
            ],
        ];

        foreach ($data as $item) {
            Rak::firstOrCreate(
                ['kode_rak' => $item['kode_rak']],
                $item
            );
        }
    }
}
