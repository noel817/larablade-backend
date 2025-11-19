<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Laravel CORS Configuration
    |--------------------------------------------------------------------------
    | Konfigurasi ini memungkinkan komunikasi antara React (localhost:5173)
    | dan Laravel backend (localhost:8000) menggunakan Sanctum.
    */

    'paths' => [
        'api/*',
        'login',
        'logout',
        'sanctum/csrf-cookie',
    ],

    'allowed_methods' => ['*'],

    // ✅ Pastikan URL React sesuai
    'allowed_origins' => [
        'http://localhost:5173',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    // ✅ Ini penting agar cookie/token Sanctum bisa dikirim
    'supports_credentials' => true,

];
