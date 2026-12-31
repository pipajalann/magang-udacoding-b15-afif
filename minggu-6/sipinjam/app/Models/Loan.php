<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DIPINJAM = 'dipinjam';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIKEMBALIKAN = 'dikembalikan';

    public const STATUS_LABELS = [
        self::STATUS_MENUNGGU => 'Menunggu',
        self::STATUS_DIPINJAM => 'Dipinjam',
        self::STATUS_DITOLAK => 'Ditolak',
        self::STATUS_DIKEMBALIKAN => 'Dikembalikan',
    ];

    protected $fillable = [
        'loan_code',
        'user_id',
        'approved_by',
        'loan_date',
        'planned_return_date',
        'returned_at',
        'status',
        'purpose',
        'admin_note',
        'return_note',
    ];

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'planned_return_date' => 'date',
            'returned_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    public static function generateLoanCode(): string
    {
        $prefix = 'PJM-' . now()->format('Ym') . '-';
        $lastCode = static::query()
            ->where('loan_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('loan_code');

        $nextNumber = 1;
        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        do {
            $code = $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (static::query()->where('loan_code', $code)->exists());

        return $code;
    }

    protected function isOverdue(): Attribute
    {
        return Attribute::get(function (): bool {
            return $this->status === self::STATUS_DIPINJAM
                && $this->planned_return_date !== null
                && $this->planned_return_date->lt(today());
        });
    }

    protected function lateDays(): Attribute
    {
        return Attribute::get(function (): int {
            if (! $this->is_overdue) {
                return 0;
            }

            return (int) $this->planned_return_date->diffInDays(today());
        });
    }

    protected function displayStatus(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->is_overdue) {
                return 'Terlambat';
            }

            return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
        });
    }

    protected function statusBadgeClass(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->is_overdue) {
                return 'badge-danger';
            }

            return match ($this->status) {
                self::STATUS_MENUNGGU => 'badge-warn',
                self::STATUS_DIPINJAM => 'badge-info',
                self::STATUS_DIKEMBALIKAN => 'badge-success',
                self::STATUS_DITOLAK => 'badge-draft',
                default => 'badge-draft',
            };
        });
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_DIPINJAM)
            ->whereDate('planned_return_date', '<', today());
    }

    public function scopeFilterStatus(Builder $query, ?string $status): Builder
    {
        if (! $status) {
            return $query;
        }

        if ($status === 'terlambat') {
            return $query->overdue();
        }

        if ($status === self::STATUS_DIPINJAM) {
            return $query->where('status', self::STATUS_DIPINJAM);
        }

        return $query->where('status', $status);
    }

    public function scopeFilterReport(Builder $query, ?string $startDate, ?string $endDate, ?string $status = null): Builder
    {
        return $query
            ->when($startDate, fn (Builder $q) => $q->whereDate('loan_date', '>=', $startDate))
            ->when($endDate, fn (Builder $q) => $q->whereDate('loan_date', '<=', $endDate))
            ->filterStatus($status);
    }
}
