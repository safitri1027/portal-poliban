<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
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
}
