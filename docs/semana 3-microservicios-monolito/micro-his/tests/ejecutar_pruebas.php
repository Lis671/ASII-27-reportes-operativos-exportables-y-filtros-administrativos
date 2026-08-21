<?php

declare(strict_types=1);

/**
 * Runner de pruebas del Micro-HIS — 100% PHP 8.2+ vanilla, sin
 * PHPUnit ni ningún otro framework de pruebas.
 *
 * Descubre todas las clases *Test.php bajo tests/Domain y
 * tests/Application, ejecuta cada método público prefijado con
 * "prueba_" y reporta un resumen de aprobadas/fallidas por consola,
 * terminando con código de salida distinto de 0 si algo falló (para
 * poder usarse en un pipeline).
 *
 * Uso: php tests/ejecutar_pruebas.php
 */

require __DIR__ . '/../bootstrap.php';

spl_autoload_register(function (string $clase): void {
    $prefijo = 'MicroHIS\\Tests\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }
    $rutaRelativa = substr($clase, strlen($prefijo));
    $rutaArchivo = __DIR__ . '/' . str_replace('\\', '/', $rutaRelativa) . '.php';
    if (is_file($rutaArchivo)) {
        require $rutaArchivo;
    }
});

function microhis_descubrir_clases_de_prueba(string $directorio): array
{
    $clases = [];
    $iterador = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directorio));

    foreach ($iterador as $archivo) {
        if ($archivo->isFile() && str_ends_with($archivo->getFilename(), 'Test.php')) {
            $rutaRelativa = str_replace([__DIR__ . '/', '.php'], '', $archivo->getPathname());
            $clases[] = 'MicroHIS\\Tests\\' . str_replace('/', '\\', $rutaRelativa);
        }
    }

    sort($clases);

    return $clases;
}

$totalPruebas = 0;
$totalFallidas = 0;
$fallas = [];

foreach (['Domain', 'Application'] as $carpeta) {
    foreach (microhis_descubrir_clases_de_prueba(__DIR__ . '/' . $carpeta) as $clase) {
        $instancia = new $clase();

        foreach (get_class_methods($instancia) as $metodo) {
            if (!str_starts_with($metodo, 'prueba_')) {
                continue;
            }

            $totalPruebas++;
            $nombreCompleto = "{$clase}::{$metodo}";

            try {
                $instancia->$metodo();
                fwrite(STDOUT, "  [OK] {$nombreCompleto}" . PHP_EOL);
            } catch (\Throwable $e) {
                $totalFallidas++;
                $fallas[] = "{$nombreCompleto}: {$e->getMessage()}";
                fwrite(STDOUT, "  [FALLÓ] {$nombreCompleto}" . PHP_EOL);
            }
        }
    }
}

fwrite(STDOUT, PHP_EOL . "Resumen: " . ($totalPruebas - $totalFallidas) . "/{$totalPruebas} pruebas pasaron." . PHP_EOL);

if ($fallas !== []) {
    fwrite(STDOUT, PHP_EOL . "Detalle de fallas:" . PHP_EOL);
    foreach ($fallas as $falla) {
        fwrite(STDOUT, "  - {$falla}" . PHP_EOL);
    }
    exit(1);
}

exit(0);
