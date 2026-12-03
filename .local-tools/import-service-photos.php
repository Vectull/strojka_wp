<?php
// Run with WP-CLI after deploying the theme. Changes only service_image and new media.
if (!defined('WP_CLI') || !WP_CLI) { exit; }
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
$items = json_decode(file_get_contents(__DIR__ . '/service-photos.json'), true, 512, JSON_THROW_ON_ERROR);
$plan = [];
foreach ($items as $item) {
    $post = get_page_by_path($item['slug'], OBJECT, 'strojka_service');
    $path = get_template_directory() . '/assets/' . $item['file'];
    if (!$post || !is_readable($path) || !wp_getimagesize($path)) {
        WP_CLI::error('Missing service or invalid image: ' . $item['slug']);
    }
    $plan[] = [$post->ID, $path, $item];
}
$previous = [];
foreach ($plan as [$id, $path, $item]) { $previous[$item['slug']] = get_post_meta($id, 'service_image', true); }
$backup_path = $args[0] ?? (__DIR__ . '/timeweb-service-images-before-' . gmdate('Ymd-His') . '.json');
if (file_exists($backup_path) || file_put_contents($backup_path, wp_json_encode($previous, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) === false) {
    WP_CLI::error('Could not write a unique backup of previous service images.');
}
foreach ($plan as [$id, $path, $item]) {
    $hash = hash_file('sha256', $path);
    $existing = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_strojka_service_photo_hash', 'meta_value' => $hash]);
    $attachment = $existing[0] ?? 0;
    if (!$attachment || !is_readable(get_attached_file($attachment))) {
        $tmp = wp_tempnam($item['file']);
        if (!$tmp || !copy($path, $tmp)) { WP_CLI::error('Failed to copy image: ' . $item['file']); }
        $attachment = media_handle_sideload(['name' => $item['file'], 'tmp_name' => $tmp], $id, $item['alt']);
        if (is_wp_error($attachment)) { @unlink($tmp); WP_CLI::error($attachment->get_error_message()); }
        update_post_meta($attachment, '_strojka_service_photo_hash', $hash);
        update_post_meta($attachment, '_wp_attachment_image_alt', $item['alt']);
        wp_update_post(['ID' => $attachment, 'post_content' => 'Сгенерированная иллюстрация услуги. Не является фотографией выполненного объекта компании.']);
    }
    update_field('field_strojka_image', $attachment, $id);
    WP_CLI::log($item['slug'] . ': image ' . $attachment);
}
WP_CLI::success('Service images updated. Previous selections saved to ' . $backup_path);
