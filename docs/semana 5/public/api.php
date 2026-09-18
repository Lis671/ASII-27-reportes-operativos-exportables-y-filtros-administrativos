<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$ruta = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($ruta !== '/api/v1/reportes/operativos') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(404);
    echo json_encode(['error' => 'no_encontrado', 'detail' => 'Ruta no existe.'], JSON_UNESCAPED_UNICODE);

    exit;
}

crear_controlador_api()->reporteOperativo();