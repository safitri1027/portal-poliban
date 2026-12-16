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

];
