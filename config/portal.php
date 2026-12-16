<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Kredensial administrator awal yang dibuat oleh AdminUserSeeder.
    | Nilainya diambil dari .env dan tidak boleh di-hardcode di kode.
    |
    */

    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Penyimpanan Gambar Unggahan
    |--------------------------------------------------------------------------
    |
    | Disk Laravel Storage yang dipakai seluruh unggahan gambar konten.
    | Diatur melalui konfigurasi agar tidak bergantung pada path tetap.
    |
    */

    'uploads' => [
        'disk' => env('PORTAL_UPLOAD_DISK', 'public'),
    ],

];
