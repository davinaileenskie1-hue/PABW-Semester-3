<?php

namespace Modules\Perpustakaan\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Perpustakaan\Models\Buku;

class BukuSeeder extends Seeder
{
    /**
     * Isi data contoh buku untuk pengujian.
     */
    public function run(): void
    {
        $daftarBuku = [
            ['kode_buku' => 'BK-001', 'judul' => 'Pemrograman PHP Dasar', 'penulis' => 'Budi Raharjo', 'kategori' => 'Teknologi', 'stok' => 10],
            ['kode_buku' => 'BK-002', 'judul' => 'Belajar Laravel dari Nol', 'penulis' => 'Andi Pratama', 'kategori' => 'Teknologi', 'stok' => 7],
            ['kode_buku' => 'BK-003', 'judul' => 'Algoritma dan Struktur Data', 'penulis' => 'Rinaldi Munir', 'kategori' => 'Informatika', 'stok' => 5],
            ['kode_buku' => 'BK-004', 'judul' => 'Basis Data Relasional', 'penulis' => 'Fathansyah', 'kategori' => 'Informatika', 'stok' => 8],
            ['kode_buku' => 'BK-005', 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'kategori' => 'Novel', 'stok' => 12],
            ['kode_buku' => 'BK-006', 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'kategori' => 'Novel', 'stok' => 6],
            ['kode_buku' => 'BK-007', 'judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'kategori' => 'Pengembangan Diri', 'stok' => 9],
            ['kode_buku' => 'BK-008', 'judul' => 'Sejarah Indonesia Modern', 'penulis' => 'M. C. Ricklefs', 'kategori' => 'Sejarah', 'stok' => 4],
            ['kode_buku' => 'BK-009', 'judul' => 'Manajemen Pemasaran', 'penulis' => 'Philip Kotler', 'kategori' => 'Ekonomi', 'stok' => 3],
            ['kode_buku' => 'BK-010', 'judul' => 'Psikologi Pendidikan', 'penulis' => 'Slameto', 'kategori' => 'Pendidikan', 'stok' => 5],
            ['kode_buku' => 'BK-011', 'judul' => 'Matematika Diskrit', 'penulis' => 'Kenneth H. Rosen', 'kategori' => 'Informatika', 'stok' => 6],
            ['kode_buku' => 'BK-012', 'judul' => 'Desain Web Responsif', 'penulis' => 'Eko Kurniawan', 'kategori' => 'Teknologi', 'stok' => 0],
        ];

        foreach ($daftarBuku as $buku) {
            Buku::updateOrCreate(['kode_buku' => $buku['kode_buku']], $buku);
        }
    }
}
