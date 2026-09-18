<?php

declare(strict_types=1);

namespace Asii27\Presentation\Exportacion;

use Asii27\Domain\TablaReporte;

final class ExportadorCsv implements ExportadorReporte
{
    public function exportar(TablaReporte $tabla): string
    {
        $salida = fopen('php://temp', 'r+');
        fwrite($salida, "\xEF\xBB\xBF");
        fputcsv($salida, $tabla->columnas());
        foreach ($tabla->filas() as $fila) {
            fputcsv($salida, array_values($fila));
        }
        rewind($salida);
        $contenido = stream_get_contents($salida);
        fclose($salida);

        return (string) $contenido;
    }
}