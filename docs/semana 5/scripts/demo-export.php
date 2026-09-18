<?php

declare(strict_types=1);

use Asii27\Application\DTO\FiltroReporteOperativo;
use Asii27\Application\FiltrarReporteOperativo;
use Asii27\Presentation\Exportacion\FabricaExportadores;
use Asii27\Presentation\ReportController;

require_once dirname(__DIR__) . '/bootstrap.php';

$controlador = new ReportController(
    new FiltrarReporteOperativo(crear_repositorio()),
    new FabricaExportadores(),
);

$salida = $argv[1] ?? 'docs/asii-27/week-03/evidencia';
if (!is_dir($salida)) {
    mkdir($salida, 0777, true);
}

ob_start();
$controlador->filtrar('2026-01-01', '2026-02-28 23:59:59', '1', 'csv');
file_put_contents($salida . '/reporte-enero-febrero.csv', ob_get_clean());

ob_start();
$controlador->filtrar('2026-01-01', '2026-02-28 23:59:59', '1', 'json');
file_put_contents($salida . '/reporte-enero-febrero.json', ob_get_clean());

echo "Evidencia de exportacion generada en: {$salida}\n";
echo 'CSV : ' . filesize($salida . '/reporte-enero-febrero.csv') . " bytes\n";
echo 'JSON: ' . filesize($salida . '/reporte-enero-febrero.json') . " bytes\n";