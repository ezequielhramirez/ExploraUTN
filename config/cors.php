<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Solo se exponen los endpoints de /api/v1 vía CORS, y solo al origen
    | configurado en FRONTEND_URL (por defecto, el propio APP_URL). Antes
    | un middleware custom (ApiMiddleware) abría "Access-Control-Allow-Origin: *"
    | a cualquier sitio; eso se reemplaza por esta configuración explícita.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [env('FRONTEND_URL', env('APP_URL', 'http://localhost'))],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
