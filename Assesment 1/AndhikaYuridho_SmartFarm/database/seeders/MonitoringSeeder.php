<?php

namespace Database\Seeders;

use App\Models\Monitoring;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MonitoringSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $kelembapanTanah = $faker->numberBetween(15, 95);
        $statusLahan = $kelembapanTanah < 35 ? 'Kering' : ($kelembapanTanah <= 75 ? 'Normal' : 'Basah');

        for ($i=0; $i < 15 ; $i++) { 
            
            Monitoring::create([
                'lokasi' => $faker->randomElement(['Singaparna', 'Ciawi', 'Manonjaya']),
                'nama_tanaman' => $faker->randomElement(['Padi', 'Tomat', 'Mentimun']),
                'kelembapan_tanah' => $faker->numberBetween(15, 95),
                'suhu_udara' => $faker->numberBetween(20, 38),
                'kelembapan_udara' => $faker->numberBetween(40 ,90),
                'status_lahan' => $statusLahan
            ]);
        }
    }
}
