<?php
/**
 * public/api/horarios_disponibles.php
 * Endpoint AJAX. Devuelve JSON con los slots libres para un barbero/fecha/duración.
 *
 * Parámetros GET:
 *   id_barbero  (int, requerido)
 *   fecha       (YYYY-MM-DD, requerido)
 *   duracion    (int minutos, opcional, default DURACION_DEFAULT_MIN)
 */
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../dao/HorarioDAO.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Solo GET
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$idBarbero = (int)($_GET['id_barbero'] ?? 0);
$fecha     = trim($_GET['fecha'] ?? '');
$duracion  = (int)($_GET['duracion'] ?? 0);

if ($idBarbero <= 0) {
    echo json_encode(['error' => 'id_barbero inválido']);
    exit;
}

$dt = DateTime::createFromFormat('Y-m-d', $fecha);
if (!$dt || $dt->format('Y-m-d') !== $fecha) {
    echo json_encode(['error' => 'fecha inválida']);
    exit;
}

// No permitir fechas pasadas
if ($fecha < date('Y-m-d')) {
    echo json_encode(['slots' => [], 'nota' => 'fecha pasada']);
    exit;
}

if ($duracion <= 0) $duracion = DURACION_DEFAULT_MIN;
$duracion = min(max($duracion, 5), 240);

try {
    $dao   = new HorarioDAO();
    $slots = $dao->calcularSlotsDisponibles($idBarbero, $fecha, $duracion);
    echo json_encode(['slots' => $slots, 'duracion' => $duracion]);
} catch (Throwable $e) {
    error_log('[api/horarios_disponibles] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error interno']);
}