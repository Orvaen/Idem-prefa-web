<?php
require __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$env = parse_ini_file(__DIR__ . '/.env');

$capsule = new Capsule;
$capsule->addConnection([
    'driver'   => 'pgsql',
    'host'     => 'db',
    'database' => 'idem',
    'username' => 'idem',
    'password' => $env['POSTGRES_PASSWORD'],
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();