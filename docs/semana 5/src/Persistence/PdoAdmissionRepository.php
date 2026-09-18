<?php

declare(strict_types=1);

namespace Asii27\Persistence;

use Asii27\Domain\Admission;
use Asii27\Domain\AdmissionRepository;
use Asii27\Domain\Exceptions\DomainRuleViolation;
use Asii27\Domain\RangoFechas;
use Asii27\Persistence\Exceptions\PersistenceError;
use PDO;
use Throwable;

final class PdoAdmissionRepository implements AdmissionRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function admisionesEnRango(RangoFechas $rango, int $tenantId): array
    {
        if ($tenantId <= 0) {
            throw new DomainRuleViolation('El tenant indicado no es valido.', 'TENANT_INVALIDO');
        }

        $sql = <<<SQL
            SELECT id, tenant_id, paciente, servicio, admitted_at, discharged_at
            FROM admissions
            WHERE tenant_id = :tenant
              AND admitted_at BETWEEN :desde AND :hasta
            ORDER BY admitted_at ASC, id ASC
        SQL;

        try {
            $consulta = $this->pdo->prepare($sql);
            $consulta->execute([
                ':tenant' => $tenantId,
                ':desde'  => $rango->desde()->format('Y-m-d H:i:s'),
                ':hasta'  => $rango->hasta()->format('Y-m-d H:i:s'),
            ]);

            return array_map(
                static fn (array $fila): Admission => new Admission(
                    (int) $fila['id'],
                    (int) $fila['tenant_id'],
                    $fila['paciente'],
                    $fila['servicio'],
                    $fila['admitted_at'],
                    $fila['discharged_at'],
                ),
                $consulta->fetchAll(),
            );
        } catch (Throwable $error) {
            throw new PersistenceError('No fue posible consultar el reporte operativo.', $error);
        }
    }
}