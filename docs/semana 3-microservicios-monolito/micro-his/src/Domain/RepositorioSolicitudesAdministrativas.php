<?php

declare(strict_types=1);

namespace MicroHIS\Domain;

use MicroHIS\Domain\Excepciones\ErrorPersistenciaException;

/**
 * Puerto (interfaz) que define, desde el Dominio, qué necesita el
 * negocio de la persistencia — sin saber si detrás hay PDO, un
 * archivo o un doble de prueba. La capa Persistence es quien
 * implementa este contrato (Inversión de Dependencias).
 */
interface RepositorioSolicitudesAdministrativas
{
    /**
     * @return SolicitudAdministrativa[]
     * @throws ErrorPersistenciaException si falla el acceso a los datos
     */
    public function buscarPorCriterios(CriteriosFiltro $criterios): array;
}
