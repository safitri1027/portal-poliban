<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'author_id',
    'type',
    'title',
    'slug',
    'excerpt',
    'body',
    'category',
    'image',
    'image_alt',
    'is_featured',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasImageUrl;

    public const TYPE_NEWS = 'news';

    public const TYPE_ANNOUNCEMENT = 'announcement';

    /**
     * Jenis postingan beserta labelnya.
     *
     * @return array<string, string>
     */
    public static function typeLabels(): array
    {
        return [
            self::TYPE_NEWS => 'Berita',
            self::TYPE_ANNOUNCEMENT => 'Pengumuman',
        ];
    }

    /**
     * Label jenis postingan untuk tipe tertentu.
     */
    public static function typeLabel(string $type): string
    {
        return self::typeLabels()[$type] ?? 'Postingan';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Penulis berita atau pengumuman.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Hanya postingan yang sudah terbit.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Filter berdasarkan jenis postingan.
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Hanya postingan unggulan.
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}
