<?php

declare(strict_types=1);

namespace Asii27\Presentation;

use Asii27\Application\DTO\FiltroReporteOperativo;
use Asii27\Application\FiltrarReporteOperativo;
use Asii27\Domain\Exceptions\DomainRuleViolation;
use Asii27\Presentation\Exportacion\FabricaExportadores;
use Asii27\Persistence\Exceptions\PersistenceError;
use Throwable;

/**
 * Traduce la peticion REST del contrato (docs/01-contrato-api.md) en respuestas
 * HTTP. NO contiene SQL ni reglas de negocio: delega en el caso de uso.
 *
 * Token del prototipo (sin JWT): "Bearer demo-tenant-1" => tenant 1,
 * "Bearer demo-tenant-2" => tenant 2.
 */
final class ApiReporteController
{
    public function __construct(
        private readonly FiltrarReporteOperativo $casoDeUso,
        private readonly FabricaExportadores $fabricaExportadores,
    ) {
    }

    public function reporteOperativo(): void
    {
        header('X-Request-Id: ' . $this->generarRequestId());

        if ($this->token() === null) {
            $this->responderError(401, 'no_autorizado', 'Falta la cabecera Authorization.');

            return;
        }

        $tenantCabecera = $_SERVER['HTTP_X_TENANT_ID'] ?? null;
        if ($tenantCabecera === null || !ctype_digit($tenantCabecera)) {
            $this->responderError(400, 'request_invalido', 'La cabecera X-Tenant-Id es obligatoria y numerica.');

            return;
        }

        $tenant = (int) $tenantCabecera;
        if ($tenant !== $this->tenantDelToken()) {
            $this->responderError(403, 'tenant_no_permitido', 'El tenant de la cabecera no coincide con el token.');

            return;
        }

        $desde = $_GET['desde'] ?? null;
        $hasta = $_GET['hasta'] ?? null;
        if ($desde === null || $hasta === null) {
            $this->responderError(400, 'request_invalido', "Los parametros 'desde' y 'hasta' son obligatorios.");

            return;
        }

        $formato = (string) ($_GET['formato'] ?? 'json');

        try {
            $tabla = $this->casoDeUso->ejecutar(
                new FiltroReporteOperativo($desde, $hasta, $tenant, $formato),
            );
            $this->emitir($formato, $tabla);
        } catch (DomainRuleViolation) {
            $this->responderError(422, 'rango_invalido', 'El rango de fechas no respeta la regla desde <= hasta.');
        } catch (PersistenceError) {
            $this->responderError(500, 'persistencia', 'No fue posible consultar el reporte operativo.');
        } catch (Throwable) {
            $this->responderError(500, 'interna', 'Error interno sin detalle.');
        }
    }

    private function emitir(string $formato, \Asii27\Domain\TablaReporte $tabla): void
    {
        http_response_code(200);

        match (strtolower($formato)) {
            'csv'  => $this->emitirAdjunto(
                $this->fabricaExportadores->resolver('csv')->exportar($tabla),
                'text/csv; charset=utf-8',
                'reporte-operativo.csv',
            ),
            'json' => $this->emitirJson([
                'columnas' => $tabla->columnas(),
                'filas'    => $tabla->filas(),
                'total'    => $tabla->totalFilas(),
            ]),
            'pdf', 'print' => $this->responderError(
                501,
                'formato_no_implementado',
                "El formato '{$formato}' esta planeado en el contrato y aun no se implementa.",
            ),
            default => $this->responderError(400, 'request_invalido', "Formato no soportado: {$formato}."),
        };
    }

    private function emitirAdjunto(string $contenido, string $contentType, string $nombreArchivo): void
    {
        header('Content-Type: ' . $contentType);
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        echo $contenido;
    }

    private function emitirJson(array $payload): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
    }

    private function responderError(int $codigo, string $error, string $detalle): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(
            ['error' => $error, 'detail' => $detalle],
            JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT,
        ) . PHP_EOL;
    }

    private function token(): ?string
    {
        $autorizacion = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!str_starts_with($autorizacion, 'Bearer ')) {
            return null;
        }

        $token = trim(substr($autorizacion, 7));

        return $token !== '' ? $token : null;
    }

    private function tenantDelToken(): int
    {
        return match ($this->token()) {
            'demo-tenant-1' => 1,
            'demo-tenant-2' => 2,
            default => 0,
        };
    }

    private function generarRequestId(): string
    {
        return bin2hex(random_bytes(8));
    }
}