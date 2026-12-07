<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MonitoringSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \faker\Factory::create('id_ID');
        for ($i = 0; $i < 15; $i++) {
            $nilai = $faker->numberBetween(0, 100);
            $kategori = $nilai < 40 ? 'perlu penyiraman'
            : $nilai <= 70 ? 'normal'
            : ($nilai > 70 ? 'penyiraman tidak diperlukan');
            



            Monitoring::create([
                'Lokasi' => $faker,
                'nama tanaman' => $faker,
                'kelembapan tanah antara 20 - 90' => $faker->numberBetween(20, 90),
                'suhu udara'=> $faker->numberBetween(20,40),
                'kelembapan udara'=> $faker->numberBetween(40,95)
            ]);
        }
    }
}
