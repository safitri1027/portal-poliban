<?php

namespace App\Http\Requests\Admin;

use App\Models\Event;
use Closure;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => $this->filled('slug') ? (Str::slug((string) $this->input('slug')) ?: null) : null,
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $event = $this->route('event');
        $eventId = $event instanceof Event ? $event->getKey() : null;

        $endTimeRules = ['nullable', 'date_format:H:i'];
        if ($this->filled('start_time')) {
            $endTimeRules[] = 'after:start_time';
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('events', 'slug')->ignore($eventId),
            ],
            'category' => ['required', Rule::in(array_keys(Event::categoryLabels()))],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => $endTimeRules,
            'cta_label' => ['nullable', 'string', 'max:255'],
            'cta_url' => [
                'nullable',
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
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul agenda',
            'slug' => 'slug',
            'category' => 'kategori',
            'description' => 'deskripsi',
            'location' => 'lokasi',
            'event_date' => 'tanggal kegiatan',
            'start_time' => 'waktu mulai',
            'end_time' => 'waktu selesai',
            'cta_label' => 'label tombol',
            'cta_url' => 'URL tombol',
            'is_published' => 'status terbit',
        ];
    }
}
