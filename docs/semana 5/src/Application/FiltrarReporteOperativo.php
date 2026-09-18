<?php

declare(strict_types=1);

namespace Asii27\Application;

use Asii27\Application\DTO\FiltroReporteOperativo;
use Asii27\Domain\AdmissionRepository;
use Asii27\Domain\RangoFechas;
use Asii27\Domain\TablaReporte;
use DateTimeImmutable;

final class FiltrarReporteOperativo
{
    /** @var list<string> */
    private const COLUMNAS = ['ID', 'Paciente', 'Servicio', 'Ingreso', 'Egreso', 'Estado'];

    public function __construct(
        private readonly AdmissionRepository $repositorio,
    ) {
    }

    public function ejecutar(FiltroReporteOperativo $filtro): TablaReporte
    {
        $rango = new RangoFechas(
            new DateTimeImmutable($filtro->desde),
            new DateTimeImmutable($filtro->hasta),
        );

        $tabla = new TablaReporte(self::COLUMNAS);
        foreach ($this->repositorio->admisionesEnRango($rango, $filtro->tenantId) as $admision) {
            $tabla->agregarFila([
                'ID'       => (string) $admision->id(),
                'Paciente' => $admision->paciente(),
                'Servicio' => $admision->servicio(),
                'Ingreso'  => $admision->ingreso(),
                'Egreso'   => $admision->egreso() ?? '-',
                'Estado'   => $admision->estado(),
            ]);
        }

        return $tabla;
    }
}