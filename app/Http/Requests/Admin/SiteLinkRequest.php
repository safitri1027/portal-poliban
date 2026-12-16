<?php

namespace App\Http\Requests\Admin;

use Closure;

class SiteLinkRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'group' => $this->filled('group') ? $this->input('group') : 'layanan',
            'is_active' => $this->boolean('is_active'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => [
                'required',
                'string',
                'max:500',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $value = (string) $value;
                    $valid = filter_var($value, FILTER_VALIDATE_URL) !== false
                        || str_starts_with($value, '/')
                        || str_starts_with($value, 'mailto:');

                    if (! $valid) {
                        $fail('URL harus berupa alamat lengkap (https://...) atau path yang diawali tanda /.');
                    }
                },
            ],
            'group' => ['required', 'string', 'max:30'],
            'icon' => ['nullable', 'string', 'max:100'],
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
            'label' => 'label tautan',
            'url' => 'URL',
            'group' => 'grup',
            'icon' => 'ikon',
            'is_active' => 'status aktif',
            'sort_order' => 'urutan',
        ];
    }
}
