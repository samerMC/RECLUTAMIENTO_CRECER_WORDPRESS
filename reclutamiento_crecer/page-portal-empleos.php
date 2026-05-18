<?php
/*
Template Name: Portal de Empleos
*/

if (!isset($_SESSION['usuario_autenticado']) || $_SESSION['usuario_autenticado'] !== true) {
    wp_redirect(site_url('/login'));
    exit;
}

get_header();
?>

<main class="portal-page">
    <section class="portal-header">
        <div class="portal-header-content">
            <div>
                <h1>RECLUTAMIENTO CRECER</h1>

                <?php if (!empty($_SESSION['usuario_correo'])) : ?>
                    <p class="portal-user">
                        Bienvenido, <?php echo esc_html($_SESSION['usuario_correo']); ?>
                    </p>
                <?php endif; ?>
            </div>

            <a href="<?php echo esc_url(site_url('/?rc_logout=1')); ?>" class="btn-logout">
                Cerrar sesión
            </a>
        </div>
    </section>

    <section class="jobs-section" aria-label="Categorías de empleos disponibles">
        <div class="jobs-carousel" id="jobsCarousel">

            <button class="carousel-arrow carousel-arrow-left" id="carouselPrev" aria-label="Anterior">
                &#10094;
            </button>

            <div class="carousel-stage">
                <div class="carousel-item">
                    <?php get_template_part('template-parts/empleo', 'atencion-cliente'); ?>
                </div>

                <div class="carousel-item">
                    <?php get_template_part('template-parts/empleo', 'contabilidad'); ?>
                </div>

                <div class="carousel-item">
                    <?php get_template_part('template-parts/empleo', 'tecnologia'); ?>
                </div>
            </div>

            <button class="carousel-arrow carousel-arrow-right" id="carouselNext" aria-label="Siguiente">
                &#10095;
            </button>
        </div>

        <div class="carousel-dots" id="carouselDots">
            <button class="carousel-dot" data-index="0" aria-label="Ir al slide 1"></button>
            <button class="carousel-dot" data-index="1" aria-label="Ir al slide 2"></button>
            <button class="carousel-dot" data-index="2" aria-label="Ir al slide 3"></button>
        </div>
    </section>
</main>

<?php
get_footer();
?>