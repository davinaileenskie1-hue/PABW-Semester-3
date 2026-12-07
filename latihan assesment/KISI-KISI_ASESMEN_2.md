# KISI-KISI ASESMEN 2 PRAKTIKUM PABW

**Tema studi kasus:** SIPUS (Sistem Informasi Perpustakaan)
**Bentuk pengerjaan:** 2 jalur, masing-masing satu proyek Laravel HMVC
**Total bobot:** 100 poin (24 butir asesmen)

| Jalur | Fokus | Proyek | Port |
| --- | --- | --- | --- |
| **A** | Laravel HMVC + **Blade** + Authorization + **AJAX jQuery** | `jalur-a/` | `http://127.0.0.1:8000` |
| **B** | Laravel HMVC + **React Starter Kit (Inertia)** + Authorization + **AJAX fetch()** | `jalur-b/` | `http://127.0.0.1:8001` |

Kedua proyek memakai **database dan struktur data yang sama**, sehingga bisa dibandingkan langsung: jalur A menilai penguasaan server-side rendering + jQuery, jalur B menilai integrasi Laravel–Inertia–React + Fetch API.

---

## 1. Ketentuan Umum

1. Proyek wajib berupa **Laravel 12** dengan arsitektur **HMVC** (`nwidart/laravel-modules`), bukan MVC flat.
2. Minimal **2 modul fitur** + 1 modul dashboard: `Book` (modul utama), `Loan` (modul relasi), `Dashboard`, `User`.
3. Database **MySQL** (bukan SQLite), konfigurasi lewat `.env`.
4. Autentikasi **register / login / logout** wajib berfungsi dan tersimpan di tabel `users`.
5. Otorisasi berbasis **role**: `admin`, `petugas`, `anggota` — ditegakkan di route (middleware), bukan hanya disembunyikan di tampilan.
6. Semua akses tanpa login harus dialihkan ke halaman login; akses role yang salah harus menghasilkan **HTTP 403** dengan halaman error yang rapi.
7. Data uji disediakan lewat **seeder**, sehingga `php artisan migrate:fresh --seed` langsung menghasilkan aplikasi siap demo.
8. Bukti pengujian (status code, respons JSON, tab Network) dicatat pada saat demo/DevTools.

### Akun demo (password semua: `password`)

| Email | Role | Hak akses |
| --- | --- | --- |
| `admin@sipus.test` | admin | Semua fitur + kelola user & role |
| `petugas@sipus.test` | petugas | CRUD buku & peminjaman |
| `anggota@sipus.test` | anggota | Baca katalog + peminjaman miliknya |

---

## 2. Tabel Kisi-Kisi 24 Butir

| No | Aspek yang dinilai | Bobot | Indikator lulus | Lokasi Jalur A | Lokasi Jalur B |
| --- | --- | --- | --- | --- | --- |
| 1 | Instalasi & struktur proyek Laravel | 3 | Proyek jalan, `artisan` normal, tidak ada error autoload | `jalur-a/composer.json` | `jalur-b/composer.json` |
| 2 | Konfigurasi MySQL & `.env` | 4 | `DB_CONNECTION=mysql`, database terhubung, migration sukses | `jalur-a/.env`, `.env.example` | `jalur-b/.env`, `.env.example` |
| 3 | Penerapan HMVC (nwidart) | 5 | Modul terdaftar, provider & route tiap modul termuat | `jalur-a/Modules/*`, `composer.json` (`merge-plugin`) | `jalur-b/Modules/*`, `composer.json` |
| 4 | MVC + routing di dalam modul | 5 | Controller, model, view, dan `routes/web.php` berada di modul | `Modules/Book/app/...`, `Modules/Book/routes/web.php` | idem (controller mengembalikan Inertia) |
| 5 | View: Blade / React + Inertia | 4 | Halaman utama ter-render dari view/komponen | `Modules/*/resources/views/*.blade.php` | `resources/js/pages/*.tsx` + `@inertia` |
| 6 | Autentikasi register, login, logout | 5 | Ketiga alur berfungsi, validasi & redirect benar | `app/Http/Controllers/Auth/*`, `routes/web.php` | `routes/auth.php` + `pages/auth/*` |
| 7 | Manajemen role + seeder | 4 | Kolom `role`, konstanta role, seeder 3 akun | `database/migrations/*add_role*`, `database/seeders/UserSeeder.php` | idem |
| 8 | Dashboard berbeda per role | 5 | Statistik & menu menyesuaikan role yang login | `Modules/Dashboard/.../DashboardController.php` | `Modules/Dashboard/...` + `pages/dashboard.tsx` |
| 9 | Middleware & otorisasi | 4 | Alias `role` terdaftar, dipakai pada route CUD | `app/Http/Middleware/RoleMiddleware.php`, `bootstrap/app.php` | idem |
| 10 | Proteksi route + penanganan 403 | 4 | Guest → login; role salah → 403 dengan halaman kustom | `routes/web.php`, `resources/views/errors/403.blade.php` | `bootstrap/app.php` (Inertia 403) + `views/errors/403.blade.php` |
| 11 | Model, migration, relasi Eloquent | 5 | Relasi `Book 1–N Loan`, `User 1–N Loan`, FK & cast benar | `Modules/Book/app/Models/Book.php`, `Modules/Loan/app/Models/Loan.php` | idem |
| 12 | CRUD modul utama (Book) | 7 | Create/Read/Update/Delete lengkap + konfirmasi | `Modules/Book/app/Http/Controllers/BookController.php` | `Modules/Book/...` + `pages/books/*` |
| 13 | Pencarian & pagination | 4 | `?q=` memfilter, pagination mempertahankan query | `BookController@index`, `LoanController@index` | idem + `components/pagination.tsx` |
| 14 | CRUD modul relasi (Loan) | 5 | Pinjam/ubah status/hapus, stok buku tervalidasi | `Modules/Loan/.../LoanController.php` | idem |
| 15 | AJAX: jQuery (A) / fetch (B) | 4 | Operasi data tanpa reload halaman | `Modules/Loan/resources/views/index.blade.php` | `resources/js/pages/loans/index.tsx` |
| 16 | FormData + respons JSON tanpa refresh | 4 | Kirim `FormData`, balasan JSON, DOM/tabel diperbarui | `LoanController` (`response()->json`) + `partials/row.blade.php` | `fetch` + state React |
| 17 | Upload file via Laravel Storage | 4 | Cover buku tersimpan di `storage/app/public`, tampil via `storage:link` | `BookController@store/update`, `_form.blade.php` | `BookController`, `pages/books/form.tsx` (`forceFormData`) |
| 18 | Layout utama & navbar | 3 | Satu layout dipakai semua halaman, navbar + menu user | `resources/views/layouts/app.blade.php` | `layouts/app-layout.tsx`, `components/app-sidebar.tsx` |
| 19 | Form Request validation | 4 | Validasi dipisah dari controller, pesan Bahasa Indonesia | `Modules/Book/app/Http/Requests/BookRequest.php`, `LoanRequest.php` | idem |
| 20 | Pesan validasi, notifikasi sukses, konfirmasi hapus | 4 | Error per-field, toast sukses, modal konfirmasi sebelum DELETE | `layouts/app.blade.php` (toast + `confirm-modal`), `_form.blade.php` | `components/flash-toasts.tsx`, `toast.tsx`, `confirm-dialog.tsx` |
| 21 | Bootstrap 5 / Tailwind | 2 | Styling konsisten memakai framework resmi | Bootstrap 5 + Bootstrap Icons (CDN) | Tailwind CSS v4 + shadcn/ui |
| 22 | UI responsif | 3 | Tabel/kolom/menu menyesuaikan layar kecil | `table-responsive`, `col-md-*`, navbar collapse | sidebar `Sheet` mobile, grid responsif |
| 23 | Dark mode + loading indicator | 3 | Tema tersimpan, indikator proses saat request | `localStorage['sipus-theme']`, `.global-loader` | `use-appearance.tsx`, skeleton/spinner |
| 24 | Pengujian fungsional, role, AJAX (DevTools) | 5 | Bukti status code, payload JSON, dan tab Network | lihat §4 | lihat §4 |

**Jumlah bobot: 3+4+5+5+4+5+4+5+4+4+5+7+4+5+4+4+4+3+4+4+2+3+3+5 = 100**

---

## 3. Rincian Butir & Cara Verifikasi

### Butir 1–3 — Fondasi proyek & HMVC
- Modul dibuat dengan `php artisan module:make Dashboard Book Loan User`.
- Autoload modul memakai `extra.merge-plugin.include = ["Modules/*/composer.json"]` pada `composer.json`; tanpa ini muncul `Class "Modules\Book\Providers\BookServiceProvider" not found`.
- Verifikasi: `php artisan module:list` menampilkan 4 modul aktif, `php artisan route:list --except-vendor` memuat route dari tiap modul.

### Butir 4–5 — MVC di dalam modul & lapisan view
- Jalur A: controller mengembalikan `view('book::index')` (namespace view modul).
- Jalur B: controller mengembalikan `Inertia::render('books/index')`, komponen React di `resources/js/pages/books/index.tsx`.
- Verifikasi: buka `/books`, cek sumber halaman (A: HTML Blade; B: `<div id="app" data-page="...">`).

### Butir 6–8 — Autentikasi, role, dashboard
- Register otomatis memberi role `anggota`; admin dapat mengubah role lewat `/users` (`PUT /users/{user}/role`).
- Dashboard memuat statistik berbeda: admin/petugas melihat total buku, stok, peminjaman aktif, anggota; anggota hanya melihat pinjaman miliknya.
- Verifikasi: login tiga akun berbeda, bandingkan kartu statistik dan menu sidebar/navbar.

### Butir 9–10 — Middleware, proteksi route, 403
- `RoleMiddleware` menerima daftar role: `->middleware('role:admin,petugas')`.
- Guest diarahkan ke `/login`; role salah mendapat 403.
- Jalur A: exception dirender ke `resources/views/errors/403.blade.php`.
- Jalur B: `bootstrap/app.php` mendeteksi request Inertia dan merender komponen `error` dengan status 403; kunjungan langsung memakai `views/errors/403.blade.php`.
- Verifikasi:
  ```powershell
  # guest
  (Invoke-WebRequest http://127.0.0.1:8000/books -MaximumRedirection 0).StatusCode   # 302 -> /login
  # role salah (cookie anggota)
  # 403 halaman kustom
  ```

### Butir 11 — Model, migration, relasi
- `books`: `judul, penulis, penerbit, tahun, stok, cover, deskripsi`
- `loans`: `book_id, user_id, tanggal_pinjam, tanggal_kembali, status`
- Relasi: `Book::loans()`, `Loan::book()`, `Loan::user()`, `User::loans()`.
- Aturan stok: ketersediaan = `stok` − jumlah loan aktif (`dipinjam`); stok tidak dikurangi saat insert agar konsisten.
- Verifikasi: `php artisan migrate:fresh --seed` lalu cek tabel di phpMyAdmin.

### Butir 12–14 — CRUD utama, pencarian, CRUD relasi
- Book: index (search + pagination 8/halaman), create, edit, show, destroy.
- Loan: index (search judul/nama + filter status), tambah, ubah status, hapus; anggota hanya melihat datanya sendiri.
- Verifikasi: cari `?q=laravel`, pastikan hasil terfilter dan nomor halaman tetap membawa `q`.

### Butir 15–16 — AJAX tanpa reload
- Jalur A (jQuery): `$.ajax` dengan `processData:false, contentType:false` untuk `FormData`; respons `{message, row, id}`; baris tabel disisipkan dari HTML parsial `loan::partials.row`.
- Jalur B (fetch): `fetch()` + `FormData` + header `X-XSRF-TOKEN`; respons JSON dipakai untuk memperbarui state React.
- Status yang diharapkan: `201` saat create, `200` saat update/delete, `422` saat validasi gagal.
- Verifikasi DevTools → Network → filter `Fetch/XHR`, pastikan tidak ada full page reload dan payload `multipart/form-data` terlihat.

### Butir 17 — Upload via Storage
- `$request->file('cover')->store('covers', 'public')`, ditampilkan dengan `Storage::url()`.
- Wajib `php artisan storage:link`.
- Verifikasi: unggah cover, cek file fisik di `storage/app/public/covers`, dan gambar tampil di halaman detail.

### Butir 18–23 — Layout, validasi, notifikasi, styling, responsif, tema
- Layout tunggal memuat navbar, menu role-aware, container konten, toast, modal konfirmasi, dan loader global.
- Form Request: `BookRequest` (judul wajib min 3, tahun 1900–sekarang, stok integer ≥ 0, cover image ≤ 2 MB), `LoanRequest` (book_id & user_id exists, tanggal masuk akal, status enum).
- Notifikasi: flash `success`/`error` → toast otomatis; hapus data selalu lewat modal konfirmasi.
- Dark mode: A memakai `data-bs-theme` + `localStorage`; B memakai `use-appearance` (class `dark` pada `<html>`, tersimpan di localStorage).
- Responsif: uji lebar 375 px, 768 px, 1440 px.

### Butir 24 — Pengujian
Wajib memperlihatkan minimal:
1. **Fungsional:** CRUD buku (termasuk upload), CRUD peminjaman.
2. **Role:** admin 200 di `/users`, petugas & anggota 403; anggota 403 di `/books/create`.
3. **AJAX:** request XHR sukses (201) dan gagal validasi (422) beserta isi JSON.
4. **Keamanan:** akses tanpa login teralihkan, CSRF aktif (`419` bila token dihapus).

---

## 4. Rubrik Penilaian

Setiap butir dinilai 0–4, lalu dikalikan bobot/4:

| Skor | Kriteria |
| --- | --- |
| 4 | Berfungsi penuh, sesuai indikator, kode rapi dan konsisten |
| 3 | Berfungsi, ada kekurangan kecil (mis. pesan kurang informatif) |
| 2 | Berfungsi sebagian, masih perlu perbaikan manual |
| 1 | Ada usaha/dasar kode, tetapi tidak berjalan |
| 0 | Tidak dikerjakan |

**Nilai akhir** = Σ (skor/4 × bobot), skala 0–100.

### Ambang kelulusan yang disarankan
- Wajib lulus (tidak boleh 0): butir **3, 6, 9, 10, 12, 19**.
- Nilai ≥ 70: kompeten; ≥ 85: sangat kompeten.

---

## 5. Checklist Demo (urutan presentasi)

1. Tunjukkan `.env` + `php artisan module:list` + `route:list` (butir 1–4).
2. Login sebagai **anggota** → dashboard terbatas, coba buka `/books/create` → **403** (butir 8–10).
3. Login sebagai **petugas** → tambah buku + upload cover → bukti file di Storage (butir 12, 17).
4. Cari buku dengan kata kunci, pindah halaman (butir 13).
5. Buka `/loans` → tambah peminjaman via AJAX, tunjukkan tab Network: `201` + JSON, tabel berubah tanpa reload (butir 15–16).
6. Kirim form tidak valid → tampilkan pesan error per-field (`422` untuk AJAX) (butir 19–20).
7. Hapus data → modal konfirmasi → toast sukses (butir 20).
8. Toggle dark mode, kecilkan jendela ke 375 px (butir 22–23).
9. Login **admin** → `/users` → ubah role user (butir 7).
10. Ulangi poin 2–8 pada jalur B untuk membandingkan implementasi React/Inertia.

---

## 6. Perbedaan Kunci Jalur A vs Jalur B

| Aspek | Jalur A | Jalur B |
| --- | --- | --- |
| Render halaman | Blade (server-side) | React 19 + Inertia (client-side) |
| Routing | `routes/web.php` per modul | `routes/web.php` per modul + `routes/api.php` untuk JSON |
| AJAX | jQuery `$.ajax` | `fetch()` native |
| State tabel | HTML parsial dari server | State React (`useState`) |
| Notifikasi | Toast Bootstrap via helper global | `FlashToasts` dari shared props Inertia |
| Styling | Bootstrap 5 CDN | Tailwind v4 + shadcn/ui |
| Build | Tanpa build (CDN) | `npm install && npm run build` |
| Autentikasi | Controller kustom (`Auth\LoginController`) | Laravel Breeze starter kit |

---

## 7. Catatan Teknis yang Sering Menjadi Kesalahan

1. **Modul tidak ter-autoload** → tambahkan `merge-plugin` lalu `composer dump-autoload`.
2. **Route modul 404** → pastikan `Modules/<X>/routes/web.php` ada (file kosong pun harus ada) dan provider modul aktif.
3. **403 Inertia berubah jadi 409** → header `X-Inertia-Version` harus sama dengan versi aset; ambil dari `data-page` pada HTML.
4. **Upload tidak tampil** → lupa `php artisan storage:link` atau disk bukan `public`.
5. **CSRF 419 pada fetch** → sertakan `X-XSRF-TOKEN` dari cookie `XSRF-TOKEN` (URL-decoded).
6. **`PUT`/`DELETE` lewat FormData** → tambahkan field `_method`.
