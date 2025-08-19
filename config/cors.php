<?php

return [
  'paths' => ['api/*', 'sanctum/csrf-cookie'],
  'allowed_methods' => ['*'],
  'allowed_origins' => [
      'http://localhost:8000',  // <–– adicione
      'http://127.0.0.1:8000',  // se você também acessar via 127.0.0.1
      'http://localhost:5173',  // dev server do Vite, se usar HMR
      'http://localhost:5174',
  ],
  'allowed_origins_patterns' => [],
  'allowed_headers' => ['*'],
  'exposed_headers' => [],
  'max_age' => 0,
  'supports_credentials' => true,
];
