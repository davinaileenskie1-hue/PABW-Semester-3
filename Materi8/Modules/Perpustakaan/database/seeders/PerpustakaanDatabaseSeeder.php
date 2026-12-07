<?php

namespace Modules\Perpustakaan\Database\Seeders;

use Illuminate\Database\Seeder;

class PerpustakaanDatabaseSeeder extends Seeder
{
    /**
     * Jalankan seeder modul Perpustakaan.
     */
    public function run(): void
    {
        $this->call([
            BukuSeeder::class,
        ]);
    }
}
