<?php
$values = ['brand' => 'Локус', 'phone' => '+7 999 389-77-00', 'email' => 'kursroman@yandex.ru', 'legal_name' => 'ИП Курсиков Роман Александрович', 'inn' => '710406672915', 'region' => 'Тула и Тульская область', 'tagline' => 'Строительство домов в Туле и области'];
foreach ($values as $key => $value) { set_theme_mod('strojka_' . $key, $value); }
$demos = ['address' => 'г. Тула, ул. Советская 47', 'hours' => 'Ежедневно 8:00 – 21:00', 'office_note' => 'БЦ «Европейский», офис 304', 'warehouse' => 'г. Тула, Новомосковское шоссе, 12', 'warehouse_note' => 'Склад бетона, пиломатериалов и ангар техники', 'emergency' => 'Аварийные арбористы: круглосуточно'];
foreach ($demos as $key => $value) { if (get_theme_mod('strojka_' . $key, '') === $value) { set_theme_mod('strojka_' . $key, ''); } }
update_option('blogname', 'Локус');
foreach (get_posts(['post_type' => ['page', 'strojka_service', 'strojka_fact'], 'post_status' => ['publish', 'draft'], 'numberposts' => -1]) as $post) {
    foreach (['seo_title', 'seo_description', 'careers_title', 'careers_kicker'] as $key) {
        $value = get_post_meta($post->ID, $key, true);
        $new = str_replace(['ТУЛАСТРОЙГРУПП', 'ТулаСтройГрупп', 'строительный трест Тулы'], ['Локус', 'Локус', 'компанию «Локус»'], $value);
        if ($new !== $value) { update_post_meta($post->ID, $key, $new); }
    }
    if ($post->post_title === 'География треста') { wp_update_post(['ID' => $post->ID, 'post_title' => 'География работ']); }
}
foreach (['strojka_seo_title', 'strojka_seo_description', 'strojka_footer_description'] as $key) {
    $value = get_theme_mod($key, '');
    $new = str_replace(['ТУЛАСТРОЙГРУПП', 'ТулаСтройГрупп'], 'Локус', $value);
    if ($new !== $value) { set_theme_mod($key, $new); }
}
echo "Company contacts updated. Email notifications remain unchanged.\n";
