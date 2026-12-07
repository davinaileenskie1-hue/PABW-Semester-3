<?php

namespace Modules\Book\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    /**
     * Hanya admin & petugas yang boleh menyimpan data buku.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManage();
    }

    /**
     * Aturan validasi form buku.
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'penulis' => ['required', 'string', 'max:100'],
            'penerbit' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'kategori' => ['required', 'string', Rule::in(['Fiksi', 'Non-Fiksi', 'Teknologi', 'Sejarah', 'Sains', 'Pendidikan', 'Komik'])],
            'stok' => ['required', 'integer', 'min:0', 'max:999'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Pesan validasi versi Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul buku wajib diisi.',
            'judul.max' => 'Judul buku maksimal 150 karakter.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'penerbit.required' => 'Nama penerbit wajib diisi.',
            'tahun.required' => 'Tahun terbit wajib diisi.',
            'tahun.integer' => 'Tahun terbit harus berupa angka.',
            'tahun.min' => 'Tahun terbit tidak boleh sebelum 1900.',
            'tahun.max' => 'Tahun terbit tidak boleh melebihi tahun depan.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak tersedia.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Format cover harus jpg, jpeg, png, atau webp.',
            'cover.max' => 'Ukuran cover maksimal 2 MB.',
        ];
    }

    /**
     * Nama atribut yang lebih ramah untuk pesan error.
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul buku',
            'penulis' => 'penulis',
            'penerbit' => 'penerbit',
            'tahun' => 'tahun terbit',
            'kategori' => 'kategori',
            'stok' => 'stok',
            'cover' => 'cover buku',
        ];
    }
}
