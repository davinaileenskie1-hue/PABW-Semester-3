<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Fasilitas\Models\Fasilitas;
use Modules\Pengaduan\Models\Pengaduan;

class PengaduanSeeder extends Seeder
{
    /**
     * Contoh data modul kedua (pengaduan) yang berelasi ke fasilitas & user.
     */
    public function run(): void
    {
        if (Pengaduan::exists()) {
            return;
        }

        $mahasiswa = User::where('role', User::ROLE_MAHASISWA)->orderBy('id')->get();
        $fasilitas = Fasilitas::orderBy('id')->get();

        if ($mahasiswa->isEmpty() || $fasilitas->isEmpty()) {
            return;
        }

        $contoh = [
            ['fasilitas' => 2, 'user' => 0, 'judul' => 'Proyektor ruang 204 sering mati', 'deskripsi' => 'Saat perkuliahan proyektor tiba-tiba mati setelah 15 menit. Sudah dicoba ganti kabel tetapi tetap bermasalah.', 'hari' => 18, 'status' => 'selesai'],
            ['fasilitas' => 4, 'user' => 1, 'judul' => 'PC lab jaringan tidak menyala', 'deskripsi' => 'Sebanyak enam unit PC di baris kedua tidak menyala sejak Senin. Praktikum jadi terganggu.', 'hari' => 14, 'status' => 'diproses'],
            ['fasilitas' => 10, 'user' => 2, 'judul' => 'Keran toilet bocor', 'deskripsi' => 'Air terus mengalir dari keran nomor dua sehingga lantai menjadi licin.', 'hari' => 10, 'status' => 'diproses'],
            ['fasilitas' => 6, 'user' => 0, 'judul' => 'Lampu ruang baca mati', 'deskripsi' => 'Lampu di sisi timur ruang baca mati semua, membuat area tersebut gelap pada sore hari.', 'hari' => 8, 'status' => 'baru'],
            ['fasilitas' => 8, 'user' => 3, 'judul' => 'Rumput lapangan futsal terkelupas', 'deskripsi' => 'Rumput sintetis terkelupas di dekat gawang dan bisa menyebabkan pemain terpeleset.', 'hari' => 6, 'status' => 'baru'],
            ['fasilitas' => 2, 'user' => 1, 'judul' => 'AC ruang kelas kurang dingin', 'deskripsi' => 'AC hanya mengeluarkan angin tanpa pendinginan. Ruangan terasa panas saat siang.', 'hari' => 5, 'status' => 'diproses'],
            ['fasilitas' => 4, 'user' => 4, 'judul' => 'Kursi laboratorium patah', 'deskripsi' => 'Kursi nomor 12 patah pada bagian sandaran sehingga tidak aman digunakan.', 'hari' => 4, 'status' => 'baru'],
            ['fasilitas' => 13, 'user' => 5, 'judul' => 'Parkir sepeda bengkok', 'deskripsi' => 'Rak sepeda di sisi utara bengkok sehingga sepeda sulit dikunci dengan rapi.', 'hari' => 3, 'status' => 'baru'],
            ['fasilitas' => 1, 'user' => 2, 'judul' => 'Pintu kelas sulit ditutup', 'deskripsi' => 'Pintu ruang kelas 101 tidak dapat menutup rapat dan berderit sangat keras.', 'hari' => 2, 'status' => 'baru'],
            ['fasilitas' => 6, 'user' => 3, 'judul' => 'Stopkontak perpustakaan longgar', 'deskripsi' => 'Stopkontak di meja baca nomor 4 longgar sehingga charger mudah lepas.', 'hari' => 1, 'status' => 'baru'],
        ];

        foreach ($contoh as $item) {
            Pengaduan::create([
                'fasilitas_id' => $fasilitas[$item['fasilitas'] % $fasilitas->count()]->id,
                'user_id' => $mahasiswa[$item['user'] % $mahasiswa->count()]->id,
                'judul' => $item['judul'],
                'deskripsi' => $item['deskripsi'],
                'tanggal_pengaduan' => now()->subDays($item['hari'])->toDateString(),
                'status' => $item['status'],
            ]);
        }
    }
}
