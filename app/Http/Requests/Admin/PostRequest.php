<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends AdminRequest
{
    /**
     * Admin dan Editor sama-sama boleh mengelola berita/pengumuman.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true);
    }

    /**
     * Siapkan data sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? (Str::slug((string) $this->input('slug')) ?: null) : null,
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    /**
     * Aturan validasi berita dan pengumuman.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $post = $this->route('post');
        $postId = $post instanceof Post ? $post->getKey() : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('posts', 'slug')->ignore($postId),
            ],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string', 'max:100000'],
            'category' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul',
            'slug' => 'slug',
            'excerpt' => 'ringkasan',
            'body' => 'isi',
            'category' => 'kategori',
            'image' => 'gambar',
            'image_alt' => 'teks alternatif gambar',
            'is_featured' => 'status unggulan',
            'published_at' => 'tanggal terbit',
        ];
    }
}
