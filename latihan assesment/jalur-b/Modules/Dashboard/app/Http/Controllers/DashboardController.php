<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Book\Models\Book;
use Modules\Loan\Models\Loan;

class DashboardController extends Controller
{
    /**
     * Dashboard berbeda untuk setiap role (props dikirim ke React).
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $stats = [
            'total_buku' => Book::count(),
            'total_stok' => (int) Book::sum('stok'),
            'total_peminjaman' => Loan::count(),
            'peminjaman_aktif' => Loan::where('status', 'dipinjam')->count(),
            'total_anggota' => User::where('role', User::ROLE_ANGGOTA)->count(),
            'buku_habis' => Book::where('stok', 0)->count(),
        ];

        $query = Loan::with(['book', 'user']);

        if ($user->isAnggota()) {
            $query->where('user_id', $user->id);
            $stats['pinjaman_saya'] = Loan::where('user_id', $user->id)->count();
            $stats['pinjaman_saya_aktif'] = Loan::where('user_id', $user->id)->where('status', 'dipinjam')->count();
        }

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'loans' => $query->latest()->limit(5)->get(),
            'bukuTerbaru' => Book::latest()->limit(4)->get(),
            'role' => $user->role,
        ]);
    }
}
