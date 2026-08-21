<?php

declare(strict_types=1);

namespace MicroHIS\Tests\Application;

use MicroHIS\Application\EntradaFiltroReporte;
use MicroHIS\Application\FiltrarYExportarReporteOperativo;
use MicroHIS\Domain\Excepciones\ErrorPersistenciaException;
use MicroHIS\Domain\SolicitudAdministrativa;
use MicroHIS\Tests\Soporte\Aserciones;
use MicroHIS\Tests\Soporte\ExportadorEnMemoria;
use MicroHIS\Tests\Soporte\RepositorioSolicitudesEnMemoria;
use MicroHIS\Tests\Soporte\RepositorioSolicitudesQueFalla;

/**
 * Pruebas del caso de uso FiltrarYExportarReporteOperativo:
 *   1) camino feliz,
 *   2) error de persistencia (mediante doble de prueba),
 * tal como exige la consigna de la actividad. Las pruebas de REGLA
 * DE DOMINIO están en tests/Domain/CriteriosFiltroTest.php.
 */
final class FiltrarYExportarReporteOperativoTest
{
    public function prueba_camino_feliz_filtra_y_exporta(): void
    {
        $solicitudes = [
            new SolicitudAdministrativa(1, 'SOL-0001', 'Compras', 'aprobado', new \DateTimeImmutable('2026-01-05'), 'insumos'),
            new SolicitudAdministrativa(2, 'SOL-0002', 'Compras', 'pendiente', new \DateTimeImmutable('2026-01-12'), 'insumos'),
            new SolicitudAdministrativa(3, 'SOL-0003', 'Recursos Humanos', 'aprobado', new \DateTimeImmutable('2026-01-18'), 'permiso'),
        ];

        $repositorio = new RepositorioSolicitudesEnMemoria($solicitudes);
        $exportador = new ExportadorEnMemoria('csv');

        $casoDeUso = new FiltrarYExportarReporteOperativo($repositorio, [$exportador]);

        $entrada = new EntradaFiltroReporte(
            fechaInicio: null,
            fechaFin: null,
            departamento: 'Compras',
            estado: null,
            tipoSolicitud: null,
            formato: 'csv',
        );

        $resultado = $casoDeUso->ejecutar($entrada);

        Aserciones::assertEquals(2, $resultado->totalRegistros, 'solo 2 solicitudes son del departamento Compras');
        Aserciones::assertEquals('/memoria/reporte-prueba.csv', $resultado->rutaArchivo, 'debe devolver la ruta del exportador');
        Aserciones::assertEquals(1, count($exportador->llamadasRecibidas), 'el exportador debe haberse invocado exactamente una vez');
    }

    public function prueba_los_mismos_criterios_producen_el_mismo_resultado(): void
    {
        // RF de reproducibilidad: ejecutar dos veces el mismo caso de
        // uso con los mismos datos y los mismos criterios debe
        // producir el mismo conjunto de resultados exportados.
        $solicitudes = [
            new SolicitudAdministrativa(1, 'SOL-0001', 'Compras', 'aprobado', new \DateTimeImmutable('2026-01-05'), 'insumos'),
            new SolicitudAdministrativa(2, 'SOL-0002', 'Mantenimiento', 'aprobado', new \DateTimeImmutable('2026-01-06'), 'reparacion'),
        ];

        $repositorio = new RepositorioSolicitudesEnMemoria($solicitudes);
        $exportador = new ExportadorEnMemoria('csv');
        $casoDeUso = new FiltrarYExportarReporteOperativo($repositorio, [$exportador]);

        $entrada = new EntradaFiltroReporte(null, null, null, 'aprobado', null, 'csv');

        $casoDeUso->ejecutar($entrada);
        $casoDeUso->ejecutar($entrada);

        $primeraLlamada = array_map(fn ($s) => $s->folio, $exportador->llamadasRecibidas[0]);
        $segundaLlamada = array_map(fn ($s) => $s->folio, $exportador->llamadasRecibidas[1]);

        Aserciones::assertEquals($primeraLlamada, $segundaLlamada, 'los mismos criterios deben producir el mismo conjunto exportado');
    }

    public function prueba_error_de_persistencia_se_propaga_sin_detalle_de_driver(): void
    {
        $repositorio = new RepositorioSolicitudesQueFalla();
        $exportador = new ExportadorEnMemoria('csv');
        $casoDeUso = new FiltrarYExportarReporteOperativo($repositorio, [$exportador]);

        $entrada = new EntradaFiltroReporte(null, null, null, null, null, 'csv');

        Aserciones::assertLanza(
            ErrorPersistenciaException::class,
            fn () => $casoDeUso->ejecutar($entrada),
            'un fallo del repositorio debe propagarse como ErrorPersistenciaException',
        );

        Aserciones::assertEquals(0, count($exportador->llamadasRecibidas), 'no debe intentarse exportar si la consulta falló');
    }
}
