<?php

namespace Modules\Fasilitas\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Pengaduan\Models\Pengaduan;

class Fasilitas extends Model
{
    use HasFactory;

    /**
     * Nama tabel ditulis eksplisit karena bentuk jamak "fasilitas"
     * tidak mengikuti aturan pluralisasi bahasa Inggris.
     */
    protected $table = 'fasilitas';

    public const KATEGORI = [
        'Gedung',
        'Ruang Kelas',
        'Laboratorium',
        'Perpustakaan',
        'Olahraga',
        'Utilitas',
        'Lainnya',
    ];

    public const KONDISI = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    protected $fillable = [
        'nama',
        'lokasi',
        'kategori',
        'kondisi',
        'deskripsi',
    ];

    /* -----------------------------------------------------------------
     |  Relasi : satu fasilitas bisa memiliki banyak pengaduan
     | ----------------------------------------------------------------- */

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class);
    }

    /* -----------------------------------------------------------------
     |  Scope pencarian & filter
     | ----------------------------------------------------------------- */

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, function (Builder $q) use ($keyword) {
            $q->where(function (Builder $inner) use ($keyword) {
                $inner->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        });
    }

    public function scopeKondisi(Builder $query, ?string $kondisi): Builder
    {
        return $query->when($kondisi, fn (Builder $q) => $q->where('kondisi', $kondisi));
    }

    /* -----------------------------------------------------------------
     |  Accessor
     | ----------------------------------------------------------------- */

    public function getKondisiLabelAttribute(): string
    {
        return self::KONDISI[$this->kondisi] ?? ucfirst($this->kondisi);
    }

    public function getKondisiBadgeAttribute(): string
    {
        $class = match ($this->kondisi) {
            'baik' => 'success',
            'rusak_ringan' => 'warning',
            'rusak_berat' => 'danger',
            default => 'secondary',
        };

        return '<span class="badge text-bg-' . $class . '">' . e($this->kondisi_label) . '</span>';
    }

    public function getKategoriIconAttribute(): string
    {
        return match ($this->kategori) {
            'Gedung' => 'bi-building',
            'Ruang Kelas' => 'bi-easel',
            'Laboratorium' => 'bi-pc-display',
            'Perpustakaan' => 'bi-book',
            'Olahraga' => 'bi-dribbble',
            'Utilitas' => 'bi-tools',
            default => 'bi-grid',
        };
    }

    public function getIsRusakAttribute(): bool
    {
        return $this->kondisi !== 'baik';
    }
}
