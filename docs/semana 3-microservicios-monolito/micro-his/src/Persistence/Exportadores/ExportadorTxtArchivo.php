<?php

declare(strict_types=1);

namespace MicroHIS\Persistence\Exportadores;

use MicroHIS\Domain\ExportadorReporte;
use MicroHIS\Domain\FormatoExportacion;

/**
 * Implementación del puerto ExportadorReporte para el formato TXT
 * (tabulado, ancho fijo). Se eligió TXT como segundo formato —junto
 * a CSV— porque ambos se generan con funciones nativas de PHP, sin
 * depender de ninguna librería externa ni framework, cumpliendo el
 * requisito de "PHP 8.2+ vanilla".
 */
final class ExportadorTxtArchivo implements ExportadorReporte
{
    public function __construct(private readonly string $directorioDestino)
    {
    }

    public function formato(): FormatoExportacion
    {
        return FormatoExportacion::desde('txt');
    }

    public function exportar(array $resultados): string
    {
        $ruta = rtrim($this->directorioDestino, '/') . '/reporte_' . date('Ymd_His') . '.txt';

        $lineas = [str_pad('FOLIO', 12) . str_pad('DEPARTAMENTO', 18) . str_pad('ESTADO', 12)
            . str_pad('FECHA', 12) . 'TIPO'];

        foreach ($resultados as $solicitud) {
            $lineas[] = str_pad($solicitud->folio, 12)
                . str_pad($solicitud->departamento, 18)
                . str_pad($solicitud->estado, 12)
                . str_pad($solicitud->fechaSolicitud->format('Y-m-d'), 12)
                . $solicitud->tipoSolicitud;
        }

        if (file_put_contents($ruta, implode(PHP_EOL, $lineas) . PHP_EOL) === false) {
            throw new \RuntimeException("No fue posible crear el archivo de exportación: {$ruta}");
        }

        return $ruta;
    }
}
