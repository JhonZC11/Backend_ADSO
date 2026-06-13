<?php


return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],  // Aplica a rutas de API como /api/productos
    'allowed_methods' => ['*'],  // Permite todos los métodos (GET, POST, etc.)
    'allowed_origins' => ['*'],  // Origen de tu frontend
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],  // Permite todos los encabezados
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];