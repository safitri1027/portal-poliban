<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends AdminRequest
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
        $program = $this->route('studyProgram');
        $programId = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'department' => ['required', 'string', 'max:50'],
            'department_name' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('study_programs', 'slug')->ignore($programId),
            ],
            'degree' => ['required', 'string', 'max:50'],
            'accreditation' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:50'],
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
            'department' => 'kode jurusan',
            'department_name' => 'nama jurusan',
            'name' => 'nama program studi',
            'slug' => 'slug',
            'degree' => 'jenjang',
            'accreditation' => 'akreditasi',
            'duration' => 'masa studi',
            'description' => 'deskripsi',
            'image' => 'gambar',
            'image_alt' => 'teks alternatif gambar',
            'is_published' => 'status terbit',
            'sort_order' => 'urutan',
        ];
    }
}
