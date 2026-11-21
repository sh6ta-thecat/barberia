<?php
/** includes/navbar.php — topbar minimalista */
$u = usuarioActual();
?>
<header class="topbar">
    <a class="logo" href="<?= BASE_URL ?>/index.php">BARBERÍA</a>
    <nav class="menu">
        <?php if (estaLogueado()): ?>
            <?php if ($u['rol'] === 'cliente'): ?>
                <a href="<?= BASE_URL ?>/mis_citas.php">Mis citas</a>
                <a class="btn-outline-light" href="<?= BASE_URL ?>/reservar.php">Reservar</a>
            <?php elseif ($u['rol'] === 'barbero'): ?>
                <a class="btn-outline-light" href="<?= BASE_URL ?>/barbero/agenda.php">Mi agenda</a>
            <?php elseif ($u['rol'] === 'admin'): ?>
                <a class="btn-outline-light" href="<?= BASE_URL ?>/admin/index.php">Panel</a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/logout.php">Salir</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/login.php">Entrar</a>
            <a class="btn-outline-light" href="<?= BASE_URL ?>/registro.php">Reservar cita</a>
        <?php endif; ?>
    </nav>
</header>