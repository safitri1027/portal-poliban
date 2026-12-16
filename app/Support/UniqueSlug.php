<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UniqueSlug
{
    /**
     * Buat slug unik untuk model Eloquent berdasarkan teks sumber.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function generate(
        string $modelClass,
        string $source,
        ?int $ignoreId = null,
        string $column = 'slug',
        string $fallback = 'item',
    ): string {
        $base = Str::slug($source);
        $base = $base !== '' ? $base : $fallback;
        $slug = $base;
        $suffix = 2;

        while (self::exists($modelClass, $column, $slug, $ignoreId)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private static function exists(string $modelClass, string $column, string $slug, ?int $ignoreId): bool
    {
        return $modelClass::query()
            ->where($column, $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
