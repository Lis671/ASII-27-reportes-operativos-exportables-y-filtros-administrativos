<?php

namespace App\Http\Controllers;

use App\Services\ReporteOperativoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReporteOperativoController extends Controller
{
    public function __construct(
        private readonly ReporteOperativoService $reporteOperativoService,
    ) {
    }

    /**
     * Aplica los filtros administrativos recibidos y entrega el
     * reporte operativo exportado en el formato solicitado.
     *
     * El controlador no conoce los filtros ni los exportadores
     * concretos: solo delega en el orquestador, que resuelve las
     * implementaciones registradas mediante las interfaces
     * FiltroReporte y ExportadorReporte.
     */
    public function exportar(Request $request): BinaryFileResponse
    {
        $validado = $request->validate([
            'departamento'    => ['sometimes', 'string'],
            'estado'          => ['sometimes', 'string'],
            'rango_fecha'     => ['sometimes', 'array', 'size:2'],
            'tipo_solicitud'  => ['sometimes', 'string'],
            'formato'         => ['required', 'string', 'in:csv,pdf,xlsx'],
        ]);

        $formato   = $validado['formato'];
        $criterios = collect($validado)->except('formato')->all();

        $query = DB::table('solicitudes_administrativas');

        $rutaArchivo = $this->reporteOperativoService->generar($query, $criterios, $formato);

        return response()->download($rutaArchivo)->deleteFileAfterSend();
    }
}
