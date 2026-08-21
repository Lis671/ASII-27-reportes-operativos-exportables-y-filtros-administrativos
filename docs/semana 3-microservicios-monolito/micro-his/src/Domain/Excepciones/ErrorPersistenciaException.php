<?php

declare(strict_types=1);

namespace MicroHIS\Domain\Excepciones;

/**
 * Excepción de puerto: la capa Persistence la lanza cuando falla el
 * acceso a los datos (por ejemplo, un PDOException real). El
 * Dominio y la Application solo conocen esta excepción "traducida",
 * nunca el tipo concreto del driver de base de datos — así el
 * dominio queda protegido de los detalles de persistencia.
 */
final class ErrorPersistenciaException extends \RuntimeException
{
}
