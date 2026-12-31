<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    use HasFactory;

    public const CONDITIONS = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
    ];

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'condition',
        'stock',
        'description',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    public static function generateCode(): string
    {
        $lastCode = static::query()
            ->where('code', 'like', 'INV-%')
            ->orderByDesc('id')
            ->value('code');

        $nextNumber = 1;
        if ($lastCode && preg_match('/INV-(\d+)/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $code = 'INV-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (static::query()->where('code', $code)->exists());

        return $code;
    }

    public function isCurrentlyBorrowed(): bool
    {
        return $this->loanItems()
            ->whereHas('loan', fn (Builder $q) => $q->where('status', Loan::STATUS_DIPINJAM))
            ->exists();
    }

    public function hasPendingLoans(): bool
    {
        return $this->loanItems()
            ->whereHas('loan', fn (Builder $q) => $q->where('status', Loan::STATUS_MENUNGGU))
            ->exists();
    }

    public function activeBorrowedQuantity(): int
    {
        return (int) $this->loanItems()
            ->whereHas('loan', fn (Builder $q) => $q->where('status', Loan::STATUS_DIPINJAM))
            ->sum('quantity');
    }

    protected function conditionLabel(): Attribute
    {
        return Attribute::get(fn () => self::CONDITIONS[$this->condition] ?? ucfirst($this->condition));
    }

    protected function conditionBadgeClass(): Attribute
    {
        return Attribute::get(fn () => match ($this->condition) {
            'baik' => 'badge-success',
            'rusak_ringan' => 'badge-warn',
            'rusak_berat' => 'badge-danger',
            default => 'badge-draft',
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($filters['category_id'] ?? null, fn (Builder $q, $catId) => $q->where('category_id', $catId))
            ->when($filters['condition'] ?? null, fn (Builder $q, string $cond) => $q->where('condition', $cond))
            ->when($filters['availability'] ?? null, function (Builder $q, string $avail) {
                if ($avail === 'tersedia') {
                    $q->where('stock', '>', 0);
                } elseif ($avail === 'habis') {
                    $q->where('stock', '=', 0);
                }
            });
    }
}
