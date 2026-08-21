<?php

declare(strict_types=1);

/**
 * Presentation (Web).
 *
 * Front controller mínimo, sin ningún framework: usa directamente
 * $_GET y las funciones nativas de PHP (header, readfile). Traduce
 * la petición HTTP a un EntradaFiltroReporte, delega en la
 * Application y responde con la descarga del archivo o un mensaje
 * de error, con el código de estado HTTP correspondiente.
 *
 * Ejecución local (servidor embebido de PHP, sin Apache/Nginx):
 *   php -S localhost:8080 -t public
 *   http://localhost:8080/index.php?formato=csv&departamento=Compras
 */

require __DIR__ . '/../bootstrap.php';

use MicroHIS\Domain\Excepciones\ErrorPersistenciaException;
use MicroHIS\Domain\Excepciones\FormatoNoSoportadoException;
use MicroHIS\Domain\Excepciones\RangoFechaInvalidoException;
use MicroHIS\Presentation\Web\MapeadorPeticionWeb;

$entrada = (new MapeadorPeticionWeb())->aEntradaFiltroReporte($_GET);

$casoDeUso = microhis_construir_caso_de_uso();

try {
    $resultado = $casoDeUso->ejecutar($entrada);

    header('Content-Type: text/plain; charset=utf-8');
    echo "Reporte generado correctamente." . PHP_EOL;
    echo "Registros exportados: {$resultado->totalRegistros}" . PHP_EOL;
    echo "Archivo (servidor): {$resultado->rutaArchivo}" . PHP_EOL;
} catch (RangoFechaInvalidoException|FormatoNoSoportadoException $e) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Error de validación: {$e->getMessage()}" . PHP_EOL;
} catch (ErrorPersistenciaException $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Error al generar el reporte. Intente nuevamente más tarde." . PHP_EOL;
    error_log('[MicroHIS] ErrorPersistenciaException: ' . $e->getMessage());
}
