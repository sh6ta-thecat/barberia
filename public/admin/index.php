<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/CitaDAO.php';
require_once __DIR__ . '/../../dao/BarberoDAO.php';
require_once __DIR__ . '/../../dao/ServicioDAO.php';

requireRol('admin');

$citaDAO   = new CitaDAO();
$hoy       = date('Y-m-d');
$citasHoy  = $citaDAO->listarConFiltros($hoy);
$citasTot  = $citaDAO->listarConFiltros();
$pendientes = 0; $confirmadas = 0; $hoyCount = count($citasHoy);
foreach ($citasTot as $c) {
    if ($c['estado'] === 'pendiente')  $pendientes++;
    if ($c['estado'] === 'confirmada') $confirmadas++;
}
$barberosCount  = count((new BarberoDAO())->listarActivos());
$serviciosCount = count((new ServicioDAO())->listarActivos());

$seccion   = 'dash';
$titulo    = 'Dashboard';
$subtitulo = 'Resumen general del sistema';
include __DIR__ . '/../../includes/admin_header.php';
?>

<div class="kpi-grid">
    <div class="kpi"><div class="label">Citas hoy</div><div class="value"><?= $hoyCount ?></div></div>
    <div class="kpi"><div class="label">Pendientes</div><div class="value"><?= $pendientes ?></div></div>
    <div class="kpi"><div class="label">Confirmadas</div><div class="value"><?= $confirmadas ?></div></div>
    <div class="kpi"><div class="label">Barberos activos</div><div class="value"><?= $barberosCount ?></div></div>
    <div class="kpi"><div class="label">Servicios activos</div><div class="value"><?= $serviciosCount ?></div></div>
</div>

<h2>Citas de hoy (<?= htmlspecialchars(date('d/m/Y')) ?>)</h2>
<?php if (!$citasHoy): ?>
    <p class="meta">No hay citas programadas para hoy.</p>
<?php else: ?>
    <table class="table">
        <thead><tr><th>#</th><th>Hora</th><th>Cliente</th><th>Barbero</th><th>Servicios</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($citasHoy as $c): ?>
            <tr>
                <td><?= (int)$c['id_cita'] ?></td>
                <td><?= htmlspecialchars(substr($c['hora_inicio'],0,5)) ?>–<?= htmlspecialchars(substr($c['hora_fin'],0,5)) ?></td>
                <td><?= htmlspecialchars($c['cliente_nombre']) ?></td>
                <td><?= htmlspecialchars($c['barbero_nombre']) ?></td>
                <td><?= htmlspecialchars($c['servicios'] ?? '') ?></td>
                <td><span class="badge badge-<?= htmlspecialchars($c['estado']) ?>"><?= htmlspecialchars($c['estado']) ?></span></td>
                <td><a class="btn-sm btn-outline" href="<?= BASE_URL ?>/admin/citas.php?id=<?= (int)$c['id_cita'] ?>">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/admin_footer.php'; ?>