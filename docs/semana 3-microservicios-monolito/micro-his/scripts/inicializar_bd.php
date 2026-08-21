<?php

declare(strict_types=1);

/**
 * Inicializa la base de datos SQLite del Micro-HIS: crea el esquema
 * y carga datos ficticios de ejemplo (solicitudes administrativas,
 * sin ninguna información clínica ni identificable), usando PDO con
 * sentencias preparadas también para las inserciones.
 *
 * Uso: php scripts/inicializar_bd.php
 */

require __DIR__ . '/../bootstrap.php';

use MicroHIS\Persistence\PDO\ConexionPDO;

$config = require __DIR__ . '/../config/config.php';
$pdo = ConexionPDO::crear($config);

$esquema = file_get_contents(__DIR__ . '/esquema.sql');
$pdo->exec($esquema);

$sentencia = $pdo->prepare(
    'INSERT OR IGNORE INTO solicitudes_administrativas '
    . '(folio, departamento, estado, fecha_solicitud, tipo_solicitud) '
    . 'VALUES (:folio, :departamento, :estado, :fecha_solicitud, :tipo_solicitud)'
);

$datosFicticios = [
    ['folio' => 'SOL-0001', 'departamento' => 'Compras',    'estado' => 'aprobado',  'fecha_solicitud' => '2026-01-05', 'tipo_solicitud' => 'insumos'],
    ['folio' => 'SOL-0002', 'departamento' => 'Compras',    'estado' => 'pendiente', 'fecha_solicitud' => '2026-01-12', 'tipo_solicitud' => 'insumos'],
    ['folio' => 'SOL-0003', 'departamento' => 'Recursos Humanos', 'estado' => 'aprobado', 'fecha_solicitud' => '2026-01-18', 'tipo_solicitud' => 'permiso'],
    ['folio' => 'SOL-0004', 'departamento' => 'Mantenimiento', 'estado' => 'rechazado', 'fecha_solicitud' => '2026-01-22', 'tipo_solicitud' => 'reparacion'],
    ['folio' => 'SOL-0005', 'departamento' => 'Compras',    'estado' => 'aprobado',  'fecha_solicitud' => '2026-02-02', 'tipo_solicitud' => 'insumos'],
    ['folio' => 'SOL-0006', 'departamento' => 'Recursos Humanos', 'estado' => 'pendiente', 'fecha_solicitud' => '2026-02-10', 'tipo_solicitud' => 'permiso'],
];

foreach ($datosFicticios as $fila) {
    $sentencia->execute($fila);
}

fwrite(STDOUT, "Base de datos inicializada con " . count($datosFicticios) . " solicitudes ficticias." . PHP_EOL);
fwrite(STDOUT, "DSN: {$config['db_dsn']}" . PHP_EOL);
