<?php

declare(strict_types=1);

namespace Asii27\Persistence;

use PDO;

final class SqliteConnection
{
    /** @param array{driver: string, sqlite_path: string} $config */
    public static function crear(array $config): PDO
    {
        $pdo = new PDO('sqlite:' . $config['sqlite_path'], null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');

        return $pdo;
    }
}