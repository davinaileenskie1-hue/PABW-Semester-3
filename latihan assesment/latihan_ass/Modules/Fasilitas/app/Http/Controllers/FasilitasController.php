<?php

namespace Modules\Fasilitas\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Fasilitas\Http\Requests\FasilitasRequest;
use Modules\Fasilitas\Models\Fasilitas;

class FasilitasController extends Controller
{
    /**
     * Daftar fasilitas + fitur pencarian, filter kondisi, dan pagination.
     */
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $kondisi = $request->query('kondisi');

        $fasilitas = Fasilitas::query()
            ->search($keyword)
            ->kondisi($kondisi)
            ->withCount('pengaduan')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('fasilitas::index', [
            'fasilitas' => $fasilitas,
            'keyword' => $keyword,
            'kondisi' => $kondisi,
            'rekap' => [
                'total' => Fasilitas::count(),
                'baik' => Fasilitas::where('kondisi', 'baik')->count(),
                'rusak' => Fasilitas::where('kondisi', '!=', 'baik')->count(),
            ],
        ]);
    }

    /**
     * Form tambah fasilitas.
     */
    public function create(): View
    {
        return view('fasilitas::create', ['fasilitas' => new Fasilitas()]);
    }

    /**
     * Simpan fasilitas baru.
     */
    public function store(FasilitasRequest $request): RedirectResponse
    {
        $fasilitas = Fasilitas::create($request->validated());

        return redirect()
            ->route('fasilitas.index')
            ->with('success', 'Fasilitas "' . $fasilitas->nama . '" berhasil ditambahkan.');
    }

    /**
     * Detail fasilitas beserta pengaduan terkait.
     */
    public function show(Fasilitas $fasilitas): View
    {
        $fasilitas->load([
            'pengaduan' => fn ($q) => $q->with('user')->latest('tanggal_pengaduan')->limit(10),
        ]);

        return view('fasilitas::show', [
            'fasilitas' => $fasilitas,
            'totalPengaduan' => $fasilitas->pengaduan()->count(),
        ]);
    }

    /**
     * Form edit fasilitas.
     */
    public function edit(Fasilitas $fasilitas): View
    {
        return view('fasilitas::edit', compact('fasilitas'));
    }

    /**
     * Update data fasilitas.
     */
    public function update(FasilitasRequest $request, Fasilitas $fasilitas): RedirectResponse
    {
        $fasilitas->update($request->validated());

        return redirect()
            ->route('fasilitas.index')
            ->with('success', 'Fasilitas "' . $fasilitas->nama . '" berhasil diperbarui.');
    }

    /**
     * Hapus fasilitas (pengaduan terkait ikut terhapus lewat cascade).
     */
    public function destroy(Fasilitas $fasilitas): RedirectResponse
    {
        $nama = $fasilitas->nama;
        $fasilitas->delete();

        return redirect()
            ->route('fasilitas.index')
            ->with('success', 'Fasilitas "' . $nama . '" berhasil dihapus.');
    }
}
