<?php
// config.php
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3308',
        'socket' => '/var/run/mysql8-container/mysqld.sock',
        'name' => 'zhoglikov2',
        'user' => 'zhoglikov2',
        'pass' => 'Test123!',
        'charset' => 'utf8mb4',
    ],
    'cors' => [
        'allowed_origin' => '*',
    ],
];