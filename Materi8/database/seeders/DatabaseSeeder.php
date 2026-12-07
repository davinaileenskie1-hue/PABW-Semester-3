<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Isi data awal aplikasi: akun admin, akun petugas, dan daftar buku.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@materi8.test'],
            [
                'name' => 'Administrator',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@materi8.test'],
            [
                'name' => 'Petugas Perpustakaan',
                'role' => User::ROLE_PETUGAS,
                'password' => Hash::make('password'),
            ]
        );

        $this->call([
            \Modules\Perpustakaan\Database\Seeders\PerpustakaanDatabaseSeeder::class,
        ]);
    }
}
