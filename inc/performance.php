<?php
/** Small, persistent WebP derivatives for service cards; originals stay untouched. */
function therapyflex_service_card_image($post_id, $sizes) {
    $attachment_id = get_post_thumbnail_id($post_id);
    if (!$attachment_id) {
        return '';
    }
    $attributes = array(
        'class' => 'img-fluid',
        'alt' => get_the_title($post_id) . ' en Therapy Flex Comas',
        'loading' => 'lazy',
        'decoding' => 'async',
        'fetchpriority' => 'low',
        'sizes' => $sizes,
    );
    $fallback = function () use ($attachment_id, $attributes) {
        return wp_get_attachment_image($attachment_id, 'medium_large', false, $attributes);
    };
    $source = get_attached_file($attachment_id);
    if (!$source || !is_file($source)) {
        return $fallback();
    }
    $uploads = wp_upload_dir();
    if (!empty($uploads['error'])) {
        return $fallback();
    }
    $directory = $uploads['basedir'] . '/therapyflex-cards';
    if (!wp_mkdir_p($directory)) {
        return $fallback();
    }
    // Include the source fingerprint so replacing an attachment invalidates its derivatives.
    $fingerprint = hash_file('sha256', $source);
    if (!$fingerprint) {
        return $fallback();
    }
    $key = $attachment_id . '-' . substr($fingerprint, 0, 16) . '-v1';
    $sources = array();
    foreach (array(480, 960) as $width) {
        $name = $key . '-' . $width . '.webp';
        $path = $directory . '/' . $name;
        if (!is_file($path)) {
            if (!wp_image_editor_supports(array('mime_type' => 'image/webp'))) {
                return $fallback();
            }
            $editor = wp_get_image_editor($source);
            if (is_wp_error($editor)) {
                return $fallback();
            }
            $editor->set_quality(78);
            // Keep the complete photograph; the existing CSS controls its visual crop.
            $original_size = $editor->get_size();
            if ($original_size['width'] > $width) {
                $resized = $editor->resize($width, null, false);
                if (is_wp_error($resized)) {
                    return $fallback();
                }
            }
            $temporary = $directory . '/' . $key . '-' . $width . '-' . wp_generate_password(12, false) . '.webp';
            // WordPress resets quality when switching the output MIME type.
            $quality = static function ($value, $mime) { return 'image/webp' === $mime ? 78 : $value; };
            add_filter('wp_editor_set_quality', $quality, 10, 2);
            try {
                $saved = $editor->save($temporary, 'image/webp');
            } finally {
                remove_filter('wp_editor_set_quality', $quality, 10);
            }
            if (is_wp_error($saved)) {
                return $fallback();
            }
            if ('image/webp' !== $saved['mime-type']) {
                wp_delete_file($saved['path']);
                return $fallback();
            }
            // Publish only a complete image, including when requests arrive concurrently.
            if (!rename($saved['path'], $path)) {
                wp_delete_file($saved['path']);
                return $fallback();
            }
        }
        $dimensions = wp_getimagesize($path);
        if (!$dimensions || !$dimensions[0] || !$dimensions[1] || 'image/webp' !== $dimensions['mime']) {
            return $fallback();
        }
        $sources[$dimensions[0]] = array(
            'url' => $uploads['baseurl'] . '/therapyflex-cards/' . $name,
            'width' => $dimensions[0],
            'height' => $dimensions[1],
        );
    }
    ksort($sources);
    $image = reset($sources);
    $srcset = array();
    foreach ($sources as $variant) {
        $srcset[] = esc_url($variant['url']) . ' ' . $variant['width'] . 'w';
    }
    return sprintf(
        '<img src="%s" srcset="%s" sizes="%s" width="%d" height="%d" class="img-fluid" alt="%s" loading="lazy" decoding="async" fetchpriority="low">',
        esc_url($image['url']), esc_attr(implode(', ', $srcset)), esc_attr($sizes),
        $image['width'], $image['height'], esc_attr($attributes['alt'])
    );
}
