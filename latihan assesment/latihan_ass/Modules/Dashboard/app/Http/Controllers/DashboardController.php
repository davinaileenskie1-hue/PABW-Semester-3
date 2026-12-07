<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Fasilitas\Models\Fasilitas;
use Modules\Pengaduan\Models\Pengaduan;

class DashboardController extends Controller
{
    /**
     * Dashboard berbeda tampilan untuk setiap role.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_fasilitas' => Fasilitas::count(),
            'fasilitas_baik' => Fasilitas::where('kondisi', 'baik')->count(),
            'fasilitas_rusak' => Fasilitas::where('kondisi', '!=', 'baik')->count(),
            'total_pengaduan' => Pengaduan::count(),
            'pengaduan_baru' => Pengaduan::where('status', 'baru')->count(),
            'pengaduan_diproses' => Pengaduan::where('status', 'diproses')->count(),
            'pengaduan_selesai' => Pengaduan::where('status', 'selesai')->count(),
            'total_mahasiswa' => User::where('role', User::ROLE_MAHASISWA)->count(),
        ];

        $query = Pengaduan::with(['fasilitas', 'user']);

        if ($user->isMahasiswa()) {
            $query->where('user_id', $user->id);
            $stats['pengaduan_saya'] = Pengaduan::where('user_id', $user->id)->count();
            $stats['pengaduan_saya_baru'] = Pengaduan::where('user_id', $user->id)->where('status', 'baru')->count();
            $stats['pengaduan_saya_selesai'] = Pengaduan::where('user_id', $user->id)->where('status', 'selesai')->count();
        }

        $pengaduan = $query->latest('tanggal_pengaduan')->limit(5)->get();

        $fasilitasRusak = Fasilitas::query()
            ->where('kondisi', '!=', 'baik')
            ->withCount('pengaduan')
            ->orderByRaw("FIELD(kondisi, 'rusak_berat', 'rusak_ringan')")
            ->limit(5)
            ->get();

        return view('dashboard::index', [
            'user' => $user,
            'stats' => $stats,
            'pengaduan' => $pengaduan,
            'fasilitasRusak' => $fasilitasRusak,
        ]);
    }
}
