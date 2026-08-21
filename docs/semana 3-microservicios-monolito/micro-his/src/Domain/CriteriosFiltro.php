<?php

declare(strict_types=1);

namespace MicroHIS\Domain;

use MicroHIS\Domain\Excepciones\RangoFechaInvalidoException;

/**
 * Value Object de dominio: agrupa los criterios administrativos de
 * filtrado y aplica la REGLA DE DOMINIO de que el rango de fecha,
 * cuando se especifica, debe ser coherente (fecha_inicio <= fecha_fin).
 *
 * Esta clase no sabe nada de HTTP, de PDO ni de CSV: solo conoce las
 * reglas del negocio administrativo. Es la pieza que la actividad
 * exige "proteger de detalles de entrada y persistencia".
 */
final class CriteriosFiltro
{
    private function __construct(
        public readonly ?\DateTimeImmutable $fechaInicio,
        public readonly ?\DateTimeImmutable $fechaFin,
        public readonly ?string $departamento,
        public readonly ?string $estado,
        public readonly ?string $tipoSolicitud,
    ) {
    }

    /**
     * @throws RangoFechaInvalidoException si fechaInicio es posterior a fechaFin
     */
    public static function crear(
        ?\DateTimeImmutable $fechaInicio,
        ?\DateTimeImmutable $fechaFin,
        ?string $departamento,
        ?string $estado,
        ?string $tipoSolicitud,
    ): self {
        if ($fechaInicio !== null && $fechaFin !== null && $fechaInicio > $fechaFin) {
            throw new RangoFechaInvalidoException(
                "La fecha de inicio ({$fechaInicio->format('Y-m-d')}) no puede ser "
                . "posterior a la fecha de fin ({$fechaFin->format('Y-m-d')})."
            );
        }

        return new self($fechaInicio, $fechaFin, $departamento, $estado, $tipoSolicitud);
    }

    public function tieneRangoFecha(): bool
    {
        return $this->fechaInicio !== null && $this->fechaFin !== null;
    }
}
