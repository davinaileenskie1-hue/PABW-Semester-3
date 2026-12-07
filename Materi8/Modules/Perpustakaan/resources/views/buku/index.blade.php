<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Data Buku</h2>
                    <p class="text-sm text-gray-500">
                        Kelola koleksi buku perpustakaan. Data dimuat dan diubah tanpa reload halaman.
                    </p>
                </div>
                <button type="button" id="btn-tampil-form" class="tombol tombol-tambah">
                    + Tambah Buku
                </button>
            </div>

            {{-- Tempat pesan berhasil / gagal --}}
            <div id="notifikasi" class="notifikasi" style="display: none;"></div>

            {{-- FORM TAMBAH / EDIT --}}
            <div id="kotak-form" class="kotak-kartu" style="display: none;">
                <h3 id="judul-form" class="font-semibold text-gray-800 mb-3">Tambah Buku</h3>

                <form id="form-buku" novalidate>
                    <input type="hidden" id="buku-id" value="">

                    <div class="grid-form">
                        <div>
                            <label class="label-form" for="kode_buku">Kode Buku *</label>
                            <input type="text" id="kode_buku" name="kode_buku" class="input-buku"
                                   maxlength="20" placeholder="Contoh: BK-013">
                            <span class="pesan-error" id="error-kode_buku"></span>
                        </div>

                        <div>
                            <label class="label-form" for="judul">Judul *</label>
                            <input type="text" id="judul" name="judul" class="input-buku"
                                   maxlength="150" placeholder="Judul buku">
                            <span class="pesan-error" id="error-judul"></span>
                        </div>

                        <div>
                            <label class="label-form" for="penulis">Penulis *</label>
                            <input type="text" id="penulis" name="penulis" class="input-buku"
                                   maxlength="100" placeholder="Nama penulis">
                            <span class="pesan-error" id="error-penulis"></span>
                        </div>

                        <div>
                            <label class="label-form" for="kategori">Kategori *</label>
                            <input type="text" id="kategori" name="kategori" class="input-buku"
                                   maxlength="50" placeholder="Contoh: Teknologi">
                            <span class="pesan-error" id="error-kategori"></span>
                        </div>

                        <div>
                            <label class="label-form" for="stok">Stok *</label>
                            <input type="number" id="stok" name="stok" class="input-buku"
                                   min="0" placeholder="0">
                            <span class="pesan-error" id="error-stok"></span>
                        </div>
                    </div>

                    <div class="flex gap-2 mt-4">
                        <button type="submit" id="btn-simpan" class="tombol tombol-tambah">Simpan</button>
                        <button type="button" id="btn-batal" class="tombol tombol-batal">Batal</button>
                    </div>
                </form>
            </div>

            {{-- PENCARIAN + TABEL --}}
            <div class="kotak-kartu">
                <div class="flex flex-wrap items-end justify-between gap-2 mb-3">
                    <div class="w-full sm:w-80">
                        <label class="label-form" for="input-cari">Cari buku</label>
                        <input type="text" id="input-cari" class="input-buku"
                               placeholder="Kode, judul, penulis, atau kategori...">
                    </div>
                    <p class="text-sm text-gray-500" id="info-jumlah"></p>
                </div>

                <div class="tabel-scroll">
                    <table class="tabel-buku">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Buku</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                @if (auth()->user()->isAdmin())
                                    <th>Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody id="isi-tabel">
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="text-center text-gray-500">
                                    Memuat data...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Data awal untuk JavaScript (URL, token, role) --}}
    <div id="konfigurasi-buku"
         data-url-data="{{ route('buku.data') }}"
         data-url-simpan="{{ route('buku.store') }}"
         data-url-dasar="{{ url('buku') }}"
         data-token="{{ csrf_token() }}"
         data-admin="{{ auth()->user()->isAdmin() ? '1' : '0' }}"
         style="display: none;"></div>

    <script src="{{ asset('js/perpustakaan/buku.js') }}"></script>

    <script>
        // Buka form tambah otomatis jika datang dari tombol di dashboard.
        document.addEventListener('DOMContentLoaded', function () {
            @if (request('aksi') === 'tambah')
                document.getElementById('btn-tampil-form').click();
            @endif
        });
    </script>
</x-app-layout>
