<?php

declare(strict_types=1);

/**
 * Presentation (CLI).
 *
 * Traduce argumentos de línea de comandos a un EntradaFiltroReporte
 * y muestra el resultado o el error en un formato legible para
 * consola. No contiene ninguna regla de negocio: solo parsea texto
 * y presenta resultados/errores.
 *
 * Uso:
 *   php bin/exportar_reporte.php --formato=csv --departamento=Compras
 *   php bin/exportar_reporte.php --formato=txt --fecha_inicio=2026-01-01 --fecha_fin=2026-01-31
 */

require __DIR__ . '/../bootstrap.php';

use MicroHIS\Application\EntradaFiltroReporte;
use MicroHIS\Domain\Excepciones\ErrorPersistenciaException;
use MicroHIS\Domain\Excepciones\FormatoNoSoportadoException;
use MicroHIS\Domain\Excepciones\RangoFechaInvalidoException;
use MicroHIS\Presentation\Cli\PresentadorResultadoCli;

function microhis_leer_argumentos(array $argv): array
{
    $opciones = [];
    foreach (array_slice($argv, 1) as $argumento) {
        if (str_starts_with($argumento, '--') && str_contains($argumento, '=')) {
            [$clave, $valor] = explode('=', substr($argumento, 2), 2);
            $opciones[$clave] = $valor;
        }
    }

    return $opciones;
}

function microhis_fecha_o_null(?string $valor): ?\DateTimeImmutable
{
    return $valor === null || $valor === '' ? null : new \DateTimeImmutable($valor);
}

$opciones = microhis_leer_argumentos($argv);

$entrada = new EntradaFiltroReporte(
    fechaInicio: microhis_fecha_o_null($opciones['fecha_inicio'] ?? null),
    fechaFin: microhis_fecha_o_null($opciones['fecha_fin'] ?? null),
    departamento: $opciones['departamento'] ?? null,
    estado: $opciones['estado'] ?? null,
    tipoSolicitud: $opciones['tipo_solicitud'] ?? null,
    formato: $opciones['formato'] ?? 'csv',
);

$casoDeUso = microhis_construir_caso_de_uso();
$presentador = new PresentadorResultadoCli();

try {
    $resultado = $casoDeUso->ejecutar($entrada);

    fwrite(STDOUT, $presentador->exito($resultado));
    exit(0);
} catch (RangoFechaInvalidoException|FormatoNoSoportadoException $e) {
    // Errores de REGLA DE DOMINIO: se muestran tal cual, son
    // comprensibles para quien opera el reporte.
    fwrite(STDERR, $presentador->error($e->getMessage()));
    exit(1);
} catch (ErrorPersistenciaException $e) {
    // Error de PERSISTENCIA: se muestra un mensaje genérico al
    // usuario y el detalle técnico queda solo en el log del proceso
    // (no se filtra información de la base de datos al usuario final).
    fwrite(STDERR, $presentador->error('No fue posible generar el reporte. Intente nuevamente más tarde.'));
    error_log('[MicroHIS] ErrorPersistenciaException: ' . $e->getMessage());
    exit(2);
}
