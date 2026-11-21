<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/ServicioDAO.php';

requireRol('admin');

$dao = new ServicioDAO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    if ($op === 'crear') {
        $dao->crear(
            trim($_POST['nombre'] ?? ''),
            trim($_POST['descripcion'] ?? '') ?: null,
            (float)($_POST['precio'] ?? 0),
            (int)($_POST['duracion_min'] ?? 30),
            trim($_POST['categoria'] ?? 'general')
        );
        flash('success','Servicio creado.');
    } elseif ($op === 'editar') {
        $dao->actualizar(
            (int)($_POST['id_servicio'] ?? 0),
            trim($_POST['nombre'] ?? ''),
            trim($_POST['descripcion'] ?? '') ?: null,
            (float)($_POST['precio'] ?? 0),
            (int)($_POST['duracion_min'] ?? 30),
            trim($_POST['categoria'] ?? 'general'),
            !empty($_POST['activo'])
        );
        flash('success','Servicio actualizado.');
    } elseif ($op === 'desactivar') {
        $dao->desactivar((int)($_POST['id_servicio'] ?? 0));
        flash('success','Servicio desactivado.');
    }
    header('Location: '.BASE_URL.'/admin/servicios.php'); exit;
}

$accion = $_GET['accion'] ?? 'listar';
$id     = (int)($_GET['id'] ?? 0);
$edit   = ($accion === 'editar' && $id) ? $dao->buscarPorId($id) : null;
$servicios = $dao->listarTodos();

$seccion='servicios'; $titulo='Servicios';
include __DIR__ . '/../../includes/admin_header.php';
?>

<?php if ($accion === 'nuevo' || $edit): ?>
    <section class="form-card" style="margin:0 0 1rem;">
        <h2><?= $edit ? 'Editar servicio' : 'Nuevo servicio' ?></h2>
        <form method="post">
            <input type="hidden" name="op" value="<?= $edit ? 'editar' : 'crear' ?>">
            <?php if ($edit): ?><input type="hidden" name="id_servicio" value="<?= (int)$edit['id_servicio'] ?>"><?php endif; ?>
            <label>Nombre<input type="text" name="nombre" value="<?= htmlspecialchars($edit['nombre'] ?? '') ?>" required></label>
            <label>Descripción<textarea name="descripcion" rows="2"><?= htmlspecialchars($edit['descripcion'] ?? '') ?></textarea></label>
            <label>Precio (S/)<input type="number" step="0.01" min="0" name="precio" value="<?= htmlspecialchars($edit['precio'] ?? '0') ?>" required></label>
            <label>Duración (min)<input type="number" min="5" name="duracion_min" value="<?= htmlspecialchars($edit['duracion_min'] ?? '30') ?>" required></label>
            <label>Categoría<input type="text" name="categoria" value="<?= htmlspecialchars($edit['categoria'] ?? 'general') ?>"></label>
            <?php if ($edit): ?>
                <label><input type="checkbox" name="activo" value="1" <?= $edit['activo']?'checked':'' ?>> Activo</label>
            <?php endif; ?>
            <button class="btn" type="submit">Guardar</button>
            <a class="btn-outline" href="servicios.php">Cancelar</a>
        </form>
    </section>
<?php else: ?>
    <a class="btn" href="?accion=nuevo">+ Nuevo servicio</a>
<?php endif; ?>

<table class="table mt-2">
    <thead><tr><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Duración</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($servicios as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['nombre']) ?></td>
            <td><?= htmlspecialchars($s['categoria']) ?></td>
            <td>S/ <?= number_format((float)$s['precio'],2) ?></td>
            <td><?= (int)$s['duracion_min'] ?> min</td>
            <td><?= $s['activo'] ? '<span class="badge badge-atendida">Activo</span>' : '<span class="badge badge-cancelada">Inactivo</span>' ?></td>
            <td>
                <a class="btn-sm btn-outline" href="?accion=editar&id=<?= (int)$s['id_servicio'] ?>">Editar</a>
                <?php if ($s['activo']): ?>
                    <form method="post" style="display:inline" data-confirm="¿Desactivar este servicio?">
                        <input type="hidden" name="op" value="desactivar">
                        <input type="hidden" name="id_servicio" value="<?= (int)$s['id_servicio'] ?>">
                        <button class="btn-sm btn-danger" type="submit">Desactivar</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../../includes/admin_footer.php'; ?>