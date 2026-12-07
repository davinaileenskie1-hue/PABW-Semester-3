<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Book\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Data awal modul utama (buku).
     */
    public function run(): void
    {
        $books = [
            ['judul' => 'Clean Code', 'penulis' => 'Robert C. Martin', 'penerbit' => 'Prentice Hall', 'tahun' => 2008, 'kategori' => 'Teknologi', 'stok' => 4],
            ['judul' => 'Laravel: Up & Running', 'penulis' => 'Matt Stauffer', 'penerbit' => "O'Reilly Media", 'tahun' => 2019, 'kategori' => 'Teknologi', 'stok' => 3],
            ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun' => 1980, 'kategori' => 'Fiksi', 'stok' => 5],
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun' => 2005, 'kategori' => 'Fiksi', 'stok' => 6],
            ['judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 'penulis' => 'Yuval Noah Harari', 'penerbit' => 'Kepustakaan Populer Gramedia', 'tahun' => 2017, 'kategori' => 'Sejarah', 'stok' => 2],
            ['judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'penerbit' => 'Kompas', 'tahun' => 2018, 'kategori' => 'Non-Fiksi', 'stok' => 4],
            ['judul' => 'Pengantar Ilmu Komputer', 'penulis' => 'J. Glenn Brookshear', 'penerbit' => 'Pearson', 'tahun' => 2012, 'kategori' => 'Pendidikan', 'stok' => 3],
            ['judul' => 'Algoritma dan Pemrograman', 'penulis' => 'Rinaldi Munir', 'penerbit' => 'Informatika', 'tahun' => 2016, 'kategori' => 'Teknologi', 'stok' => 5],
            ['judul' => 'A Brief History of Time', 'penulis' => 'Stephen Hawking', 'penerbit' => 'Bantam Books', 'tahun' => 1988, 'kategori' => 'Sains', 'stok' => 2],
            ['judul' => 'Cosmos', 'penulis' => 'Carl Sagan', 'penerbit' => 'Random House', 'tahun' => 1980, 'kategori' => 'Sains', 'stok' => 1],
            ['judul' => 'Negeri 5 Menara', 'penulis' => 'Ahmad Fuadi', 'penerbit' => 'Gramedia', 'tahun' => 2009, 'kategori' => 'Fiksi', 'stok' => 3],
            ['judul' => 'Sistem Basis Data', 'penulis' => 'Abdul Kadir', 'penerbit' => 'Andi Offset', 'tahun' => 2014, 'kategori' => 'Teknologi', 'stok' => 4],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['judul' => $book['judul']],
                $book,
            );
        }
    }
}
