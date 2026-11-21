<?php
require_once __DIR__ . '/../includes/auth.php';
http_response_code(403);
$titulo = 'Acceso denegado';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<section class="form-card text-center">
    <h1>403</h1>
    <p>No tienes permiso para acceder a esta sección.</p>
    <a class="btn" href="<?= BASE_URL ?>/index.php">Volver al inicio</a>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>