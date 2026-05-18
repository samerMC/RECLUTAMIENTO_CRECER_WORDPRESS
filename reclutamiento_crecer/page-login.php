<?php
/*
Template Name: Login Personalizado
*/

if (isset($_SESSION['usuario_autenticado']) && $_SESSION['usuario_autenticado'] === true) {
    wp_redirect(site_url('/portal-empleos'));
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = sanitize_email($_POST['correo'] ?? '');
    $password = sanitize_text_field($_POST['password'] ?? '');

    if (empty($correo) || empty($password)) {
        $error_message = 'Debe ingresar correo y contraseña.';
    } else {
        $resultado = rc_api_login($correo, $password);

        if (isset($resultado['success']) && $resultado['success'] === true) {
            $_SESSION['usuario_autenticado'] = true;
            $_SESSION['usuario_correo'] = $resultado['data']['correo'] ?? $correo;
            $_SESSION['usuario_id'] = $resultado['data']['usuario'] ?? null;

            wp_redirect(site_url('/portal-empleos'));
            exit;
        } else {
            $error_message = $resultado['message'] ?? 'Correo o contraseña incorrectos.';
        }
    }
}

get_header();
?>

<main class="login-page">
    <section class="login-card">

        <div class="login-header">
            <h1>RECLUTAMIENTO<br>CRECER</h1>
            <ul>
                <li>Temas y plugins</li>
                <li>Diseño responsive del sitio y uso de SEO</li>
            </ul>
        </div>

        <div class="login-body">
            <div class="wordpress-logo">W</div>

            <?php if (!empty($error_message)) : ?>
                <div class="login-error">
                    <?php echo esc_html($error_message); ?>
                </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="">
                <div class="form-group">
                    <label for="correo">Nombre de usuario o dirección de correo electrónico</label>
                    <input type="email" id="correo" name="correo" autocomplete="email">
                    <small class="field-error" id="correoError"></small>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>

                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" autocomplete="current-password">
                        <button type="button" id="togglePassword" class="toggle-password">👁</button>
                    </div>

                    <small class="field-error" id="passwordError"></small>
                </div>

                <div class="login-options">
                    <label>
                        <input type="checkbox" name="remember">
                        Recuérdame
                    </label>

                    <button type="submit" class="btn-login">Acceder</button>
                </div>
            </form>

            <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
        </div>

    </section>
</main>

<?php
get_footer();
?>