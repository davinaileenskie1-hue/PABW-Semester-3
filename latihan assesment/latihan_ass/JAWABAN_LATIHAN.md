# Jawaban Latihan — CampusCare (Praktikum 2.1 Versi A)

Dokumen ini berisi jawaban pertanyaan pada `Document.pdf` (Kisi-Kisi Latihan Praktikum 2.1
Versi A: Laravel HMVC, Blade, dan AJAX jQuery). Implementasi kode berada di project
`latihan_ass` dengan database `latihan_ass`.

---

## Latihan 1 — Membuat Project dan Modul

**1. Apa fungsi package Laravel Modules?**

Package `nwidart/laravel-modules` membuat Laravel dapat dipecah menjadi beberapa modul
yang berdiri sendiri. Setiap modul punya folder `app`, `routes`, `resources/views`,
`database`, dan service provider sendiri, sehingga satu fitur besar tidak menumpuk di
folder `app/` global. Pada project ini ada tiga modul: `Dashboard`, `Fasilitas`, dan
`Pengaduan`. Dengan begitu, kode untuk satu fitur bisa dicari, diuji, dan bahkan dipindah
tanpa mengganggu fitur lain.

**2. Apa perbedaan MVC dan HMVC?**

MVC membagi aplikasi menjadi tiga lapisan global: Model, View, dan Controller. Semua
controller dan model biasanya berkumpul di satu tempat. HMVC (Hierarchical MVC) mengambil
pola MVC lalu mengelompokkannya menjadi modul-modul yang hierarkis. Setiap modul punya
MVC, route, migration, dan view sendiri. Jadi HMVC bukan pengganti MVC, melainkan cara
menata MVC agar lebih terisolasi. Pada project ini, `FasilitasController`, model
`Fasilitas`, dan view `fasilitas::index` semuanya berada di dalam `Modules/Fasilitas`.

**3. Bagaimana Laravel mengenali route dalam modul?**

Setiap modul memiliki `RouteServiceProvider`. Provider tersebut memanggil
`module_path($this->name, '/routes/web.php')` di dalam grup middleware `web`, sehingga file
route modul ikut didaftarkan saat aplikasi boot. Agar provider dan class modul dapat
ditemukan, modul harus aktif di `modules_statuses.json` dan autoload-nya terbaca melalui
`extra.merge-plugin` pada `composer.json` (`Modules/*/composer.json`), lalu dijalankan
`composer dump-autoload`. Buktinya, `php artisan route:list --except-vendor` menampilkan
route `fasilitas.*`, `pengaduan.*`, dan `dashboard` dari masing-masing modul.

---

## Latihan 2 — Authentication dan Role

**1. Apa fungsi `Auth::user()`?**

`Auth::user()` mengembalikan objek user yang sedang login berdasarkan session, atau `null`
jika belum login. Di project ini fungsi tersebut dipakai untuk menampilkan nama dan role di
navbar, menentukan menu yang muncul, serta mengambil `id` pemilik pengaduan. Alternatifnya
adalah `$request->user()` atau helper `auth()->user()`.

**2. Mengapa password perlu di-hash?**

Password tidak boleh disimpan sebagai teks biasa karena kalau database bocor, semua akun
langsung bisa dipakai. Hash bersifat satu arah: password asli tidak bisa dibaca kembali dari
hash, tetapi bisa diverifikasi dengan membandingkan hash dari input. Laravel melakukan ini
otomatis lewat cast `'password' => 'hashed'` dan `Hash::make()`. Dengan begitu, bahkan
administrator database tidak mengetahui password asli pengguna.

**3. Apa perbedaan authentication dan authorization?**

Authentication adalah proses memastikan siapa pengguna tersebut (login berhasil atau tidak).
Authorization adalah proses menentukan apa yang boleh dilakukan pengguna tersebut. Pada
project ini, middleware `auth` menangani authentication (belum login diarahkan ke `/login`),
sedangkan `RoleMiddleware` dan pengecekan `canManage()` menangani authorization (mahasiswa
tidak boleh menambah fasilitas meskipun sudah login).

---

## Latihan 3 — Middleware

**1. Apa fungsi middleware `auth`?**

Middleware `auth` memeriksa apakah request memiliki session login yang valid. Jika belum,
request tidak diteruskan ke controller, melainkan dialihkan ke halaman login (atau
mengembalikan 401 untuk request API). Pada project ini seluruh route fasilitas dan pengaduan
dibungkus `Route::middleware('auth')`.

**2. Apa yang terjadi jika mahasiswa mengakses route khusus petugas?**

Request tetap melewati middleware `auth` karena mahasiswa sudah login, tetapi tertahan di
`RoleMiddleware`. Karena role `mahasiswa` tidak ada dalam daftar `role:petugas`, middleware
memanggil `abort(403)`. Hasilnya halaman **403 Forbidden** kustom, bukan halaman form
fasilitas. Route tersebut juga tidak ditampilkan di menu, tetapi percobaan akses langsung
lewat URL tetap ditolak.

**3. Apa arti HTTP 403?**

HTTP 403 berarti *Forbidden*: server mengenali pengguna, tetapi pengguna tidak memiliki izin
untuk mengakses sumber daya tersebut. Ini berbeda dengan 401 yang berarti pengguna belum
terautentikasi. Pada project ini 403 ditangani di `bootstrap/app.php` dan dirender dengan
`resources/views/errors/403.blade.php`.

**4. Mengapa pemeriksaan role harus dilakukan pada backend?**

Karena tampilan frontend mudah dimanipulasi. Tombol bisa dihapus lewat DevTools, form bisa
dikirim langsung dengan Postman, dan URL bisa diketik manual. Menyembunyikan tombol hanya
membuat UI rapi, bukan mengamankan data. Pemeriksaan di route/middleware dan Form Request
(`authorize()`) adalah lapisan yang tidak bisa dilewati pengguna biasa, sehingga menjadi
otoritas sebenarnya.

---

## Latihan 4 — CRUD Fasilitas

**1. Apa fungsi `$fillable` pada model?**

`$fillable` adalah daftar kolom yang boleh diisi melalui *mass assignment* seperti
`Fasilitas::create($data)` atau `$fasilitas->update($data)`. Kolom di luar daftar tersebut
diabaikan, sehingga penyerang tidak bisa menyisipkan kolom sensitif (misalnya `role` pada
model User) lewat request. Pada model `Fasilitas`, kolom yang diizinkan adalah `nama`,
`lokasi`, `kategori`, `kondisi`, dan `deskripsi`.

**2. Apa perbedaan `create()` dan `update()`?**

`create()` membuat instance model baru lalu langsung menyimpannya ke database (SQL `INSERT`).
`update()` bekerja pada model yang sudah ada dan menyimpan perubahan (SQL `UPDATE`). Keduanya
tetap memakai mass assignment, jadi kolom harus ada di `$fillable`. Pada project ini
`store()` memakai `Fasilitas::create()`, sedangkan `update()` memanggil
`$fasilitas->update()`.

**3. Bagaimana data dari form sampai ke database?**

Alurnya: user mengisi form Blade dan menekan submit → browser mengirim `POST /fasilitas`
dengan token CSRF → route meneruskan ke `FasilitasController@store` → `FasilitasRequest`
memvalidasi dan mengembalikan data bersih → controller memanggil `Fasilitas::create()` →
Eloquent menyusun query `INSERT` → MySQL menyimpan baris → controller redirect ke daftar
fasilitas dengan flash message sukses.

---

## Latihan 5 — Relasi Database

**1. Penggunaan foreign key**

Foreign key adalah kolom yang merujuk primary key tabel lain. Pada tabel `pengaduan`,
`fasilitas_id` merujuk `fasilitas.id` dan `user_id` merujuk `users.id`. Foreign key menjaga
integritas data: pengaduan tidak bisa menunjuk fasilitas yang tidak ada. Dengan
`cascadeOnDelete()`, saat fasilitas dihapus, pengaduan terkait ikut terhapus sehingga tidak
ada data yatim.

**2. Relasi `belongsTo()`**

`belongsTo()` dipakai pada sisi banyak-ke-satu. Satu pengaduan hanya milik satu fasilitas dan
satu user, sehingga model `Pengaduan` memiliki `fasilitas()` dan `user()`. Contoh
pemakaiannya: `$pengaduan->fasilitas->nama`.

**3. Relasi `hasMany()`**

`hasMany()` dipakai pada sisi satu-ke-banyak. Satu fasilitas bisa memiliki banyak pengaduan,
dan satu user bisa membuat banyak pengaduan. Karena itu `Fasilitas::pengaduan()` dan
`User::pengaduan()` memakai `hasMany()`.

**4. Cara menampilkan data relasi**

Gunakan eager loading `with(['fasilitas', 'user'])` di controller agar tidak terjadi masalah
N+1 query, lalu tampilkan di Blade seperti `{{ $item->fasilitas->nama }}` dan
`{{ $item->user->name }}`. Pada halaman detail fasilitas, relasi `pengaduan` juga dimuat
untuk menampilkan riwayat laporan.

**5. Cara membatasi data berdasarkan pengguna aktif**

Di `PengaduanController@index`, jika user adalah mahasiswa, query ditambah
`where('user_id', $user->id)`. Petugas tidak mendapat filter tersebut sehingga melihat semua
pengaduan. Pembatasan dilakukan di server, bukan hanya dengan menyembunyikan baris di
tampilan.

---

## Latihan 6 — jQuery AJAX

**1. Mengapa AJAX tidak memerlukan refresh seluruh halaman?**

Karena JavaScript mengirim request ke server di latar belakang, lalu memakai responsnya untuk
mengubah sebagian DOM. Browser tidak melakukan navigasi halaman, sehingga state form, posisi
scroll, dan halaman tetap. Pada project ini respons JSON berisi potongan HTML baris tabel
(`row`) yang langsung disisipkan ke `<tbody>`.

**2. Apa perbedaan HTTP 200, 201, dan 422?**

- **200 OK** — request berhasil dan server mengembalikan data. Dipakai saat ubah status dan
  hapus pengaduan.
- **201 Created** — request berhasil dan menghasilkan sumber daya baru. Dipakai saat
  pengaduan baru berhasil dibuat.
- **422 Unprocessable Content** — request terbaca tetapi datanya tidak lolos validasi.
  Responsnya berisi `message` dan `errors` per field, lalu ditampilkan di form.

**3. Apa fungsi `FormData`?**

`FormData` membungkus pasangan key-value dari form, termasuk file, menjadi payload
`multipart/form-data`. Dengan `processData: false` dan `contentType: false`, jQuery tidak
mengubah payload tersebut, sehingga Laravel bisa membaca file lewat `$request->file('foto')`.
Tanpa `FormData`, upload file lewat AJAX akan sulit dilakukan.

---

## Latihan 7 — Upload File

**1. Input file pada form**

Form harus memakai `enctype="multipart/form-data"` dan memiliki
`<input type="file" name="foto" accept="image/*">`. Pada project ini input tersebut berada di
modal pengaduan dan divalidasi di sisi server.

**2. Validasi tipe dan ukuran file**

Aturan yang dipakai: `nullable|image|mimes:jpg,jpeg,png,webp|max:2048`. `image` memastikan
file benar-benar gambar, `mimes` membatasi ekstensi, dan `max:2048` membatasi ukuran 2 MB.
Pesan errornya ditulis dalam Bahasa Indonesia di `PengaduanRequest`.

**3. Penyimpanan file melalui Laravel Storage**

File disimpan dengan `$request->file('foto')->store('pengaduan', 'public')`. Hasilnya adalah
path relatif di `storage/app/public/pengaduan`. Agar bisa diakses browser, dijalankan
`php artisan storage:link` sehingga `public/storage` menjadi symlink ke `storage/app/public`.

**4. Menampilkan file yang berhasil diunggah**

Model `Pengaduan` memiliki accessor `foto_url` yang memakai `Storage::disk('public')->url()`.
Di tabel, foto ditampilkan sebagai thumbnail yang bisa diklik untuk melihat ukuran penuh.
Saat pengaduan dihapus, file fisiknya juga dihapus dengan `Storage::disk('public')->delete()`.

---

## Latihan 8 — Validasi dan Layout

**1. Aturan `required`, `integer`, `min`, dan `image`**

`required` membuat field wajib diisi; `integer` memastikan nilainya bilangan bulat; `min`
menentukan nilai/panjang minimum; `image` memastikan file adalah gambar. Contoh pada project:
`nama` wajib dan minimal 3 karakter, `fasilitas_id` wajib dan harus ada di tabel fasilitas,
`deskripsi` minimal 10 karakter, dan `foto` harus gambar maksimal 2 MB.

**2. Penggunaan `@error`**

`@error('nama') ... @enderror` menampilkan pesan hanya jika field tersebut gagal validasi.
Biasanya dipadukan dengan class `is-invalid` dan `<div class="invalid-feedback">`. Pada AJAX,
pesan error dari respons 422 ditempatkan ke elemen `.invalid-feedback` yang sesuai.

**3. Pesan berhasil setelah menyimpan data**

Controller mengirim `->with('success', '...')` ke session. Layout utama membaca session
tersebut dan memanggil `App.toast(...)`, sehingga muncul notifikasi hijau tanpa perlu
menambah kode di setiap halaman. Untuk AJAX, pesan diambil dari `response.message`.

**4. Penggunaan `@extends`, `@section`, dan `@include`**

`@extends('layouts.app')` memakai layout induk, `@section('content')` mengisi bagian yang
disediakan `@yield('content')`, dan `@include('fasilitas::_form')` menyisipkan partial form
yang sama untuk halaman create dan edit. Pola ini mengurangi duplikasi HTML.

**5. Pembuatan tampilan menggunakan Bootstrap atau Tailwind CSS**

Project ini memakai **Bootstrap 5** dan **Bootstrap Icons** lewat CDN. Komponen yang dipakai
antara lain navbar, card, table responsive, badge, modal, toast, form control, dan pagination.
Tidak diperlukan proses build karena semuanya dimuat dari CDN.

---

## D. Latihan Analisis

**1. Jelaskan alur Browser → Route → Middleware → Controller → Model → Database.**

Browser mengirim HTTP request ke URL tertentu. Laravel mencocokkannya dengan route di
`routes/web.php` atau route modul. Sebelum masuk ke controller, request melewati middleware:
`auth` memeriksa login, lalu `role` memeriksa hak akses. Jika lolos, controller menerima
request (sering dibantu Form Request untuk validasi) dan memanggil model. Model Eloquent
menyusun query ke database MySQL. Hasil query dikembalikan ke controller, lalu controller
merender view Blade atau mengembalikan JSON. Respons itulah yang diterima browser.

**2. Mengapa mahasiswa tidak boleh mengubah data fasilitas meskipun mengetahui URL edit?**

Karena mengetahui URL bukan berarti memiliki izin. Otorisasi harus ditegakkan di server:
route `fasilitas/{id}/edit`, `PUT`, dan `DELETE` dilindungi `role:petugas`, sehingga
mahasiswa yang mengetik URL tersebut tetap mendapat 403. Selain alasan keamanan, data
fasilitas adalah data induk yang memengaruhi laporan dan audit; perubahan ilegal bisa
merusak konsistensi data. Prinsipnya adalah *least privilege*: pengguna hanya mendapat akses
yang memang dibutuhkan.

**3. Apa yang terjadi ketika form AJAX mengirim data yang tidak valid?**

`PengaduanRequest` gagal memvalidasi lalu Laravel melempar `ValidationException`. Karena
request meminta JSON (`Accept: application/json`), Laravel mengembalikan status **422**
beserta `message` dan objek `errors` per field. Kode JavaScript menangkap `xhr.responseJSON.errors`,
menambahkan class `is-invalid`, menampilkan pesan di `.invalid-feedback`, dan menampilkan
toast error. Data lama tidak berubah dan modal tetap terbuka agar pengguna bisa memperbaiki
isian.

**4. Bagaimana Laravel mengetahui bahwa pengaduan dibuat oleh pengguna yang sedang login?**

Laravel membaca session login dari cookie, lalu `$request->user()` mengembalikan user aktif.
Di controller, `user_id` diisi dari `$request->user()->id`, bukan dari input form. Dengan
demikian pengguna tidak bisa memalsukan `user_id` lewat DevTools. Pendekatan ini juga dipakai
saat membatasi daftar pengaduan mahasiswa hanya pada `where('user_id', $user->id)`.

**5. Apa keuntungan menggunakan Blade Layout dibandingkan membuat struktur HTML berulang?**

Layout membuat struktur umum (navbar, footer, toast, modal, script) hanya ditulis sekali.
Halaman lain cukup mengisi `@section('content')`, sehingga perubahan navbar atau tema cukup
dilakukan di satu file. Hasilnya kode lebih DRY, konsisten antarhalaman, lebih mudah
dirawat, dan lebih kecil kemungkinan lupa menambahkan token CSRF atau script yang sama di
halaman baru.

---

## Ringkasan Pemetaan Fitur ke Kode

| Fitur | Lokasi utama |
| --- | --- |
| Middleware role | `app/Http/Middleware/RoleMiddleware.php`, `bootstrap/app.php` |
| Model & relasi | `Modules/Fasilitas/app/Models/Fasilitas.php`, `Modules/Pengaduan/app/Models/Pengaduan.php` |
| CRUD fasilitas | `Modules/Fasilitas/app/Http/Controllers/FasilitasController.php` |
| Validasi fasilitas | `Modules/Fasilitas/app/Http/Requests/FasilitasRequest.php` |
| AJAX pengaduan | `Modules/Pengaduan/resources/views/index.blade.php`, `partials/row.blade.php` |
| Validasi & upload | `Modules/Pengaduan/app/Http/Requests/PengaduanRequest.php` |
| Layout & tema | `resources/views/layouts/app.blade.php` |
| Halaman 403 | `resources/views/errors/403.blade.php` |
| Seeder | `database/seeders/UserSeeder.php`, `FasilitasSeeder.php`, `PengaduanSeeder.php` |
