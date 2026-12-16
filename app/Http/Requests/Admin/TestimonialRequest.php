<?php

namespace App\Http\Requests\Admin;

class TestimonialRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'quote' => ['required', 'string', 'max:2000'],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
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
            'quote' => 'kutipan',
            'name' => 'nama',
            'role' => 'jabatan/asal',
            'is_published' => 'status terbit',
            'sort_order' => 'urutan',
        ];
    }
}
