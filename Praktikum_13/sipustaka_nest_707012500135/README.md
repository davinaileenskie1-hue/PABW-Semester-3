# SiPustaka API — Tugas Praktikum 13 No. 1

REST API perpustakaan kampus memakai NestJS, TypeORM, JWT, Multer, dan MySQL/MariaDB XAMPP.
API ini menggantikan REST API SiPustaka Laravel dari Modul 11, sehingga aplikasi
`sipustaka_web_707012500135` dari Modul 12 dapat berjalan hanya dengan mengubah
`VITE_API_URL`.

- Nama: Davin Aileenskie Sofiandy
- NIM: 707012500135
- Project: `sipustaka_nest_707012500135`
- Database: `sipustaka_nest`
- Base URL: `http://localhost:3000/api`

## Cara Menjalankan

```bash
# 1. Start MySQL di XAMPP, buat database sipustaka_nest
#    (tabel dibuat otomatis oleh TypeORM, synchronize: true)
# 2. Sesuaikan koneksi database pada .env
npm install

# 3. Jalankan server
npm run start:dev
```

Frontend ReactJS Modul 12:

```bash
# pada folder sipustaka_web_707012500135
VITE_API_URL=http://localhost:3000/api
npm run dev
```

## Struktur

```
src/
├── auth/            register, login, me, logout, JwtAuthGuard, DTO
├── books/           entity, service, controller, DTO, upload sampul
├── common/          validation pipe 422, helper error validasi
├── loans/           entity, service, controller, DTO
├── users/           entity dan service pengguna
├── app.module.js
└── main.js          prefix /api dan CORS
uploads/covers/      sampul buku (nama file acak)
```

## Daftar Endpoint

### Publik (tanpa token)

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| POST | `/api/auth/register` | registrasi pengguna (201, 409 bila email sudah ada) |
| POST | `/api/auth/login` | login, mengembalikan `access_token` JWT (200, 401 bila salah) |
| GET | `/api/books` | daftar buku terbaru |
| GET | `/api/books/{id}` | detail buku (404 bila tidak ada) |
| GET | `/api/books/{id}/cover` | membuka sampul buku |

### Wajib token (`Authorization: Bearer <token>`)

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| GET | `/api/auth/me` | profil pengguna yang login |
| POST | `/api/auth/logout` | menonaktifkan token |
| POST | `/api/books` | tambah buku (form-data bila membawa `cover`) |
| POST | `/api/books/{id}` | ubah buku dari ReactJS (`_method=PATCH`) |
| PATCH | `/api/books/{id}` | ubah buku |
| DELETE | `/api/books/{id}` | hapus buku beserta sampulnya |
| GET | `/api/loans` | daftar peminjaman milik sendiri |
| POST | `/api/loans` | catat peminjaman baru |
| GET | `/api/loans/{id}` | detail peminjaman milik sendiri (403 bila milik orang lain) |
| PATCH | `/api/loans/{id}` | ubah peminjaman milik sendiri |
| DELETE | `/api/loans/{id}` | hapus peminjaman milik sendiri |

## Catatan

- Nama field mengikuti API Laravel Modul 11: `judul`, `penulis`, `penerbit`,
  `tahun_terbit`, `stok`, `cover_name`, `cover_url`, `book_id`, `user_id`,
  `tanggal_pinjam`, `tanggal_kembali`, `status`.
- Error validasi memakai status 422 dengan format `{ message, errors }` seperti
  Form Request Laravel.
- Sampul disimpan di `uploads/covers`, maksimal 2 MB, format jpg, jpeg, atau png.
  `POST /api/books/{id}` dengan `cover` baru mengganti sampul lama, `remove_cover=1`
  menghapusnya.
- `cover_url` dibentuk dari `APP_URL` pada `.env`.
- Logout menambahkan token ke daftar `revokedTokens` di memori; token yang sama
  langsung ditolak 401 sampai server di-restart.

## Pengujian

Collection Postman: `postman/SiPustaka_NestJS_707012500135.postman_collection.json`
(38 request, 4 folder: Auth, Buku, Peminjaman, Logout). Import ke Postman atau jalankan:

```bash
# 1. Pastikan server NestJS berjalan
# 2. Kosongkan tabel users, books, dan loans (register hanya berhasil sekali per email)
bash postman/reset-db.sh
# 3. Jalankan collection beserta environment lokal
npx newman run postman/SiPustaka_NestJS_707012500135.postman_collection.json \
  -e postman/SiPustaka_NestJS_707012500135.postman_environment.json \
  --reporters cli,json,htmlextra \
  --reporter-json-export postman/test-report.json \
  --reporter-htmlextra-export postman/test-report.html
```

Environment `SiPustaka NestJS - local` menyimpan `base_url = http://localhost:3000/api`.
Hasil terakhir: 38 request, 70 assertion, 0 gagal. Laporan HTML: `postman/test-report.html`.
