# SIPUS — Jalur A

Aplikasi perpustakaan **SIPUS** untuk Asesmen 2 Praktikum PABW.
Jalur A menekankan **Laravel HMVC + Blade + Authorization + AJAX jQuery**.

- **Stack:** Laravel 12, `nwidart/laravel-modules`, MySQL, Bootstrap 5, Bootstrap Icons, jQuery (semua via CDN)
- **URL lokal:** <http://127.0.0.1:8000>
- **Database:** `pabw_asesmen2_jalur_a`

---

## 1. Fitur

| Fitur | Keterangan |
| --- | --- |
| Autentikasi | Register, login, logout, proteksi seluruh route internal |
| Role | `admin`, `petugas`, `anggota` (middleware `role`, bukan sekadar sembunyikan menu) |
| Dashboard | Statistik & menu berbeda per role |
| Buku (modul utama) | CRUD + upload cover + pencarian + pagination |
| Peminjaman (modul relasi) | CRUD **AJAX jQuery** tanpa reload, validasi stok |
| Kelola user | Khusus admin: daftar user, ubah role |
| UX | Dark mode, loading indicator global, toast, modal konfirmasi hapus, layout responsif |

### Matriks hak akses

| Aksi | admin | petugas | anggota |
| --- | :---: | :---: | :---: |
| Lihat dashboard | ✅ | ✅ | ✅ |
| Lihat katalog & detail buku | ✅ | ✅ | ✅ |
| Tambah/ubah/hapus buku | ✅ | ✅ | ❌ (403) |
| Lihat semua peminjaman | ✅ | ✅ | ❌ (hanya miliknya) |
| Tambah/ubah/hapus peminjaman | ✅ | ✅ | ❌ |
| Kelola user & role | ✅ | ❌ (403) | ❌ (403) |

---

## 2. Struktur HMVC

```
jalur-a/
├─ app/
│  ├─ Http/Controllers/Auth/{LoginController,RegisterController}.php
│  ├─ Http/Middleware/RoleMiddleware.php
│  └─ Models/User.php
├─ Modules/
│  ├─ Dashboard/   # dashboard role-aware
│  ├─ Book/        # modul utama: model, request, controller, views
│  ├─ Loan/        # modul relasi: CRUD AJAX
│  └─ User/        # kelola role (admin)
├─ database/{migrations,seeders}/
└─ resources/views/{layouts,auth,errors}/
```

Setiap modul berisi `app/Http/Controllers`, `app/Models`, `app/Http/Requests`, `routes/web.php`, dan `resources/views`.

---

## 3. Persyaratan

- PHP ≥ 8.2 (ekstensi `pdo_mysql`, `fileinfo`, `gd`/`imagick` opsional)
- Composer 2
- MySQL 8 / MariaDB (XAMPP: `D:\xampp\mysql\bin\mysqld.exe`)

Node.js **tidak diperlukan** — CSS/JS dimuat dari CDN.

---

## 4. Instalasi

```powershell
cd "D:\xampp\htdocs\PABW\latihan assesment\jalur-a"

composer install

# salin konfigurasi bila .env belum ada
Copy-Item .env.example .env
php artisan key:generate
```

### Konfigurasi database (`.env`)

```env
APP_NAME="SIPUS Jalur A"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pabw_asesmen2_jalur_a
DB_USERNAME=root
DB_PASSWORD=
```

Buat database (sekali saja):

```powershell
D:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS pabw_asesmen2_jalur_a CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Migrasi, data contoh, dan storage

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
```

### Jalankan

```powershell
php artisan serve --port=8000
```

Buka <http://127.0.0.1:8000>.

---

## 5. Akun Demo

| Email | Password | Role |
| --- | --- | --- |
| `admin@sipus.test` | `password` | admin |
| `petugas@sipus.test` | `password` | petugas |
| `anggota@sipus.test` | `password` | anggota |

Seeder juga mengisi ±10 buku dan beberapa transaksi peminjaman.

---

## 6. Peta Route

| Method | URI | Name | Akses |
| --- | --- | --- | --- |
| GET | `/` | `home` | publik |
| GET/POST | `/register` | `register*` | publik |
| GET/POST | `/login` | `login*` | publik |
| POST | `/logout` | `logout` | login |
| GET | `/dashboard` | `dashboard` | login |
| GET | `/books` | `book.index` | login |
| GET | `/books/create` | `book.create` | admin, petugas |
| POST | `/books` | `book.store` | admin, petugas |
| GET | `/books/{book}` | `book.show` | login |
| GET | `/books/{book}/edit` | `book.edit` | admin, petugas |
| PUT | `/books/{book}` | `book.update` | admin, petugas |
| DELETE | `/books/{book}` | `book.destroy` | admin, petugas |
| GET | `/loans` | `loan.index` | login (anggota: data sendiri) |
| POST | `/loans` | `loan.store` | admin, petugas → **JSON** |
| PUT | `/loans/{loan}` | `loan.update` | admin, petugas → **JSON** |
| DELETE | `/loans/{loan}` | `loan.destroy` | admin, petugas → **JSON** |
| GET | `/users` | `user.index` | admin |
| PUT | `/users/{user}/role` | `user.role.update` | admin |

Cek cepat: `php artisan route:list --except-vendor`.

---

## 7. Bagian Kode Penting

| Kebutuhan asesmen | File |
| --- | --- |
| Layout, navbar, dark mode, loader, toast, modal konfirmasi | `resources/views/layouts/app.blade.php` |
| Middleware role | `app/Http/Middleware/RoleMiddleware.php` + `bootstrap/app.php` |
| Halaman 403 kustom | `resources/views/errors/403.blade.php` |
| CRUD buku + upload + search | `Modules/Book/app/Http/Controllers/BookController.php` |
| Validasi buku | `Modules/Book/app/Http/Requests/BookRequest.php` |
| CRUD AJAX jQuery | `Modules/Loan/resources/views/index.blade.php` |
| Validasi peminjaman | `Modules/Loan/app/Http/Requests/LoanRequest.php` |
| Relasi Eloquent | `Modules/Book/app/Models/Book.php`, `Modules/Loan/app/Models/Loan.php` |
| Dashboard per role | `Modules/Dashboard/app/Http/Controllers/DashboardController.php` |
| Kelola role | `Modules/User/app/Http/Controllers/UserController.php` |
| Seeder | `database/seeders/{UserSeeder,BookSeeder,LoanSeeder}.php` |

### Cara kerja AJAX (jQuery)

1. Form peminjaman dikirim dengan `FormData` (mendukung `_method=PUT`).
2. `$.ajax` memakai `processData: false` dan `contentType: false`.
3. Server membalas JSON: `{ message, row, id }` untuk sukses, `{ message, errors }` untuk `422`.
4. Baris tabel diperbarui dari HTML parsial `Modules/Loan/resources/views/partials/row.blade.php`, lalu `toast()` menampilkan notifikasi — tanpa reload.

---

## 8. Pengujian Manual (DevTools)

1. **Guest:** buka `/books` → dialihkan ke `/login`.
2. **Anggota:** login `anggota@sipus.test`, buka `/books/create` → **403**; buka `/loans` → hanya data sendiri.
3. **Petugas:** login, tambah buku + cover → cek `storage/app/public/covers`, gambar tampil di detail.
4. **AJAX:** di `/loans`, buka DevTools → Network → filter `Fetch/XHR`, tambah peminjaman.
   - Sukses: status **201**, `Content-Type: application/json`.
   - Gagal: status **422** dengan `errors` per-field.
   - Pastikan tidak ada dokumen yang ter-reload.
5. **Hapus:** klik hapus → modal konfirmasi → toast sukses.
6. **Responsif:** aktifkan device toolbar (375 px), cek tabel (`table-responsive`) dan navbar.
7. **Dark mode:** klik ikon bulan, refresh halaman → tema tetap tersimpan (`localStorage['sipus-theme']`).

---

## 9. Troubleshooting

| Gejala | Penyebab & solusi |
| --- | --- |
| `Class "Modules\...\ServiceProvider" not found` | `composer.json` belum memuat `merge-plugin`; jalankan `composer dump-autoload` |
| Route modul 404 | File `Modules/<X>/routes/web.php` hilang; pastikan ada (boleh kosong) |
| Gambar cover tidak tampil | Belum `php artisan storage:link` atau disk bukan `public` |
| `419 Page Expired` | Token CSRF tidak terkirim (untuk AJAX, sertakan `X-CSRF-TOKEN` dari `<meta name="csrf-token">`) |
| Data kosong setelah migrasi | Jalankan dengan `--seed`, bukan `migrate` saja |
