<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../services/CitaService.php';
require_once __DIR__ . '/../dao/ServicioDAO.php';
require_once __DIR__ . '/../dao/BarberoDAO.php';

requireRol('cliente');

$servicios = (new ServicioDAO())->listarActivos();
$barberos  = (new BarberoDAO())->listarActivos();
$u = usuarioActual();

$mensaje = null;
$form = ['id_barbero' => '', 'servicios' => [], 'fecha' => '', 'hora' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['id_barbero'] = (int)($_POST['id_barbero'] ?? 0);
    $form['servicios']  = array_map('intval', $_POST['servicios'] ?? []);
    $form['fecha']      = $_POST['fecha'] ?? '';
    $form['hora']       = $_POST['hora'] ?? '';

    if (!$form['id_barbero'] || empty($form['servicios']) || !$form['fecha'] || !$form['hora']) {
        $mensaje = ['exito' => false, 'msg' => 'Completa todos los campos'];
    } else {
        $svc = new CitaService();
        $mensaje = $svc->reservar(
            $u['id_usuario'],
            $form['id_barbero'],
            $form['servicios'],
            $form['fecha'],
            $form['hora']
        );
        if ($mensaje['exito']) {
            flash('success', 'Cita reservada correctamente. ID #' . $mensaje['id_cita']);
            header('Location: ' . BASE_URL . '/mis_citas.php');
            exit;
        }
    }
}

$titulo = 'Reservar cita';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<section class="form-card">
    <h1>Reservar cita</h1>

    <?php if ($mensaje && !$mensaje['exito']): ?>
        <div class="alert alert-error"><?= htmlspecialchars($mensaje['msg']) ?></div>
    <?php endif; ?>

    <form method="post" id="form-reserva">
        <label>Barbero
            <select name="id_barbero" id="sel-barbero" required>
                <option value="">— Selecciona —</option>
                <?php foreach ($barberos as $b): ?>
                    <option value="<?= (int)$b['id_barbero'] ?>"
                        <?= $form['id_barbero'] == $b['id_barbero'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['nombre']) ?>
                        <?= $b['especialidad'] ? ' · ' . htmlspecialchars($b['especialidad']) : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Servicios (puedes elegir varios)
            <select name="servicios[]" id="sel-servicios" multiple required size="6">
                <?php foreach ($servicios as $s): ?>
                    <option value="<?= (int)$s['id_servicio'] ?>"
                        <?= in_array((int)$s['id_servicio'], $form['servicios'], true) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nombre']) ?> — S/ <?= number_format((float)$s['precio'], 2) ?>
                        (<?= (int)$s['duracion_min'] ?> min)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Fecha
            <input type="date" name="fecha" id="inp-fecha"
                   min="<?= date('Y-m-d') ?>"
                   value="<?= htmlspecialchars($form['fecha']) ?>" required>
        </label>

        <label>Hora disponible
            <select name="hora" id="sel-hora" required>
                <option value="">— Selecciona barbero, servicios y fecha —</option>
            </select>
            <small id="msg-slots" class="meta"></small>
        </label>

        <button class="btn" type="submit">Confirmar reserva</button>
    </form>
</section>

<script>
    window.BARBERIA = {
        apiSlots: '<?= BASE_URL ?>/api/horarios_disponibles.php'
    };
</script>
<script src="<?= BASE_URL ?>/../assets/js/reservar.js"></script>

<?php include __DIR__ . '/../includes/footer.php'; ?>