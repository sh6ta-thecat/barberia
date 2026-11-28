<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../services/CitaService.php';

requireRol('cliente');
$u = usuarioActual();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'cancelar') {
    $svc = new CitaService();
    $res = $svc->cancelar((int)($_POST['id_cita'] ?? 0), $u['id_usuario']);
    flash($res['exito'] ? 'success' : 'error', $res['exito'] ? 'Cita cancelada.' : $res['msg']);
    header('Location: ' . BASE_URL . '/mis_citas.php'); exit;
}

$citas = (new CitaService())->citasDeCliente($u['id_usuario']);

$titulo = 'Mis citas';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container row-between">
        <div>
            <h1>Mis citas</h1>
            <p>Consulta el estado de tus reservas y cancela si lo necesitas.</p>
        </div>
        <a class="btn" href="<?= BASE_URL ?>/reservar.php">+ Nueva reserva</a>
    </div>
</div>

<div class="container">
    <?php foreach (getFlashes() as $f): ?>
        <div class="alert alert-<?= htmlspecialchars($f['tipo']) ?>"><?= htmlspecialchars($f['msg']) ?></div>
    <?php endforeach; ?>

    <?php if (!$citas): ?>
        <div class="empty-state">
            <h3>Aún no tienes citas</h3>
            <p>Reserva tu primera cita y empieza a disfrutar del servicio.</p>
            <a class="btn mt-2" href="<?= BASE_URL ?>/reservar.php">Reservar ahora</a>
        </div>
    <?php else: ?>
        <table class="table">
            <thead>
            <tr>
                <th>#</th><th>Fecha</th><th>Hora</th><th>Barbero</th>
                <th>Servicios</th><th>Total</th><th>Estado</th><th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($citas as $c):
                $activa = in_array($c['estado'], ['pendiente','confirmada'], true);
                $inicio = strtotime($c['fecha'] . ' ' . $c['hora_inicio']);
                $cancelable = $activa && ($inicio - time()) >= CANCELACION_MIN_MINUTOS * 60;
            ?>
                <tr>
                    <td><?= (int)$c['id_cita'] ?></td>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                    <td><?= htmlspecialchars(substr($c['hora_inicio'],0,5)) ?>–<?= htmlspecialchars(substr($c['hora_fin'],0,5)) ?></td>
                    <td><?= htmlspecialchars($c['barbero_nombre']) ?></td>
                    <td><?= htmlspecialchars($c['servicios'] ?? '') ?></td>
                    <td>S/ <?= number_format((float)$c['total'], 2) ?></td>
                    <td><span class="badge badge-<?= htmlspecialchars($c['estado']) ?>"><?= htmlspecialchars($c['estado']) ?></span></td>
                    <td>
                        <?php if ($cancelable): ?>
                            <form method="post" onsubmit="return confirm('¿Cancelar esta cita?');">
                                <input type="hidden" name="accion" value="cancelar">
                                <input type="hidden" name="id_cita" value="<?= (int)$c['id_cita'] ?>">
                                <button class="btn-danger btn-sm" type="submit">Cancelar</button>
                            </form>
                        <?php elseif ($activa): ?>
                            <small class="meta">No cancelable</small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>