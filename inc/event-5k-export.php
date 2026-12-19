<?php
/** Admin-only XLSX export. Personal data stays in temporary files outside public uploads. */
defined('ABSPATH') || exit;

function therapyflex_5k_export_button($post_type, $which = 'top') {
    if ($post_type !== 'tf_5k_registro' || $which !== 'top' || !current_user_can('manage_options')) return;
    $url = wp_nonce_url(admin_url('admin-post.php?action=therapyflex_5k_excel'), 'therapyflex_5k_excel');
    echo ' <a class="button button-primary" href="' . esc_url($url) . '" title="Descargar todos los registros activos de 5K Comas">Descargar Excel</a> ';
}
add_action('restrict_manage_posts', 'therapyflex_5k_export_button', 10, 2);

/** Fetch in batches so the export includes every page without loading everything into memory. */
function therapyflex_5k_export_rows() {
    $page = 1;
    do {
        $query = new WP_Query(array(
            'post_type' => 'tf_5k_registro',
            'post_status' => array('private', 'publish'),
            'posts_per_page' => 500,
            'paged' => $page++,
            'orderby' => 'ID',
            'order' => 'ASC',
            'no_found_rows' => true,
            'update_post_term_cache' => false,
        ));
        foreach ($query->posts as $post) {
            $type = get_post_meta($post->ID, 'participante', true);
            yield array(
                get_post_meta($post->ID, 'nombre', true) ?: $post->post_title,
                get_post_meta($post->ID, 'celular', true),
                get_post_meta($post->ID, 'zona', true),
                therapyflex_5k_participants()[$type] ?? $type,
                get_post_meta($post->ID, 'promociones', true) === '1' ? 'Sí' : 'No',
                get_post_meta($post->ID, 'privacidad', true) === '1' ? 'Sí' : 'No',
                get_post_time('d/m/Y H:i', false, $post),
                get_post_meta($post->ID, 'consentimiento_fecha', true),
            );
        }
    } while (count($query->posts) === 500);
}

function therapyflex_5k_excel_row($xml, $values, $number, $style = 0) {
    $xml->startElement('row');
    $xml->writeAttribute('r', (string) $number);
    foreach (array_values($values) as $column => $value) {
        $text = is_scalar($value) ? wp_check_invalid_utf8((string) $value) : '';
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text);
        $text = function_exists('mb_substr') ? mb_substr($text, 0, 32767, 'UTF-8') : substr($text, 0, 32767);
        $xml->startElement('c');
        $xml->writeAttribute('r', chr(65 + $column) . $number);
        // Inline strings preserve phone numbers and keep user input from becoming Excel formulas.
        $xml->writeAttribute('t', 'inlineStr');
        $xml->writeAttribute('s', (string) $style);
        $xml->startElement('is');
        $xml->startElement('t');
        $xml->writeAttribute('xml:space', 'preserve');
        $xml->text($text);
        $xml->endElement();
        $xml->endElement();
        $xml->endElement();
    }
    $xml->endElement();
}

/** Build a genuine XLSX with native PHP facilities (ZipArchive or PharData). */
function therapyflex_5k_build_excel($rows) {
    if (!class_exists('XMLWriter') || (!class_exists('ZipArchive') && !class_exists('PharData'))) {
        return new WP_Error('excel_unavailable', 'El servidor necesita XMLWriter y ZipArchive o Phar para generar Excel.');
    }
    $sheet = wp_tempnam('tf5k-sheet');
    $archive = wp_tempnam('tf5k-excel');
    if (!$sheet || !$archive) {
        if ($sheet) unlink($sheet);
        if ($archive) unlink($archive);
        return new WP_Error('excel_temp', 'No se pudo crear el archivo temporal para la descarga.');
    }
    $zip = null;
    try {
        $xml = new XMLWriter();
        if (!$xml->openURI($sheet)) throw new RuntimeException('Unable to open worksheet');
        $xml->startDocument('1.0', 'UTF-8', 'yes');
        $xml->startElementNS(null, 'worksheet', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $xml->startElement('sheetViews');
        $xml->startElement('sheetView');
        $xml->writeAttribute('workbookViewId', '0');
        $xml->startElement('pane');
        foreach (array('ySplit' => '1', 'topLeftCell' => 'A2', 'activePane' => 'bottomLeft', 'state' => 'frozen') as $key => $value) $xml->writeAttribute($key, $value);
        $xml->endElement(); $xml->endElement(); $xml->endElement();
        $xml->startElement('cols');
        foreach (array(34, 18, 22, 40, 24, 24, 24, 24) as $index => $width) {
            $xml->startElement('col');
            foreach (array('min' => $index + 1, 'max' => $index + 1, 'width' => $width, 'customWidth' => 1) as $key => $value) $xml->writeAttribute($key, (string) $value);
            $xml->endElement();
        }
        $xml->endElement();
        $xml->startElement('sheetData');
        therapyflex_5k_excel_row($xml, array('Participante', 'Celular', 'Zona', 'Campaña', 'Promociones por WhatsApp', 'Autorización de datos', 'Fecha de registro', 'Fecha de autorización'), 1, 1);
        $number = 1;
        foreach ($rows as $row) {
            if (++$number > 1048576) throw new RuntimeException('Excel row limit exceeded');
            therapyflex_5k_excel_row($xml, $row, $number);
            if ($number % 500 === 0) $xml->flush();
        }
        $xml->endElement();
        $xml->startElement('autoFilter');
        $xml->writeAttribute('ref', 'A1:H' . $number);
        $xml->endElement();
        $xml->endElement();
        $xml->endDocument();
        $xml->flush();
        unset($xml);

        $parts = array(
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Registros 5K Comas" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
            'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF0E584A"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="2"><xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/><xf numFmtId="49" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1"/></cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>',
        );
        if (class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($archive, ZipArchive::OVERWRITE) !== true) throw new RuntimeException('Unable to create ZIP');
        } else {
            // PharData can create ZIP containers even when the optional zip extension is absent.
            unlink($archive);
            $zip = new PharData($archive, 0, null, Phar::ZIP);
        }
        foreach ($parts as $name => $content) {
            if ($zip->addFromString($name, $content) === false) throw new RuntimeException('Unable to write workbook part');
        }
        if ($zip->addFile($sheet, 'xl/worksheets/sheet1.xml') === false) throw new RuntimeException('Unable to add worksheet');
        if ($zip instanceof ZipArchive && !$zip->close()) throw new RuntimeException('Unable to close ZIP');
        unset($zip);
        return $archive;
    } catch (Throwable $error) {
        unset($zip);
        if (is_file($archive)) unlink($archive);
        return new WP_Error('excel_error', 'No se pudo generar el archivo Excel. Inténtalo otra vez.');
    } finally {
        if (is_file($sheet)) unlink($sheet);
    }
}

function therapyflex_5k_download_excel() {
    if (!current_user_can('manage_options')) wp_die('No tienes permiso para descargar estos registros.', '', array('response' => 403));
    check_admin_referer('therapyflex_5k_excel');
    $file = therapyflex_5k_build_excel(therapyflex_5k_export_rows());
    if (is_wp_error($file)) wp_die(esc_html($file->get_error_message()), '', array('response' => 500));
    try {
        while (ob_get_level() > 0) ob_end_clean();
        nocache_headers();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="registros-5k-comas-' . wp_date('Y-m-d-His') . '.xlsx"');
        header('Content-Length: ' . filesize($file));
        header('X-Content-Type-Options: nosniff');
        readfile($file);
    } finally {
        if (is_file($file)) unlink($file);
    }
    exit;
}
add_action('admin_post_therapyflex_5k_excel', 'therapyflex_5k_download_excel');
