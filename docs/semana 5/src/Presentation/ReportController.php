<?php

declare(strict_types=1);

namespace Asii27\Presentation;

use Asii27\Application\DTO\FiltroReporteOperativo;
use Asii27\Application\FiltrarReporteOperativo;
use Asii27\Domain\TablaReporte;
use Asii27\Presentation\Exportacion\FabricaExportadores;

/**
 * Controlador MVC.
 * Responsabilidad unica: traducir la peticion de entrada a un DTO, delegar en
 * el caso de uso y emitir la respuesta. NO contiene SQL ni reglas de negocio.
 */
final class ReportController
{
    public function __construct(
        private readonly FiltrarReporteOperativo $casoDeUso,
        private readonly FabricaExportadores $fabricaExportadores,
    ) {
    }

    public function filtrar(?string $desde, ?string $hasta, ?string $tenant, string $formato = 'web'): void
    {
        $filtro = new FiltroReporteOperativo(
            desde: $desde ?? '2026-01-01',
            hasta: $hasta ?? '2026-12-31',
            tenantId: (int) ($tenant ?? '1'),
            formato: $formato,
        );

        $tabla = $this->casoDeUso->ejecutar($filtro);

        match ($formato) {
            'csv'  => $this->emitir(
                $this->fabricaExportadores->resolver('csv')->exportar($tabla),
                'text/csv; charset=utf-8',
                'reporte-operativo.csv',
            ),
            'json' => $this->emitir(
                $this->fabricaExportadores->resolver('json')->exportar($tabla),
                'application/json; charset=utf-8',
                'reporte-operativo.json',
            ),
            'web'  => $this->renderizarHtml($tabla),
            default => $this->error('Formato de exportacion no soportado.'),
        };
    }

    private function emitir(string $contenido, string $contentType, string $nombreArchivo): void
    {
        header('Content-Type: ' . $contentType);
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        echo $contenido;
    }

    private function renderizarHtml(TablaReporte $tabla): void
    {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="es"><head><meta charset="utf-8">';
        echo '<title>Reporte operativo</title>';
        echo '<style>table{border-collapse:collapse}td,th{border:1px solid #666;padding:4px 8px}</style>';
        echo '</head><body><h1>Reporte de admisiones</h1>';

        if ($tabla->esVacia()) {
            echo '<p>Sin resultados para el filtro indicado.</p>';
            echo '</body></html>';

            return;
        }

        echo '<table><thead><tr>';
        foreach ($tabla->columnas() as $columna) {
            echo '<th>' . htmlspecialchars($columna, ENT_QUOTES, 'UTF-8') . '</th>';
        }
        echo '</tr></thead><tbody>';
        foreach ($tabla->filas() as $fila) {
            echo '<tr>';
            foreach ($fila as $celda) {
                echo '<td>' . htmlspecialchars($celda, ENT_QUOTES, 'UTF-8') . '</td>';
            }
            echo '</tr>';
        }
        echo '</tbody></table>';
        echo '<p>Total de registros: ' . $tabla->totalFilas() . '</p>';
        echo '</body></html>';
    }

    private function error(string $mensaje): void
    {
        http_response_code(422);
        echo $mensaje;
    }
}