<?php

declare(strict_types=1);

namespace MicroHIS\Tests\Domain;

use MicroHIS\Domain\CriteriosFiltro;
use MicroHIS\Domain\Excepciones\FormatoNoSoportadoException;
use MicroHIS\Domain\Excepciones\RangoFechaInvalidoException;
use MicroHIS\Domain\FormatoExportacion;
use MicroHIS\Tests\Soporte\Aserciones;

/**
 * Pruebas de REGLA DE DOMINIO (requisito técnico de la actividad).
 */
final class CriteriosFiltroTest
{
    public function prueba_acepta_rango_de_fecha_coherente(): void
    {
        $criterios = CriteriosFiltro::crear(
            new \DateTimeImmutable('2026-01-01'),
            new \DateTimeImmutable('2026-01-31'),
            null,
            null,
            null,
        );

        Aserciones::assertTrue($criterios->tieneRangoFecha(), 'debe reconocer que tiene rango de fecha');
    }

    public function prueba_rechaza_rango_de_fecha_invertido(): void
    {
        Aserciones::assertLanza(
            RangoFechaInvalidoException::class,
            fn () => CriteriosFiltro::crear(
                new \DateTimeImmutable('2026-02-01'),
                new \DateTimeImmutable('2026-01-01'), // fecha_fin ANTES de fecha_inicio
                null,
                null,
                null,
            ),
            'fecha_inicio posterior a fecha_fin debe rechazarse como regla de dominio',
        );
    }

    public function prueba_acepta_formato_soportado(): void
    {
        $formato = FormatoExportacion::desde('CSV');

        Aserciones::assertEquals('csv', $formato->valor, 'debe normalizar el formato a minúsculas');
    }

    public function prueba_rechaza_formato_no_soportado(): void
    {
        Aserciones::assertLanza(
            FormatoNoSoportadoException::class,
            fn () => FormatoExportacion::desde('docx'),
            'un formato fuera del catálogo (docx) debe rechazarse como regla de dominio',
        );
    }
}
