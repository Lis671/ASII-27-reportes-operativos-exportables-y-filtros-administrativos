<?php

namespace App\Filters;

use App\Contracts\FiltroReporte;
use Illuminate\Database\Query\Builder;

/**
 * EVIDENCIA DE EXTENSIÓN (OCP) — Semana 2.
 *
 * Este filtro se agregó DESPUÉS de construido el diseño, únicamente:
 *   1) creando esta clase que implementa FiltroReporte, y
 *   2) registrándola con una etiqueta en el ServiceProvider.
 *
 * No fue necesario abrir ni modificar ReporteOperativoService.php ni
 * ningún otro filtro existente (FiltroPorRangoFecha, FiltroPorDepartamento,
 * FiltroPorEstado) para que este nuevo filtro funcione.
 */
class FiltroPorTipoSolicitud implements FiltroReporte
{
    public function aplica(string $clave): bool
    {
        return $clave === 'tipo_solicitud';
    }

    public function aplicar(Builder $query, mixed $valor): Builder
    {
        return $query->where('tipo_solicitud', $valor);
    }
}
