<?php

declare(strict_types=1);

namespace MicroHIS\Domain;

/**
 * Entidad de dominio. Representa una solicitud administrativa
 * ficticia (sin datos clínicos ni identificables) sobre la que se
 * construye el reporte operativo.
 */
final class SolicitudAdministrativa
{
    public function __construct(
        public readonly int $id,
        public readonly string $folio,
        public readonly string $departamento,
        public readonly string $estado,
        public readonly \DateTimeImmutable $fechaSolicitud,
        public readonly string $tipoSolicitud,
    ) {
    }
}
