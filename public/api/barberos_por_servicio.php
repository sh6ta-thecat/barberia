<?php
/**
 * Devuelve los barberos que pueden realizar al menos uno de los servicios pedidos.
 * GET: servicios=1,2,3  (CSV de ids)
 * (En esta versión, cualquier barbero activo puede hacer cualquier servicio;
 *  si más adelante agregas tabla barbero_servicio, se filtra aquí.)
 */
require_once __DIR__ . '/../../config/conexion.php';
require_once __DIR__ . '/../../dao/BarberoDAO.php';
require_once __DIR__ . '/../../dao/ServicioDAO.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$ids = array_filter(array_map('intval', explode(',', $_GET['servicios'] ?? '')));
if (!$ids) { echo json_encode(['barberos' => []]); exit; }

// Valida que los servicios existan
$servicioDAO = new ServicioDAO();
$validos = $servicioDAO->buscarPorIds($ids);
if (count($validos) !== count($ids)) {
    http_response_code(400);
    echo json_encode(['error' => 'Servicios inválidos']);
    exit;
}

// Por ahora todos los barberos activos
$barberos = (new BarberoDAO())->listarActivos();
$out = array_map(fn($b) => [
    'id_barbero'   => (int)$b['id_barbero'],
    'nombre'       => $b['nombre'],
    'especialidad' => $b['especialidad'],
], $barberos);

echo json_encode(['barberos' => $out]);