@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1">Kelola User &amp; Role</h4>
            <p class="text-secondary mb-0 small">Halaman ini hanya dapat diakses oleh <strong>admin</strong> (middleware role:admin).</p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-secondary small">Admin</div><div class="fs-4 fw-bold">{{ $rekap['admin'] }}</div></div>
                    <div class="stat-icon text-bg-danger bg-opacity-10 text-danger"><i class="bi bi-shield-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-secondary small">Petugas</div><div class="fs-4 fw-bold">{{ $rekap['petugas'] }}</div></div>
                    <div class="stat-icon text-bg-warning bg-opacity-10 text-warning"><i class="bi bi-person-badge"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-secondary small">Anggota</div><div class="fs-4 fw-bold">{{ $rekap['anggota'] }}</div></div>
                    <div class="stat-icon text-bg-success bg-opacity-10 text-success"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('user.index') }}" class="row g-2 mb-3 no-loader">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="{{ $keyword }}" class="form-control" placeholder="Cari nama atau email...">
                        <button class="btn btn-outline-primary" type="submit">Cari</button>
                    </div>
                </div>
                @if ($keyword !== '')
                    <div class="col-auto"><a href="{{ route('user.index') }}" class="btn btn-outline-secondary">Reset</a></div>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th class="text-center">Peminjaman</th>
                            <th>Role</th>
                            <th class="text-end">Ubah Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $user->foto_url }}" width="32" height="32" class="rounded-circle" alt="avatar">
                                        <div>
                                            <div class="fw-semibold">{{ $user->name }}</div>
                                            <small class="text-secondary">Bergabung {{ $user->created_at?->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">{{ $user->email }}</td>
                                <td class="text-center">{{ $user->loans_count }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $user->isAdmin() ? 'danger' : ($user->isPetugas() ? 'warning' : 'success') }}">
                                        {{ $user->role_label }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if ($user->id === auth()->id())
                                        <span class="text-secondary small">Akun Anda</span>
                                    @else
                                        <form action="{{ route('user.role.update', $user) }}" method="POST"
                                              class="d-flex justify-content-end gap-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="role" class="form-select form-select-sm" style="width:130px;">
                                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                                <option value="petugas" @selected($user->role === 'petugas')>Petugas</option>
                                                <option value="anggota" @selected($user->role === 'anggota')>Anggota</option>
                                            </select>
                                            <button class="btn btn-sm btn-primary" type="submit">Simpan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">User tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}
        </div>
    </div>
@endsection
