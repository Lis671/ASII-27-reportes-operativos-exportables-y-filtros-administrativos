<?php

declare(strict_types=1);

use Asii27\Application\FiltrarReporteOperativo;
use Asii27\Domain\Admission;
use Asii27\Domain\AdmissionRepository;
use Asii27\Persistence\InMemoryAdmissionRepository;
use Asii27\Persistence\PdoAdmissionRepository;
use Asii27\Persistence\SqliteConnection;
use Asii27\Presentation\ApiReporteController;
use Asii27\Presentation\Exportacion\FabricaExportadores;
use Asii27\Presentation\ReportController;

spl_autoload_register(static function (string $clase): void {
    $prefijo = 'Asii27\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }
    $ruta = __DIR__ . '/src/' . str_replace('\\', '/', substr($clase, strlen($prefijo))) . '.php';
    if (is_file($ruta)) {
        require_once $ruta;
    }
});

/** @return array{driver: string, sqlite_path: string} */
function config_micro_his(): array
{
    $archivo = getenv('DB_CONFIG') ?: __DIR__ . '/config/database.php';

    return require $archivo;
}

/**
 * Selecciona el adaptador del repositorio compartido.
 * `ADAPTER_IN_MEMORY=1` permite operar sin base de datos (pruebas/offline).
 */
function crear_repositorio(): AdmissionRepository
{
    if (getenv('ADAPTER_IN_MEMORY') === '1') {
        return new InMemoryAdmissionRepository(datos_ejemplo());
    }

    return new PdoAdmissionRepository(SqliteConnection::crear(config_micro_his()));
}

function crear_controlador(): ReportController
{
    return new ReportController(
        new FiltrarReporteOperativo(crear_repositorio()),
        new FabricaExportadores(),
    );
}

function crear_controlador_api(): ApiReporteController
{
    return new ApiReporteController(
        new FiltrarReporteOperativo(crear_repositorio()),
        new FabricaExportadores(),
    );
}

/** @return list<Admission> */
function datos_ejemplo(): array
{
    return [
        new Admission(1, 1, 'Maria Lopez', 'Cardiologia',   '2026-01-05 08:10:00', '2026-01-12 11:00:00'),
        new Admission(2, 1, 'Juan Perez',  'Traumatologia', '2026-01-20 09:00:00', null),
        new Admission(3, 1, 'Ana Gomez',   'Cardiologia',   '2026-02-03 07:45:00', '2026-02-06 18:30:00'),
        new Admission(4, 2, 'Pedro Diaz',  'Pediatria',     '2026-01-10 10:00:00', '2026-01-11 09:00:00'),
        new Admission(5, 1, 'Luis Torres', 'Neurologia',    '2026-02-10 13:20:00', null),
        new Admission(6, 2, 'Carla Ruiz',  'Pediatria',     '2026-02-15 08:00:00', null),
    ];
}