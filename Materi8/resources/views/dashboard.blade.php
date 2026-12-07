<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Sapaan pengguna --}}
            <div class="kotak-kartu">
                <h3 class="text-lg font-semibold text-gray-800">
                    Selamat datang, {{ auth()->user()->name }}!
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                    Anda masuk sebagai
                    <span class="badge-role">{{ auth()->user()->roleLabel() }}</span>
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    @if (auth()->user()->isAdmin())
                        Sebagai admin Anda dapat menambah, mengubah, dan menghapus data buku.
                    @else
                        Sebagai petugas Anda dapat melihat dan menambah data buku.
                        Perubahan dan penghapusan data hanya dapat dilakukan admin.
                    @endif
                </p>
            </div>

            {{-- Ringkasan jumlah buku --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div class="kotak-kartu mb-0">
                    <p class="text-sm text-gray-500">Jumlah Judul Buku</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $jumlahBuku }}</p>
                </div>
                <div class="kotak-kartu mb-0">
                    <p class="text-sm text-gray-500">Total Stok Buku</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalStok }}</p>
                </div>
            </div>

            {{-- Navigasi cepat + buku terbaru --}}
            <div class="kotak-kartu">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <h4 class="font-semibold text-gray-800">5 Buku Terbaru</h4>
                    <div class="flex gap-2">
                        <a href="{{ route('buku.index') }}" class="tombol tombol-tambah">Data Buku</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('buku.index', ['aksi' => 'tambah']) }}" class="tombol tombol-edit">Tambah Buku</a>
                        @endif
                    </div>
                </div>

                <div class="tabel-scroll">
                    <table class="tabel-buku">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bukuTerbaru as $buku)
                                <tr>
                                    <td class="kolom-kode">{{ $buku->kode_buku }}</td>
                                    <td class="kolom-judul">{{ $buku->judul }}</td>
                                    <td>{{ $buku->penulis }}</td>
                                    <td>{{ $buku->kategori }}</td>
                                    <td>{{ $buku->stok }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-gray-500">Belum ada data buku.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
