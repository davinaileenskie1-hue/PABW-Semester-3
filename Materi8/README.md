# Sistem Manajemen Buku Perpustakaan (Materi 8)

Tugas Praktikum – Laravel Breeze, HMVC, MySQL, Authorization, AJAX CRUD, dan CSS.

## Fitur

| Komponen | Keterangan |
|---|---|
| Autentikasi | Laravel Breeze (Blade): Register, Login, Logout, Dashboard, Profile |
| HMVC | Modul `Perpustakaan` (nwidart/laravel-modules) berisi Controller, Model, Request, View, Route, Migration, Seeder |
| Database | MySQL, database `materi8`, tabel `bukus` via migration + Eloquent |
| CRUD AJAX | Semua operasi memakai `fetch()` lalu tabel dimuat ulang tanpa reload |
| Authorization | Middleware `role` + Form Request + tampilan tombol sesuai role |
| CSS | Tailwind (Breeze) + CSS kustom di `resources/css/app.css` |

## Hak Akses

| Fitur | Admin | Petugas |
|---|:---:|:---:|
| Login / Logout | Ya | Ya |
| Dashboard | Ya | Ya |
| Lihat Data Buku | Ya | Ya |
| Tambah Buku | Ya | Ya |
| Ubah Buku | Ya | Tidak |
| Hapus Buku | Ya | Tidak |

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@materi8.test | password |
| Petugas | petugas@materi8.test | password |

Akun baru hasil Register otomatis menjadi **petugas**.

## Cara Menjalankan

1. Jalankan Apache dan MySQL dari XAMPP.
2. Buat database `materi8` (bisa lewat phpMyAdmin atau import `database/materi8.sql`).
3. Salin `.env.example` menjadi `.env`, sesuaikan:
   ```
   DB_DATABASE=materi8
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan perintah:
   ```
   composer install
   php artisan key:generate
   php artisan migrate --seed
   npm install
   npm run build
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000`.

> Catatan: folder `public/build` (hasil `npm run build`) sudah disertakan,
> jadi tampilan tetap jalan walau tanpa `npm`. Jalankan ulang `npm run build`
> bila mengubah file CSS/Blade.

## Struktur Penting

```
app/Http/Middleware/EnsureUserHasRole.php        middleware role
app/Http/Controllers/DashboardController.php     dashboard + jumlah buku
app/Models/User.php                              role admin / petugas
database/migrations/2026_11_08_000001_...        kolom role pada users
Modules/Perpustakaan/
  app/Http/Controllers/BukuController.php        CRUD + JSON
  app/Http/Requests/BukuRequest.php              validasi
  app/Models/Buku.php                            Eloquent Model
  database/migrations/2026_11_08_000002_...      tabel bukus
  database/seeders/BukuSeeder.php                12 data buku
  resources/views/buku/index.blade.php           halaman data buku
  resources/assets/js/buku.js                    AJAX fetch CRUD
  routes/web.php                                 route modul
resources/css/app.css                            CSS kustom
screenshots/                                     screenshot hasil uji
```

## Aturan Validasi

- `kode_buku` wajib, maksimal 20 karakter, unik.
- `judul` wajib, maksimal 150 karakter.
- `penulis` wajib, maksimal 100 karakter.
- `kategori` wajib, maksimal 50 karakter.
- `stok` wajib, bilangan bulat, tidak boleh negatif.
