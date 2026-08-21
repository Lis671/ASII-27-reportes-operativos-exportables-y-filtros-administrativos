<?php

declare(strict_types=1);

namespace MicroHIS\Tests\Soporte;

use MicroHIS\Domain\CriteriosFiltro;
use MicroHIS\Domain\RepositorioSolicitudesAdministrativas;
use MicroHIS\Domain\SolicitudAdministrativa;

/**
 * Doble de prueba (fake) del repositorio: guarda solicitudes en un
 * arreglo en memoria y aplica los mismos filtros que aplicaría PDO,
 * sin tocar ninguna base de datos real. Permite probar la
 * Application (camino feliz) de forma rápida y aislada.
 */
final class RepositorioSolicitudesEnMemoria implements RepositorioSolicitudesAdministrativas
{
    /** @param SolicitudAdministrativa[] $solicitudes */
    public function __construct(private readonly array $solicitudes)
    {
    }

    public function buscarPorCriterios(CriteriosFiltro $criterios): array
    {
        return array_values(array_filter(
            $this->solicitudes,
            function (SolicitudAdministrativa $s) use ($criterios): bool {
                if ($criterios->tieneRangoFecha()
                    && ($s->fechaSolicitud < $criterios->fechaInicio || $s->fechaSolicitud > $criterios->fechaFin)
                ) {
                    return false;
                }
                if ($criterios->departamento !== null && $s->departamento !== $criterios->departamento) {
                    return false;
                }
                if ($criterios->estado !== null && $s->estado !== $criterios->estado) {
                    return false;
                }
                if ($criterios->tipoSolicitud !== null && $s->tipoSolicitud !== $criterios->tipoSolicitud) {
                    return false;
                }

                return true;
            }
        ));
    }
}
