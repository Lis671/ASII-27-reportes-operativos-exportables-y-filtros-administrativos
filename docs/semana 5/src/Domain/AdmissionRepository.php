<?php

declare(strict_types=1);

namespace Asii27\Domain;

/**
 * Limite de dominio: contrato de acceso al repositorio de datos compartido
 * del HIS. Persistence provee adaptadores (PDO / InMemory) sin que el caso
 * de uso ni el controlador conozcan la tecnologia.
 */
interface AdmissionRepository
{
    /** @return list<Admission> */
    public function admisionesEnRango(RangoFechas $rango, int $tenantId): array;
}