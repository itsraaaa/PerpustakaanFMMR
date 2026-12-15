<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            KategoriSeeder::class,
            RakSeeder::class,
            BukuSeeder::class,
            AnggotaSeeder::class,
            PengaturanSeeder::class,
            PeminjamanSeeder::class,
            PengembalianSeeder::class,
            DendaSeeder::class,
            KunjunganSeeder::class,
        ]);
    }
}
