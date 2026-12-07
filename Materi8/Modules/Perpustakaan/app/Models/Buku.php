<?php

namespace Modules\Perpustakaan\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    /**
     * Kolom yang boleh diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'kategori',
        'stok',
    ];

    /**
     * Konversi tipe data kolom.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stok' => 'integer',
        ];
    }
}
