<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$accion = $_GET['accion'] ?? 'reporte';
if ($accion !== 'reporte') {
    http_response_code(404);
    echo 'Ruta no encontrada.';

    exit;
}

$controlador = crear_controlador();

$controlador->filtrar(
    desde: $_GET['desde'] ?? null,
    hasta: $_GET['hasta'] ?? null,
    tenant: $_GET['tenant'] ?? null,
    formato: $_GET['formato'] ?? 'web',
);