<?php

namespace Modules\Book\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Book\Http\Requests\BookRequest;
use Modules\Book\Models\Book;

class BookController extends Controller
{
    public const KATEGORI = ['Fiksi', 'Non-Fiksi', 'Teknologi', 'Sejarah', 'Sains', 'Pendidikan', 'Komik'];

    /**
     * Daftar buku + pencarian + pagination (dirender via Inertia/React).
     */
    public function index(Request $request): Response
    {
        $keyword = trim((string) $request->query('q', ''));

        $books = Book::query()
            ->search($keyword)
            ->withCount(['loans as loans_active_count' => fn ($q) => $q->where('status', 'dipinjam')])
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('books/index', [
            'books' => $books,
            'filters' => ['q' => $keyword],
            'totalBuku' => Book::count(),
            'totalStok' => (int) Book::sum('stok'),
            'canManage' => $request->user()->canManage(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('books/form', [
            'book' => null,
            'kategori' => self::KATEGORI,
        ]);
    }

    public function store(BookRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book = Book::create($data);

        return redirect()
            ->route('book.index')
            ->with('success', 'Buku "' . $book->judul . '" berhasil ditambahkan.');
    }

    public function show(Book $book): Response
    {
        $book->load(['loans' => fn ($q) => $q->with('user')->latest()->limit(10)]);

        return Inertia::render('books/show', ['book' => $book]);
    }

    public function edit(Book $book): Response
    {
        return Inertia::render('books/form', [
            'book' => $book,
            'kategori' => self::KATEGORI,
        ]);
    }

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
