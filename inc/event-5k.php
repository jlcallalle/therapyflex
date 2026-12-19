<?php
/** Landing and private campaign registrations for 5K Comas. */
defined('ABSPATH') || exit;
require_once __DIR__ . '/event-5k-export.php';

/** Keep the public landing and the submission endpoint in the same campaign state. */
function therapyflex_5k_campaign_closed() {
    return true;
}

function therapyflex_5k_participants() {
    return array(
        'vecino' => 'Soy vecino o asistente al evento',
        'corredor' => 'Participé en la carrera 5K',
    );
}

function therapyflex_5k_zones() {
    return array('Comas', 'Carabayllo', 'Los Olivos', 'Independencia', 'Puente Piedra', 'Otro distrito');
}

function therapyflex_5k_assets() {
    if (!is_page('5k-comas')) return;
    foreach (array('css' => 'style', 'js' => 'script') as $extension => $type) {
        $relative = '/assets/' . $extension . '/event-5k.' . $extension;
        $url = get_template_directory_uri() . $relative;
        $version = filemtime(get_template_directory() . $relative);
        if ($type === 'style') wp_enqueue_style('therapyflex-5k', $url, array(), $version);
        else wp_enqueue_script('therapyflex-5k', $url, array(), $version, true);
    }
}
add_action('wp_enqueue_scripts', 'therapyflex_5k_assets');

function therapyflex_5k_register() {
    register_post_type('tf_5k_registro', array(
        'labels' => array('name' => 'Registros 5K Comas', 'singular_name' => 'Registro 5K Comas', 'edit_item' => 'Ver registro 5K Comas'),
        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_rest' => false,
        'exclude_from_search' => true,
        'menu_icon' => 'dashicons-awards',
        'supports' => array('title'),
        'capabilities' => array(
            'edit_post' => 'manage_options', 'read_post' => 'manage_options', 'delete_post' => 'manage_options',
            'edit_posts' => 'manage_options', 'edit_others_posts' => 'manage_options', 'publish_posts' => 'manage_options',
            'read_private_posts' => 'manage_options', 'delete_posts' => 'manage_options', 'create_posts' => 'do_not_allow',
        ),
        'map_meta_cap' => false,
    ));
}
add_action('init', 'therapyflex_5k_register');

function therapyflex_5k_field($input, $key) {
    return isset($input[$key]) && is_string($input[$key]) ? trim(wp_unslash($input[$key])) : '';
}

/** Validate before any personal data is stored. */
function therapyflex_5k_validate($input) {
    $name = sanitize_text_field(therapyflex_5k_field($input, 'nombre'));
    $phone = preg_replace('/[\s()+.\-]/', '', therapyflex_5k_field($input, 'celular'));
    if (preg_match('/^\+?51(9\d{8})$/', $phone, $match)) $phone = $match[1];
    $type = therapyflex_5k_field($input, 'participante');
    $zone = therapyflex_5k_field($input, 'zona');
    if (therapyflex_5k_field($input, 'website') !== '' ||
        strlen($name) < 3 || strlen($name) > 180 ||
        !preg_match('/^9\d{8}$/', $phone) ||
        !isset(therapyflex_5k_participants()[$type]) ||
        ($zone !== '' && !in_array($zone, therapyflex_5k_zones(), true)) ||
        therapyflex_5k_field($input, 'privacidad') !== '1') {
        return new WP_Error('invalid', 'Revisa los campos y acepta la autorización de datos.');
    }
    return array(
        'nombre' => $name,
        'celular' => $phone,
        'participante' => $type,
        'zona' => $zone,
        'privacidad' => '1',
        'promociones' => therapyflex_5k_field($input, 'promociones') === '1' ? '1' : '0',
    );
}

/** Store separately from appointments; a campaign request does not confirm a booking. */
function therapyflex_5k_save($input) {
    if (therapyflex_5k_campaign_closed()) {
        return new WP_Error('closed', 'La campaña de registro 5K Comas ha finalizado. Puedes contactarnos por WhatsApp para consultar sobre tu atención.');
    }
    if (!wp_verify_nonce(therapyflex_5k_field($input, 'tf5k_nonce'), 'tf5k_register')) {
        return new WP_Error('expired', 'La sesión del formulario venció. Recarga la página e inténtalo otra vez.');
    }
    $data = therapyflex_5k_validate($input);
    if (is_wp_error($data)) return $data;
    $rate_key = 'tf5k_' . hash_hmac('sha256', $data['celular'], wp_salt('nonce'));
    if (get_transient($rate_key)) return new WP_Error('recent', 'Ya recibimos un registro con este celular hace unos instantes.');
    $data['consentimiento_fecha'] = current_time('mysql');
    $data['consentimiento_texto'] = 'He leído la política de privacidad y autorizo el tratamiento de mis datos para gestionar este beneficio.';
    $data['promociones_texto'] = 'Deseo recibir futuras promociones y beneficios de TherapyFlex por WhatsApp.';
    $data['politica_url'] = home_url('/privacidad/');
    $data['campana'] = '5k-comas';
    $data['estado'] = 'Pendiente de contacto';
    $post_id = wp_insert_post(wp_slash(array(
        'post_type' => 'tf_5k_registro',
        'post_status' => 'private',
        'post_title' => $data['nombre'] . ' — 5K Comas',
        'meta_input' => $data,
    )), true);
    if (is_wp_error($post_id) || !$post_id) return new WP_Error('error', 'No pudimos guardar el registro. Inténtalo otra vez.');
    set_transient($rate_key, 1, MINUTE_IN_SECONDS);
    return $post_id;
}

function therapyflex_5k_submit() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        wp_safe_redirect(home_url('/5k-comas/#registro'));
        exit;
    }
    $result = therapyflex_5k_save($_POST);
    $status = is_wp_error($result) ? $result->get_error_code() : 'ok';
    wp_safe_redirect(add_query_arg('registro', $status, home_url('/5k-comas/')) . '#registro', 303);
    exit;
}
add_action('admin_post_nopriv_therapyflex_5k', 'therapyflex_5k_submit');
add_action('admin_post_therapyflex_5k', 'therapyflex_5k_submit');

function therapyflex_5k_meta_boxes() {
    add_meta_box('tf5k-detail', 'Datos y autorizaciones del registro', 'therapyflex_5k_detail', 'tf_5k_registro', 'normal', 'high');
}
add_action('add_meta_boxes', 'therapyflex_5k_meta_boxes');

function therapyflex_5k_detail($post) {
    if (!current_user_can('manage_options')) return;
    $labels = array(
        'nombre' => 'Nombres y apellidos', 'celular' => 'Celular / WhatsApp', 'participante' => 'Tipo de participante',
        'zona' => 'Zona', 'estado' => 'Estado', 'consentimiento_fecha' => 'Fecha de autorización',
        'privacidad' => 'Autorización de datos', 'promociones' => 'Promociones por WhatsApp',
        'consentimiento_texto' => 'Texto autorizado', 'promociones_texto' => 'Texto de la opción de promociones', 'politica_url' => 'Política informada',
    );
    echo '<table class="widefat striped"><tbody>';
    foreach ($labels as $key => $label) {
        $value = get_post_meta($post->ID, $key, true);
        if ($key === 'participante') $value = therapyflex_5k_participants()[$value] ?? $value;
        if (in_array($key, array('privacidad', 'promociones'), true)) $value = $value === '1' ? 'Sí' : 'No';
        echo '<tr><th scope="row">' . esc_html($label) . '</th><td>' . esc_html($value ?: '—') . '</td></tr>';
    }
    echo '</tbody></table>';
}

add_filter('manage_tf_5k_registro_posts_columns', function ($columns) {
    return array('cb' => $columns['cb'], 'title' => 'Participante', 'tf5k_phone' => 'Celular', 'tf5k_zone' => 'Zona', 'tf5k_type' => 'Campaña', 'tf5k_marketing' => 'Promociones', 'date' => 'Fecha');
});
add_action('manage_tf_5k_registro_posts_custom_column', function ($column, $post_id) {
    if ($column === 'tf5k_phone') echo esc_html(get_post_meta($post_id, 'celular', true));
    if ($column === 'tf5k_zone') echo esc_html(get_post_meta($post_id, 'zona', true) ?: '—');
    if ($column === 'tf5k_type') echo esc_html(therapyflex_5k_participants()[get_post_meta($post_id, 'participante', true)] ?? '');
    if ($column === 'tf5k_marketing') echo get_post_meta($post_id, 'promociones', true) === '1' ? 'Sí' : 'No';
}, 10, 2);
