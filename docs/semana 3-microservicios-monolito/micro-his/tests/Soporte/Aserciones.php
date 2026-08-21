<?php

declare(strict_types=1);

namespace MicroHIS\Tests\Soporte;

/**
 * Aserciones mínimas para las pruebas del Micro-HIS.
 *
 * Se implementa a mano (sin PHPUnit ni ningún otro framework de
 * pruebas) para mantener el proyecto completo — incluidas las
 * pruebas— como PHP 8.2+ vanilla, ejecutable con un único comando
 * `php` y sin necesidad de Composer ni de conexión a internet.
 */
final class Aserciones
{
    public static function assertTrue(bool $condicion, string $mensaje): void
    {
        if (!$condicion) {
            throw new \RuntimeException("Falló: {$mensaje}");
        }
    }

    public static function assertEquals(mixed $esperado, mixed $real, string $mensaje): void
    {
        if ($esperado !== $real) {
            $esperadoTxt = is_scalar($esperado) ? (string) $esperado : print_r($esperado, true);
            $realTxt = is_scalar($real) ? (string) $real : print_r($real, true);
            throw new \RuntimeException(
                "Falló: {$mensaje}. Esperado: [{$esperadoTxt}] Real: [{$realTxt}]"
            );
        }
    }

    public static function assertLanza(string $claseExcepcion, callable $accion, string $mensaje): void
    {
        try {
            $accion();
        } catch (\Throwable $e) {
            if ($e instanceof $claseExcepcion) {
                return;
            }
            throw new \RuntimeException(
                "Falló: {$mensaje}. Se lanzó " . get_class($e) . " en vez de {$claseExcepcion}."
            );
        }

        throw new \RuntimeException("Falló: {$mensaje}. No se lanzó ninguna excepción (se esperaba {$claseExcepcion}).");
    }
}
