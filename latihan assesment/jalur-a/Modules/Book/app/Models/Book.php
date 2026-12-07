<?php

namespace Modules\Book\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Modules\Loan\Models\Loan;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun',
        'kategori',
        'stok',
        'cover',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'stok' => 'integer',
    ];

    /* -----------------------------------------------------------------
     |  Relasi : satu buku bisa memiliki banyak peminjaman
     | ----------------------------------------------------------------- */

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /* -----------------------------------------------------------------
     |  Scope pencarian (judul / penulis / kategori)
     | ----------------------------------------------------------------- */

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, function (Builder $q) use ($keyword) {
            $q->where(function (Builder $inner) use ($keyword) {
                $inner->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('penulis', 'like', "%{$keyword}%")
                    ->orWhere('penerbit', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        });
    }

    /* -----------------------------------------------------------------
     |  Accessor
     | ----------------------------------------------------------------- */

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover && Storage::disk('public')->exists($this->cover)) {
            return Storage::disk('public')->url($this->cover);
        }

        return 'https://placehold.co/120x160/e9ecef/6c757d?text=No+Cover';
    }

    public function getStokTersediaAttribute(): int
    {
        $dipinjam = $this->loans()->where('status', 'dipinjam')->count();

        return max($this->stok - $dipinjam, 0);
    }

    public function getIsTersediaAttribute(): bool
    {
        return $this->stok_tersedia > 0;
    }
}
