<?php
/**
 * includes/barbero_header.php
 * Cabecera del panel BARBERO (rol 'barbero').
 * Interfaz distinta: menú más compacto, acento distinto (verde/dorado),
 * y datos útiles para el barbero (fecha, agenda del día).
 */
require_once __DIR__ . '/layout.php';

$titulo    = $titulo    ?? 'Mi panel';
$subtitulo = $subtitulo ?? '';
$seccion   = $seccion   ?? '';

render_html_head($titulo);
?>
<div class="panel-layout panel-layout--barbero">
    <aside class="panel-sidebar panel-sidebar--barbero">
        <div class="panel-brand">
            <span class="panel-brand-icon">✂️</span>
            <span class="panel-brand-text">
                <strong>Barbería</strong>
                <small>Área de barbero</small>
            </span>
        </div>
        <nav class="panel-nav">
            <span class="panel-nav-label">Mi trabajo</span>
            <a href="<?= BASE_URL ?>/barbero/agenda.php?fecha=<?= date('Y-m-d') ?>"
               class="panel-link <?= $seccion==='agenda'?'is-active':'' ?>">
                <span class="ico">📅</span> Agenda de hoy
            </a>
            <a href="<?= BASE_URL ?>/barbero/agenda.php?fecha=<?= date('Y-m-d', strtotime('+1 day')) ?>"
               class="panel-link">
                <span class="ico">➡️</span> Mañana
            </a>
            <a href="<?= BASE_URL ?>/barbero/agenda.php?fecha=<?= date('Y-m-d', strtotime('+7 days')) ?>"
               class="panel-link">
                <span class="ico">🗓️</span> Próxima semana
            </a>

            <span class="panel-nav-label">Sistema</span>
            <a href="<?= BASE_URL ?>/index.php"  class="panel-link">
                <span class="ico">🌐</span> Sitio público
            </a>
            <a href="<?= BASE_URL ?>/logout.php" class="panel-link panel-link--danger">
                <span class="ico">🚪</span> Cerrar sesión
            </a>
        </nav>

        <div class="panel-sidebar-footer">
            <div class="panel-tip">
                <strong>💡 Tip</strong>
                <p>Marca las citas como <em>atendida</em> al terminar para que el admin vea los ingresos actualizados.</p>
            </div>
        </div>
    </aside>
    <main class="panel-main">
        <?php render_topbar($titulo, $subtitulo); ?>
        <section class="panel-content">
            <?php render_flashes(); ?>