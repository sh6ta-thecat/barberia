<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../services/AuthService.php';

redirigirSiLogueado();

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        $error = 'Completa todos los campos';
    } else {
        $svc = new AuthService();
        $res = $svc->login($email, $password);
        if ($res['exito']) {
            $destino = match ($res['rol']) {
                'admin'   => BASE_URL . '/admin/index.php',
                'barbero' => BASE_URL . '/barbero/agenda.php',
                default   => BASE_URL . '/mis_citas.php',
            };
            header('Location: ' . $destino); exit;
        }
        $error = $res['msg'];
    }
}

$titulo = 'Entrar';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="form-page">
    <div class="form-card">
        <h1>Entrar</h1>
        <p class="form-sub">Accede para gestionar tus citas.</p>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Email
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required autofocus>
            </label>
            <label>Contraseña
                <input type="password" name="password" required>
            </label>
            <button class="btn" type="submit">Entrar</button>
        </form>
        <p class="form-foot">¿No tienes cuenta? <a href="<?= BASE_URL ?>/registro.php">Regístrate</a></p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>