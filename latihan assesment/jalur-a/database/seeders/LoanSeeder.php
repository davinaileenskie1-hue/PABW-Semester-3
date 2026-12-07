<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Book\Models\Book;
use Modules\Loan\Models\Loan;

class LoanSeeder extends Seeder
{
    /**
     * Contoh data modul kedua (peminjaman) yang berelasi ke buku & user.
     */
    public function run(): void
    {
        if (Loan::exists()) {
            return;
        }

        $anggota = User::where('role', User::ROLE_ANGGOTA)->orderBy('id')->get();
        $books = Book::orderBy('id')->get();

        if ($anggota->isEmpty() || $books->isEmpty()) {
            return;
        }

        $contoh = [
            ['book' => 0, 'user' => 0, 'pinjam' => now()->subDays(12), 'kembali' => now()->subDays(5), 'status' => 'dikembalikan'],
            ['book' => 1, 'user' => 1, 'pinjam' => now()->subDays(9), 'kembali' => null, 'status' => 'dipinjam'],
            ['book' => 2, 'user' => 2, 'pinjam' => now()->subDays(6), 'kembali' => null, 'status' => 'dipinjam'],
            ['book' => 3, 'user' => 0, 'pinjam' => now()->subDays(3), 'kembali' => null, 'status' => 'dipinjam'],
            ['book' => 4, 'user' => 3, 'pinjam' => now()->subDays(20), 'kembali' => now()->subDays(13), 'status' => 'dikembalikan'],
            ['book' => 5, 'user' => 1, 'pinjam' => now()->subDays(1), 'kembali' => null, 'status' => 'dipinjam'],
        ];

        foreach ($contoh as $item) {
            Loan::create([
                'book_id' => $books[$item['book'] % $books->count()]->id,
                'user_id' => $anggota[$item['user'] % $anggota->count()]->id,
                'tanggal_pinjam' => $item['pinjam']->toDateString(),
                'tanggal_kembali' => $item['kembali']?->toDateString(),
                'status' => $item['status'],
            ]);
        }
    }
}
