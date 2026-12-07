@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Halo, {{ $user->name }} 👋</h4>
            <p class="text-secondary mb-0">
                @if ($user->isPetugas())
                    Anda masuk sebagai <strong>Petugas</strong> &mdash; kelola fasilitas dan tindak lanjuti pengaduan mahasiswa.
                @else
                    Anda masuk sebagai <strong>Mahasiswa</strong> &mdash; lihat fasilitas kampus dan sampaikan pengaduan kerusakan.
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('fasilitas.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-building me-1"></i>Data Fasilitas
            </a>
            <a href="{{ route('pengaduan.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-megaphone me-1"></i>Pengaduan
            </a>
        </div>
    </div>

    {{-- Statistik sesuai role --}}
    <div class="row g-3 mb-4">
        @if ($user->isMahasiswa())
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Pengaduan Saya</div>
                            <div class="fs-3 fw-bold">{{ $stats['pengaduan_saya'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-primary bg-opacity-10 text-primary"><i class="bi bi-megaphone"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Menunggu Tindakan</div>
                            <div class="fs-3 fw-bold">{{ $stats['pengaduan_saya_baru'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-circle"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Selesai</div>
                            <div class="fs-3 fw-bold">{{ $stats['pengaduan_saya_selesai'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Fasilitas Kampus</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_fasilitas'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-info bg-opacity-10 text-info"><i class="bi bi-buildings"></i></div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Total Fasilitas</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_fasilitas'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-primary bg-opacity-10 text-primary"><i class="bi bi-buildings"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Perlu Perbaikan</div>
                            <div class="fs-3 fw-bold">{{ $stats['fasilitas_rusak'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-warning bg-opacity-10 text-warning"><i class="bi bi-tools"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Pengaduan Baru</div>
                            <div class="fs-3 fw-bold">{{ $stats['pengaduan_baru'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-danger bg-opacity-10 text-danger"><i class="bi bi-megaphone"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-secondary small">Total Mahasiswa</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_mahasiswa'] }}</div>
                        </div>
                        <div class="stat-icon text-bg-success bg-opacity-10 text-success"><i class="bi bi-people"></i></div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="row g-3">
        {{-- Pengaduan terbaru --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <span class="fw-semibold"><i class="bi bi-clock-history me-1"></i>Pengaduan Terbaru</span>
                    <a href="{{ route('pengaduan.index') }}" class="small text-decoration-none">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pengaduan</th>
                                <th>Fasilitas</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengaduan as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $item->judul }}</div>
                                        <small class="text-secondary">{{ $item->user->name ?? '-' }}</small>
                                    </td>
                                    <td class="small">{{ $item->fasilitas->nama ?? '-' }}</td>
                                    <td class="small">{{ $item->tanggal_pengaduan?->format('d M Y') ?? '-' }}</td>
                                    <td>{!! $item->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">Belum ada data pengaduan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Fasilitas yang perlu perbaikan --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent fw-semibold">
                    <i class="bi bi-cone-striped me-1"></i>Fasilitas Perlu Perbaikan
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($fasilitasRusak as $item)
                        <a href="{{ route('fasilitas.show', $item) }}"
                           class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
                            <span class="stat-icon text-bg-warning bg-opacity-10 text-warning" style="width:40px;height:40px;font-size:1rem;">
                                <i class="bi {{ $item->kategori_icon }}"></i>
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $item->nama }}</div>
                                <small class="text-secondary">{{ $item->lokasi }} &middot; {{ $item->pengaduan_count }} pengaduan</small>
                            </div>
                            {!! $item->kondisi_badge !!}
                        </a>
                    @empty
                        <div class="list-group-item text-center text-secondary py-4">
                            Semua fasilitas dalam kondisi baik.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
