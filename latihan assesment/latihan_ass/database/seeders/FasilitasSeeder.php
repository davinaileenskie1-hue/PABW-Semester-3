<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Fasilitas\Models\Fasilitas;

class FasilitasSeeder extends Seeder
{
    /**
     * Data awal modul utama (fasilitas kampus).
     */
    public function run(): void
    {
        $fasilitas = [
            ['nama' => 'Gedung Rektorat', 'lokasi' => 'Kampus Pusat, Blok A', 'kategori' => 'Gedung', 'kondisi' => 'baik', 'deskripsi' => 'Gedung administrasi utama kampus dengan layanan akademik dan kemahasiswaan.'],
            ['nama' => 'Ruang Kelas 101', 'lokasi' => 'Gedung B, Lantai 1', 'kategori' => 'Ruang Kelas', 'kondisi' => 'baik', 'deskripsi' => 'Ruang kelas berkapasitas 40 mahasiswa dengan proyektor dan AC.'],
            ['nama' => 'Ruang Kelas 204', 'lokasi' => 'Gedung B, Lantai 2', 'kategori' => 'Ruang Kelas', 'kondisi' => 'rusak_ringan', 'deskripsi' => 'Beberapa kursi rusak dan proyektor sering berkedip.'],
            ['nama' => 'Laboratorium Komputer 1', 'lokasi' => 'Gedung C, Lantai 1', 'kategori' => 'Laboratorium', 'kondisi' => 'baik', 'deskripsi' => 'Lab praktikum pemrograman dengan 30 unit komputer.'],
            ['nama' => 'Laboratorium Jaringan', 'lokasi' => 'Gedung C, Lantai 2', 'kategori' => 'Laboratorium', 'kondisi' => 'rusak_berat', 'deskripsi' => 'Perangkat switch dan beberapa PC mengalami kerusakan setelah hujan deras.'],
            ['nama' => 'Perpustakaan Pusat', 'lokasi' => 'Gedung D, Lantai 1-2', 'kategori' => 'Perpustakaan', 'kondisi' => 'baik', 'deskripsi' => 'Koleksi buku, jurnal, dan ruang baca dengan akses internet.'],
            ['nama' => 'Ruang Baca Lantai 2', 'lokasi' => 'Gedung D, Lantai 2', 'kategori' => 'Perpustakaan', 'kondisi' => 'rusak_ringan', 'deskripsi' => 'Lampu penerangan di sisi timur mati dan perlu diganti.'],
            ['nama' => 'Lapangan Basket', 'lokasi' => 'Area Olahraga, Sisi Barat', 'kategori' => 'Olahraga', 'kondisi' => 'baik', 'deskripsi' => 'Lapangan outdoor dengan ring basket standar.'],
            ['nama' => 'Lapangan Futsal', 'lokasi' => 'Area Olahraga, Sisi Timur', 'kategori' => 'Olahraga', 'kondisi' => 'rusak_ringan', 'deskripsi' => 'Rumput sintetis mulai terkelupas di beberapa titik.'],
            ['nama' => 'Kantin Mahasiswa', 'lokasi' => 'Gedung E, Lantai 1', 'kategori' => 'Gedung', 'kondisi' => 'baik', 'deskripsi' => 'Area makan bersama dengan 12 tenant makanan.'],
            ['nama' => 'Toilet Gedung B', 'lokasi' => 'Gedung B, Lantai 1', 'kategori' => 'Utilitas', 'kondisi' => 'rusak_berat', 'deskripsi' => 'Keran air bocor dan salah satu pintu tidak dapat dikunci.'],
            ['nama' => 'Genset Kampus', 'lokasi' => 'Area Belakang Gedung C', 'kategori' => 'Utilitas', 'kondisi' => 'baik', 'deskripsi' => 'Genset cadangan berkapasitas 100 kVA untuk gedung utama.'],
            ['nama' => 'Aula Serbaguna', 'lokasi' => 'Gedung A, Lantai 3', 'kategori' => 'Gedung', 'kondisi' => 'baik', 'deskripsi' => 'Aula berkapasitas 300 orang untuk seminar dan kegiatan kampus.'],
            ['nama' => 'Ruang Diskusi Mahasiswa', 'lokasi' => 'Gedung D, Lantai 3', 'kategori' => 'Ruang Kelas', 'kondisi' => 'baik', 'deskripsi' => 'Enam bilik diskusi dengan papan tulis dan colokan listrik.'],
            ['nama' => 'Parkir Sepeda', 'lokasi' => 'Sisi Utara Gedung B', 'kategori' => 'Lainnya', 'kondisi' => 'rusak_ringan', 'deskripsi' => 'Beberapa rak sepeda bengkok dan perlu diperbaiki.'],
        ];

        foreach ($fasilitas as $data) {
            Fasilitas::updateOrCreate(
                ['nama' => $data['nama']],
                $data,
            );
        }
    }
}
