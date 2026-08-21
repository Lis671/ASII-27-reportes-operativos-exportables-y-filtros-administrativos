<?php

declare(strict_types=1);

namespace MicroHIS\Presentation\Cli;

use MicroHIS\Application\ResultadoExportacion;

/**
 * Presentation (CLI): da formato de texto plano al resultado del
 * caso de uso. No decide qué hacer con los datos, solo cómo
 * mostrarlos por consola.
 */
final class PresentadorResultadoCli
{
    public function exito(ResultadoExportacion $resultado): string
    {
        return "Reporte generado correctamente." . PHP_EOL
            . "  Registros exportados: {$resultado->totalRegistros}" . PHP_EOL
            . "  Archivo: {$resultado->rutaArchivo}" . PHP_EOL;
    }

    public function error(string $mensaje): string
    {
        return "Error: {$mensaje}" . PHP_EOL;
    }
}
