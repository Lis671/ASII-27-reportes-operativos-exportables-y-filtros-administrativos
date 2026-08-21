<?php

declare(strict_types=1);

namespace MicroHIS\Persistence\PDO;

/**
 * Construye la conexión PDO a partir de configuración externa
 * (nunca hardcodeada en el código fuente — ver config/config.php).
 *
 * Se usa SQLite por simplicidad y portabilidad (no requiere un
 * servidor de base de datos aparte para ejecutar la actividad),
 * pero el resto de la capa Persistence solo depende de la interfaz
 * estándar \PDO, por lo que cambiar a MySQL/PostgreSQL implica
 * únicamente cambiar el DSN en la configuración.
 */
final class ConexionPDO
{
    public static function crear(array $config): \PDO
    {
        $dsn = $config['db_dsn'] ?? throw new \InvalidArgumentException('Falta db_dsn en la configuración.');

        $pdo = new \PDO($dsn, $config['db_usuario'] ?? null, $config['db_password'] ?? null, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);

        if (str_starts_with($dsn, 'sqlite:')) {
            $pdo->exec('PRAGMA foreign_keys = ON;');
        }

        return $pdo;
    }
}
