<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/CitaDAO.php';
require_once __DIR__ . '/../../dao/BarberoDAO.php';

requireRol('admin');

$citaDAO = new CitaDAO();
$barberoDAO = new BarberoDAO();

// Cambio de estado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'estado') {
    $res = $citaDAO->cambiarEstado(
        (int)($_POST['id_cita'] ?? 0),
        $_POST['estado'] ?? '',
        'admin',
        usuarioActual()['id_usuario']
    );
    flash($res['exito'] ? 'success' : 'error', $res['exito'] ? 'Estado actualizado.' : $res['msg']);
    header('Location: '.BASE_URL.'/admin/citas.php'.(!empty($_POST['fecha'])?'?fecha='.$_POST['fecha']:'')); exit;
}

$fecha  = $_GET['fecha']  ?? date('Y-m-d');
$estado = $_GET['estado'] ?? null;
$idB    = isset($_GET['id_barbero']) && $_GET['id_barbero'] !== '' ? (int)$_GET['id_barbero'] : null;

$citas     = $citaDAO->listarConFiltros($fecha, $estado, $idB);
$barberos  = $barberoDAO->listarActivos();

$seccion='citas'; $titulo='Citas';
include __DIR__ . '/../../includes/admin_header.php';
?>

<form method="get" class="toolbar">
    <label>Fecha <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>"></label>
    <label>Estado
        <select name="estado">
            <option value="">Todos</option>
            <?php foreach (ESTADOS_CITA as $e): ?>
                <option value="<?= $e ?>" <?= $estado===$e?'selected':'' ?>><?= $e ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Barbero
        <select name="id_barbero">
            <option value="">Todos</option>
            <?php foreach ($barberos as $b): ?>
                <option value="<?= (int)$b['id_barbero'] ?>" <?= $idB===$b['id_barbero']?'selected':'' ?>>
                    <?= htmlspecialchars($b['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="btn" type="submit">Filtrar</button>
    <a class="btn-outline" href="citas.php">Limpiar</a>
</form>

<?php if (!$citas): ?>
    <p class="meta">No hay citas con esos filtros.</p>
<?php else: ?>
    <table class="table">
        <thead><tr><th>#</th><th>Fecha</th><th>Hora</th><th>Cliente</th><th>Barbero</th><th>Servicios</th><th>Estado</th><th>Cambiar</th></tr></thead>
        <tbody>
        <?php foreach ($citas as $c): ?>
            <tr>
                <td><?= (int)$c['id_cita'] ?></td>
                <td><?= htmlspecialchars(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                <td><?= htmlspecialchars(substr($c['hora_inicio'],0,5)) ?></td>
                <td><?= htmlspecialchars($c['cliente_nombre']) ?></td>
                <td><?= htmlspecialchars($c['barbero_nombre']) ?></td>
                <td><?= htmlspecialchars($c['servicios'] ?? '') ?></td>
                <td><span class="badge badge-<?= htmlspecialchars($c['estado']) ?>"><?= htmlspecialchars($c['estado']) ?></span></td>
                <td>
                    <form method="post" style="display:flex;gap:.25rem">
                        <input type="hidden" name="op" value="estado">
                        <input type="hidden" name="id_cita" value="<?= (int)$c['id_cita'] ?>">
                        <input type="hidden" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
                        <select name="estado">
                            <?php foreach (ESTADOS_CITA as $e): ?>
                                <option value="<?= $e ?>" <?= $c['estado']===$e?'selected':'' ?>><?= $e ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn-sm" type="submit">OK</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/admin_footer.php'; ?>