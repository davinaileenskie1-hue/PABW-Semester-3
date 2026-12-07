<?php

namespace Modules\Loan\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Book\Models\Book;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'user_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    /* -----------------------------------------------------------------
     |  Relasi : peminjaman milik satu buku & satu user
     | ----------------------------------------------------------------- */

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /* -----------------------------------------------------------------
     |  Scope
     | ----------------------------------------------------------------- */

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, function (Builder $q) use ($keyword) {
            $q->whereHas('book', fn (Builder $book) => $book->where('judul', 'like', "%{$keyword}%"))
                ->orWhereHas('user', fn (Builder $user) => $user->where('name', 'like', "%{$keyword}%"));
        });
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    /* -----------------------------------------------------------------
     |  Accessor
     | ----------------------------------------------------------------- */

    public function getStatusBadgeAttribute(): string
    {
        return $this->status === 'dipinjam'
            ? '<span class="badge text-bg-warning">Dipinjam</span>'
            : '<span class="badge text-bg-success">Dikembalikan</span>';
    }

    public function getIsTerlambatAttribute(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tanggal_pinjam->copy()->addDays(7)->isPast();
    }
}
