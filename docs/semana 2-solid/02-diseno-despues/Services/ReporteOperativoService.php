<?php

namespace App\Services;

use App\Contracts\ExportadorReporte;
use App\Contracts\FiltroReporte;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

/**
 * DISEÑO "DESPUÉS" — Semana 2 (OCP)
 * Módulo: Reportes operativos exportables y filtros administrativos
 * Proceso: Filtrado y exportación reproducible de un reporte operativo
 *
 * Este orquestador queda CERRADO A MODIFICACIÓN: no vuelve a
 * cambiarse cuando se agrega un filtro administrativo o un formato
 * de exportación nuevo. Solo depende de las abstracciones
 * FiltroReporte y ExportadorReporte (DIP), lo que permite que el
 * catálogo de filtros y exportadores quede ABIERTO A EXTENSIÓN
 * mediante nuevas clases registradas en el contenedor de servicios.
 *
 * La reproducibilidad del reporte se conserva: los mismos criterios
 * de filtrado aplicados sobre los mismos datos producen siempre el
 * mismo conjunto de resultados y, por lo tanto, el mismo contenido
 * exportado (ver RF-05 en requisitos-y-criterios.md).
 */
class ReporteOperativoService
{
    /**
     * @param iterable<FiltroReporte> $filtros Filtros administrativos registrados
     * @param iterable<ExportadorReporte> $exportadores Exportadores registrados
     */
    public function __construct(
        private readonly iterable $filtros,
        private readonly iterable $exportadores,
    ) {
    }

    /**
     * Filtra el reporte operativo y lo exporta en el formato solicitado.
     *
     * @param  array<string, mixed>  $criterios  ej. ['departamento' => 'Compras', 'estado' => 'aprobado']
     * @return string Ruta absoluta del archivo exportado
     */
    public function generar(Builder $query, array $criterios, string $formato): string
    {
        $query = $this->aplicarFiltros($query, $criterios);

        $resultados = collect($query->orderBy('fecha_solicitud')->get());

        return $this->resolverExportador($formato)->exportar($resultados);
    }

    private function aplicarFiltros(Builder $query, array $criterios): Builder
    {
        foreach ($criterios as $clave => $valor) {
            foreach ($this->filtros as $filtro) {
                if ($filtro->aplica($clave)) {
                    $query = $filtro->aplicar($query, $valor);
                }
            }
        }

        return $query;
    }

    private function resolverExportador(string $formato): ExportadorReporte
    {
        foreach ($this->exportadores as $exportador) {
            if ($exportador->formato() === $formato) {
                return $exportador;
            }
        }

        throw new \InvalidArgumentException("Formato de exportación no soportado: {$formato}");
    }
}
