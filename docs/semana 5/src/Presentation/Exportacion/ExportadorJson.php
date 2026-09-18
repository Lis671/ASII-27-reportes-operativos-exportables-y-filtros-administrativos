<?php

declare(strict_types=1);

namespace Asii27\Presentation\Exportacion;

use Asii27\Domain\TablaReporte;

final class ExportadorJson implements ExportadorReporte
{
    public function exportar(TablaReporte $tabla): string
    {
        return json_encode(
            [
                'columnas' => $tabla->columnas(),
                'filas'    => $tabla->filas(),
                'total'    => $tabla->totalFilas(),
            ],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT,
        ) . PHP_EOL;
    }
}