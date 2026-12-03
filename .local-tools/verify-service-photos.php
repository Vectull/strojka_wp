<?php
if (!defined('WP_CLI') || !WP_CLI) { exit; }
$items = json_decode(file_get_contents(__DIR__ . '/service-photos.json'), true, 512, JSON_THROW_ON_ERROR);
$count = 0;
foreach ($items as $item) {
    $post = get_page_by_path($item['slug'], OBJECT, 'strojka_service');
    $image = $post ? (int) get_post_meta($post->ID, 'service_image', true) : 0;
    $file = $image ? get_attached_file($image) : '';
    if (!$file || !is_readable($file) || get_post_meta($image, '_wp_attachment_image_alt', true) !== $item['alt']) {
        WP_CLI::error('Image or alt missing: ' . $item['slug']);
    }
    $source = get_template_directory() . '/assets/' . $item['file'];
    if (hash_file('sha256', $file) !== hash_file('sha256', $source)) { WP_CLI::error('Image differs from Git asset: ' . $item['slug']); }
    $meta = wp_get_attachment_metadata($image);
    $files = [$file];
    foreach ($meta['sizes'] ?? [] as $size) { $files[] = dirname($file) . '/' . $size['file']; }
    foreach (array_unique($files) as $path) {
        $data = file_get_contents($path);
        if (substr($data, 0, 4) !== 'RIFF' || substr($data, 8, 4) !== 'WEBP') { WP_CLI::error('Not WebP: ' . $path); }
        $offset = 12;
        while ($offset + 8 <= strlen($data)) {
            $kind = substr($data, $offset, 4);
            if (!in_array($kind, ['VP8 ', 'VP8L', 'VP8X', 'ALPH'], true)) { WP_CLI::error('Unexpected metadata chunk: ' . $kind); }
            $length = unpack('V', substr($data, $offset + 4, 4))[1];
            $offset += 8 + $length + $length % 2;
        }
        if ($offset !== strlen($data)) { WP_CLI::error('Malformed WebP: ' . $path); }
        ++$count;
    }
}
WP_CLI::success('8 service images match Git assets; alt texts verified; ' . $count . ' media files and thumbnails contain no metadata chunks.');
