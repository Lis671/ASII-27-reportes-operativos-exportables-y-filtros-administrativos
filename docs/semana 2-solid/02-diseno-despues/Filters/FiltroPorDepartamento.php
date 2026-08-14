<?php

namespace App\Filters;

use App\Contracts\FiltroReporte;
use Illuminate\Database\Query\Builder;

/**
 * Filtro concreto: departamento administrativo.
 */
class FiltroPorDepartamento implements FiltroReporte
{
    public function aplica(string $clave): bool
    {
        return $clave === 'departamento';
    }

    public function aplicar(Builder $query, mixed $valor): Builder
    {
        return $query->where('departamento', $valor);
    }
}
