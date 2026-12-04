<?php
// Run from this directory with PHP GD enabled. Original photographs are preserved.
$directory = dirname(__DIR__) . '/assets/images/';
foreach (array('hero_bg_3-mobile', 'hero_bg_3', 'hero_bg_2') as $name) {
    $image = imagecreatefromjpeg($directory . $name . '.jpg');
    if (!$image || !imagewebp($image, $directory . $name . '.webp', 78)) {
        throw new RuntimeException('Could not optimize ' . $name);
    }
    imagedestroy($image);
    echo $name . ': ' . filesize($directory . $name . '.jpg') . ' -> ' . filesize($directory . $name . '.webp') . PHP_EOL;
}
