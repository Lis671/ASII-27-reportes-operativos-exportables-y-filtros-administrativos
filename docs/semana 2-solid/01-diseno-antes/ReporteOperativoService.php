<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

/**
 * DISEÑO "ANTES" — Semana 2 (OCP)
 * Módulo: Reportes operativos exportables y filtros administrativos
 * Proceso: Filtrado y exportación reproducible de un reporte operativo
 *
 * Datos ficticios de ejemplo (tabla: solicitudes_administrativas)
 * id | folio | departamento | estado | fecha_solicitud
 *
 * PROBLEMA DE DISEÑO:
 * Esta clase concentra en un único método TODA la lógica de filtrado
 * (una condición if por cada filtro administrativo) y TODA la lógica
 * de exportación (un if/elseif por cada formato soportado).
 *
 * Cada vez que el módulo necesita:
 *   - un nuevo filtro administrativo (ej. por tipo de solicitud), o
 *   - un nuevo formato de exportación (ej. Excel),
 * es obligatorio ABRIR y MODIFICAR esta clase, tocando código que ya
 * fue probado y que funciona en producción para los demás filtros y
 * formatos. Esto viola el Principio de Abierto/Cerrado (OCP): la
 * clase no está "cerrada a modificación" y cualquier cambio nuevo
 * arrastra el riesgo de romper filtros o exportaciones existentes.
 */
class ReporteOperativoService
{
    public function generar(array $filtros, string $formato): string
    {
        $query = DB::table('solicitudes_administrativas');

        // --- Filtrado: cada filtro administrativo nuevo obliga a
        // ---           agregar otro "if" dentro de este mismo método.
        if (isset($filtros['fecha_inicio'], $filtros['fecha_fin'])) {
            $query->whereBetween('fecha_solicitud', [
                $filtros['fecha_inicio'],
                $filtros['fecha_fin'],
            ]);
        }

        if (isset($filtros['departamento'])) {
            $query->where('departamento', $filtros['departamento']);
        }

        if (isset($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }

        // Si mañana se pide filtrar también por "tipo_solicitud",
        // hay que volver a editar este método (y sus pruebas).

        $resultados = collect($query->orderBy('fecha_solicitud')->get());

        // --- Exportación: cada formato nuevo obliga a agregar otra
        // ---              rama "elseif" dentro de este mismo método.
        if ($formato === 'csv') {
            return $this->exportarCsv($resultados);
        } elseif ($formato === 'pdf') {
            return $this->exportarPdf($resultados);
        }

        // Si mañana se pide exportar a Excel, hay que volver a editar
        // este método (y arriesgar los formatos csv/pdf ya probados).
        throw new \InvalidArgumentException("Formato de exportación no soportado: {$formato}");
    }

    private function exportarCsv(Collection $resultados): string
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

    private function exportarPdf(Collection $resultados): string
    {
        // Generación simplificada con fines ilustrativos.
        $ruta = storage_path('app/reportes/reporte_' . now()->format('Ymd_His') . '.pdf');
        \PDF::loadView('reportes.operativo-pdf', ['resultados' => $resultados])->save($ruta);

        return $ruta;
    }
}
