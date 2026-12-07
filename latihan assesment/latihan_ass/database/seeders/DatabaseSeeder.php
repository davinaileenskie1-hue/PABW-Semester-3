<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan seeding: user & role -> fasilitas -> pengaduan.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            FasilitasSeeder::class,
            PengaduanSeeder::class,
        ]);
    }
}
