<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../services/CitaService.php';

requireRol('cliente');
$u = usuarioActual();

// Acción de cancelar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'cancelar') {
    $idCita = (int)($_POST['id_cita'] ?? 0);
    $svc = new CitaService();
    $res = $svc->cancelar($idCita, $u['id_usuario']);
    if ($res['exito']) {
        flash('success', 'Cita cancelada.');
    } else {
        flash('error', $res['msg']);
    }
    header('Location: ' . BASE_URL . '/mis_citas.php');
    exit;
}

$svc = new CitaService();
$citas = $svc->citasDeCliente($u['id_usuario']);

$titulo = 'Mis citas';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<section>
    <div class="row-between">
        <h1>Mis citas</h1>
        <a class="btn" href="<?= BASE_URL ?>/reservar.php">+ Nueva reserva</a>
    </div>

    <?php if (!$citas): ?>
        <p class="meta">Aún no tienes citas. <a href="<?= BASE_URL ?>/reservar.php">Reserva la primera</a>.</p>
    <?php else: ?>
        <table class="table">
            <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Barbero</th>
                <th>Servicios</th>
                <th>Total</th>
                <th>Estado</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($citas as $c):
                $esActiva = in_array($c['estado'], ['pendiente', 'confirmada'], true);
                $inicio = strtotime($c['fecha'] . ' ' . $c['hora_inicio']);
                $cancelable = $esActiva && ($inicio - time()) >= CANCELACION_MIN_MINUTOS * 60;
            ?>
                <tr>
                    <td><?= (int)$c['id_cita'] ?></td>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                    <td><?= htmlspecialchars(substr($c['hora_inicio'], 0, 5)) ?>–<?= htmlspecialchars(substr($c['hora_fin'], 0, 5)) ?></td>
                    <td><?= htmlspecialchars($c['barbero_nombre']) ?></td>
                    <td><?= htmlspecialchars($c['servicios'] ?? '') ?></td>
                    <td>S/ <?= number_format((float)$c['total'], 2) ?></td>
                    <td><span class="badge badge-<?= htmlspecialchars($c['estado']) ?>"><?= htmlspecialchars($c['estado']) ?></span></td>
                    <td>
                        <?php if ($cancelable): ?>
                            <form method="post" onsubmit="return confirm('¿Cancelar esta cita?');">
                                <input type="hidden" name="accion" value="cancelar">
                                <input type="hidden" name="id_cita" value="<?= (int)$c['id_cita'] ?>">
                                <button class="btn-danger" type="submit">Cancelar</button>
                            </form>
                        <?php elseif ($esActiva): ?>
                            <small class="meta">No cancelable</small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>