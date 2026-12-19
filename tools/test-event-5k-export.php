<?php
/** CLI-only export checks using synthetic records; no database access or downloads. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__ . '/test-event-5k.php';

$test_export_admin = true;
$test_export_nonce = true;
$test_export_queries = array();
$test_export_temp_files = array();
$test_export_temp_fail = false;
function current_user_can($capability) { return $capability === 'manage_options' && $GLOBALS['test_export_admin']; }
function admin_url($path) { return 'https://example.test/wp-admin/' . $path; }
function wp_nonce_url($url, $action) { return $url . '&_wpnonce=test-nonce'; }
function check_admin_referer($action) {
    if (!$GLOBALS['test_export_nonce']) throw new RuntimeException('Nonce rejected');
}
function wp_die($message, $title = '', $args = array()) { throw new RuntimeException('Denied: ' . ($args['response'] ?? 0)); }
function wp_tempnam($prefix) {
    if ($GLOBALS['test_export_temp_fail']) return false;
    $file = tempnam(sys_get_temp_dir(), $prefix);
    $GLOBALS['test_export_temp_files'][] = $file;
    return $file;
}
function get_post_time($format, $gmt, $post) { return '13/12/2026 10:00'; }
function get_post_meta($post_id, $key, $single) {
    $values = array(
        'nombre' => $post_id === 1 ? "María O'Connor & Pérez" : ($post_id === 2 ? '=2+3' : 'Participante ' . $post_id),
        'celular' => $post_id === 2 ? '012345678' : '999888777',
        'zona' => $post_id === 1 ? 'El Álamo' : '',
        'participante' => $post_id % 2 === 0 ? 'corredor' : 'vecino',
        'promociones' => $post_id === 1 ? '1' : '0',
        'privacidad' => '1',
        'consentimiento_fecha' => '2026-12-13 10:00:00',
    );
    return $values[$key] ?? '';
}
class WP_Query {
    public $posts = array();
    public function __construct($args) {
        $GLOBALS['test_export_queries'][] = $args;
        $start = ($args['paged'] - 1) * $args['posts_per_page'] + 1;
        for ($id = $start; $id <= min(501, $start + $args['posts_per_page'] - 1); $id++) {
            $this->posts[] = (object) array('ID' => $id, 'post_title' => 'Participante ' . $id);
        }
    }
}

ob_start(); therapyflex_5k_export_button('tf_5k_registro'); $button = ob_get_clean();
check(str_contains($button, 'Descargar Excel') && str_contains($button, '_wpnonce='), 'Download button or nonce missing');
ob_start(); therapyflex_5k_export_button('page'); therapyflex_5k_export_button('tf_5k_registro', 'bottom');
check(ob_get_clean() === '', 'Export button appeared outside the intended toolbar');
$test_export_admin = false;
ob_start(); therapyflex_5k_export_button('tf_5k_registro'); check(ob_get_clean() === '', 'Non-admin saw export button');
try { therapyflex_5k_download_excel(); throw new RuntimeException('Expected permission denial'); }
catch (RuntimeException $error) { check($error->getMessage() === 'Denied: 403', 'Permission gate failed'); }
$test_export_admin = true;
$test_export_nonce = false;
try { therapyflex_5k_download_excel(); throw new RuntimeException('Expected nonce denial'); }
catch (RuntimeException $error) { check($error->getMessage() === 'Nonce rejected', 'Nonce gate failed'); }
check(count($test_export_queries) === 0, 'Unauthorized request read private records');
$test_export_nonce = true;

$sample = therapyflex_5k_build_excel(therapyflex_5k_export_rows());
check(!is_wp_error($sample), 'Excel generation failed');
$zip = new PharData($sample);
$sheet = simplexml_load_string($zip['xl/worksheets/sheet1.xml']->getContent());
$sheet->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
check(count($sheet->xpath('//s:row')) === 502, 'Pagination lost exported records');
check(count($sheet->xpath('//s:f')) === 0, 'User input became an Excel formula');
check((string) $sheet->xpath('//s:c[@r="A2"]/s:is/s:t')[0] === "María O'Connor & Pérez", 'Unicode or XML escaping changed the name');
check((string) $sheet->xpath('//s:c[@r="A3"]/s:is/s:t')[0] === '=2+3', 'Formula-like text changed');
check((string) $sheet->xpath('//s:c[@r="B3"]/s:is/s:t')[0] === '012345678', 'Phone number lost its leading zero');
check((string) $sheet->xpath('//s:c[@r="C2"]/s:is/s:t')[0] === 'El Álamo', 'Zone missing');
check(count($test_export_queries) === 2, 'Export must fetch all pages');
foreach ($test_export_queries as $query) {
    check($query['post_type'] === 'tf_5k_registro', 'Export queried another post type');
    check($query['post_status'] === array('private', 'publish'), 'Trash or drafts included in export');
}
unset($zip);
$empty = therapyflex_5k_build_excel(array());
check(!is_wp_error($empty), 'Empty export failed');
$failing_rows = (function () { yield array('First row'); throw new RuntimeException('Simulated query failure'); })();
check(is_wp_error(therapyflex_5k_build_excel($failing_rows)), 'Partial export was reported as successful');
$test_export_temp_fail = true;
check(is_wp_error(therapyflex_5k_build_excel(array())), 'Temporary-file error was ignored');
$test_export_temp_fail = false;

if (!empty($argv[1])) {
    if (!is_dir($argv[1])) mkdir($argv[1], 0700, true);
    copy($sample, $argv[1] . '/registros-5k-comas-test.xlsx');
    copy($empty, $argv[1] . '/registros-5k-comas-empty.xlsx');
}
unlink($sample);
unlink($empty);
foreach ($test_export_temp_files as $file) check(!is_file($file), 'Temporary export data was left behind');
echo "PASS: admin permissions, nonce, toolbar, 501 records across pages, zones, Unicode, safe text cells, empty export, error handling and temporary-file cleanup.\n";
