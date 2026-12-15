<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\User;
use App\Models\Buku;
use App\Models\DetailPeminjaman;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::where('role', 'petugas')->firstOrFail();

        $data = [
            [
                'nis' => '2026001',
                'tanggal_pinjam' => now()->subDays(2)->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(5)->toDateString(),
                'keterangan' => 'Peminjaman buku pelajaran.',
                'buku' => [
                    ['kode_buku' => 'BK001', 'jumlah' => 1],
                    ['kode_buku' => 'BK003', 'jumlah' => 1],
                ],
            ],
            [
                'nis' => '2026003',
                'tanggal_pinjam' => now()->subDays(4)->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(3)->toDateString(),
                'keterangan' => 'Peminjaman buku untuk belajar.',
                'buku' => [
                    ['kode_buku' => 'BK002', 'jumlah' => 1],
                ],
            ],
            [
                'nis' => '2026004',
                'tanggal_pinjam' => now()->subDays(1)->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(6)->toDateString(),
                'keterangan' => 'Peminjaman buku bacaan.',
                'buku' => [
                    ['kode_buku' => 'BK004', 'jumlah' => 1],
                    ['kode_buku' => 'BK007', 'jumlah' => 1],
                ],
            ],
        ];

        foreach ($data as $item) {
            DB::transaction(function () use ($item, $petugas) {

                $anggota = Anggota::where('nis', $item['nis'])
                    ->firstOrFail();

                $peminjaman = Peminjaman::firstOrCreate(
                    [
                        'anggota_id' => $anggota->id,
                        'tanggal_pinjam' => $item['tanggal_pinjam'],
                        'keterangan' => $item['keterangan'],
                    ],
                    [
                        'petugas_id' => $petugas->id,
                        'tanggal_jatuh_tempo' => $item['tanggal_jatuh_tempo'],
                        'status' => 'dipinjam',
                    ]
                );

                // Jangan mengurangi stok dua kali jika seeder dijalankan ulang.
                if (!$peminjaman->wasRecentlyCreated) {
                    return;
                }

                foreach ($item['buku'] as $detail) {
                    $buku = Buku::where('kode_buku', $detail['kode_buku'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($buku->stok_tersedia < $detail['jumlah']) {
                        throw new \RuntimeException(
                            'Stok buku '.$buku->judul.' tidak mencukupi.'
                        );
                    }

                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->id,
                        'buku_id' => $buku->id,
                        'jumlah' => $detail['jumlah'],
                        'jumlah_dikembalikan' => 0,
                    ]);

                    $buku->decrement('stok_tersedia', $detail['jumlah']);
                }
            });
        }
    }
}
