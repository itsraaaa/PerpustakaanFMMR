<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Denda;
use App\Models\Pengembalian;
use Carbon\Carbon;

class DendaSeeder extends Seeder
{
    public function run(): void
    {
        $pengembalian = Pengembalian::with('detailPeminjaman.peminjaman')
            ->whereHas('detailPeminjaman.peminjaman', function ($query) {
                $query->where('keterangan', 'Peminjaman buku pelajaran.');
            })
            ->first();

        if (!$pengembalian) {
            return;
        }

        $hariTerlambat = 3;
        $tarifPerHari = 1000;

        Denda::firstOrCreate(
            ['pengembalian_id' => $pengembalian->id],
            [
                'hari_terlambat' => $hariTerlambat,
                'tarif_per_hari' => $tarifPerHari,
                'total_denda' => $hariTerlambat * $tarifPerHari,
                'status_pembayaran' => 'belum_lunas',
                'tanggal_bayar' => null,
            ]
        );
    }
}
