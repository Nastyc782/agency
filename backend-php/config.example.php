<?php

// Copy this file to config.php and adjust values to your environment.

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'dma_db',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'jwt' => [
        // Change this to a long, random secret string
        'secret' => 'change_this_secret_key',
        'algo'   => 'HS256',
        'ttl'    => 60 * 60 * 24, // 24 hours
    ],
];




