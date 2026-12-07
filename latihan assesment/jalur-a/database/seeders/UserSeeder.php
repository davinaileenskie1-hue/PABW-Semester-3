<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun untuk setiap role.
     * Password semua akun demo: "password"
     */
    public function run(): void
    {
        $akun = [
            ['name' => 'Admin Perpustakaan', 'email' => 'admin@sipus.test', 'role' => User::ROLE_ADMIN],
            ['name' => 'Petugas Sirkulasi', 'email' => 'petugas@sipus.test', 'role' => User::ROLE_PETUGAS],
            ['name' => 'Anggota Contoh', 'email' => 'anggota@sipus.test', 'role' => User::ROLE_ANGGOTA],
        ];

        foreach ($akun as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'password' => 'password',
                    'email_verified_at' => now(),
                ],
            );
        }

        // Anggota tambahan untuk mengisi data peminjaman
        if (User::where('role', User::ROLE_ANGGOTA)->count() < 8) {
            User::factory()
                ->count(6)
                ->create(['role' => User::ROLE_ANGGOTA]);
        }
    }
}
