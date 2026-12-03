<?php
// Decode pixels and re-encode WebP; source EXIF, GPS, XMP, ICC and comments are not copied.
$root = dirname(__DIR__);
$sources = json_decode(file_get_contents(__DIR__ . '/timeweb-generated-sources.json'), true, 512, JSON_THROW_ON_ERROR);
foreach ($sources as $item) {
    $image = imagecreatefrompng($item['source']);
    if (!$image) { throw new RuntimeException('Invalid source: ' . $item['key']); }
    $width = 1200;
    $height = (int) round(imagesy($image) * $width / imagesx($image));
    $scaled = imagescale($image, $width, $height, IMG_BICUBIC_FIXED);
    $target = $root . '/wp-content/themes/strojka/assets/service-photo-' . $item['key'] . '.webp';
    if (!$scaled || !imagewebp($scaled, $target, 83)) { throw new RuntimeException('WebP conversion failed'); }
    imagedestroy($image);
    imagedestroy($scaled);
    printf("%s: %d bytes\n", basename($target), filesize($target));
}
