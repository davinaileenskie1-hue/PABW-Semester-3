/**
 * JavaScript AJAX CRUD Data Buku (modul Perpustakaan).
 *
 * Semua operasi memakai fetch() tanpa reload halaman.
 */
document.addEventListener('DOMContentLoaded', function () {
    const konfig = document.getElementById('konfigurasi-buku');

    if (!konfig) {
        return;
    }

    const URL_DATA = konfig.dataset.urlData;
    const URL_SIMPAN = konfig.dataset.urlSimpan;
    const URL_DASAR = konfig.dataset.urlDasar;
    const TOKEN = konfig.dataset.token;
    const BISA_UBAH = konfig.dataset.admin === '1';

    const formBuku = document.getElementById('form-buku');
    const kotakForm = document.getElementById('kotak-form');
    const judulForm = document.getElementById('judul-form');
    const notifikasi = document.getElementById('notifikasi');
    const isiTabel = document.getElementById('isi-tabel');
    const inputCari = document.getElementById('input-cari');
    const infoJumlah = document.getElementById('info-jumlah');
    const inputId = document.getElementById('buku-id');

    const KOLOM_INPUT = ['kode_buku', 'judul', 'penulis', 'kategori', 'stok'];
    let timerNotifikasi = null;

    // ---------------------------------------------------------
    // Pesan berhasil / gagal
    // ---------------------------------------------------------
    function tampilPesan(pesan, sukses) {
        notifikasi.textContent = pesan;
        notifikasi.className = 'notifikasi ' + (sukses ? 'notifikasi-sukses' : 'notifikasi-gagal');
        notifikasi.style.display = 'block';

        clearTimeout(timerNotifikasi);
        timerNotifikasi = setTimeout(sembunyikanPesan, 4000);
    }

    function sembunyikanPesan() {
        clearTimeout(timerNotifikasi);
        notifikasi.style.display = 'none';
    }

    // ---------------------------------------------------------
    // Error validasi pada form
    // ---------------------------------------------------------
    function bersihkanError() {
        KOLOM_INPUT.forEach(function (nama) {
            document.getElementById('error-' + nama).textContent = '';
            document.getElementById(nama).classList.remove('salah');
        });
    }

    function tampilError(errors) {
        bersihkanError();
        let fokusPertama = true;

        Object.keys(errors).forEach(function (nama) {
            const kolom = document.getElementById(nama);
            const pesan = document.getElementById('error-' + nama);

            if (kolom && pesan) {
                pesan.textContent = errors[nama][0];
                kolom.classList.add('salah');

                if (fokusPertama) {
                    kolom.focus();
                    fokusPertama = false;
                }
            }
        });

        tampilPesan('Data belum valid, silakan periksa kembali form.', false);
    }

    // ---------------------------------------------------------
    // Membuat satu baris tabel dari data buku
    // ---------------------------------------------------------
    function barisBuku(buku, nomor) {
        const stok = Number(buku.stok);
        const kelasStok = stok > 0 ? 'badge-stok-tersedia' : 'badge-stok-habis';

        const selAksi = BISA_UBAH
            ? '<td>' +
                '<button type="button" class="tombol tombol-edit tombol-sm" data-aksi="edit" data-id="' + buku.id + '">Edit</button> ' +
                '<button type="button" class="tombol tombol-hapus tombol-sm" data-aksi="hapus" data-id="' + buku.id + '" data-judul="' + escapeHtml(buku.judul) + '">Hapus</button>' +
              '</td>'
            : '';

        return '<tr>' +
            '<td>' + nomor + '</td>' +
            '<td class="kolom-kode">' + escapeHtml(buku.kode_buku) + '</td>' +
            '<td class="kolom-judul">' + escapeHtml(buku.judul) + '</td>' +
            '<td>' + escapeHtml(buku.penulis) + '</td>' +
            '<td>' + escapeHtml(buku.kategori) + '</td>' +
            '<td><span class="badge-stok ' + kelasStok + '">' + stok + '</span></td>' +
            selAksi +
            '</tr>';
    }

    function escapeHtml(teks) {
        return String(teks)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // ---------------------------------------------------------
    // [READ] Ambil data buku lewat fetch() lalu isi tabel
    // ---------------------------------------------------------
    function muatData() {
        const kata = encodeURIComponent(inputCari.value.trim());

        fetch(URL_DATA + '?cari=' + kata, {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (res) {
                if (!res.ok) {
                    throw new Error('Gagal memuat data buku.');
                }
                return res.json();
            })
            .then(function (hasil) {
                const daftar = hasil.data;
                const jumlahKolom = BISA_UBAH ? 7 : 6;

                if (daftar.length === 0) {
                    isiTabel.innerHTML = '<tr><td colspan="' + jumlahKolom +
                        '" class="text-center text-gray-500">Tidak ada data buku.</td></tr>';
                } else {
                    isiTabel.innerHTML = daftar
                        .map(function (buku, urutan) {
                            return barisBuku(buku, urutan + 1);
                        })
                        .join('');
                }

                infoJumlah.textContent = 'Menampilkan ' + daftar.length + ' buku';
            })
            .catch(function (err) {
                tampilPesan(err.message, false);
            });
    }

    // ---------------------------------------------------------
    // Form tambah / edit
    // ---------------------------------------------------------
    function bukaFormTambah() {
        formBuku.reset();
        bersihkanError();
        inputId.value = '';
        judulForm.textContent = 'Tambah Buku';
        kotakForm.style.display = 'block';
        document.getElementById('kode_buku').focus();
    }

    function tutupForm() {
        formBuku.reset();
        bersihkanError();
        inputId.value = '';
        kotakForm.style.display = 'none';
    }

    // ---------------------------------------------------------
    // [UPDATE] Ambil satu data lalu isi form edit
    // ---------------------------------------------------------
    function ubahBuku(id) {
        fetch(URL_DASAR + '/' + id, {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (res) {
                if (!res.ok) {
                    throw new Error('Data buku tidak ditemukan.');
                }
                return res.json();
            })
            .then(function (hasil) {
                const buku = hasil.data;

                bersihkanError();
                inputId.value = buku.id;
                document.getElementById('kode_buku').value = buku.kode_buku;
                document.getElementById('judul').value = buku.judul;
                document.getElementById('penulis').value = buku.penulis;
                document.getElementById('kategori').value = buku.kategori;
                document.getElementById('stok').value = buku.stok;

                judulForm.textContent = 'Edit Buku: ' + buku.judul;
                kotakForm.style.display = 'block';
                document.getElementById('kode_buku').focus();
            })
            .catch(function (err) {
                tampilPesan(err.message, false);
            });
    }

    // ---------------------------------------------------------
    // [DELETE] Hapus data buku
    // ---------------------------------------------------------
    function hapusBuku(id, judul) {
        if (!confirm('Hapus buku "' + judul + '"? Data tidak bisa dikembalikan.')) {
            return;
        }

        fetch(URL_DASAR + '/' + id, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': TOKEN
            }
        })
            .then(function (res) {
                return res.json().then(function (body) {
                    return { ok: res.ok, body: body };
                });
            })
            .then(function (hasil) {
                if (hasil.ok) {
                    tampilPesan(hasil.body.pesan, true);
                    muatData();
                } else {
                    tampilPesan(hasil.body.message || 'Gagal menghapus data.', false);
                }
            })
            .catch(function () {
                tampilPesan('Terjadi kesalahan saat menghapus data.', false);
            });
    }

    // ---------------------------------------------------------
    // [CREATE / UPDATE] Kirim form lewat fetch()
    // ---------------------------------------------------------
    formBuku.addEventListener('submit', function (event) {
        event.preventDefault();
        bersihkanError();

        const id = inputId.value;
        const data = {
            kode_buku: document.getElementById('kode_buku').value.trim(),
            judul: document.getElementById('judul').value.trim(),
            penulis: document.getElementById('penulis').value.trim(),
            kategori: document.getElementById('kategori').value.trim(),
            stok: document.getElementById('stok').value
        };

        const url = id ? URL_DASAR + '/' + id : URL_SIMPAN;
        const method = id ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': TOKEN
            },
            body: JSON.stringify(data)
        })
            .then(function (res) {
                return res.json().then(function (body) {
                    return { ok: res.ok, status: res.status, body: body };
                });
            })
            .then(function (hasil) {
                if (hasil.ok) {
                    tampilPesan(hasil.body.pesan, true);
                    tutupForm();
                    muatData();
                } else if (hasil.status === 422) {
                    tampilError(hasil.body.errors);
                } else {
                    tampilPesan(hasil.body.message || 'Gagal menyimpan data.', false);
                }
            })
            .catch(function () {
                tampilPesan('Terjadi kesalahan saat menyimpan data.', false);
            });
    });

    // ---------------------------------------------------------
    // Tombol, pencarian, dan aksi pada tabel
    // ---------------------------------------------------------
    document.getElementById('btn-tampil-form').addEventListener('click', bukaFormTambah);
    document.getElementById('btn-batal').addEventListener('click', tutupForm);

    // Event delegation untuk tombol Edit / Hapus di dalam tabel.
    isiTabel.addEventListener('click', function (event) {
        const tombol = event.target.closest('button[data-aksi]');

        if (!tombol) {
            return;
        }

        const id = tombol.dataset.id;

        if (tombol.dataset.aksi === 'edit') {
            ubahBuku(id);
        } else if (tombol.dataset.aksi === 'hapus') {
            hapusBuku(id, tombol.dataset.judul);
        }
    });

    // Pencarian sederhana dengan jeda 300 ms.
    inputCari.addEventListener('input', function () {
        clearTimeout(inputCari.timer);
        inputCari.timer = setTimeout(muatData, 300);
    });

    // Muat data saat halaman dibuka.
    muatData();
});
