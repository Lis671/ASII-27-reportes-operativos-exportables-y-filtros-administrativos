<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

/**
 * Abstracción de la que dependen tanto el orquestador (alto nivel)
 * como cada exportador concreto (bajo nivel) — DIP como soporte de OCP.
 *
 * Un formato de exportación nuevo (ej. Excel) se agrega implementando
 * esta interfaz, SIN modificar el orquestador ni los exportadores
 * existentes (csv, pdf).
 */
interface ExportadorReporte
{
    /** Identificador del formato que resuelve este exportador (csv, pdf, xlsx...). */
    public function formato(): string;

    /**
     * Genera el archivo exportado a partir de los resultados ya
     * filtrados y devuelve la ruta absoluta del archivo generado.
     */
    public function exportar(Collection $resultados): string;
}
