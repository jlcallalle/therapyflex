<?php
// Local asset preparation. Preserve the supplied originals outside the deployed theme.
$photos = array(
    array('C:/Users/JORGE/AppData/Local/Temp/codex-clipboard-74d54e44-5ede-4c8b-af60-967c90523fe8.jpg', 'equipo-01', 0.18, 0.20, 0.66),
    array('C:/Users/JORGE/AppData/Local/Temp/codex-clipboard-b480759a-9534-4bf3-ac42-6e492b1eef3f.jpg', 'equipo-02', 0.13, 0.12, 0.74),
);
$output = dirname(__DIR__) . '/assets/images/equipo/';
foreach ($photos as [$source, $name, $left, $top, $fraction]) {
    $image = imagecreatefromjpeg($source);
    if (!$image) throw new RuntimeException('Could not open photograph');
    $width = imagesx($image);
    $height = imagesy($image);
    $crop_width = (int) round($width * $fraction);
    $crop_height = (int) round($crop_width * 1.25);
    foreach (array(480, 960, 1440) as $size) {
        $destination = imagecreatetruecolor($size, (int) ($size * 1.25));
        imagecopyresampled($destination, $image, 0, 0, (int) ($width * $left), (int) ($height * $top), $size, (int) ($size * 1.25), $crop_width, $crop_height);
        $path = $output . $name . '-hq-' . $size . '.webp';
        if (!imagewebp($destination, $path, 92)) throw new RuntimeException('Could not save photograph');
        imagedestroy($destination);
        echo basename($path) . ': ' . filesize($path) . " bytes\n";
    }
    imagedestroy($image);
}
