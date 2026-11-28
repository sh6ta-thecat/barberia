<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/ServicioDAO.php';

requireRol('admin');

$dao = new ServicioDAO();
$carpetaImg = __DIR__ . '/../../assets/img/servicios/';

// Crear la carpeta si no existe
if (!is_dir($carpetaImg)) {
    mkdir($carpetaImg, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $op = $_POST['op'] ?? '';
    
    // Lógica para procesar la imagen
    $nombreImagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $nombreImagen = uniqid('serv_') . '.' . $ext;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $carpetaImg . $nombreImagen);
        }
    }

    if ($op === 'crear') {
        $dao->crear(
            trim($_POST['nombre'] ?? ''),
            trim($_POST['descripcion'] ?? '') ?: null,
            (float)($_POST['precio'] ?? 0),
            (int)($_POST['duracion_min'] ?? 30),
            trim($_POST['categoria'] ?? 'general'),
            $nombreImagen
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
            !empty($_POST['activo']),
            $nombreImagen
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
    <section class="form-card" style="margin:0 0 1rem; max-width: 100%;">
        <h2><?= $edit ? 'Editar servicio' : 'Nuevo servicio' ?></h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="op" value="<?= $edit ? 'editar' : 'crear' ?>">
            <?php if ($edit): ?><input type="hidden" name="id_servicio" value="<?= (int)$edit['id_servicio'] ?>"><?php endif; ?>
            
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label>Nombre<input type="text" name="nombre" value="<?= htmlspecialchars($edit['nombre'] ?? '') ?>" required></label>
                    <label>Descripción<textarea name="descripcion" rows="2"><?= htmlspecialchars($edit['descripcion'] ?? '') ?></textarea></label>
                    <label>Precio (S/)<input type="number" step="0.01" min="0" name="precio" value="<?= htmlspecialchars($edit['precio'] ?? '0') ?>" required></label>
                    <label>Duración (min)<input type="number" min="5" name="duracion_min" value="<?= htmlspecialchars($edit['duracion_min'] ?? '30') ?>" required></label>
                    <label>Categoría<input type="text" name="categoria" value="<?= htmlspecialchars($edit['categoria'] ?? 'general') ?>"></label>
                </div>
                <div>
                    <label>Imagen del servicio
                        <input type="file" name="imagen" accept="image/*" style="margin-top: 0.5rem;">
                    </label>
                    <?php if ($edit && !empty($edit['imagen'])): ?>
                        <div style="margin-top:1rem;">
                            <small class="meta">Imagen actual:</small><br>
                            <img src="<?= BASE_URL ?>/../assets/img/servicios/<?= htmlspecialchars($edit['imagen']) ?>" 
                                 style="max-width: 100%; max-height: 150px; border-radius: 8px; margin-top: 0.5rem;">
                        </div>
                    <?php endif; ?>
                    <?php if ($edit): ?>
                        <label style="margin-top:1rem;"><input type="checkbox" name="activo" value="1" <?= $edit['activo']?'checked':'' ?>> Servicio Activo</label>
                    <?php endif; ?>
                </div>
            </div>
            
            <div style="margin-top:1rem;">
                <button class="btn" type="submit">Guardar</button>
                <a class="btn-outline" href="servicios.php">Cancelar</a>
            </div>
        </form>
    </section>
<?php else: ?>
    <a class="btn" href="?accion=nuevo">+ Nuevo servicio</a>
<?php endif; ?>

<table class="table mt-2">
    <thead><tr><th>Imagen</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Duración</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($servicios as $s): ?>
        <tr>
            <td>
                <?php if (!empty($s['imagen'])): ?>
                    <img src="<?= BASE_URL ?>/../assets/img/servicios/<?= htmlspecialchars($s['imagen']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                <?php else: ?>
                    <span class="meta">Sin foto</span>
                <?php endif; ?>
            </td>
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