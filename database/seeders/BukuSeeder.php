<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Rak;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_buku' => 'BK001',
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'isbn' => '9789793062792',
                'kategori' => 'Fiksi',
                'rak' => 'R001',
                'jumlah_stok' => 10,
                'stok_tersedia' => 10,
                'deskripsi' => 'Novel tentang perjuangan dan pendidikan.',
            ],
            [
                'kode_buku' => 'BK002',
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2014,
                'isbn' => '9786020332956',
                'kategori' => 'Fiksi',
                'rak' => 'R001',
                'jumlah_stok' => 8,
                'stok_tersedia' => 8,
                'deskripsi' => 'Novel fantasi petualangan.',
            ],
            [
                'kode_buku' => 'BK003',
                'judul' => 'Dasar-Dasar Pemrograman',
                'penulis' => 'Abdul Kadir',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2018,
                'isbn' => '9789792954730',
                'kategori' => 'Teknologi',
                'rak' => 'R003',
                'jumlah_stok' => 5,
                'stok_tersedia' => 5,
                'deskripsi' => 'Buku pengenalan dasar pemrograman.',
            ],
            [
                'kode_buku' => 'BK004',
                'judul' => 'Belajar HTML dan CSS',
                'penulis' => 'Jubilee Enterprise',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2020,
                'isbn' => '9786230012345',
                'kategori' => 'Teknologi',
                'rak' => 'R003',
                'jumlah_stok' => 7,
                'stok_tersedia' => 7,
                'deskripsi' => 'Panduan membuat halaman web.',
            ],
            [
                'kode_buku' => 'BK005',
                'judul' => 'Sejarah Indonesia',
                'penulis' => 'M.C. Ricklefs',
                'penerbit' => 'Serambi',
                'tahun_terbit' => 2008,
                'isbn' => '9789790241153',
                'kategori' => 'Sejarah',
                'rak' => 'R004',
                'jumlah_stok' => 6,
                'stok_tersedia' => 6,
                'deskripsi' => 'Buku mengenai sejarah Indonesia.',
            ],
            [
                'kode_buku' => 'BK006',
                'judul' => 'Pendidikan Agama Islam',
                'penulis' => 'Tim Penyusun',
                'penerbit' => 'Kemendikbud',
                'tahun_terbit' => 2021,
                'isbn' => '9786022441237',
                'kategori' => 'Agama',
                'rak' => 'R005',
                'jumlah_stok' => 10,
                'stok_tersedia' => 10,
                'deskripsi' => 'Buku pembelajaran pendidikan agama.',
            ],
            [
                'kode_buku' => 'BK007',
                'judul' => 'Matematika untuk SMK',
                'penulis' => 'Tim Penyusun',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2022,
                'isbn' => '9786024345678',
                'kategori' => 'Pendidikan',
                'rak' => 'R002',
                'jumlah_stok' => 9,
                'stok_tersedia' => 9,
                'deskripsi' => 'Buku pembelajaran matematika SMK.',
            ],
        ];

        foreach ($data as $item) {
            $kategori = Kategori::where(
                'nama_kategori',
                $item['kategori']
            )->firstOrFail();

            $rak = Rak::where(
                'kode_rak',
                $item['rak']
            )->firstOrFail();

            Buku::firstOrCreate(
                ['kode_buku' => $item['kode_buku']],
                [
                    'kategori_id' => $kategori->id,
                    'rak_id' => $rak->id,
                    'judul' => $item['judul'],
                    'penulis' => $item['penulis'],
                    'penerbit' => $item['penerbit'],
                    'tahun_terbit' => $item['tahun_terbit'],
                    'isbn' => $item['isbn'],
                    'jumlah_stok' => $item['jumlah_stok'],
                    'stok_tersedia' => $item['stok_tersedia'],
                    'deskripsi' => $item['deskripsi'],
                ]
            );
        }
    }
}
