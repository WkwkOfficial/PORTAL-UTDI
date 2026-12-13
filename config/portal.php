<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Password default untuk akun yang dibuat oleh Database\Seeders\AdminSeeder.
    | Email akun awal diatur langsung di seeder. Nilai ini hanya dipakai saat
    | seeding; setelah akun ada, ubah password lewat halaman /admin/password
    | atau endpoint API admin.
    |
    */

    'admin_default_password' => env('ADMIN_DEFAULT_PASSWORD', 'AdminUtdi2026!'),

];
