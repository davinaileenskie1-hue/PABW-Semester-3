<?php

namespace Modules\Loan\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Book\Models\Book;
use Modules\Loan\Http\Requests\LoanRequest;
use Modules\Loan\Models\Loan;

class LoanController extends Controller
{
    /**
     * Daftar peminjaman (server-side render).
     * Anggota hanya melihat peminjaman miliknya sendiri.
     */
    public function index(Request $request): View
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

        return view('loan::index', [
            'loans' => $loans,
            'keyword' => $keyword,
            'status' => $status,
            'books' => Book::query()->orderBy('judul')->get(),
            'anggota' => User::query()->where('role', User::ROLE_ANGGOTA)->orderBy('name')->get(),
            'canManage' => $user->canManage(),
        ]);
    }

    /**
     * Simpan peminjaman baru lewat AJAX (JSON).
     */
    public function store(LoanRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        // Anggota hanya boleh meminjam untuk dirinya sendiri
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
            'id' => $loan->id,
            'row' => view('loan::partials.row', [
                'loan' => $loan,
                'canManage' => $user->canManage(),
            ])->render(),
        ], 201);
    }

    /**
     * Update peminjaman lewat AJAX (JSON).
     */
    public function update(LoanRequest $request, Loan $loan): JsonResponse
    {
        $data = $request->validated();

        if ($data['status'] === 'dipinjam' && $loan->status === 'dikembalikan') {
            $book = $loan->book;

            if (! $book->is_tersedia) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok buku sedang habis, tidak bisa dipinjam lagi.',
                    'errors' => ['status' => ['Stok buku sedang habis.']],
                ], 422);
            }
        }

        if ($data['status'] === 'dikembalikan' && blank($data['tanggal_kembali'])) {
            $data['tanggal_kembali'] = now()->toDateString();
        }

        $loan->update($data);
        $loan->load(['book', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil diperbarui.',
            'id' => $loan->id,
            'row' => view('loan::partials.row', [
                'loan' => $loan,
                'canManage' => $request->user()->canManage(),
            ])->render(),
        ]);
    }

    /**
     * Hapus peminjaman lewat AJAX (JSON).
     */
    public function destroy(Request $request, Loan $loan): JsonResponse
    {
        $loan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil dihapus.',
            'id' => $loan->id,
        ]);
    }
}
