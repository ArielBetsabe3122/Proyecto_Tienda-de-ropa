<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Configuracion CORS para que el frontend Vue pueda llamar a esta API
    |--------------------------------------------------------------------------
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Permitimos peticiones desde el Vue corriendo en estos puertos
    'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://localhost:4173',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Importante: true para que cookies/Sanctum funcionen
    'supports_credentials' => true,

];
