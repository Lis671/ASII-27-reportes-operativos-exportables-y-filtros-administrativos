<?php

namespace App\Filters;

use App\Contracts\FiltroReporte;
use Illuminate\Database\Query\Builder;

/**
 * Filtro concreto: estado de la solicitud administrativa.
 */
class FiltroPorEstado implements FiltroReporte
{
    public function aplica(string $clave): bool
    {
        return $clave === 'estado';
    }

    public function aplicar(Builder $query, mixed $valor): Builder
    {
        return $query->where('estado', $valor);
    }
}
