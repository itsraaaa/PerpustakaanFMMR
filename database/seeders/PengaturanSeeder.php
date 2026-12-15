<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaturan;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::firstOrCreate(
            ['id' => 1],
            [
                'maksimal_pinjam' => 3,
                'lama_pinjam' => 7,
                'denda_per_hari' => 1000,
            ]
        );
    }
}
