<?php

declare(strict_types=1);

namespace MicroHIS\Tests\Soporte;

use MicroHIS\Domain\CriteriosFiltro;
use MicroHIS\Domain\Excepciones\ErrorPersistenciaException;
use MicroHIS\Domain\RepositorioSolicitudesAdministrativas;

/**
 * Doble de prueba (stub) que simula un ERROR DE PERSISTENCIA — el
 * equivalente de prueba a que PDO lance una excepción real (por
 * ejemplo, base de datos inaccesible). Permite verificar que la
 * Application propaga ErrorPersistenciaException sin filtrar
 * detalles del driver.
 */
final class RepositorioSolicitudesQueFalla implements RepositorioSolicitudesAdministrativas
{
    public function buscarPorCriterios(CriteriosFiltro $criterios): array
    {
        throw new ErrorPersistenciaException('Simulación de fallo de persistencia (doble de prueba).');
    }
}
