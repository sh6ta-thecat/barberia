<?php
/**
 * includes/admin_header.php
 * Cabecera del panel ADMIN (rol 'admin').
 */
require_once __DIR__ . '/layout.php';

$titulo   = $titulo   ?? 'Panel';
$subtitulo= $subtitulo?? '';
$seccion  = $seccion  ?? '';

render_html_head($titulo);
?>
<div class="panel-layout panel-layout--admin">
    <aside class="panel-sidebar panel-sidebar--admin">
        <div class="panel-brand">
            <span class="panel-brand-icon">💈</span>
            <span class="panel-brand-text">
                <strong>Barbería</strong>
                <small>Administración</small>
            </span>
        </div>
        <nav class="panel-nav">
            <span class="panel-nav-label">Principal</span>
            <a href="<?= BASE_URL ?>/admin/index.php"     class="panel-link <?= $seccion==='dash'?'is-active':'' ?>">
                <span class="ico">📊</span> Dashboard
            </a>
            <a href="<?= BASE_URL ?>/admin/citas.php"     class="panel-link <?= $seccion==='citas'?'is-active':'' ?>">
                <span class="ico">📅</span> Citas
            </a>
            <a href="<?= BASE_URL ?>/admin/reportes.php"  class="panel-link <?= $seccion==='reportes'?'is-active':'' ?>">
                <span class="ico">📈</span> Reportes
            </a>

            <span class="panel-nav-label">Catálogo</span>
            <a href="<?= BASE_URL ?>/admin/barberos.php"  class="panel-link <?= $seccion==='barberos'?'is-active':'' ?>">
                <span class="ico">💈</span> Barberos
            </a>
            <a href="<?= BASE_URL ?>/admin/servicios.php" class="panel-link <?= $seccion==='servicios'?'is-active':'' ?>">
                <span class="ico">✂️</span> Servicios
            </a>

            <span class="panel-nav-label">Sistema</span>
            <a href="<?= BASE_URL ?>/index.php"           class="panel-link">
                <span class="ico">🌐</span> Sitio público
            </a>
            <a href="<?= BASE_URL ?>/logout.php"          class="panel-link panel-link--danger">
                <span class="ico">🚪</span> Cerrar sesión
            </a>
        </nav>
    </aside>
    <main class="panel-main">
        <?php render_topbar($titulo, $subtitulo); ?>
        <section class="panel-content">
            <?php render_flashes(); ?>