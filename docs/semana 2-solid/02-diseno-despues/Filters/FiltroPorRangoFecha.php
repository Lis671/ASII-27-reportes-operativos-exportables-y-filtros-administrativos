<?php

namespace App\Filters;

use App\Contracts\FiltroReporte;
use Illuminate\Database\Query\Builder;

/**
 * Filtro concreto: rango de fecha de solicitud.
 * Extiende el comportamiento de filtrado sin tocar el orquestador.
 */
class FiltroPorRangoFecha implements FiltroReporte
{
    public function aplica(string $clave): bool
    {
        return $clave === 'rango_fecha';
    }

    public function aplicar(Builder $query, mixed $valor): Builder
    {
        [$inicio, $fin] = $valor;

        return $query->whereBetween('fecha_solicitud', [$inicio, $fin]);
    }
}
