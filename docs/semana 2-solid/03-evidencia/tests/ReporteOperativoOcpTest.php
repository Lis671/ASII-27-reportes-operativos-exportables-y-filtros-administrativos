<?php

namespace Tests\Unit;

use App\Contracts\ExportadorReporte;
use App\Contracts\FiltroReporte;
use App\Services\ReporteOperativoService;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Tests\TestCase;

/**
 * Evidencia de cumplimiento de OCP para el flujo "filtrado y
 * exportación reproducible de un reporte operativo".
 *
 * Estas pruebas construyen un filtro y un exportador de PRUEBA
 * (dobles que implementan las interfaces del contrato) y demuestran
 * que ReporteOperativoService los ejecuta correctamente sin que su
 * código fuente conozca sus implementaciones concretas.
 *
 * Esto es la evidencia de que se puede "extender sin modificar":
 * si el orquestador puede operar sobre implementaciones que ni
 * siquiera existían cuando se lo diseñó, agregar FiltroPorTipoSolicitud
 * o ExportadorExcel más adelante no requirió (ni requiere) tocar esta
 * clase.
 */
class ReporteOperativoOcpTest extends TestCase
{
    /** @test */
    public function aplica_solo_el_filtro_cuya_clave_coincide(): void
    {
        $filtroDeEstado = new class implements FiltroReporte {
            public bool $fueLlamado = false;

            public function aplica(string $clave): bool
            {
                return $clave === 'estado';
            }

            public function aplicar(Builder $query, mixed $valor): Builder
            {
                $this->fueLlamado = true;

                return $query->where('estado', $valor);
            }
        };

        $filtroQueNoAplica = new class implements FiltroReporte {
            public bool $fueLlamado = false;

            public function aplica(string $clave): bool
            {
                return $clave === 'departamento';
            }

            public function aplicar(Builder $query, mixed $valor): Builder
            {
                $this->fueLlamado = true;

                return $query->where('departamento', $valor);
            }
        };

        $exportadorFalso = new class implements ExportadorReporte {
            public function formato(): string
            {
                return 'csv';
            }

            public function exportar(Collection $resultados): string
            {
                return '/tmp/reporte-prueba.csv';
            }
        };

        $servicio = new ReporteOperativoService(
            filtros: [$filtroDeEstado, $filtroQueNoAplica],
            exportadores: [$exportadorFalso],
        );

        $query = \DB::table('solicitudes_administrativas');

        $rutaGenerada = $servicio->generar($query, ['estado' => 'aprobado'], 'csv');

        $this->assertTrue($filtroDeEstado->fueLlamado);
        $this->assertFalse($filtroQueNoAplica->fueLlamado);
        $this->assertSame('/tmp/reporte-prueba.csv', $rutaGenerada);
    }

    /** @test */
    public function resuelve_el_exportador_registrado_para_el_formato_solicitado(): void
    {
        $exportadorCsv = new class implements ExportadorReporte {
            public function formato(): string { return 'csv'; }
            public function exportar(Collection $resultados): string { return '/tmp/salida.csv'; }
        };

        // Exportador que "no existía" al diseñar el orquestador:
        // simula la incorporación de ExportadorExcel sin tocar el servicio.
        $exportadorNuevoFormato = new class implements ExportadorReporte {
            public function formato(): string { return 'xlsx'; }
            public function exportar(Collection $resultados): string { return '/tmp/salida.xlsx'; }
        };

        $servicio = new ReporteOperativoService(
            filtros: [],
            exportadores: [$exportadorCsv, $exportadorNuevoFormato],
        );

        $query = \DB::table('solicitudes_administrativas');

        $rutaXlsx = $servicio->generar($query, [], 'xlsx');

        $this->assertSame('/tmp/salida.xlsx', $rutaXlsx);
    }

    /** @test */
    public function lanza_excepcion_controlada_si_el_formato_no_esta_registrado(): void
    {
        $servicio = new ReporteOperativoService(filtros: [], exportadores: []);

        $this->expectException(\InvalidArgumentException::class);

        $servicio->generar(\DB::table('solicitudes_administrativas'), [], 'formato_inexistente');
    }

    /** @test */
    public function los_mismos_criterios_sobre_los_mismos_datos_producen_el_mismo_resultado_exportado(): void
    {
        // RF-05: reproducibilidad. Se ejecuta dos veces el mismo
        // filtrado + exportación y se compara el contenido generado.
        $capturado = [];

        $exportador = new class($capturado) implements ExportadorReporte {
            public function __construct(private array &$capturado) {}
            public function formato(): string { return 'csv'; }
            public function exportar(Collection $resultados): string
            {
                $this->capturado[] = $resultados->pluck('folio')->all();
                return '/tmp/reporte-repetible.csv';
            }
        };

        $servicio = new ReporteOperativoService(filtros: [], exportadores: [$exportador]);
        $query = \DB::table('solicitudes_administrativas')->where('departamento', 'Compras');

        $servicio->generar(clone $query, [], 'csv');
        $servicio->generar(clone $query, [], 'csv');

        $this->assertSame($capturado[0], $capturado[1]);
    }
}
