<?php

namespace App\Contracts;

use Illuminate\Database\Query\Builder;

/**
 * Abstracción de la que dependen tanto el orquestador (alto nivel)
 * como cada filtro concreto (bajo nivel) — DIP como soporte de OCP.
 *
 * Cualquier filtro administrativo nuevo se agrega implementando esta
 * interfaz, SIN modificar el orquestador ni los filtros existentes.
 */
interface FiltroReporte
{
    /**
     * Indica si este filtro es responsable de procesar la clave de
     * criterio recibida (ej. "departamento", "estado").
     */
    public function aplica(string $clave): bool;

    /**
     * Aplica la condición correspondiente sobre el query, sin alterar
     * las condiciones que ya hayan aplicado otros filtros.
     */
    public function aplicar(Builder $query, mixed $valor): Builder;
}
