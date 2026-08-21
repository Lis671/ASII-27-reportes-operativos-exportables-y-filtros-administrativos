<?php

declare(strict_types=1);

/**
 * Configuración fuera del código fuente.
 *
 * No hay ninguna credencial ni ruta hardcodeada en las clases de
 * Domain/Application/Persistence: todo se lee aquí, a partir de:
 *   1) variables de entorno reales (getenv), o
 *   2) un archivo .env (formato INI simple) que NO se versiona
 *      (ver .env.example, que sí se versiona como plantilla).
 *
 * @return array<string, string>
 */
return (function (): array {
    $raiz = dirname(__DIR__);
    $rutaEnv = $raiz . '/.env';

    $valoresEnv = is_file($rutaEnv) ? parse_ini_file($rutaEnv) : [];
    $valoresEnv = $valoresEnv === false ? [] : $valoresEnv;

    $leer = static function (string $clave, string $porDefecto) use ($valoresEnv): string {
        $valorEntorno = getenv($clave);
        if ($valorEntorno !== false && $valorEntorno !== '') {
            return $valorEntorno;
        }

        return $valoresEnv[$clave] ?? $porDefecto;
    };

    $raizStorage = $raiz . '/storage';

    return [
        'db_dsn'      => $leer('MICROHIS_DB_DSN', 'sqlite:' . $raizStorage . '/bd/microhis.sqlite'),
        'db_usuario'  => $leer('MICROHIS_DB_USUARIO', ''),
        'db_password' => $leer('MICROHIS_DB_PASSWORD', ''),
        'dir_reportes' => $leer('MICROHIS_DIR_REPORTES', $raizStorage . '/reportes'),
    ];
})();
