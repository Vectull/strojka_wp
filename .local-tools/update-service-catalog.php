<?php
if (!function_exists('update_field')) { throw new Exception('Activate ACF first'); }
$items = json_decode(file_get_contents(__DIR__ . '/service-catalog.json'), true, 512, JSON_THROW_ON_ERROR);
foreach ($items as $item) {
    $found = get_posts(['post_type' => 'strojka_service', 'post_status' => 'any', 'meta_key' => '_strojka_avito_id', 'meta_value' => $item['id'], 'numberposts' => 1]);
    $post = $found[0] ?? get_page_by_path($item['slug'], OBJECT, 'strojka_service');
    $data = ['post_type' => 'strojka_service', 'post_status' => 'publish', 'post_title' => $item['title'], 'post_name' => $item['slug'], 'menu_order' => $item['order']];
    if ($post) { $data['ID'] = $post->ID; } else { $data['post_status'] = 'publish'; }
    if (!empty($item['content']) && (!$post || !trim($post->post_content))) { $data['post_content'] = $item['content']; }
    $id = wp_insert_post($data, true);
    if (is_wp_error($id)) { throw new Exception($id->get_error_message()); }
    update_post_meta($id, '_strojka_avito_id', $item['id']);
    foreach (['tag' => $item['tag'], 'description' => $item['description'], 'features' => implode("\n", $item['features']), 'order' => $item['order'], 'source_url' => $item['source']] as $key => $value) { update_field('field_strojka_' . $key, $value, $id); }
    if (!empty($item['illustration'])) { update_field('field_strojka_illustration', $item['illustration'], $id); }
    update_field('field_strojka_seo_title', $item['seo_title'], $id);
    update_field('field_strojka_seo_description', $item['seo_description'], $id);
    if (!get_post_meta($id, 'service_button', true)) { update_field('field_strojka_button', 'Обсудить проект', $id); }
    if (!get_post_meta($id, 'service_link', true)) { update_field('field_strojka_link', '#request', $id); }
    echo $id . ': ' . $item['title'] . "\n";
}
$landscape = get_page_by_path('blagoustroystvo-uchastka', OBJECT, 'strojka_service');
if ($landscape) { wp_update_post(['ID' => $landscape->ID, 'menu_order' => 70]); update_field('field_strojka_order', 70, $landscape->ID); }
flush_rewrite_rules(false);
echo 'Published services: ' . count(strojka_services()) . "\n";
