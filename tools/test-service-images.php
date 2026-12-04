<?php
/** CLI integration check using WordPress's real GD editor, without a database. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
define('ABSPATH', dirname(__DIR__, 4) . '/');
define('WPINC', 'wp-includes');
define('WP_DEBUG', false);
define('DAY_IN_SECONDS', 86400);
require ABSPATH . WPINC . '/plugin.php';
require ABSPATH . WPINC . '/class-wp-error.php';
require ABSPATH . WPINC . '/shortcodes.php';
require ABSPATH . WPINC . '/media.php';
function is_wp_error($value) { return $value instanceof WP_Error; }
function __($text) { return $text; }
function wp_cache_get() { return false; }
function wp_cache_set() { return true; }
function wp_raise_memory_limit() { return false; }
function wp_is_stream($path) { return str_contains($path, '://'); }
function wp_get_image_mime($path) { return getimagesize($path)['mime']; }
function wp_get_mime_types() { return array('jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'); }
function wp_get_default_extension_for_mime_type($mime) { return array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp')[$mime] ?? false; }
function wp_check_filetype($path) { return array('type' => wp_get_image_mime($path)); }
function wp_basename($path, $suffix = '') { return basename($path, $suffix); }
function trailingslashit($path) { return rtrim($path, '/\\') . '/'; }
function wp_filesize($path) { return filesize($path); }
function wp_fuzzy_number_match($a, $b, $precision = 1) { return abs($a - $b) <= $precision; }
function wp_mkdir_p($path) { return is_dir($path) || mkdir($path, 0777, true); }
function wp_generate_password() { return bin2hex(random_bytes(6)); }
function wp_delete_file($path) { return unlink($path); }
function get_post_thumbnail_id($id) { return isset($GLOBALS['fixtures'][$id]) ? $id : 0; }
function get_the_title($id) { return 'Servicio ' . $id; }
function get_attached_file($id) { return $GLOBALS['fixtures'][$id] ?? false; }
function wp_upload_dir() { return array('basedir' => $GLOBALS['output'], 'baseurl' => 'https://example.test/uploads', 'error' => false); }
function esc_url($value) { return $value; }
function esc_attr($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
require dirname(__DIR__) . '/inc/performance.php';
$output = sys_get_temp_dir() . '/therapyflex-cards-' . bin2hex(random_bytes(4));
$fixtures = array(
    1 => ABSPATH . 'wp-content/uploads/2025/07/fisioterapia-general.png',
    2 => ABSPATH . 'wp-content/uploads/2025/07/desgarro.png',
    3 => ABSPATH . 'wp-content/uploads/2025/08/fisioterapia-geriatrica.png',
    4 => ABSPATH . 'wp-content/uploads/2025/08/fisioterapia-pediatrica.png',
    5 => ABSPATH . 'wp-content/uploads/2025/08/descarga.jpg',
);
foreach ($fixtures as $id => $source) {
    $html = therapyflex_service_card_image($id, '380px');
    if (!str_contains($html, '.webp') || !str_contains($html, 'loading="lazy"')) {
        throw new RuntimeException('Generation failed: ' . $id . ' ' . $html);
    }
    $files = glob($output . '/therapyflex-cards/' . $id . '-*.webp');
    if (count($files) !== 2) throw new RuntimeException('Expected two derivatives');
    $times = array_map('filemtime', $files);
    if (therapyflex_service_card_image($id, '380px') !== $html || array_map('filemtime', $files) !== $times) {
        throw new RuntimeException('Warm cache changed');
    }
    foreach ($files as $file) {
        $size = getimagesize($file);
        if ('image/webp' !== $size['mime'] || !in_array($size[0], array(480, 960), true)) throw new RuntimeException('Invalid derivative');
        echo basename($source) . ' ' . $size[0] . 'px: ' . filesize($file) . " bytes\n";
    }
}
if ('' !== therapyflex_service_card_image(999, '380px')) throw new RuntimeException('Missing attachment fallback failed');
foreach (glob($output . '/therapyflex-cards/*.webp') as $file) unlink($file);
rmdir($output . '/therapyflex-cards');
rmdir($output);
echo "PASS: cold/warm cache, real WordPress GD WebP, responsive output, missing-attachment fallback.\n";
