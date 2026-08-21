<?php

declare(strict_types=1);

/**
 * Bootstrap del Micro-HIS.
 *
 * No se usa Composer ni ningún framework: el autoload es un mapeo
 * manual y explícito del namespace MicroHIS\ a src/, y el ensamblado
 * de dependencias (repositorio PDO, exportadores, caso de uso) se
 * hace a mano aquí mismo — esta función cumple el rol de "raíz de
 * composición", el único lugar del proyecto que conoce todas las
 * implementaciones concretas a la vez.
 */

spl_autoload_register(function (string $clase): void {
    $prefijo = 'MicroHIS\\';

    if (!str_starts_with($clase, $prefijo)) {
        return;
    }

    $rutaRelativa = substr($clase, strlen($prefijo));
    $rutaArchivo = __DIR__ . '/src/' . str_replace('\\', '/', $rutaRelativa) . '.php';

    if (is_file($rutaArchivo)) {
        require $rutaArchivo;
    }
});

/**
 * Construye el caso de uso FiltrarYExportarReporteOperativo ya
 * ensamblado con sus dependencias concretas (PDO + exportadores),
 * listo para usarse desde cualquier punto de Presentation (CLI o
 * web) sin que Presentation conozca las clases de Persistence.
 */
function microhis_construir_caso_de_uso(): \MicroHIS\Application\FiltrarYExportarReporteOperativo
{
    $config = require __DIR__ . '/config/config.php';

    $pdo = \MicroHIS\Persistence\PDO\ConexionPDO::crear($config);

    $repositorio = new \MicroHIS\Persistence\PDO\RepositorioSolicitudesAdministrativasPDO($pdo);

    $exportadores = [
        new \MicroHIS\Persistence\Exportadores\ExportadorCsvArchivo($config['dir_reportes']),
        new \MicroHIS\Persistence\Exportadores\ExportadorTxtArchivo($config['dir_reportes']),
    ];

    return new \MicroHIS\Application\FiltrarYExportarReporteOperativo($repositorio, $exportadores);
}
