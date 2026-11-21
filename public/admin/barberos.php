<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../dao/BarberoDAO.php';
require_once __DIR__ . '/../../dao/UsuarioDAO.php';
require_once __DIR__ . '/../../dao/HorarioDAO.php';

requireRol('admin');

$barberoDAO  = new BarberoDAO();
$usuarioDAO  = new UsuarioDAO();
$horarioDAO  = new HorarioDAO();

$accion = $_GET['accion'] ?? 'listar';
$id     = (int)($_GET['id'] ?? 0);

// --- Crear barbero ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email  = trim(strtolower($_POST['email'] ?? ''));
    $tel    = trim($_POST['telefono'] ?? '');
    $pass   = $_POST['password'] ?? '';
    $esp    = trim($_POST['especialidad'] ?? '');
    $bio    = trim($_POST['bio'] ?? '');

    if ($usuarioDAO->existeEmail($email)) {
        flash('error','Ese email ya está registrado.');
    } elseif ($usuarioDAO->existeTelefono($tel)) {
        flash('error','Ese teléfono ya está registrado.');
    } elseif (strlen($pass) < 6) {
        flash('error','Contraseña muy corta (mín. 6).');
    } else {
        $res = $barberoDAO->crear($nombre,$email,$tel,$pass,$esp ?: null,$bio ?: null);
        if ($res['exito']) {
            // Horario por defecto L-V 09-19, Sáb 09-14
            $bloques = [];
            foreach ([1,2,3,4,5] as $d) $bloques[] = ['dia_semana'=>$d,'hora_inicio'=>'09:00:00','hora_fin'=>'19:00:00'];
            $bloques[] = ['dia_semana'=>6,'hora_inicio'=>'09:00:00','hora_fin'=>'14:00:00'];
            $horarioDAO->reemplazarHorario($res['id_barbero'], $bloques);
            flash('success','Barbero creado correctamente.');
        } else {
            flash('error', $res['msg']);
        }
    }
    header('Location: '.BASE_URL.'/admin/barberos.php'); exit;
}

// --- Editar perfil ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'editar') {
    $idB = (int)($_POST['id_barbero'] ?? 0);
    $barberoDAO->actualizarPerfil(
        $idB,
        trim($_POST['especialidad'] ?? '') ?: null,
        trim($_POST['bio'] ?? '') ?: null
    );
    flash('success','Perfil actualizado.');
    header('Location: '.BASE_URL.'/admin/barberos.php'); exit;
}

// --- Activar/Desactivar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['op'] ?? '') === 'toggle') {
    $idU = (int)($_POST['id_usuario'] ?? 0);
    $u   = $usuarioDAO->buscarPorId($idU);
    if ($u) $u->isActivo() ? $usuarioDAO->desactivar($idU) : $usuarioDAO->activar($idU);
    flash('success','Estado actualizado.');
    header('Location: '.BASE_URL.'/admin/barberos.php'); exit;
}

$barberos = $barberoDAO->listarActivos(); // activos + inactivos: usamos listarTodos si lo deseas
// Para incluir inactivos, hacemos query directa rápida:
$todos = (new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]))
        ->query("SELECT b.id_barbero,b.id_usuario,b.especialidad,u.nombre,u.email,u.telefono,u.activo
                 FROM barbero b INNER JOIN usuario u ON u.id_usuario=b.id_usuario
                 ORDER BY u.nombre")->fetchAll();

$seccion   = 'barberos';
$titulo    = 'Barberos';
$subtitulo = 'Gestiona el equipo y sus perfiles';
include __DIR__ . '/../../includes/admin_header.php';
?>

<div class="toolbar">
    <input type="text" data-filter="#tbl-barberos" placeholder="🔍 Buscar barbero...">
</div>

<?php if ($accion !== 'nuevo'): ?>
    <a class="btn" href="?accion=nuevo">+ Nuevo barbero</a>
<?php endif; ?>

<?php if ($accion === 'nuevo'): ?>
    <section class="form-card" style="margin:1rem 0;">
        <h2>Nuevo barbero</h2>
        <form method="post">
            <input type="hidden" name="op" value="crear">
            <label>Nombre<input type="text" name="nombre" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>Teléfono<input type="tel" name="telefono" required></label>
            <label>Contraseña<input type="password" name="password" minlength="6" required></label>
            <label>Especialidad<input type="text" name="especialidad"></label>
            <label>Bio<textarea name="bio" rows="2"></textarea></label>
            <button class="btn" type="submit">Crear</button>
            <a class="btn-outline" href="barberos.php">Cancelar</a>
        </form>
    </section>
<?php endif; ?>

<table class="table" id="tbl-barberos">
    <thead><tr><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Especialidad</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($todos as $b): ?>
        <tr>
            <td><?= htmlspecialchars($b['nombre']) ?></td>
            <td><?= htmlspecialchars($b['email']) ?></td>
            <td><?= htmlspecialchars($b['telefono'] ?? '') ?></td>
            <td><?= htmlspecialchars($b['especialidad'] ?? '') ?></td>
            <td><?= $b['activo'] ? '<span class="badge badge-atendida">Activo</span>' : '<span class="badge badge-cancelada">Inactivo</span>' ?></td>
            <td>
                <form method="post" style="display:inline">
                    <input type="hidden" name="op" value="toggle">
                    <input type="hidden" name="id_usuario" value="<?= (int)$b['id_usuario'] ?>">
                    <button class="btn-sm btn-outline" type="submit"><?= $b['activo'] ? 'Desactivar' : 'Activar' ?></button>
                </form>
                <a class="btn-sm btn-outline" href="?accion=editar&id=<?= (int)$b['id_barbero'] ?>">Editar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php if ($accion === 'editar' && $id):
    $b = $barberoDAO->buscarPorId($id);
    if ($b): ?>
        <section class="form-card" style="margin:1rem 0;">
            <h2>Editar perfil de <?= htmlspecialchars($b['nombre']) ?></h2>
            <form method="post">
                <input type="hidden" name="op" value="editar">
                <input type="hidden" name="id_barbero" value="<?= (int)$b['id_barbero'] ?>">
                <label>Especialidad<input type="text" name="especialidad" value="<?= htmlspecialchars($b['especialidad'] ?? '') ?>"></label>
                <label>Bio<textarea name="bio" rows="3"><?= htmlspecialchars($b['bio'] ?? '') ?></textarea></label>
                <button class="btn" type="submit">Guardar</button>
                <a class="btn-outline" href="barberos.php">Cancelar</a>
            </form>
        </section>
    <?php endif; endif; ?>

<?php include __DIR__ . '/../../includes/admin_footer.php'; ?>