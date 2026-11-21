<?php
/**
 * Cancela una cita del cliente logueado.
 * POST: id_cita
 * Respuesta JSON: {exito:bool, msg:string}
 */
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../services/CitaService.php';

header('Content-Type: application/json; charset=utf-8');

if (!estaLogueado() || ($_SESSION['rol'] ?? '') !== 'cliente') {
    http_response_code(403);
    echo json_encode(['exito' => false, 'msg' => 'No autorizado']);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['exito' => false, 'msg' => 'Método no permitido']);
    exit;
}

$idCita = (int)($_POST['id_cita'] ?? 0);
if ($idCita <= 0) {
    echo json_encode(['exito' => false, 'msg' => 'id_cita inválido']);
    exit;
}

try {
    $svc = new CitaService();
    $res = $svc->cancelar($idCita, (int)$_SESSION['id_usuario']);
    echo json_encode($res);
} catch (Throwable $e) {
    error_log('[api/cancelar_cita] '.$e->getMessage());
    http_response_code(500);
    echo json_encode(['exito' => false, 'msg' => 'Error interno']);
}