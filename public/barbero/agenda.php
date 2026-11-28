<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/CitaDAO.php';

requireRol('barbero');
$u = usuarioActual();

$pdo = Conexion::get();
$stmt = $pdo->prepare("SELECT id_barbero FROM barbero WHERE id_usuario = ? LIMIT 1");
$stmt->execute([$u['id_usuario']]);
$idBarbero = (int)$stmt->fetchColumn();
if (!$idBarbero) { http_response_code(403); die('No eres un barbero registrado'); }

$citaDAO = new CitaDAO();

// Cambio de estado permitido al barbero
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'estado') {
    $res = $citaDAO->cambiarEstado(
        (int)($_POST['id_cita'] ?? 0),
        $_POST['estado'] ?? '',
        'barbero',
        $u['id_usuario']
    );
    flash($res['exito'] ? 'success' : 'error', $res['exito'] ? 'Estado actualizado.' : $res['msg']);
    // Recargar la misma semana
    header('Location: agenda.php?semana='.urlencode($_POST['semana'] ?? date('Y-m-d'))); exit;
}

// Lógica de navegación por semanas
$fechaBase = $_GET['semana'] ?? date('Y-m-d');
$timestamp = strtotime($fechaBase);
$diaSemana = date('N', $timestamp); // 1=Lunes, 7=Domingo

// Calcular el Lunes de esta semana
$lunes = date('Y-m-d', strtotime(($diaSemana == 7 ? '-6' : '-' . ($diaSemana - 1)) . ' days', $timestamp));
$domingo = date('Y-m-d', strtotime('+6 days', strtotime($lunes)));

// Botones de semanas
$semanaAnterior = date('Y-m-d', strtotime('-7 days', strtotime($lunes)));
$semanaSiguiente = date('Y-m-d', strtotime('+7 days', strtotime($lunes)));

// Obtener las citas de TODA la semana
// Necesitamos un método en el DAO o hacemos la consulta aquí. 
// Usaremos la conexión PDO directa para simplificar, agrupando por fecha.
$sql = "SELECT c.*, u.nombre AS cliente_nombre, u.telefono AS cliente_telefono,
               GROUP_CONCAT(s.nombre SEPARATOR ', ') AS servicios
        FROM cita c
        INNER JOIN usuario u ON u.id_usuario = c.id_cliente
        LEFT JOIN cita_servicio cs ON cs.id_cita = c.id_cita
        LEFT JOIN servicio s ON s.id_servicio = cs.id_servicio
        WHERE c.id_barbero = ? AND c.fecha BETWEEN ? AND ?
        GROUP BY c.id_cita
        ORDER BY c.fecha, c.hora_inicio";
$stmt = $pdo->prepare($sql);
$stmt->execute([$idBarbero, $lunes, $domingo]);
$citasSemana = $stmt->fetchAll();

// Agrupar citas por día (Y-m-d)
$citasPorDia = [];
foreach ($citasSemana as $c) {
    $citasPorDia[$c['fecha']][] = $c;
}

$seccion   = 'agenda';
$titulo    = 'Mi agenda semanal';
$subtitulo = date('d/m/Y', strtotime($lunes)) . ' al ' . date('d/m/Y', strtotime($domingo));
include __DIR__ . '/../../includes/barbero_header.php';
?>

<!-- Controles de semana -->
<div class="page-header" style="margin-bottom: 1.5rem;">
    <div class="toolbar" style="margin:0; flex:1; display:flex; gap:0.5rem; align-items:center; justify-content: space-between;">
        <div style="display:flex; gap:0.5rem; align-items:center;">
            <a href="?semana=<?= $semanaAnterior ?>" class="btn-outline btn-sm">&larr; Semana Anterior</a>
            <a href="?semana=<?= date('Y-m-d') ?>" class="btn-ghost btn-sm">Esta semana</a>
            <a href="?semana=<?= $semanaSiguiente ?>" class="btn-outline btn-sm">Semana Siguiente &rarr;</a>
        </div>
        
        <form method="get" style="display:flex; align-items:center; gap:0.5rem; margin:0;">
            <label style="font-size:0.8rem; color:#64748b; margin:0;">Ir a fecha:</label>
            <input type="date" name="semana" value="<?= htmlspecialchars($fechaBase) ?>" required style="padding: .3rem .5rem; font-size: .85rem;">
            <button class="btn btn-sm" type="submit">Ver</button>
        </form>
    </div>
</div>

<!-- Tablero Semanal -->
<div class="week-board">
    <?php 
    for ($i = 0; $i < 7; $i++): 
        $diaActual = date('Y-m-d', strtotime("+$i days", strtotime($lunes)));
        $esHoy = ($diaActual === date('Y-m-d'));
        $citasDia = $citasPorDia[$diaActual] ?? [];
        $totalDia = count($citasDia);
    ?>
        <div class="day-column <?= $esHoy ? 'is-today' : '' ?>">
            <div class="day-header">
                <span class="day-name"><?= date('D', strtotime($diaActual)) ?></span>
                <span class="day-date"><?= date('d/m', strtotime($diaActual)) ?></span>
                <?php if ($esHoy): ?><span class="badge badge-atendida" style="margin-left:auto; font-size:0.65rem;">Hoy</span><?php endif; ?>
            </div>
            
            <div class="day-body">
                <?php if (empty($citasDia)): ?>
                    <div class="day-empty">Sin citas</div>
                <?php else: ?>
                    <?php foreach ($citasDia as $c): ?>
                        <div class="cita-card status-<?= htmlspecialchars($c['estado']) ?>">
                            <div class="cita-time">
                                <?= htmlspecialchars(substr($c['hora_inicio'],0,5)) ?> - <?= htmlspecialchars(substr($c['hora_fin'],0,5)) ?>
                            </div>
                            <div class="cita-client"><?= htmlspecialchars($c['cliente_nombre']) ?></div>
                            <div class="cita-services"><?= htmlspecialchars($c['servicios'] ?? '') ?></div>
                            
                            <div class="cita-footer">
                                <span class="badge badge-<?= htmlspecialchars($c['estado']) ?>"><?= htmlspecialchars($c['estado']) ?></span>
                                
                                <?php if (in_array($c['estado'], ['pendiente','confirmada'], true)): ?>
                                    <form method="post" style="margin:0; padding:0;">
                                        <input type="hidden" name="op" value="estado">
                                        <input type="hidden" name="id_cita" value="<?= (int)$c['id_cita'] ?>">
                                        <input type="hidden" name="semana" value="<?= htmlspecialchars($fechaBase) ?>">
                                        
                                        <!-- Botones rápidos para cambiar estado -->
                                        <div style="display:flex; gap:0.25rem; margin-top:0.5rem;">
                                            <?php if ($c['estado'] === 'pendiente'): ?>
                                                <button type="submit" name="estado" value="confirmada" class="btn-sm" style="padding:0.2rem 0.4rem; font-size:0.7rem; flex:1;" title="Confirmar">✓</button>
                                            <?php endif; ?>
                                            <button type="submit" name="estado" value="atendida" class="btn-sm" style="padding:0.2rem 0.4rem; font-size:0.7rem; flex:1;" title="Atendida">✔️</button>
                                            <button type="submit" name="estado" value="no_asistio" class="btn-danger btn-sm" style="padding:0.2rem 0.4rem; font-size:0.7rem; flex:1;" title="No asistió">✖</button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endfor; ?>
</div>

<?php include __DIR__ . '/../../includes/barbero_footer.php'; ?>