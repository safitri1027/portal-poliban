<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;

class PageRequest extends AdminRequest
{
    /**
     * Aturan validasi disesuaikan dengan jenis halaman statis.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $slug = $this->route('page');
        $slug = $slug instanceof Page ? $slug->slug : $slug;

        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return match ($slug) {
            'profil' => [
                'eyebrow' => ['nullable', 'string', 'max:255'],
                'title' => ['required', 'string', 'max:255'],
                'banner_description' => ['nullable', 'string', 'max:1000'],
                'history_title' => ['required', 'string', 'max:255'],
                'history_paragraphs' => ['required', 'string', 'max:10000'],
                'stats' => ['nullable', 'array', 'max:6'],
                'stats.*.value' => ['nullable', 'string', 'max:100'],
                'stats.*.label' => ['nullable', 'string', 'max:255'],
                'image' => $imageRules,
                'image_alt' => ['nullable', 'string', 'max:255'],
            ],
            'sambutan-pimpinan' => [
                'eyebrow' => ['nullable', 'string', 'max:255'],
                'title' => ['required', 'string', 'max:255'],
                'paragraphs' => ['required', 'string', 'max:10000'],
                'leader_name' => ['required', 'string', 'max:255'],
                'leader_role' => ['required', 'string', 'max:255'],
                'image' => $imageRules,
                'image_alt' => ['nullable', 'string', 'max:255'],
            ],
            'visi-misi' => [
                'eyebrow' => ['nullable', 'string', 'max:255'],
                'title' => ['required', 'string', 'max:255'],
                'content' => ['nullable', 'string', 'max:2000'],
                'vision_eyebrow' => ['required', 'string', 'max:100'],
                'vision_icon' => ['nullable', 'string', 'max:100'],
                'vision_text' => ['required', 'string', 'max:1000'],
                'missions' => ['required', 'string', 'max:5000'],
                'goals' => ['required', 'string', 'max:5000'],
            ],
            default => [],
        };
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'eyebrow' => 'eyebrow',
            'title' => 'judul',
            'banner_description' => 'deskripsi banner',
            'history_title' => 'judul sejarah',
            'history_paragraphs' => 'paragraf sejarah',
            'stats.*.value' => 'nilai statistik',
            'stats.*.label' => 'label statistik',
            'paragraphs' => 'paragraf sambutan',
            'leader_name' => 'nama pimpinan',
            'leader_role' => 'jabatan pimpinan',
            'vision_eyebrow' => 'eyebrow visi',
            'vision_icon' => 'ikon visi',
            'vision_text' => 'teks visi',
            'missions' => 'misi',
            'goals' => 'tujuan strategis',
            'image' => 'gambar',
            'image_alt' => 'teks alternatif gambar',
        ];
    }
}
