<?php

declare(strict_types=1);

namespace MicroHIS\Application;

/**
 * DTO de salida de la Application hacia Presentation.
 */
final class ResultadoExportacion
{
    public function __construct(
        public readonly string $rutaArchivo,
        public readonly int $totalRegistros,
    ) {
    }
}
