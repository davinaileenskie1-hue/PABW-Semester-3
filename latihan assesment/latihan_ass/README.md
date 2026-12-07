# CampusCare — Latihan Praktikum 2.1 (Laravel HMVC + Blade + jQuery AJAX)

Aplikasi pengelolaan fasilitas kampus untuk memenuhi **Kisi-Kisi Latihan Praktikum 2.1 Versi A**.
Petugas mengelola data fasilitas dan menindaklanjuti pengaduan; mahasiswa melihat fasilitas
dan mengirim laporan kerusakan (termasuk foto) tanpa reload halaman.

## Ringkasan

| Aspek | Implementasi |
| --- | --- |
| Framework | Laravel 12 |
| Arsitektur | HMVC (`nwidart/laravel-modules`) |
| Database | MySQL, nama database `latihan_ass` |
| Tampilan | Blade + Bootstrap 5 + Bootstrap Icons (CDN) |
| AJAX | jQuery `$.ajax()` + `FormData` |
| Autentikasi | Register, login, logout (controller kustom) |
| Role | `petugas`, `mahasiswa` (middleware `role`) |
| Upload | Foto kerusakan ke `storage/app/public/pengaduan` |

## Modul HMVC

```
Modules/
├── Dashboard/   # statistik & ringkasan sesuai role
├── Fasilitas/   # modul utama: CRUD fasilitas + pencarian + pagination
└── Pengaduan/   # modul relasi: pengaduan + AJAX + upload foto
```

## Persyaratan

- PHP >= 8.2 (diuji dengan PHP 8.4 dari XAMPP)
- Composer
- MySQL / MariaDB (XAMPP)
- Ekstensi PHP: `pdo_mysql`, `fileinfo`, `gd` (opsional untuk validasi gambar)

## Cara Menjalankan

```bash
cd "D:/xampp/htdocs/PABW/latihan assesment/latihan_ass"

# 1. Dependency (vendor sudah tersedia, jalankan bila perlu)
composer install

# 2. Konfigurasi
copy .env.example .env        # Windows
php artisan key:generate

# 3. Buat database (phpMyAdmin atau CLI)
mysql -u root -e "CREATE DATABASE latihan_ass CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Migrasi + data uji
php artisan migrate:fresh --seed

# 5. Symlink storage agar foto dapat diakses browser
php artisan storage:link

# 6. Jalankan
php artisan serve --host=127.0.0.1 --port=8002
```

Buka <http://127.0.0.1:8002>.

> Konfigurasi `.env` sudah diarahkan ke `DB_DATABASE=latihan_ass`, `DB_USERNAME=root`,
> `DB_PASSWORD=` (kosong) sesuai XAMPP bawaan.

## Akun Demo

Semua password: `password`

| Email | Role | Hak akses |
| --- | --- | --- |
| `petugas@campuscare.test` | petugas | CRUD fasilitas, ubah status & hapus pengaduan, lihat semua pengaduan |
| `mahasiswa@campuscare.test` | mahasiswa | Lihat fasilitas, buat pengaduan, lihat pengaduan sendiri |

Registrasi baru otomatis mendapat role **mahasiswa**.

## Fitur per Latihan

1. **Project & modul** — 3 modul aktif (`php artisan module:list`), route tiap modul termuat.
2. **Authentication & role** — register/login/logout, kolom `role`, role default mahasiswa, seeder akun petugas.
3. **Middleware** — `RoleMiddleware` alias `role`; CUD fasilitas & pengelolaan pengaduan hanya untuk petugas; pelanggaran menghasilkan **403** dengan halaman kustom.
4. **CRUD fasilitas** — nama, lokasi, kategori, kondisi, deskripsi; pencarian `?q=` dan pagination 8/halaman yang mempertahankan query.
5. **Relasi database** — `Fasilitas 1–N Pengaduan`, `User 1–N Pengaduan`, foreign key cascade, `belongsTo()`/`hasMany()`, data pengaduan dibatasi berdasarkan user aktif untuk mahasiswa.
6. **jQuery AJAX** — form pengaduan mengirim `FormData` (termasuk foto) via `$.ajax`, respons JSON `{success, message, id, row}`, tabel diperbarui tanpa reload; ubah status dan hapus juga AJAX.
7. **Upload file** — validasi `image|mimes:jpg,jpeg,png,webp|max:2048`, disimpan dengan `store('pengaduan', 'public')`, ditampilkan lewat `Storage::url()`.
8. **Validasi & layout** — `FasilitasRequest` & `PengaduanRequest` dengan pesan Bahasa Indonesia, `@error` per field, toast sukses, modal konfirmasi hapus, layout Blade tunggal (`@extends`, `@section`, `@include`), Bootstrap 5, responsif, dark mode.

## Status HTTP pada AJAX

| Aksi | Metode | Status |
| --- | --- | --- |
| Tambah pengaduan | `POST /pengaduan` | `201 Created` |
| Ubah status | `PUT /pengaduan/{id}` | `200 OK` |
| Hapus pengaduan | `DELETE /pengaduan/{id}` | `200 OK` |
| Validasi gagal | — | `422 Unprocessable Content` + `errors` per field |
| Role salah | — | `403 Forbidden` |
| Belum login | — | `302` redirect ke `/login` |
| CSRF token hilang | — | `419 Page Expired` |

## Bukti Pengujian Cepat

```powershell
# Guest diarahkan ke login (302)
(Invoke-WebRequest http://127.0.0.1:8002/fasilitas -MaximumRedirection 0).StatusCode

# Daftar route
php artisan route:list --except-vendor

# Modul aktif
php artisan module:list
```

Untuk pengujian role: login sebagai mahasiswa lalu buka `/fasilitas/create` → 403.
Untuk pengujian AJAX: buka DevTools → Network → filter Fetch/XHR, kirim pengaduan,
periksa request `multipart/form-data` dan respons `201` berisi HTML baris tabel.

## Struktur Penting

```
app/Http/Middleware/RoleMiddleware.php
app/Models/User.php
database/migrations/2026_01_01_000002_create_fasilitas_table.php
database/migrations/2026_01_01_000003_create_pengaduan_table.php
database/seeders/{User,Fasilitas,Pengaduan}Seeder.php
Modules/Fasilitas/app/Http/Controllers/FasilitasController.php
Modules/Fasilitas/app/Http/Requests/FasilitasRequest.php
Modules/Pengaduan/app/Http/Controllers/PengaduanController.php
Modules/Pengaduan/app/Http/Requests/PengaduanRequest.php
Modules/Pengaduan/resources/views/index.blade.php
Modules/Pengaduan/resources/views/partials/row.blade.php
resources/views/layouts/app.blade.php
resources/views/errors/403.blade.php
```

## Jawaban Pertanyaan

Jawaban Latihan 1–8 dan Latihan Analisis tersedia di [`JAWABAN_LATIHAN.md`](JAWABAN_LATIHAN.md).
