<?php

declare(strict_types=1);

namespace MicroHIS\Application;

use MicroHIS\Domain\CriteriosFiltro;
use MicroHIS\Domain\Excepciones\ErrorPersistenciaException;
use MicroHIS\Domain\Excepciones\FormatoNoSoportadoException;
use MicroHIS\Domain\Excepciones\RangoFechaInvalidoException;
use MicroHIS\Domain\ExportadorReporte;
use MicroHIS\Domain\FormatoExportacion;
use MicroHIS\Domain\RepositorioSolicitudesAdministrativas;

/**
 * Caso de uso: «filtrado y exportación reproducible de un reporte
 * operativo».
 *
 * Esta clase es la capa Application: ORQUESTA el Dominio y los
 * puertos (RepositorioSolicitudesAdministrativas, ExportadorReporte)
 * pero no contiene ninguna regla de negocio propia — las reglas
 * (rango de fecha válido, formato soportado) viven en el Dominio
 * (CriteriosFiltro y FormatoExportacion). Tampoco sabe si la
 * solicitud vino de la línea de comandos o de HTTP (eso es
 * Presentation), ni si los datos vienen de PDO o de un doble de
 * prueba (eso es Persistence).
 */
final class FiltrarYExportarReporteOperativo
{
    public function __construct(
        private readonly RepositorioSolicitudesAdministrativas $repositorio,
        /** @var ExportadorReporte[] */
        private readonly array $exportadores,
    ) {
    }

    /**
     * @throws RangoFechaInvalidoException regla de dominio: rango de fecha incoherente
     * @throws FormatoNoSoportadoException regla de dominio: formato no soportado
     * @throws ErrorPersistenciaException error al consultar los datos
     */
    public function ejecutar(EntradaFiltroReporte $entrada): ResultadoExportacion
    {
        // Validación delegada al Dominio (no es responsabilidad de esta capa).
        $criterios = CriteriosFiltro::crear(
            $entrada->fechaInicio,
            $entrada->fechaFin,
            $entrada->departamento,
            $entrada->estado,
            $entrada->tipoSolicitud,
        );

        $formato = FormatoExportacion::desde($entrada->formato);

        $resultados = $this->repositorio->buscarPorCriterios($criterios);

        $exportador = $this->resolverExportador($formato);
        $ruta = $exportador->exportar($resultados);

        return new ResultadoExportacion($ruta, count($resultados));
    }

    private function resolverExportador(FormatoExportacion $formato): ExportadorReporte
    {
        foreach ($this->exportadores as $exportador) {
            if ($exportador->formato()->valor === $formato->valor) {
                return $exportador;
            }
        }

        // No debería ocurrir si FormatoExportacion::desde() ya validó el
        // catálogo, pero se deja como salvaguarda de ensamblaje.
        throw new FormatoNoSoportadoException(
            "No hay un exportador registrado para el formato '{$formato->valor}'."
        );
    }
}
