<?php

namespace Modules\Book\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Modules\Book\Http\Requests\BookRequest;
use Modules\Book\Models\Book;

class BookController extends Controller
{
    /**
     * Daftar buku + fitur pencarian + pagination.
     */
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $books = Book::query()
            ->search($keyword)
            ->withCount(['loans as loans_active_count' => fn ($q) => $q->where('status', 'dipinjam')])
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('book::index', [
            'books' => $books,
            'keyword' => $keyword,
            'totalBuku' => Book::count(),
            'totalStok' => (int) Book::sum('stok'),
        ]);
    }

    /**
     * Form tambah buku.
     */
    public function create(): View
    {
        return view('book::create', ['book' => new Book()]);
    }

    /**
     * Simpan buku baru (termasuk upload cover).
     */
    public function store(BookRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            // Upload ke storage/app/public/covers
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book = Book::create($data);

        return redirect()
            ->route('book.index')
            ->with('success', 'Buku "' . $book->judul . '" berhasil ditambahkan.');
    }

    /**
     * Detail buku.
     */
    public function show(Book $book): View
    {
        $book->load(['loans' => fn ($q) => $q->with('user')->latest()->limit(10)]);

        return view('book::show', compact('book'));
    }

    /**
     * Form edit buku.
     */
    public function edit(Book $book): View
    {
        return view('book::edit', compact('book'));
    }

    /**
     * Update buku + ganti cover lama bila ada file baru.
     */
    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }

            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()
            ->route('book.index')
            ->with('success', 'Buku "' . $book->judul . '" berhasil diperbarui.');
    }

    /**
     * Hapus buku beserta file cover-nya.
     */
    public function destroy(Book $book): RedirectResponse
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $judul = $book->judul;
        $book->delete();

        return redirect()
            ->route('book.index')
            ->with('success', 'Buku "' . $judul . '" berhasil dihapus.');
    }
}
