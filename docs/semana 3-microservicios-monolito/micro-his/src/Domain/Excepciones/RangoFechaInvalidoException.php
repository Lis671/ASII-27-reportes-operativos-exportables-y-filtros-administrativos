<?php

declare(strict_types=1);

namespace MicroHIS\Domain\Excepciones;

/**
 * Excepción de REGLA DE DOMINIO: el rango de fecha de filtrado es
 * incoherente (fecha_inicio posterior a fecha_fin).
 */
final class RangoFechaInvalidoException extends \DomainException
{
}
