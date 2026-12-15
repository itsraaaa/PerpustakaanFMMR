<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_kategori' => 'Fiksi',
                'deskripsi' => 'Novel, cerpen, dan cerita fiksi.',
            ],
            [
                'nama_kategori' => 'Pendidikan',
                'deskripsi' => 'Buku pelajaran dan materi pembelajaran.',
            ],
            [
                'nama_kategori' => 'Teknologi',
                'deskripsi' => 'Buku komputer, pemrograman, dan teknologi.',
            ],
            [
                'nama_kategori' => 'Sejarah',
                'deskripsi' => 'Buku sejarah dan pengetahuan masa lalu.',
            ],
            [
                'nama_kategori' => 'Agama',
                'deskripsi' => 'Buku keagamaan dan pendidikan karakter.',
            ],
        ];

        foreach ($data as $item) {
            Kategori::firstOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
