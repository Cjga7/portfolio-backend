<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    
    'allowed_methods' => ['*'],
    
    'allowed_origins' => [
        'https://portfolio-frontend-delta-ochre.vercel.app',
        'https://portfolio-frontend-git-main-cjga7s-projects.vercel.app',
        'https://portfolio-frontend-hy1zknwdu-cjga7s-projects.vercel.app',
    ],
    
    'allowed_origins_patterns' => [],
    
    'allowed_headers' => ['*'],
    
    'exposed_headers' => [],
    
    'max_age' => 0,
    
    'supports_credentials' => true,
];