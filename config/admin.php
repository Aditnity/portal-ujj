<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Kredensial akun Admin hanya dibaca dari environment. Seeder memakai
    | nilai ini untuk membuat atau memperbarui akun Admin tanpa menuliskan
    | kredensial di source code.
    |
    */

    'email' => env('ADMIN_EMAIL'),

    'password' => env('ADMIN_PASSWORD'),

];
