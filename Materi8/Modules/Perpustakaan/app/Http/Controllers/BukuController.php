<?php

namespace Modules\Perpustakaan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Perpustakaan\Http\Requests\BukuRequest;
use Modules\Perpustakaan\Models\Buku;

class BukuController extends Controller
{
    /**
     * Tampilkan halaman data buku (tabel diisi lewat AJAX).
     */
    public function index(): View
    {
        return view('perpustakaan::buku.index');
    }

    /**
     * Ambil daftar buku dalam bentuk JSON untuk tabel AJAX.
     */
    public function data(Request $request): JsonResponse
    {
        $cari = $request->string('cari')->trim()->toString();

        $buku = Buku::query()
            ->when($cari !== '', function (Builder $query) use ($cari) {
                $query->where('kode_buku', 'like', "%{$cari}%")
                    ->orWhere('judul', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%")
                    ->orWhere('kategori', 'like', "%{$cari}%");
            })
            ->orderBy('kode_buku')
            ->get();

        return response()->json(['data' => $buku]);
    }

    /**
     * Simpan buku baru.
     */
    public function store(BukuRequest $request): JsonResponse
    {
        $buku = Buku::create($request->validated());

        return response()->json([
            'pesan' => 'Buku "'.$buku->judul.'" berhasil ditambahkan.',
            'data' => $buku,
        ], 201);
    }

    /**
     * Ambil satu buku untuk form edit.
     */
    public function show(Buku $buku): JsonResponse
    {
        return response()->json(['data' => $buku]);
    }

    /**
     * Perbarui data buku.
     */
    public function update(BukuRequest $request, Buku $buku): JsonResponse
    {
        $buku->update($request->validated());

        return response()->json([
            'pesan' => 'Buku "'.$buku->judul.'" berhasil diperbarui.',
            'data' => $buku,
        ]);
    }

    /**
     * Hapus data buku.
     */
    public function destroy(Buku $buku): JsonResponse
    {
        $judul = $buku->judul;
        $buku->delete();

        return response()->json(['pesan' => 'Buku "'.$judul.'" berhasil dihapus.']);
    }
}
