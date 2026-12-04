<?php
// Local CLI only. Back up originals outside the runtime package before optimizing.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
$directory = dirname(__DIR__) . '/assets/images/equipo/';
$backup = dirname(__DIR__, 4) . '/despliegues/originales-equipo/';
if (!is_dir($backup) && !mkdir($backup, 0777, true)) throw new RuntimeException('Cannot create backup directory');
foreach (array('lizeth_colan', 'liz_tananta') as $name) {
    $path = $directory . $name . '.jpg';
    $size = getimagesize($path);
    if (!$size || 'image/jpeg' !== $size['mime']) throw new RuntimeException('Invalid JPEG');
    if ($size[0] <= 1600) { echo "$name already sized; skipped to avoid recompression\n"; continue; }
    $original_bytes = filesize($path);
    $original = $backup . $name . '-' . substr(hash_file('sha256', $path), 0, 12) . '.jpg';
    if (!is_file($original) && !copy($path, $original)) throw new RuntimeException('Backup failed');
    $image = imagecreatefromjpeg($original);
    if (!$image) throw new RuntimeException('Cannot decode original');
    $width = 1600;
    $height = (int) round($size[1] * $width / $size[0]);
    $destination = imagecreatetruecolor($width, $height);
    imagecopyresampled($destination, $image, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
    imageinterlace($destination, true);
    $temporary = $directory . $name . '-optimizing.jpg';
    if (!imagejpeg($destination, $temporary, 92)) throw new RuntimeException('JPEG encode failed');
    imagedestroy($destination);
    imagedestroy($image);
    if (!rename($temporary, $path)) throw new RuntimeException('Cannot publish optimized JPEG');
    clearstatcache(true, $path);
    echo "$name: $original_bytes -> " . filesize($path) . " bytes; {$width}x{$height}\n";
}
