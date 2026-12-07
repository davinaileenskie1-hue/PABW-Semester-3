@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Halo, {{ $user->name }} 👋</h4>
            <p class="text-secondary mb-0">
                @if ($user->isAdmin())
                    Anda masuk sebagai <strong>Admin</strong> &mdash; akses penuh ke seluruh modul.
                @elseif ($user->isPetugas())
                    Anda masuk sebagai <strong>Petugas</strong> &mdash; kelola buku &amp; peminjaman.
                @else
                    Anda masuk sebagai <strong>Anggota</strong> &mdash; lihat katalog dan peminjaman Anda.
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('book.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-journal-bookmark me-1"></i>Katalog Buku
            </a>
            <a href="{{ route('loan.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left-right me-1"></i>Peminjaman
            </a>
        </div>
    </div>

    {{-- Statistik sesuai role --}}
    <div class="row g-3 mb-4">
        @if ($user->isAnggota())
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Pinjaman Saya</div>
                            <div class="fs-3 fw-bold">{{ $stats['pinjaman_saya'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-primary bg-opacity-10 text-primary"><i class="bi bi-journal-check"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Sedang Dipinjam</div>
                            <div class="fs-3 fw-bold">{{ $stats['pinjaman_saya_aktif'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Koleksi Buku</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_buku'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-success bg-opacity-10 text-success"><i class="bi bi-book"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Total Stok</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_stok'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-info bg-opacity-10 text-info"><i class="bi bi-boxes"></i></div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Total Buku</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_buku'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-primary bg-opacity-10 text-primary"><i class="bi bi-book"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Peminjaman Aktif</div>
                            <div class="fs-3 fw-bold">{{ $stats['peminjaman_aktif'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Total Peminjaman</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_peminjaman'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-success bg-opacity-10 text-success"><i class="bi bi-arrow-left-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">{{ $user->isAdmin() ? 'Total Anggota' : 'Stok Tersedia' }}</div>
                            <div class="fs-3 fw-bold">{{ $user->isAdmin() ? $stats['total_anggota'] : $stats['total_stok'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-info bg-opacity-10 text-info">
                            <i class="bi {{ $user->isAdmin() ? 'bi-people' : 'bi-boxes' }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="row g-3">
        {{-- Peminjaman terbaru --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <span class="fw-semibold"><i class="bi bi-clock-history me-1"></i>Peminjaman Terbaru</span>
                    <a href="{{ route('loan.index') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Buku</th>
                                <th>Peminjam</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($loans as $loan)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $loan->book->judul ?? '-' }}</div>
                                        <small class="text-secondary">{{ $loan->book->penulis ?? '' }}</small>
                                    </td>
                                    <td>{{ $loan->user->name ?? '-' }}</td>
                                    <td class="small">{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
                                    <td>{!! $loan->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Belum ada data peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Buku terbaru --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent fw-semibold">
                    <i class="bi bi-stars me-1"></i>Buku Terbaru
                </div>
                <div class="list-group list-group-flush">
                    @foreach ($bukuTerbaru as $book)
                        <a href="{{ route('book.show', $book) }}"
                           class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
                            <img src="{{ $book->cover_url }}" class="cover-thumb" alt="{{ $book->judul }}">
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $book->judul }}</div>
                                <small class="text-secondary">{{ $book->penulis }} &middot; {{ $book->tahun }}</small>
                            </div>
                            <span class="badge text-bg-light border">{{ $book->kategori }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
