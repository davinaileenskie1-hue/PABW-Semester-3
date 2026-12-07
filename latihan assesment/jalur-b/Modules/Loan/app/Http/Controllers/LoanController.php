<?php

namespace Modules\Loan\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Book\Models\Book;
use Modules\Loan\Http\Requests\LoanRequest;
use Modules\Loan\Models\Loan;

class LoanController extends Controller
{
    /**
     * Daftar peminjaman (Inertia). Anggota hanya melihat miliknya.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $keyword = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $loans = Loan::query()
            ->with(['book', 'user'])
            ->when($user->isAnggota(), fn ($q) => $q->where('user_id', $user->id))
            ->search($keyword)
            ->status($status)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('loans/index', [
            'loans' => $loans,
            'books' => Book::query()
                ->orderBy('judul')
                ->get()
                ->map(fn (Book $book) => [
                    'id' => $book->id,
                    'judul' => $book->judul,
                    'stok_tersedia' => $book->stok_tersedia,
                ]),
            'anggota' => User::query()
                ->where('role', User::ROLE_ANGGOTA)
                ->orderBy('name')
                ->get(['id', 'name']),
            'canManage' => $user->canManage(),
            'filters' => ['q' => $keyword, 'status' => $status],
        ]);
    }

    /**
     * Simpan peminjaman via fetch() -> respons JSON.
     */
    public function store(LoanRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        if ($user->isAnggota()) {
            $data['user_id'] = $user->id;
        }

        $book = Book::findOrFail($data['book_id']);

        if ($data['status'] === 'dipinjam' && ! $book->is_tersedia) {
            return response()->json([
                'success' => false,
                'message' => 'Stok buku "' . $book->judul . '" sedang habis.',
                'errors' => ['book_id' => ['Stok buku sedang habis.']],
            ], 422);
        }

        $loan = Loan::create($data)->load(['book', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil ditambahkan.',
            'data' => $loan,
        ], 201);
    }

    /**
     * Update peminjaman via fetch() -> respons JSON.
     */
    public function update(LoanRequest $request, Loan $loan): JsonResponse
    {
        $data = $request->validated();

        if ($data['status'] === 'dipinjam' && $loan->status === 'dikembalikan' && ! $loan->book->is_tersedia) {
            return response()->json([
                'success' => false,
                'message' => 'Stok buku sedang habis, tidak bisa dipinjam lagi.',
                'errors' => ['status' => ['Stok buku sedang habis.']],
            ], 422);
        }

        if ($data['status'] === 'dikembalikan' && blank($data['tanggal_kembali'])) {
            $data['tanggal_kembali'] = now()->toDateString();
        }

        $loan->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil diperbarui.',
            'data' => $loan->load(['book', 'user']),
        ]);
    }

    /**
     * Hapus peminjaman via fetch() -> respons JSON.
     */
    public function destroy(Loan $loan): JsonResponse
    {
        $loan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil dihapus.',
            'id' => $loan->id,
        ]);
    }
}
