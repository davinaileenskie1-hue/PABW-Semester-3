<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Perpustakaan\Models\Buku;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard beserta ringkasan data buku.
     */
    public function index(Request $request): View
    {
        $jumlahBuku = Buku::count();
        $totalStok = (int) Buku::sum('stok');
        $bukuTerbaru = Buku::latest()->take(5)->get();

        return view('dashboard', [
            'jumlahBuku' => $jumlahBuku,
            'totalStok' => $totalStok,
            'bukuTerbaru' => $bukuTerbaru,
        ]);
    }
}
