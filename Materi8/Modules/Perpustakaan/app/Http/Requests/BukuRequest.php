<?php

namespace Modules\Perpustakaan\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BukuRequest extends FormRequest
{
    /**
     * Admin dan petugas boleh menyimpan data.
     * Pengecekan khusus update/delete dilakukan oleh middleware role:admin.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && in_array($user->role, ['admin', 'petugas'], true);
    }

    /**
     * Aturan validasi untuk tambah / ubah buku.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        // Saat mengubah data, kode buku milik data ini sendiri diabaikan dari aturan unik.
        $buku = $this->route('buku');

        return [
            'kode_buku' => [
                'required',
                'string',
                'max:20',
                Rule::unique('bukus', 'kode_buku')->ignore($buku?->id),
            ],
            'judul' => ['required', 'string', 'max:150'],
            'penulis' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
        ];
    }

    /**
     * Pesan validasi dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_buku.required' => 'Kode buku wajib diisi.',
            'kode_buku.max' => 'Kode buku maksimal 20 karakter.',
            'kode_buku.unique' => 'Kode buku sudah dipakai buku lain.',
            'judul.required' => 'Judul wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penulis.max' => 'Penulis maksimal 100 karakter.',
            'kategori.required' => 'Kategori wajib diisi.',
            'kategori.max' => 'Kategori maksimal 50 karakter.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh negatif.',
        ];
    }
}
