<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FacilityRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? (Str::slug((string) $this->input('slug')) ?: null) : null,
            'is_published' => $this->boolean('is_published'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $facility = $this->route('facility');
        $facilityId = $facility instanceof Facility ? $facility->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('facilities', 'slug')->ignore($facilityId),
            ],
            'category' => ['nullable', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'nama fasilitas',
            'slug' => 'slug',
            'category' => 'kategori',
            'icon' => 'ikon',
            'description' => 'deskripsi',
            'image' => 'gambar',
            'image_alt' => 'teks alternatif gambar',
            'is_published' => 'status terbit',
            'sort_order' => 'urutan',
        ];
    }
}
