<?php

declare(strict_types=1);

use Asii27\Persistence\SqliteConnection;

require_once dirname(__DIR__) . '/bootstrap.php';

$configActual = __DIR__ . '/../config/database.php';
if (!is_file($configActual)) {
    copy(__DIR__ . '/../config/database.example.php', $configActual);
}

$config = config_micro_his();
$ruta = $config['sqlite_path'];

if (is_file($ruta)) {
    unlink($ruta);
}

$pdo = SqliteConnection::crear($config);
$pdo->exec(file_get_contents(dirname(__DIR__) . '/database/schema.sql'));
$pdo->exec(file_get_contents(dirname(__DIR__) . '/database/seed.sql'));

echo "Base de prueba inicializada: {$ruta}\n";