<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'mentor_id',
        'judul',
        'slug',
        'harga',
        'level',
        'deskripsi',
        'gambar',
        'is_published',
    ];

    protected $casts = [
        'harga'        => 'integer',
        'is_published' => 'boolean',
    ];

    /**
     * Route Model Binding menggunakan kolom slug (bukan id).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Accessor: $course->harga_rupiah menghasilkan format "Rp 1.500.000".
     */
    protected function hargaRupiah(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->harga > 0
                ? 'Rp ' . number_format($this->harga, 0, ',', '.')
                : 'Gratis',
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function enrolledUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withPivot('enrolled_at')
            ->withTimestamps();
    }

    /**
     * Scope: hanya menampilkan kelas yang dipublikasikan.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope: pencarian judul/deskripsi & filter kategori (lewat slug atau category_id).
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $cari = trim((string) ($filters['cari'] ?? ''));
        if ($cari !== '') {
            $query->where(function (Builder $q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                  ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        $kategoriSlug = trim((string) ($filters['kategori'] ?? ''));
        if ($kategoriSlug !== '') {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $kategoriSlug));
        }

        $categoryId = (int) ($filters['category_id'] ?? 0);
        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        return $query;
    }

    /**
     * Membuat slug otomatis dari judul yang dijamin unik (termasuk data soft-deleted).
     */
    public static function buatSlugUnik(string $judul, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($judul);
        $dasar = $dasar !== '' ? $dasar : 'kelas';
        $slug  = $dasar;
        $urut  = 2;

        while (
            static::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$dasar}-{$urut}";
            $urut++;
        }

        return $slug;
    }
}
