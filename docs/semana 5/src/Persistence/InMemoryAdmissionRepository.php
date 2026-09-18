<?php

declare(strict_types=1);

namespace Asii27\Persistence;

use Asii27\Domain\Admission;
use Asii27\Domain\AdmissionRepository;
use Asii27\Domain\Exceptions\DomainRuleViolation;
use Asii27\Domain\RangoFechas;

/**
 * Adaptador sin base de datos: implementa el mismo contrato que el adaptador
 * PDO. Sirve para pruebas, demos offline y para desacoplar el modulo del
 * repositorio de datos compartido.
 */
final class InMemoryAdmissionRepository implements AdmissionRepository
{
    /** @param list<Admission> $admisiones */
    public function __construct(private readonly array $admisiones)
    {
    }

    public function admisionesEnRango(RangoFechas $rango, int $tenantId): array
    {
        if ($tenantId <= 0) {
            throw new DomainRuleViolation('El tenant indicado no es valido.', 'TENANT_INVALIDO');
        }

        $desde = $rango->desde()->format('Y-m-d H:i:s');
        $hasta = $rango->hasta()->format('Y-m-d H:i:s');

        $resultado = array_values(array_filter(
            $this->admisiones,
            static fn (Admission $admision): bool => $admision->tenantId() === $tenantId
                && $admision->ingreso() >= $desde
                && $admision->ingreso() <= $hasta,
        ));

        usort(
            $resultado,
            static fn (Admission $a, Admission $b): int => [$a->ingreso(), $a->id()] <=> [$b->ingreso(), $b->id()],
        );

        return $resultado;
    }
}