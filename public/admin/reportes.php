<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/CitaDAO.php';

requireRol('admin');

$citaDAO = new CitaDAO();
$desde = $_GET['desde'] ?? date('Y-m-01');
$hasta = $_GET['hasta'] ?? date('Y-m-d');

$ingresos = $citaDAO->ingresosPorBarbero($desde, $hasta);
$porDia   = $citaDAO->citasPorDia($desde, $hasta);

$seccion='reportes'; $titulo='Reportes';
include __DIR__ . '/../../includes/admin_header.php';
?>

<form method="get" class="toolbar">
    <label>Desde <input type="date" name="desde" value="<?= htmlspecialchars($desde) ?>"></label>
    <label>Hasta <input type="date" name="hasta" value="<?= htmlspecialchars($hasta) ?>"></label>
    <button class="btn" type="submit">Aplicar</button>
</form>

<h2>Ingresos por barbero (citas atendidas)</h2>
<?php if (!$ingresos): ?>
    <p class="meta">Sin datos.</p>
<?php else: ?>
    <table class="table">
        <thead><tr><th>Barbero</th><th>Citas atendidas</th><th>Ingresos (S/)</th></tr></thead>
        <tbody>
        <?php $tot=0; foreach ($ingresos as $r): $tot += (float)$r['ingresos']; ?>
            <tr>
                <td><?= htmlspecialchars($r['nombre']) ?></td>
                <td><?= (int)$r['citas'] ?></td>
                <td>S/ <?= number_format((float)$r['ingresos'],2) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr><th>Total</th><th></th><th>S/ <?= number_format($tot,2) ?></th></tr>
        </tbody>
    </table>
<?php endif; ?>

<h2>Citas por día</h2>
<?php if (!$porDia): ?>
    <p class="meta">Sin datos.</p>
<?php else: ?>
    <table class="table">
        <thead><tr><th>Fecha</th><th>Total citas</th></tr></thead>
        <tbody>
        <?php foreach ($porDia as $r): ?>
            <tr>
                <td><?= htmlspecialchars(date('d/m/Y', strtotime($r['fecha']))) ?></td>
                <td><?= (int)$r['total'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/admin_footer.php'; ?>