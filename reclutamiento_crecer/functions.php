<?php

function rc_iniciar_sesion_php() {
    if (!session_id()) {
        session_start();
    }
}
add_action('init', 'rc_iniciar_sesion_php');

function rc_cargar_assets() {
    wp_enqueue_style(
        'rc-main-css',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'rc-login-js',
        get_template_directory_uri() . '/assets/js/login.js',
        array(),
        '1.0',
        true
    );

    wp_enqueue_script(
        'rc-portal-carousel-js',
        get_template_directory_uri() . '/assets/js/portal-carousel.js',
        array(),
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'rc_cargar_assets');

function rc_api_login($correo, $password) {
    $api_url = 'https://localhost:7056/api/v1/auth/login';

    $response = wp_remote_post($api_url, array(
        'headers' => array(
            'Content-Type' => 'application/json'
        ),
        'body' => json_encode(array(
            'correo' => $correo,
            'password' => $password
        )),
        'timeout' => 15,
        'sslverify' => false
    ));

    if (is_wp_error($response)) {
        return array(
            'success' => false,
            'message' => 'No se pudo conectar con el servicio de autenticación.'
        );
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (!$data) {
        return array(
            'success' => false,
            'message' => 'Respuesta inválida del servicio de autenticación.'
        );
    }

    return $data;
}

function rc_cerrar_sesion() {
    if (isset($_GET['rc_logout']) && $_GET['rc_logout'] === '1') {

        if (isset($_SESSION['usuario_autenticado'])) {
            unset($_SESSION['usuario_autenticado']);
        }

        if (isset($_SESSION['usuario_correo'])) {
            unset($_SESSION['usuario_correo']);
        }

        if (isset($_SESSION['usuario_id'])) {
            unset($_SESSION['usuario_id']);
        }

        session_destroy();

        wp_redirect(site_url('/login'));
        exit;
    }
}
add_action('init', 'rc_cerrar_sesion');