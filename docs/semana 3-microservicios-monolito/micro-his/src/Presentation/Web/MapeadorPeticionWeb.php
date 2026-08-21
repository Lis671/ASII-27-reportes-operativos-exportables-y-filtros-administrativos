<?php

declare(strict_types=1);

namespace MicroHIS\Presentation\Web;

use MicroHIS\Application\EntradaFiltroReporte;

/**
 * Presentation (Web): traduce las variables superglobales de PHP
 * ($_GET) al DTO de entrada de la Application. Aislar esta
 * traducción en una clase (en vez de hacerla inline en
 * public/index.php) permite probarla sin levantar un servidor HTTP.
 */
final class MapeadorPeticionWeb
{
    /**
     * @param array<string, string> $parametrosGet
     */
    public function aEntradaFiltroReporte(array $parametrosGet): EntradaFiltroReporte
    {
        return new EntradaFiltroReporte(
            fechaInicio: $this->fechaONull($parametrosGet['fecha_inicio'] ?? null),
            fechaFin: $this->fechaONull($parametrosGet['fecha_fin'] ?? null),
            departamento: $parametrosGet['departamento'] ?? null,
            estado: $parametrosGet['estado'] ?? null,
            tipoSolicitud: $parametrosGet['tipo_solicitud'] ?? null,
            formato: $parametrosGet['formato'] ?? 'csv',
        );
    }

    private function fechaONull(?string $valor): ?\DateTimeImmutable
    {
        return $valor === null || $valor === '' ? null : new \DateTimeImmutable($valor);
    }
}
