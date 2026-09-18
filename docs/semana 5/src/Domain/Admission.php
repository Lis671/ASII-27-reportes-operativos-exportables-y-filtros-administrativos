<?php

declare(strict_types=1);

namespace Asii27\Domain;

/**
 * Entidad de dominio reutilizable: representa una admision del HIS.
 * La usan el caso de uso y todos los adaptadores de AdmissionRepository.
 */
final class Admission
{
    public function __construct(
        private readonly int $id,
        private readonly int $tenantId,
        private readonly string $paciente,
        private readonly string $servicio,
        private readonly string $ingreso,
        private readonly ?string $egreso,
    ) {
    }

    public function id(): int
    {
        return $this->id;
    }

    public function tenantId(): int
    {
        return $this->tenantId;
    }

    public function paciente(): string
    {
        return $this->paciente;
    }

    public function servicio(): string
    {
        return $this->servicio;
    }

    public function ingreso(): string
    {
        return $this->ingreso;
    }

    public function egreso(): ?string
    {
        return $this->egreso;
    }

    public function estado(): string
    {
        return $this->egreso !== null ? 'Egresado' : 'Internado';
    }
}