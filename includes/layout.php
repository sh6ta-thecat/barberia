<?php
/**
 * includes/layout.php
 * Helpers de maquetado compartidos por admin_header.php y barbero_header.php.
 */

function render_html_head(string $titulo, string $extraCss = ''): void
{
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($titulo) ?> · Barbería</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?= BASE_URL ?>/../assets/css/styles.css">
        <link rel="stylesheet" href="<?= BASE_URL ?>/../assets/css/panel.css">
        <?= $extraCss ?>
    </head>
    <body class="panel-body">
    <?php
}

function render_topbar(string $titulo, string $subtitulo = ''): void
{
    $u = usuarioActual();
    ?>
    <header class="panel-topbar">
        <div class="panel-topbar-left">
            <h1><?= htmlspecialchars($titulo) ?></h1>
            <?php if ($subtitulo): ?>
                <p class="panel-subtitle"><?= htmlspecialchars($subtitulo) ?></p>
            <?php endif; ?>
        </div>
        <div class="panel-topbar-right">
            <div class="panel-user">
                <div class="avatar"><?= htmlspecialchars(mb_substr($u['nombre'] ?? '?', 0, 1)) ?></div>
                <div class="panel-user-meta">
                    <span class="panel-user-name"><?= htmlspecialchars($u['nombre'] ?? '') ?></span>
                    <span class="panel-user-role"><?= htmlspecialchars(ucfirst($u['rol'] ?? '')) ?></span>
                </div>
            </div>
        </div>
    </header>
    <?php
}

function render_flashes(): void
{
    foreach (getFlashes() as $f) {
        ?>
        <div class="alert alert-<?= htmlspecialchars($f['tipo']) ?> alert-dismissible">
            <span><?= htmlspecialchars($f['msg']) ?></span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
        <?php
    }
}