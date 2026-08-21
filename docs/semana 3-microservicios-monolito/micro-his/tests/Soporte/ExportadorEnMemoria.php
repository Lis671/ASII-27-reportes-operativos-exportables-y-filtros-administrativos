<?php

declare(strict_types=1);

namespace MicroHIS\Tests\Soporte;

use MicroHIS\Domain\ExportadorReporte;
use MicroHIS\Domain\FormatoExportacion;

/**
 * Doble de prueba (fake) del exportador: en vez de escribir a disco,
 * captura los resultados recibidos para poder inspeccionarlos en la
 * aserción, y devuelve una ruta simulada.
 */
final class ExportadorEnMemoria implements ExportadorReporte
{
    /** @var array<int, array> */
    public array $llamadasRecibidas = [];

    public function __construct(private readonly string $formatoSoportado = 'csv')
    {
    }

    public function formato(): FormatoExportacion
    {
        return FormatoExportacion::desde($this->formatoSoportado);
    }

    public function exportar(array $resultados): string
    {
        $this->llamadasRecibidas[] = $resultados;

        return "/memoria/reporte-prueba.{$this->formatoSoportado}";
    }
}
