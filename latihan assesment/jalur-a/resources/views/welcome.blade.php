<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPUS &middot; Sistem Informasi Perpustakaan</title>
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('sipus-theme') || 'light');
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(13,110,253,.15), transparent 45%),
                        radial-gradient(circle at bottom right, rgba(102,16,242,.15), transparent 45%),
                        var(--bs-body-bg);
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            padding: .4rem .9rem; border-radius: 999px;
            background: rgba(13,110,253,.1); color: #0d6efd; font-weight: 600; font-size: .85rem;
        }
        .feature-icon {
            width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center;
            justify-content: center; font-size: 1.4rem; background: rgba(13,110,253,.1); color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center gap-2 fw-bold fs-5">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                      style="width:38px;height:38px;background:linear-gradient(135deg,#0d6efd,#6610f2);">
                    <i class="bi bi-book-half"></i>
                </span>
                SIPUS
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm" id="theme-toggle" type="button">
                    <i class="bi bi-moon-stars"></i>
                </button>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>

        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-badge mb-3"><i class="bi bi-stars"></i> Asesmen 2 Praktikum PABW &mdash; Jalur A</span>
                <h1 class="display-5 fw-bold mb-3">Kelola perpustakaan dengan <span class="text-primary">HMVC Laravel</span></h1>
                <p class="lead text-secondary mb-4">
                    Aplikasi demo Sistem Informasi Perpustakaan: autentikasi multi-role, CRUD buku,
                    peminjaman berelasi, pencarian, pagination, upload cover, serta AJAX jQuery tanpa refresh.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-4">
                        <i class="bi bi-person-plus me-1"></i>Daftar Anggota
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4">
                        <h6 class="text-secondary text-uppercase small mb-3">Fitur yang diuji</h6>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex gap-2 align-items-start">
                                    <div class="feature-icon"><i class="bi bi-diagram-3"></i></div>
                                    <div><div class="fw-semibold">HMVC</div><small class="text-secondary">4 modul terpisah</small></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex gap-2 align-items-start">
                                    <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                                    <div><div class="fw-semibold">Authorization</div><small class="text-secondary">3 role + 403</small></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex gap-2 align-items-start">
                                    <div class="feature-icon"><i class="bi bi-arrow-repeat"></i></div>
                                    <div><div class="fw-semibold">AJAX jQuery</div><small class="text-secondary">FormData + JSON</small></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex gap-2 align-items-start">
                                    <div class="feature-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                                    <div><div class="fw-semibold">Storage</div><small class="text-secondary">upload cover</small></div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="small text-secondary">
                            Akun demo &mdash; password <code>password</code>:
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                <span class="badge text-bg-danger">admin@sipus.test</span>
                                <span class="badge text-bg-warning">petugas@sipus.test</span>
                                <span class="badge text-bg-success">anggota@sipus.test</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const root = document.documentElement;
        const icon = document.querySelector('#theme-toggle i');
        const sync = () => icon.className = root.getAttribute('data-bs-theme') === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        sync();
        document.getElementById('theme-toggle').addEventListener('click', function () {
            const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            localStorage.setItem('sipus-theme', next);
            sync();
        });
    </script>
</body>
</html>
