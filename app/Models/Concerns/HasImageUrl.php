<?php

namespace App\Models\Concerns;

use App\Support\ImageStorage;

trait HasImageUrl
{
    /**
     * URL publik gambar model, dengan fallback opsional.
     */
    public function imageUrl(?string $fallback = null): ?string
    {
        return ImageStorage::url($this->image, $fallback);
    }
}
