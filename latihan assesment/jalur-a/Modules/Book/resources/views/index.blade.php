@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1">Katalog Buku</h4>
            <p class="text-secondary mb-0 small">
                {{ $totalBuku }} judul &middot; {{ $totalStok }} stok total
            </p>
        </div>
        @if (auth()->user()->canManage())
            <a href="{{ route('book.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah Buku
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            {{-- Form pencarian + pagination --}}
            <form method="GET" action="{{ route('book.index') }}" class="row g-2 mb-3 no-loader">
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ $keyword }}" class="form-control"
                               placeholder="Cari judul, penulis, penerbit, atau kategori...">
                        <button class="btn btn-outline-primary" type="submit">Cari</button>
                    </div>
                </div>
                @if ($keyword !== '')
                    <div class="col-auto">
                        <a href="{{ route('book.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                @endif
            </form>

            @if ($keyword !== '')
                <div class="alert alert-info py-2 small">
                    Menampilkan hasil pencarian untuk <strong>"{{ $keyword }}"</strong>:
                    {{ $books->total() }} data ditemukan.
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px">Cover</th>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Tersedia</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td><img src="{{ $book->cover_url }}" alt="cover" class="cover-thumb"></td>
                                <td>
                                    <div class="fw-semibold">{{ $book->judul }}</div>
                                    <small class="text-secondary">{{ $book->penulis }} &middot; {{ $book->penerbit }}</small>
                                </td>
                                <td><span class="badge text-bg-light border">{{ $book->kategori }}</span></td>
                                <td>{{ $book->tahun }}</td>
                                <td class="text-center">{{ $book->stok }}</td>
                                <td class="text-center">
                                    @if ($book->is_tersedia)
                                        <span class="badge text-bg-success">{{ $book->stok_tersedia }}</span>
                                    @else
                                        <span class="badge text-bg-danger">Habis</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('book.show', $book) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if (auth()->user()->canManage())
                                        <a href="{{ route('book.edit', $book) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-delete-url="{{ route('book.destroy', $book) }}"
                                                data-delete-name="buku &quot;{{ $book->judul }}&quot;"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Tidak ada data buku{{ $keyword !== '' ? ' untuk kata kunci "' . $keyword . '"' : '' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <small class="text-secondary">
                    Menampilkan {{ $books->firstItem() ?? 0 }}&ndash;{{ $books->lastItem() ?? 0 }}
                    dari {{ $books->total() }} buku
                </small>
                {{ $books->links() }}
            </div>
        </div>
    </div>
@endsection
