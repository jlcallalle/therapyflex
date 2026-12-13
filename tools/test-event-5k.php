<?php
/** CLI-only checks. Uses real WordPress sanitization and an in-memory persistence adapter. No DB writes or messages. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
define('ABSPATH', dirname(__DIR__, 4) . '/');
define('MINUTE_IN_SECONDS', 60);
require ABSPATH . 'wp-includes/plugin.php';
require ABSPATH . 'wp-includes/class-wp-error.php';
require ABSPATH . 'wp-includes/formatting.php';
require ABSPATH . 'wp-includes/kses.php';
function wp_allowed_protocols() { return array('https', 'http', 'file', 'tel'); }
function _canonical_charset($charset) { return $charset; }
function is_utf8_charset() { return true; }
function is_wp_error($value) { return $value instanceof WP_Error; }
function wp_verify_nonce($nonce, $action) { return $nonce === 'test-nonce' && $action === 'tf5k_register'; }
function wp_salt($scheme) { return 'test-only-salt'; }
function current_time($format) { return '2026-12-12 10:00:00'; }
function home_url($path = '/') { return 'https://example.test' . $path; }
function get_transient($key) { return $GLOBALS['test_transients'][$key] ?? false; }
function set_transient($key, $value, $ttl) { $GLOBALS['test_transients'][$key] = $value; }
function wp_insert_post($post, $return_error = false) {
    if (!empty($GLOBALS['test_fail_insert'])) return new WP_Error('db_error', 'Simulated failure');
    $GLOBALS['test_posts'][] = wp_unslash($post);
    return count($GLOBALS['test_posts']);
}
require dirname(__DIR__) . '/inc/event-5k.php';
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }
$valid = array('tf5k_nonce' => 'test-nonce', 'nombre' => 'María Pérez', 'celular' => '+51 999 888 777', 'participante' => 'vecino', 'zona' => 'Comas', 'privacidad' => '1');
$test_transients = array();
$test_posts = array();
check(therapyflex_5k_save($valid) === 1, 'Valid registration failed');
$stored = $test_posts[0];
check($stored['post_status'] === 'private' && $stored['post_type'] === 'tf_5k_registro', 'Registration must be private');
check($stored['meta_input']['celular'] === '999888777', 'Phone normalization failed');
check($stored['meta_input']['promociones'] === '0', 'Marketing must be opt-in');
check($stored['meta_input']['privacidad'] === '1' && !empty($stored['meta_input']['consentimiento_fecha']), 'Consent evidence missing');
check(therapyflex_5k_save($valid)->get_error_code() === 'recent', 'Duplicate submission not throttled');
foreach (array('tf5k_nonce' => '', 'nombre' => array('injected'), 'celular' => '123', 'participante' => 'forged', 'zona' => 'forged', 'privacidad' => '', 'website' => 'spam') as $field => $value) {
    $bad = $valid; $bad[$field] = $value;
    check(is_wp_error(therapyflex_5k_save($bad)), 'Invalid field accepted: ' . $field);
}
check(count($test_posts) === 1, 'Invalid request persisted');
$removed = $valid; $removed['participante'] = 'vale';
check(is_wp_error(therapyflex_5k_save($removed)), 'Removed participant option accepted');
$second = $valid; $second['celular'] = '988777666'; $second['participante'] = 'corredor'; $second['promociones'] = '1'; $second['nombre'] = "Ana O\\'Connor <b>Pérez</b>"; $second['zona'] = '';
check(therapyflex_5k_save($second) === 2, 'Runner registration failed');
check($test_posts[1]['meta_input']['promociones'] === '1', 'Marketing selection not stored');
check($test_posts[1]['meta_input']['nombre'] === "Ana O'Connor Pérez", 'Name sanitization/escaping failed');
$third = $valid; $third['celular'] = '977666555'; $third['participante'] = 'corredor';
$test_fail_insert = true;
check(therapyflex_5k_save($third)->get_error_code() === 'error', 'Storage failure reported as success');
$test_fail_insert = false;
check(therapyflex_5k_save($third) === 3, 'Failed insert must allow retry');

if (($argv[1] ?? '') === '--preview') {
    function language_attributes() { echo 'lang="es"'; }
    function body_class($class) { echo 'class="' . esc_attr($class) . '"'; }
    function wp_body_open() {}
    function wp_head() {
        echo '<title>5K Comas · TherapyFlex</title><link rel="stylesheet" href="' . get_template_directory_uri() . '/assets/css/event-5k.css">';
    }
    function wp_footer() { echo '<script src="' . get_template_directory_uri() . '/assets/js/event-5k.js"></script>'; }
    function get_template_directory_uri() { return 'file:///' . str_replace('\\', '/', dirname(__DIR__)); }
    function get_template_directory() { return dirname(__DIR__); }
    function get_header() { require dirname(__DIR__) . '/header.php'; }
    function get_footer() { require dirname(__DIR__) . '/footer.php'; }
    function bloginfo($key) { if ($key === 'template_url') echo get_template_directory_uri(); }
    function is_front_page() { return false; }
    function is_page($slug = '') { return $slug === '' || $slug === '5k-comas'; }
    function is_page_template($template = '') { return false; }
    function is_singular($type = '') { return false; }
    function get_post() { return (object) array('post_name' => '5k-comas'); }
    function get_post_field($field, $post) { return $post->$field ?? ''; }
    function number_format_i18n($number, $decimals = 0) { return number_format($number, $decimals); }
    function _n($singular, $plural, $count, $domain = '') { return $count === 1 ? $singular : $plural; }
    function get_option($name, $default = false) { return $default; }
    function nocache_headers() {}
    function have_posts() { return false; }
    function admin_url($path) { return 'https://example.test/wp-admin/' . $path; }
    function wp_nonce_field($action = -1, $name = '_wpnonce') { echo '<input type="hidden" name="' . esc_attr($name) . '" value="test-nonce">'; }
    function checked($a, $b) { if ($a === $b) echo 'checked'; }
    if (($argv[3] ?? '') === 'success') $_GET['registro'] = 'ok';
    ob_start();
    require dirname(__DIR__) . '/page-5k-comas.php';
    file_put_contents($argv[2], ob_get_clean());
}
echo "PASS: validation, nonce, consent, phone normalization, private storage, opt-in, duplicate protection, sanitization and storage failure.\n";
