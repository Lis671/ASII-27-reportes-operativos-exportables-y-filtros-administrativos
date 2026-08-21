<?php

declare(strict_types=1);

namespace MicroHIS\Domain\Excepciones;

/**
 * Excepción de REGLA DE DOMINIO: el formato de exportación
 * solicitado no pertenece al catálogo soportado por el negocio.
 */
final class FormatoNoSoportadoException extends \DomainException
{
}
