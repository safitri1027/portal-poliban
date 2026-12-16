<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminRequest extends FormRequest
{
    /**
     * Hanya admin yang boleh menggunakan request modul ini.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Pesan validasi umum berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':Attribute wajib diisi.',
            'required_with' => ':Attribute wajib diisi bila :values tersedia.',
            'string' => ':Attribute harus berupa teks.',
            'max' => ':Attribute maksimal :max karakter.',
            'min' => ':Attribute minimal :min karakter.',
            'image' => ':Attribute harus berupa gambar.',
            'mimes' => ':Attribute harus berformat: :values.',
            'unique' => ':Attribute sudah digunakan.',
            'email' => ':Attribute harus berupa alamat email yang valid.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'in' => ':Attribute yang dipilih tidak valid.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'date' => ':Attribute harus berupa tanggal yang valid.',
            'date_format' => ':Attribute harus sesuai format :format.',
            'after' => ':Attribute harus setelah :date.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'regex' => 'Format :attribute tidak valid.',
            'boolean' => ':Attribute tidak valid.',
            'array' => ':Attribute tidak valid.',
            'file' => ':Attribute harus berupa berkas.',
            'uploaded' => ':Attribute gagal diunggah.',
        ];
    }
}
