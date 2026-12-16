<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Buat atau perbarui akun administrator awal dari konfigurasi .env.
     */
    public function run(): void
    {
        $email = config('portal.admin.email');
        $password = config('portal.admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'ADMIN_EMAIL dan ADMIN_PASSWORD harus diisi di .env sebelum menjalankan AdminUserSeeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator POLIBAN',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );
    }
}
