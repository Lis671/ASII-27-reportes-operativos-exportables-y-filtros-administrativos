<?php

declare(strict_types=1);

namespace MicroHIS\Persistence\Exportadores;

use MicroHIS\Domain\ExportadorReporte;
use MicroHIS\Domain\FormatoExportacion;

/**
 * Implementación del puerto ExportadorReporte para el formato CSV.
 * Vive en Persistence porque su responsabilidad es escribir en un
 * medio externo (el sistema de archivos), igual que el repositorio
 * PDO escribe/lee en la base de datos.
 */
final class ExportadorCsvArchivo implements ExportadorReporte
{
    public function __construct(private readonly string $directorioDestino)
    {
    }

    public function formato(): FormatoExportacion
    {
        return FormatoExportacion::desde('csv');
    }

    public function exportar(array $resultados): string
    {
        $ruta = rtrim($this->directorioDestino, '/') . '/reporte_' . date('Ymd_His') . '.csv';

        $manejador = fopen($ruta, 'w');
        if ($manejador === false) {
            throw new \RuntimeException("No fue posible crear el archivo de exportación: {$ruta}");
        }

        fputcsv($manejador, ['folio', 'departamento', 'estado', 'fecha_solicitud', 'tipo_solicitud']);
        foreach ($resultados as $solicitud) {
            fputcsv($manejador, [
                $solicitud->folio,
                $solicitud->departamento,
                $solicitud->estado,
                $solicitud->fechaSolicitud->format('Y-m-d'),
                $solicitud->tipoSolicitud,
            ]);
        }
        fclose($manejador);

        return $ruta;
    }
}
