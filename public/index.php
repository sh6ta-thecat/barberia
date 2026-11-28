<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../dao/ServicioDAO.php';
require_once __DIR__ . '/../dao/BarberoDAO.php';

$servicios = (new ServicioDAO())->listarActivos();
$barberos  = (new BarberoDAO())->listarActivos();

$titulo = 'Inicio';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-inner">
        <div class="hero-card">
            <span class="hero-tagline">Reserva online</span>
            <h1>La mejor barbería</h1>
            <p>
                Vive una experiencia de barbería clásica con un toque moderno.
                Nuestros barberos expertos te ofrecen cortes de precisión,
                afeitados tradicionales y un trato cercano en un ambiente único.
            </p>
            <?php if (estaLogueado() && usuarioActual()['rol'] === 'cliente'): ?>
                <a class="btn btn-hero" href="<?= BASE_URL ?>/reservar.php">Reservar una cita</a>
            <?php elseif (!estaLogueado()): ?>
                <a class="btn btn-hero" href="<?= BASE_URL ?>/registro.php">Reservar una cita</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- SERVICIOS -->
<section class="section" id="servicios">
    <div class="container">
        <h2 class="section-title">Nuestros servicios</h2>

        <div class="services-grid">
            <?php foreach ($servicios as $s): ?>
                <article class="service-card">
                    <?php 
                    // Verificamos si hay imagen en la BD y si el archivo existe físicamente
                    $rutaImg = BASE_URL . '/../assets/img/servicios/' . $s['imagen'];
                    $tieneImagen = !empty($s['imagen']) && file_exists(__DIR__ . '/../assets/img/servicios/' . $s['imagen']);
                    ?>
                    
                    <div class="service-card-img img-placeholder"
                         style="<?= $tieneImagen ? "background-image:url('$rutaImg'); background-size: cover;" : '' ?>">
                        <?php if (!$tieneImagen): ?>
                            <?= htmlspecialchars($s['nombre']) ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="service-card-body">
                        <h3><?= htmlspecialchars($s['nombre']) ?></h3>
                        <p class="service-card-price">
                            <strong>S/ <?= number_format((float)$s['precio'], 2) ?></strong>
                        </p>
                        <p class="service-card-meta"><?= (int)$s['duracion_min'] ?> min</p>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$servicios): ?>
                <div class="empty-state">
                    <h3>Pronto publicaremos nuestros servicios</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- BLOQUE VERDE -->
<section class="about-block">
    <div class="about-grid">
        <div class="about-photo"
             style="background-image:url('<?= BASE_URL ?>/../assets/img/about-photo.png');">
        </div>
        <div class="about-text">
            <p class="lead">
                En Barbería creemos que un buen corte de pelo es mucho más que estética:
                es un momento para ti.
            </p>
            <p>
                Nuestro equipo combina técnicas tradicionales con tendencias actuales
                para que salgas por la puerta sintiéndote mejor de lo que entraste.
                Espacio acogedor, música cuidada, café y una conversación honesta
                te esperan en cada visita.
            </p>
            <p>
                Reserva tu cita en segundos: elige a tu barbero favorito,
                el servicio que necesitas y el horario que mejor te venga.
                Nosotros nos encargamos del resto.
            </p>
        </div>
    </div>
</section>

<!-- EQUIPO (opcional, mantiene tu lógica original) -->
<?php if ($barberos): ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Nuestro equipo</h2>
        <div class="team-grid">
            <?php foreach ($barberos as $b): ?>
                <article class="team-card">
                    <div class="team-avatar"
                         style="<?php if (!empty($b['foto'])): ?>background-image:url('<?= htmlspecialchars(BASE_URL . '/../assets/img/barberos/' . $b['foto']) ?>');<?php endif; ?>">
                        <?php if (empty($b['foto'])): ?>
                            <?= htmlspecialchars(mb_substr($b['nombre'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($b['nombre']) ?></h3>
                    <p class="role"><?= htmlspecialchars($b['especialidad'] ?? 'Barbero profesional') ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>