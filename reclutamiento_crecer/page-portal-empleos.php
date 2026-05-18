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

        <div class="jobs-grid">
            <?php get_template_part('template-parts/empleo', 'atencion-cliente'); ?>
            <?php get_template_part('template-parts/empleo', 'contabilidad'); ?>
            <?php get_template_part('template-parts/empleo', 'tecnologia'); ?>
        </div>

    </section>
</main>

<?php
get_footer();
?>