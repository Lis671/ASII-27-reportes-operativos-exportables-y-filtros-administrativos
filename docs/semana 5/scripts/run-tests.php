<?php

declare(strict_types=1);

use Asii27\Application\DTO\FiltroReporteOperativo;
use Asii27\Application\FiltrarReporteOperativo;
use Asii27\Domain\Exceptions\DomainRuleViolation;
use Asii27\Domain\RangoFechas;
use Asii27\Persistence\Exceptions\PersistenceError;
use Asii27\Persistence\InMemoryAdmissionRepository;
use Asii27\Persistence\PdoAdmissionRepository;
use Asii27\Presentation\ApiReporteController;
use Asii27\Presentation\Exportacion\FabricaExportadores;

require_once dirname(__DIR__) . '/bootstrap.php';

$pasados = 0;
$fallidos = 0;

function cheque(string $nombre, callable $caso): void
{
    global $pasados, $fallidos;
    try {
        $caso();
        $pasados++;
        echo "  [OK] {$nombre}\n";
    } catch (Throwable $error) {
        $fallidos++;
        echo "  [FALLO] {$nombre}: {$error->getMessage()}\n";
    }
}

function crearBdTemporal(): string
{
    $ruta = sys_get_temp_dir() . '/asii27-tests-' . bin2hex(random_bytes(4)) . '.sqlite';
    $pdo = new PDO('sqlite:' . $ruta, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));
    $pdo->exec(file_get_contents(__DIR__ . '/../database/seed.sql'));

    return $ruta;
}

function repositorioPdoTemporal(): PdoAdmissionRepository
{
    return new PdoAdmissionRepository(new PDO('sqlite:' . crearBdTemporal()));
}

function filasDe(FiltrarReporteOperativo $caso, string $desde, string $hasta, int $tenant): array
{
    return $caso->ejecutar(new FiltroReporteOperativo($desde, $hasta, $tenant))->filas();
}

echo "Pruebas Micro-HIS semana 5 - contrato API + flujo (ASII-27)\n";
echo str_repeat('-', 55) . "\n\n";

cheque('1) Camino feliz: filtrado por rango y tenant (PDO)', static function (): void {
    $caso = new FiltrarReporteOperativo(repositorioPdoTemporal());
    $filas = filasDe($caso, '2026-01-01', '2026-01-31 23:59:59', 1);
    if (count($filas) !== 2) {
        throw new RuntimeException('Esperaba 2 filas para tenant 1 en enero.');
    }
    if ($filas[0]['Paciente'] !== 'Maria Lopez') {
        throw new RuntimeException('El orden determinístico no respeta admitted_at.');
    }
    if ($filas[1]['Estado'] !== 'Internado') {
        throw new RuntimeException('El estado derivado no corresponde.');
    }
});

cheque('2) Camino feliz: aislamiento por tenant (PDO)', static function (): void {
    $caso = new FiltrarReporteOperativo(repositorioPdoTemporal());
    $filas = filasDe($caso, '2026-01-01', '2026-02-28 23:59:59', 2);
    if (count($filas) !== 2) {
        throw new RuntimeException('El tenant 2 no esta aislado.');
    }
    if (str_contains(implode(' ', array_column($filas, 'Paciente')), 'Maria Lopez')) {
        throw new RuntimeException('Se filtraron datos de otro tenant.');
    }
});

cheque('3) Regla de dominio: rango invertido', static function (): void {
    try {
        new RangoFechas(new DateTimeImmutable('2026-02-01'), new DateTimeImmutable('2026-01-01'));
        throw new RuntimeException('La regla de dominio no se aplico.');
    } catch (DomainRuleViolation $violacion) {
        if ($violacion->codigoNorma() !== 'RANGO_INVALIDO') {
            throw new RuntimeException('Codigo de norma inesperado.');
        }
    }
});

cheque('4) Regla de dominio propagada por el caso de uso', static function (): void {
    $caso = new FiltrarReporteOperativo(repositorioPdoTemporal());
    try {
        $caso->ejecutar(new FiltroReporteOperativo('2026-02-01', '2026-01-01', 1));
        throw new RuntimeException('La regla no se propago.');
    } catch (DomainRuleViolation) {
        // esperado
    }
});

cheque('5) Error de persistencia: archivo de base corrupto', static function (): void {
    $ruta = sys_get_temp_dir() . '/asii27-rota-' . bin2hex(random_bytes(4)) . '.sqlite';
    file_put_contents($ruta, "NO-ES-SQLITE\n" . str_repeat('x', 512));
    $repositorio = new PdoAdmissionRepository(new PDO('sqlite:' . $ruta));
    try {
        $repositorio->admisionesEnRango(
            new RangoFechas(new DateTimeImmutable('2026-01-01'), new DateTimeImmutable('2026-01-31')),
            1,
        );
        throw new RuntimeException('No se senalo el error de persistencia.');
    } catch (PersistenceError) {
        // esperado
    } finally {
        unset($repositorio);
        @unlink($ruta);
    }
});

cheque('6) Paridad PDO vs InMemory para el mismo filtro', static function (): void {
    $pdo = filasDe(new FiltrarReporteOperativo(repositorioPdoTemporal()), '2026-01-01', '2026-02-28 23:59:59', 1);
    $memoria = filasDe(new FiltrarReporteOperativo(new InMemoryAdmissionRepository(datos_ejemplo())), '2026-01-01', '2026-02-28 23:59:59', 1);
    if ($pdo !== $memoria) {
        throw new RuntimeException('Los adaptadores no producen el mismo resultado.');
    }
});

cheque('7) InMemory: aislamiento por tenant', static function (): void {
    $caso = new FiltrarReporteOperativo(new InMemoryAdmissionRepository(datos_ejemplo()));
    if (count(filasDe($caso, '2026-01-01', '2026-02-28 23:59:59', 2)) !== 2) {
        throw new RuntimeException('El adaptador InMemory no aisla por tenant.');
    }
});

cheque('8) Separacion del controlador: sin SQL ni reglas de negocio', static function (): void {
    $codigo = (string) file_get_contents(__DIR__ . '/../src/Presentation/ReportController.php');
    foreach (['select', 'insert', 'update', 'delete', 'new RangoFechas'] as $prohibido) {
        if (stripos($codigo, $prohibido) !== false) {
            throw new RuntimeException("El controlador contiene '{$prohibido}'.");
        }
    }
});

function llamarApi(array $server, array $query, FiltrarReporteOperativo $caso): array
{
    $_SERVER = array_merge($_SERVER, $server);
    $_GET = $query;
    http_response_code(200);
    ob_start();
    set_error_handler(static fn (int $nivel, string $mensaje): bool => str_contains($mensaje, 'Cannot modify header information'));
    try {
        (new ApiReporteController($caso, new FabricaExportadores()))->reporteOperativo();
    } finally {
        restore_error_handler();
    }
    $cuerpo = (string) ob_get_clean();

    return ['status' => http_response_code(), 'body' => $cuerpo];
}

cheque('9) API: sin Authorization responde 401', static function (): void {
    $respuesta = llamarApi([], [], new FiltrarReporteOperativo(repositorioPdoTemporal()));
    if ($respuesta['status'] !== 401 || str_contains($respuesta['body'], 'no_autorizado') === false) {
        throw new RuntimeException('Se esperaba 401 no_autorizado.');
    }
});

cheque('10) API: sin X-Tenant-Id responde 400', static function (): void {
    $respuesta = llamarApi(['HTTP_AUTHORIZATION' => 'Bearer demo-tenant-1'], [], new FiltrarReporteOperativo(repositorioPdoTemporal()));
    if ($respuesta['status'] !== 400 || str_contains($respuesta['body'], 'request_invalido') === false) {
        throw new RuntimeException('Se esperaba 400 request_invalido.');
    }
});

cheque('11) API: tenant de la cabecera distinto al token responde 403', static function (): void {
    $respuesta = llamarApi(
        ['HTTP_AUTHORIZATION' => 'Bearer demo-tenant-1', 'HTTP_X_TENANT_ID' => '2'],
        ['desde' => '2026-01-01', 'hasta' => '2026-02-28'],
        new FiltrarReporteOperativo(repositorioPdoTemporal()),
    );
    if ($respuesta['status'] !== 403 || str_contains($respuesta['body'], 'tenant_no_permitido') === false) {
        throw new RuntimeException('Se esperaba 403 tenant_no_permitido.');
    }
});

cheque('12) API: rango invalido responde 422 rango_invalido', static function (): void {
    $respuesta = llamarApi(
        ['HTTP_AUTHORIZATION' => 'Bearer demo-tenant-1', 'HTTP_X_TENANT_ID' => '1'],
        ['desde' => '2026-02-01', 'hasta' => '2026-01-01'],
        new FiltrarReporteOperativo(repositorioPdoTemporal()),
    );
    if ($respuesta['status'] !== 422 || str_contains($respuesta['body'], 'rango_invalido') === false) {
        throw new RuntimeException('Se esperaba 422 rango_invalido.');
    }
});

cheque('13) API: rango valido responde 200 JSON reproducible', static function (): void {
    $respuesta = llamarApi(
        ['HTTP_AUTHORIZATION' => 'Bearer demo-tenant-1', 'HTTP_X_TENANT_ID' => '1'],
        ['desde' => '2026-01-01', 'hasta' => '2026-02-28', 'formato' => 'json'],
        new FiltrarReporteOperativo(repositorioPdoTemporal()),
    );
    $payload = json_decode($respuesta['body'], true);
    if ($respuesta['status'] !== 200 || ($payload['total'] ?? 0) !== 4) {
        throw new RuntimeException('Se esperaba 200 con total 4.');
    }
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new RuntimeException('El cuerpo no es JSON valido.');
    }
});

cheque('14) API: formato csv responde 200 text/csv', static function (): void {
    $respuesta = llamarApi(
        ['HTTP_AUTHORIZATION' => 'Bearer demo-tenant-1', 'HTTP_X_TENANT_ID' => '1'],
        ['desde' => '2026-01-01', 'hasta' => '2026-02-28', 'formato' => 'csv'],
        new FiltrarReporteOperativo(new InMemoryAdmissionRepository(datos_ejemplo())),
    );
    if ($respuesta['status'] !== 200 || str_contains($respuesta['body'], 'Maria Lopez') === false) {
        throw new RuntimeException('Se esperaba 200 csv con registros.');
    }
});

cheque('15) API: persistencia falla responde 500 sin detalle interno', static function (): void {
    $ruta = sys_get_temp_dir() . '/asii27-rota-' . bin2hex(random_bytes(4)) . '.sqlite';
    file_put_contents($ruta, "NO-ES-SQLITE\n" . str_repeat('x', 512));
    $repositorio = new PdoAdmissionRepository(new PDO('sqlite:' . $ruta));
    $respuesta = llamarApi(
        ['HTTP_AUTHORIZATION' => 'Bearer demo-tenant-1', 'HTTP_X_TENANT_ID' => '1'],
        ['desde' => '2026-01-01', 'hasta' => '2026-02-28', 'formato' => 'json'],
        new FiltrarReporteOperativo($repositorio),
    );
    unset($repositorio);
    @unlink($ruta);
    if ($respuesta['status'] !== 500 || str_contains($respuesta['body'], 'persistencia') === false) {
        throw new RuntimeException('Se esperaba 500 persistencia.');
    }
    foreach (['NO-ES-SQLITE', 'sqlite', 'x'] as $fuga) {
        if (str_contains($respuesta['body'], $fuga)) {
            throw new RuntimeException("La respuesta filtra detalle interno: {$fuga}.");
        }
    }
});

echo "\nResumen: {$pasados} pasados, {$fallidos} fallidos\n";
exit($fallidos > 0 ? 1 : 0);