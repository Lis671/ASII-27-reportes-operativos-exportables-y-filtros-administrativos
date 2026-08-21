<?php

declare(strict_types=1);

namespace MicroHIS\Domain;

use MicroHIS\Domain\Excepciones\FormatoNoSoportadoException;

/**
 * Value Object de dominio: valida que el formato de exportación
 * solicitado sea uno de los soportados por el negocio.
 *
 * Mantener este catálogo en el Dominio (y no en la capa de
 * Presentation) evita que la validación dependa de cómo llegó la
 * solicitud (CLI o web) — la regla es la misma sin importar el
 * canal de entrada.
 */
final class FormatoExportacion
{
    private const SOPORTADOS = ['csv', 'txt'];

    private function __construct(public readonly string $valor)
    {
    }

    /**
     * @throws FormatoNoSoportadoException si el formato no está en el catálogo soportado
     */
    public static function desde(string $formato): self
    {
        $formato = strtolower(trim($formato));

        if (!in_array($formato, self::SOPORTADOS, true)) {
            throw new FormatoNoSoportadoException(
                "Formato de exportación no soportado: '{$formato}'. "
                . 'Soportados: ' . implode(', ', self::SOPORTADOS) . '.'
            );
        }

        return new self($formato);
    }
}
