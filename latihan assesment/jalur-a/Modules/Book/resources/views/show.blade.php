@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('book.index') }}">Buku</a></li>
            <li class="breadcrumb-item active">{{ $book->judul }}</li>
        </ol>
    </nav>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <img src="{{ $book->cover_url }}" alt="cover {{ $book->judul }}"
                         class="rounded mb-3" style="width:170px;height:230px;object-fit:cover;">
                    <h5 class="fw-bold mb-1">{{ $book->judul }}</h5>
                    <p class="text-secondary small mb-2">{{ $book->penulis }}</p>
                    <span class="badge text-bg-primary">{{ $book->kategori }}</span>

                    <hr>

                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-secondary">Penerbit</span><span>{{ $book->penerbit }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-secondary">Tahun</span><span>{{ $book->tahun }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-secondary">Stok</span><span>{{ $book->stok }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-secondary">Tersedia</span>
                        <span class="fw-semibold {{ $book->is_tersedia ? 'text-success' : 'text-danger' }}">
                            {{ $book->stok_tersedia }}
                        </span>
                    </div>

                    @if (auth()->user()->canManage())
                        <div class="d-grid gap-2 mt-3">
                            <a href="{{ route('book.edit', $book) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil me-1"></i>Edit Buku
                            </a>
                            <button class="btn btn-outline-danger btn-sm"
                                    data-delete-url="{{ route('book.destroy', $book) }}"
                                    data-delete-name="buku &quot;{{ $book->judul }}&quot;">
                                <i class="bi bi-trash me-1"></i>Hapus Buku
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent fw-semibold">
                    <i class="bi bi-clock-history me-1"></i>Riwayat Peminjaman Buku Ini
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Peminjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($book->loans as $loan)
                                <tr>
                                    <td>{{ $loan->user->name ?? '-' }}</td>
                                    <td class="small">{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
                                    <td class="small">{{ $loan->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                                    <td>{!! $loan->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Buku ini belum pernah dipinjam.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
