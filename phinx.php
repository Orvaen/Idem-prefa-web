<?php

$env = parse_ini_file(__DIR__ . '/.env');

return [
    'paths' => [
        'migrations' => 'db/migrations',
        'seeds' => 'db/seed'
    ],
    'environments' => [
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'pgsql',
            'host'    => 'localhost',
            'name'    => 'idem',
            'user'    => 'idem',
            'pass'    => $env['POSTGRES_PASSWORD'],
            'port'    => 5432,
            
        ],
    ],
];