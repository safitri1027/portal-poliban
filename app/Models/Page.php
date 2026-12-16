<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'eyebrow', 'title', 'content', 'meta', 'image', 'image_alt', 'is_published'])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory, HasImageUrl;

    /**
     * Slug halaman statis yang dikelola melalui panel admin.
     *
     * @var array<int, string>
     */
    public const STATIC_SLUGS = ['profil', 'sambutan-pimpinan', 'visi-misi'];

    /**
     * Label ramah untuk halaman statis.
     *
     * @var array<string, string>
     */
    public const LABELS = [
        'profil' => 'Halaman Profil',
        'sambutan-pimpinan' => 'Sambutan Pimpinan',
        'visi-misi' => 'Visi & Misi',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Hanya halaman yang sudah terbit.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
