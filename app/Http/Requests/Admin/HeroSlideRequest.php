<?php

namespace App\Http\Requests\Admin;

class HeroSlideRequest extends AdminRequest
{
    /**
     * Siapkan data sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ]);
    }

    /**
     * Aturan validasi slide hero.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'badge' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'badge' => 'label slide',
            'title' => 'judul',
            'description' => 'deskripsi',
            'image' => 'gambar',
            'image_alt' => 'teks alternatif gambar',
            'is_active' => 'status aktif',
            'sort_order' => 'urutan',
        ];
    }
}
