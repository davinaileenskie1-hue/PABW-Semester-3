<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 &mdash; Forbidden</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #fafafa; color: #171717; padding: 24px;
        }
        .card {
            max-width: 520px; width: 100%; background: #fff; border: 1px solid #e5e5e5;
            border-radius: 16px; padding: 40px 32px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,.06);
        }
        .icon {
            width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 50%;
            background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center;
            font-size: 30px; font-weight: 700;
        }
        h1 { font-size: 24px; margin: 0 0 8px; }
        p { color: #525252; margin: 0 0 6px; font-size: 14px; line-height: 1.5; }
        .role { font-size: 12px; color: #737373; }
        .actions { display: flex; gap: 8px; justify-content: center; margin-top: 24px; flex-wrap: wrap; }
        a {
            text-decoration: none; font-size: 14px; font-weight: 500; padding: 10px 18px;
            border-radius: 8px; border: 1px solid #e5e5e5; color: #171717;
        }
        a.primary { background: #2563eb; border-color: #2563eb; color: #fff; }
        @media (prefers-color-scheme: dark) {
            body { background: #0a0a0a; color: #f5f5f5; }
            .card { background: #171717; border-color: #262626; }
            p { color: #a3a3a3; }
            a { border-color: #333; color: #f5f5f5; }
            a.primary { background: #2563eb; border-color: #2563eb; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">403</div>
        <h1>Forbidden</h1>
        <p>{{ $message ?? 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
        @auth
            <p class="role">Role Anda saat ini: <strong>{{ ucfirst(auth()->user()->role) }}</strong></p>
        @endauth
        <div class="actions">
            <a class="primary" href="{{ url('/dashboard') }}">Kembali ke Dashboard</a>
            <a href="{{ url('/books') }}">Katalog Buku</a>
        </div>
    </div>
</body>
</html>
