<?php

declare(strict_types=1);

namespace Asii27\Presentation\Exportacion;

use DomainException;

final class FabricaExportadores
{
    public function resolver(string $formato): ExportadorReporte
    {
        return match (strtolower(trim($formato))) {
            'csv'  => new ExportadorCsv(),
            'json' => new ExportadorJson(),
            default => throw new DomainException("Formato de exportacion no soportado: {$formato}"),
        };
    }
}