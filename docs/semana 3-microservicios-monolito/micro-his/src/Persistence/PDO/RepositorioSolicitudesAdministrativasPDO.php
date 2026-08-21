<?php

declare(strict_types=1);

namespace MicroHIS\Persistence\PDO;

use MicroHIS\Domain\CriteriosFiltro;
use MicroHIS\Domain\Excepciones\ErrorPersistenciaException;
use MicroHIS\Domain\RepositorioSolicitudesAdministrativas;
use MicroHIS\Domain\SolicitudAdministrativa;

/**
 * Implementación del puerto RepositorioSolicitudesAdministrativas
 * usando PDO con sentencias preparadas.
 *
 * Esta clase es la ÚNICA que conoce el nombre de la tabla, las
 * columnas y el motor de base de datos. Si mañana cambia el
 * esquema o el motor, solo se toca este archivo — el Dominio y la
 * Application no se enteran.
 */
final class RepositorioSolicitudesAdministrativasPDO implements RepositorioSolicitudesAdministrativas
{
    public function __construct(private readonly \PDO $pdo)
    {
    }

    public function buscarPorCriterios(CriteriosFiltro $criterios): array
    {
        [$condiciones, $parametros] = $this->construirCondiciones($criterios);

        $sql = 'SELECT id, folio, departamento, estado, fecha_solicitud, tipo_solicitud '
             . 'FROM solicitudes_administrativas';

        if ($condiciones !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $condiciones);
        }

        $sql .= ' ORDER BY fecha_solicitud ASC';

        try {
            $sentencia = $this->pdo->prepare($sql);
            $sentencia->execute($parametros);
            $filas = $sentencia->fetchAll();
        } catch (\PDOException $e) {
            // El detalle del driver NUNCA sale de esta capa: se traduce a
            // una excepción de dominio para no filtrar detalles de
            // persistencia hacia Application/Presentation.
            throw new ErrorPersistenciaException(
                'No fue posible consultar las solicitudes administrativas.',
                previous: $e,
            );
        }

        return array_map($this->mapearFilaAEntidad(...), $filas);
    }

    /**
     * @return array{0: string[], 1: array<string, mixed>}
     */
    private function construirCondiciones(CriteriosFiltro $criterios): array
    {
        $condiciones = [];
        $parametros = [];

        if ($criterios->tieneRangoFecha()) {
            $condiciones[] = 'fecha_solicitud BETWEEN :fecha_inicio AND :fecha_fin';
            $parametros['fecha_inicio'] = $criterios->fechaInicio->format('Y-m-d');
            $parametros['fecha_fin'] = $criterios->fechaFin->format('Y-m-d');
        }

        if ($criterios->departamento !== null) {
            $condiciones[] = 'departamento = :departamento';
            $parametros['departamento'] = $criterios->departamento;
        }

        if ($criterios->estado !== null) {
            $condiciones[] = 'estado = :estado';
            $parametros['estado'] = $criterios->estado;
        }

        if ($criterios->tipoSolicitud !== null) {
            $condiciones[] = 'tipo_solicitud = :tipo_solicitud';
            $parametros['tipo_solicitud'] = $criterios->tipoSolicitud;
        }

        return [$condiciones, $parametros];
    }

    private function mapearFilaAEntidad(array $fila): SolicitudAdministrativa
    {
        return new SolicitudAdministrativa(
            id: (int) $fila['id'],
            folio: (string) $fila['folio'],
            departamento: (string) $fila['departamento'],
            estado: (string) $fila['estado'],
            fechaSolicitud: new \DateTimeImmutable((string) $fila['fecha_solicitud']),
            tipoSolicitud: (string) $fila['tipo_solicitud'],
        );
    }
}
