<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/BarberoDAO.php';
require_once __DIR__ . '/../../dao/CitaDAO.php';

requireRol('barbero');
$u = usuarioActual();

$pdo = Conexion::get();
$stmt = $pdo->prepare("SELECT id_barbero FROM barbero WHERE id_usuario = ? LIMIT 1");
$stmt->execute([$u['id_usuario']]);
$idBarbero = (int)$stmt->fetchColumn();
if (!$idBarbero) { http_response_code(403); die('No eres un barbero registrado'); }

$citaDAO = new CitaDAO();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'estado') {
    $res = $citaDAO->cambiarEstado(
        (int)($_POST['id_cita'] ?? 0),
        $_POST['estado'] ?? '',
        'barbero',
        $u['id_usuario']
    );
    flash($res['exito'] ? 'success' : 'error', $res['exito'] ? 'Estado actualizado.' : $res['msg']);
    header('Location: agenda.php?fecha='.urlencode($_POST['fecha'] ?? date('Y-m-d'))); exit;
}

$fecha = $_GET['fecha'] ?? date('Y-m-d');
$citas = $citaDAO->agendaBarbero($idBarbero, $fecha);

$seccion   = 'agenda';
$titulo    = 'Mi agenda';
$subtitulo = date('l d/m/Y', strtotime($fecha));
include __DIR__ . '/../../includes/barbero_header.php';
?>

<div class="page-header">
    <form method="get" class="toolbar" style="margin:0; flex:1;">
        <label>Fecha <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>"></label>
        <button class="btn" type="submit">Ver</button>
        <a class="btn-outline" href="?fecha=<?= date('Y-m-d') ?>">Hoy</a>
    </form>
</div>

<?php if (!$citas): ?>
    <div class="empty-state">
        <h3>Sin citas para este día</h3>
        <p>Cuando un cliente reserve, aparecerá aquí automáticamente.</p>
    </div>
<?php else: ?>
    <table class="table">
        <thead><tr><th>Hora</th><th>Cliente</th><th>Teléfono</th><th>Servicios</th><th>Estado</th><th>Acción</th></tr></thead>
        <tbody>
        <?php foreach ($citas as $c): ?>
            <tr>
                <td><?= htmlspecialchars(substr($c['hora_inicio'],0,5)) ?>–<?= htmlspecialchars(substr($c['hora_fin'],0,5)) ?></td>
                <td><?= htmlspecialchars($c['cliente_nombre']) ?></td>
                <td><?= htmlspecialchars($c['cliente_telefono'] ?? '') ?></td>
                <td><?= htmlspecialchars($c['servicios'] ?? '') ?></td>
                <td><span class="badge badge-<?= htmlspecialchars($c['estado']) ?>"><?= htmlspecialchars($c['estado']) ?></span></td>
                <td>
                    <?php if (in_array($c['estado'], ['pendiente','confirmada'], true)): ?>
                        <form method="post" style="display:flex;gap:.25rem">
                            <input type="hidden" name="op" value="estado">
                            <input type="hidden" name="id_cita" value="<?= (int)$c['id_cita'] ?>">
                            <input type="hidden" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
                            <select name="estado">
                                <option value="confirmada" <?= $c['estado']==='confirmada'?'selected':'' ?>>confirmada</option>
                                <option value="atendida">atendida</option>
                                <option value="no_asistio">no_asistio</option>
                            </select>
                            <button class="btn-sm" type="submit">OK</button>
                        </form>
                    <?php else: ?>
                        <span class="meta">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/admin_footer.php'; ?>