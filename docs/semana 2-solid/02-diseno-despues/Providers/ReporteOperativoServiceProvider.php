<?php

namespace App\Providers;

use App\Contracts\ExportadorReporte;
use App\Contracts\FiltroReporte;
use App\Exporters\ExportadorCsv;
use App\Exporters\ExportadorExcel;
use App\Exporters\ExportadorPdf;
use App\Filters\FiltroPorDepartamento;
use App\Filters\FiltroPorEstado;
use App\Filters\FiltroPorRangoFecha;
use App\Filters\FiltroPorTipoSolicitud;
use App\Services\ReporteOperativoService;
use Illuminate\Support\ServiceProvider;

/**
 * Único punto donde se declara "qué filtros y qué exportadores
 * existen". Agregar un elemento nuevo al catálogo es agregar una
 * línea aquí y crear la clase correspondiente — nunca modificar
 * ReporteOperativoService.
 */
class ReporteOperativoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->tag([
            FiltroPorRangoFecha::class,
            FiltroPorDepartamento::class,
            FiltroPorEstado::class,
            FiltroPorTipoSolicitud::class, // <- filtro agregado sin tocar el orquestador
        ], FiltroReporte::class);

        $this->app->tag([
            ExportadorCsv::class,
            ExportadorPdf::class,
            ExportadorExcel::class, // <- formato agregado sin tocar el orquestador
        ], ExportadorReporte::class);

        $this->app->bind(ReporteOperativoService::class, function ($app) {
            return new ReporteOperativoService(
                $app->tagged(FiltroReporte::class),
                $app->tagged(ExportadorReporte::class),
            );
        });
    }
}
