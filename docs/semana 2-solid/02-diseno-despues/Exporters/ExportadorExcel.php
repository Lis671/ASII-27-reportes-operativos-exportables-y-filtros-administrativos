<?php

namespace App\Exporters;

use App\Contracts\ExportadorReporte;
use App\Exports\ReporteOperativoExport;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

/**
 * EVIDENCIA DE EXTENSIÓN (OCP) — Semana 2.
 *
 * Formato de exportación agregado DESPUÉS de construido el diseño,
 * únicamente:
 *   1) creando esta clase que implementa ExportadorReporte, y
 *   2) registrándola con una etiqueta en el ServiceProvider.
 *
 * No fue necesario abrir ni modificar ReporteOperativoService.php ni
 * los exportadores existentes (ExportadorCsv, ExportadorPdf).
 */
class ExportadorExcel implements ExportadorReporte
{
    public function formato(): string
    {
        return 'xlsx';
    }

    public function exportar(Collection $resultados): string
    {
        $ruta = storage_path('app/reportes/reporte_' . now()->format('Ymd_His') . '.xlsx');

        Excel::store(new ReporteOperativoExport($resultados), $ruta);

        return $ruta;
    }
}
