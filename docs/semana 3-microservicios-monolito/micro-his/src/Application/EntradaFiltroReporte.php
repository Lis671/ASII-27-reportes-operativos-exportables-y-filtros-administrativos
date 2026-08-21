<?php

declare(strict_types=1);

namespace MicroHIS\Application;

/**
 * DTO de entrada de la Application. Es el punto de traducción entre
 * lo que llega de Presentation (strings de CLI o de HTTP) y lo que
 * el Dominio necesita (tipos ya construidos). Aquí no hay
 * validación de negocio, solo transporte de datos.
 */
final class EntradaFiltroReporte
{
    public function __construct(
        public readonly ?\DateTimeImmutable $fechaInicio,
        public readonly ?\DateTimeImmutable $fechaFin,
        public readonly ?string $departamento,
        public readonly ?string $estado,
        public readonly ?string $tipoSolicitud,
        public readonly string $formato,
    ) {
    }
}
