# SIPUS — Jalur B

Aplikasi perpustakaan **SIPUS** untuk Asesmen 2 Praktikum PABW.
Jalur B menekankan **Laravel HMVC + React Starter Kit (Inertia) + Authorization + AJAX fetch()**.

- **Stack:** Laravel 12, `nwidart/laravel-modules`, MySQL, React 19 + Inertia 2, Tailwind CSS v4, shadcn/ui
- **URL lokal:** <http://127.0.0.1:8001>
- **Database:** `pabw_asesmen2_jalur_b`

---

## 1. Fitur

| Fitur | Keterangan |
| --- | --- |
| Autentikasi | Register, login, logout, reset password (starter kit) |
| Role | `admin`, `petugas`, `anggota` — ditegakkan lewat middleware |
| Dashboard | Statistik & menu berbeda per role |
| Buku (modul utama) | CRUD + upload cover + pencarian + pagination |
| Peminjaman (modul relasi) | CRUD **AJAX fetch()** tanpa reload, validasi stok |
| Kelola user | Khusus admin: daftar user, ubah role |
| UX | Dark mode, toast, dialog konfirmasi, sidebar responsif |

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

## 2. Struktur

```
jalur-b/
├─ Modules/
│  ├─ Dashboard/   # controller Inertia + routes
│  ├─ Book/        # model, request, controller, routes
│  ├─ Loan/        # CRUD via JSON endpoint
│  └─ User/        # kelola role (admin)
├─ resources/js/
│  ├─ pages/       # dashboard.tsx, books/*, loans/index.tsx, users/index.tsx, error.tsx
│  ├─ components/  # toast, flash-toasts, pagination, confirm-dialog, sidebar
│  ├─ layouts/     # app-layout.tsx
│  └─ types/       # Book, Loan, Paginated, SharedData
├─ resources/views/
│  ├─ app.blade.php          # root Inertia + meta csrf-token
│  └─ errors/403.blade.php   # 403 untuk kunjungan non-Inertia
└─ database/{migrations,seeders}/
```

Controller modul mengembalikan `Inertia::render('halaman', [...props])`; endpoint peminjaman membalas JSON agar bisa dipanggil `fetch()`.

---

## 3. Persyaratan

- PHP ≥ 8.2 (ekstensi `pdo_mysql`, `fileinfo`)
- Composer 2
- Node.js ≥ 20 + npm
- MySQL 8 / MariaDB

---

## 4. Instalasi

```powershell
cd "D:\xampp\htdocs\PABW\latihan assesment\jalur-b"

composer install
npm install

Copy-Item .env.example .env
php artisan key:generate
```

### Konfigurasi database (`.env`)

```env
APP_NAME="SIPUS Jalur B"
APP_URL=http://127.0.0.1:8001

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pabw_asesmen2_jalur_b
DB_USERNAME=root
DB_PASSWORD=
```

Buat database (sekali saja):

```powershell
D:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS pabw_asesmen2_jalur_b CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Migrasi, data contoh, storage, dan aset

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
```

Saat pengembangan, jalankan `npm run dev` di terminal terpisah (Vite dev server) agar perubahan React langsung terlihat.

### Jalankan

```powershell
php artisan serve --port=8001
```

Buka <http://127.0.0.1:8001>.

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
| GET | `/settings/*` | `profile.*`, `password.*`, `appearance` | login |

Cek cepat: `php artisan route:list --except-vendor`.

> Catatan: `Modules/*/routes/api.php` masih berisi scaffold `apiResource` bawaan nwidart. Endpoint yang dipakai aplikasi adalah route web di atas; route `api/v1/*` hanya pelengkap.

---

## 7. Bagian Kode Penting

| Kebutuhan asesmen | File |
| --- | --- |
| Root Inertia + meta CSRF | `resources/views/app.blade.php` |
| 403 kustom (non-Inertia) | `resources/views/errors/403.blade.php` |
| Penanganan 403 Inertia | `bootstrap/app.php` |
| Middleware role | `app/Http/Middleware/RoleMiddleware.php` + `bootstrap/app.php` |
| Layout & sidebar role-aware | `resources/js/layouts/app-layout.tsx`, `resources/js/components/app-sidebar.tsx` |
| CRUD buku (props Inertia) | `Modules/Book/app/Http/Controllers/BookController.php` |
| Form buku + upload | `resources/js/pages/books/form.tsx` (`forceFormData`) |
| CRUD AJAX fetch | `resources/js/pages/loans/index.tsx` |
| Validasi | `Modules/Book/app/Http/Requests/BookRequest.php`, `Modules/Loan/app/Http/Requests/LoanRequest.php` |
| Notifikasi & konfirmasi | `components/flash-toasts.tsx`, `components/toast.tsx`, `components/confirm-dialog.tsx` |
| Dashboard per role | `Modules/Dashboard/.../DashboardController.php` + `pages/dashboard.tsx` |
| Tipe data | `resources/js/types/index.ts` |

### Cara kerja AJAX (fetch)

1. Token CSRF diambil dari cookie `XSRF-TOKEN` (di-`decodeURIComponent`) lalu dikirim sebagai header `X-XSRF-TOKEN`.
2. Data disusun menjadi `FormData`; untuk update ditambahkan `_method=PUT`.
3. `fetch('/loans', { method: 'POST', body: formData })` mengembalikan JSON.
4. Respons sukses (`201`/`200`) dipakai untuk memperbarui state React dan menampilkan toast; `422` memetakan `errors` ke field form — tanpa reload halaman.

---

## 8. Pengujian Manual (DevTools)

1. **Guest:** buka `/books` → dialihkan ke `/login`.
2. **Anggota:** login `anggota@sipus.test`, buka `/books/create` → **403** (komponen `error`); buka `/loans` → hanya data sendiri.
3. **Petugas:** tambah buku + cover → cek `storage/app/public/covers`.
4. **AJAX:** di `/loans`, DevTools → Network → filter `Fetch/XHR`.
   - Sukses: **201**, header `X-Inertia` tidak ada (respons JSON murni).
   - Gagal: **422** dengan `errors` per-field.
   - Tab Console tidak menampilkan error.
5. **Hapus:** dialog konfirmasi muncul sebelum `DELETE`.
6. **Responsif:** perkecil viewport → sidebar berubah menjadi `Sheet` (menu geser).
7. **Dark mode:** menu Appearance → pilih Dark, refresh → tema tetap.
8. **Build:** `npm run build` sukses; `npx tsc --noEmit` tanpa error.

---

## 9. Troubleshooting

| Gejala | Penyebab & solusi |
| --- | --- |
| Halaman putih / `Vite manifest not found` | Belum `npm run build` (atau `npm run dev` tidak jalan) |
| `Class "Modules\...\ServiceProvider" not found` | Jalankan `composer dump-autoload`; pastikan `merge-plugin` ada di `composer.json` |
| 403 berubah jadi **409** | Header `X-Inertia-Version` tidak cocok; ambil `version` dari `data-page` pada HTML |
| `419` pada fetch | Header `X-XSRF-TOKEN` tidak dikirim / cookie belum ada (lakukan request halaman dulu) |
| Cover tidak tampil | Belum `php artisan storage:link` |
| Perubahan React tidak terlihat | `npm run build` ulang, atau jalankan `npm run dev` |
