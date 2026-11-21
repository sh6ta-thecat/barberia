<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../services/AuthService.php';

redirigirSiLogueado();

$error = null;
$nombre = $email = $telefono = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    if ($password !== $password2) {
        $error = 'Las contraseñas no coinciden';
    } else {
        $svc = new AuthService();
        $res = $svc->registrarCliente($nombre, $email, $telefono, $password);
        if ($res['exito']) {
            flash('success', '¡Cuenta creada! Ya puedes iniciar sesión.');
            header('Location: ' . BASE_URL . '/login.php'); exit;
        }
        $error = $res['msg'];
    }
}

$titulo = 'Crear cuenta';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="form-page">
    <div class="form-card">
        <h1>Crear cuenta</h1>
        <p class="form-sub">Reserva tus citas en segundos.</p>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Nombre completo
                <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>
            </label>
            <label>Email
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </label>
            <label>Teléfono
                <input type="tel" name="telefono" value="<?= htmlspecialchars($telefono) ?>" required>
            </label>
            <label>Contraseña
                <input type="password" name="password" minlength="6" required>
            </label>
            <label>Repetir contraseña
                <input type="password" name="password2" minlength="6" required>
            </label>
            <button class="btn" type="submit">Crear cuenta</button>
        </form>
        <p class="form-foot">¿Ya tienes cuenta? <a href="<?= BASE_URL ?>/login.php">Inicia sesión</a></p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>