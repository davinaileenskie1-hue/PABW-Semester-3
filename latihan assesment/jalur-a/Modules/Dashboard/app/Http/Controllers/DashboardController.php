<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Book\Models\Book;
use Modules\Loan\Models\Loan;

class DashboardController extends Controller
{
    /**
     * Dashboard berbeda tampilan untuk setiap role.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_buku' => Book::count(),
            'total_stok' => (int) Book::sum('stok'),
            'total_peminjaman' => Loan::count(),
            'peminjaman_aktif' => Loan::where('status', 'dipinjam')->count(),
            'total_anggota' => User::where('role', User::ROLE_ANGGOTA)->count(),
            'total_petugas' => User::where('role', User::ROLE_PETUGAS)->count(),
            'buku_habis' => Book::where('stok', 0)->count(),
        ];

        $query = Loan::with(['book', 'user']);

        if ($user->isAnggota()) {
            $query->where('user_id', $user->id);
            $stats['pinjaman_saya'] = Loan::where('user_id', $user->id)->count();
            $stats['pinjaman_saya_aktif'] = Loan::where('user_id', $user->id)->where('status', 'dipinjam')->count();
        }

        $loans = $query->latest()->limit(5)->get();

        return view('dashboard::index', [
            'user' => $user,
            'stats' => $stats,
            'loans' => $loans,
            'bukuTerbaru' => Book::latest()->limit(4)->get(),
        ]);
    }
}
