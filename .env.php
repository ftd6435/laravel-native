<?php // .env.php
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'rest_blog',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'base_url' => 'http://localhost',
        'upload_dir' => __DIR__ . '/storage/uploads',
        'upload_base_url' => '/uploads', // served from public via alias or symlink
        'jwt_secret' => 'CHANGE_ME_SUPER_SECRET',
        'jwt_ttl' => 60 * 60 * 24, // 1 day
        'debug' => true,
    ]
];