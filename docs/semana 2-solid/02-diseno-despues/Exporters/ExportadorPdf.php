<?php

namespace App\Exporters;

use App\Contracts\ExportadorReporte;
use Illuminate\Support\Collection;

/**
 * Exportador concreto: PDF.
 */
class ExportadorPdf implements ExportadorReporte
{
    public function formato(): string
    {
        return 'pdf';
    }

    public function exportar(Collection $resultados): string
    {
        $ruta = storage_path('app/reportes/reporte_' . now()->format('Ymd_His') . '.pdf');

        \PDF::loadView('reportes.operativo-pdf', ['resultados' => $resultados])->save($ruta);

        return $ruta;
    }
}
