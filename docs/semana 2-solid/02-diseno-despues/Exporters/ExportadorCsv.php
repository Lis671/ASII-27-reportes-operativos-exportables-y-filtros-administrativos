<?php

namespace App\Exporters;

use App\Contracts\ExportadorReporte;
use Illuminate\Support\Collection;

/**
 * Exportador concreto: CSV.
 */
class ExportadorCsv implements ExportadorReporte
{
    public function formato(): string
    {
        return 'csv';
    }

    public function exportar(Collection $resultados): string
    {
        $ruta = storage_path('app/reportes/reporte_' . now()->format('Ymd_His') . '.csv');

        $handle = fopen($ruta, 'w');
        fputcsv($handle, ['folio', 'departamento', 'estado', 'fecha_solicitud']);
        foreach ($resultados as $fila) {
            fputcsv($handle, [
                $fila->folio,
                $fila->departamento,
                $fila->estado,
                $fila->fecha_solicitud,
            ]);
        }
        fclose($handle);

        return $ruta;
    }
}
