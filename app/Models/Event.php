<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'slug',
    'category',
    'description',
    'location',
    'event_date',
    'start_time',
    'end_time',
    'cta_label',
    'cta_url',
    'is_published',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    public const CATEGORY_SEMINAR = 'seminar';

    public const CATEGORY_WORKSHOP = 'workshop';

    public const CATEGORY_LOMBA = 'lomba';

    public const CATEGORY_MAHASISWA = 'mahasiswa';

    /**
     * Kategori agenda beserta labelnya.
     *
     * @return array<string, string>
     */
    public static function categoryLabels(): array
    {
        return [
            self::CATEGORY_SEMINAR => 'Seminar',
            self::CATEGORY_WORKSHOP => 'Workshop',
            self::CATEGORY_LOMBA => 'Lomba',
            self::CATEGORY_MAHASISWA => 'Kegiatan Mahasiswa',
        ];
    }

    /**
     * Label kategori agenda.
     */
    public static function categoryLabel(string $category): string
    {
        return self::categoryLabels()[$category] ?? ucfirst($category);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Hanya agenda yang sudah terbit.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Urutkan agenda berdasarkan tanggal dan waktu mulai.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('event_date')->orderBy('start_time')->orderBy('id');
    }
}
