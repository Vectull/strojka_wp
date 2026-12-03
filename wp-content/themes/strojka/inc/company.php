<?php
if (!defined('ABSPATH')) { exit; }
// A site icon uploaded in WordPress takes priority over the bundled brand mark.
add_filter('get_site_icon_url', function ($url, $size) {
    if ($url) { return $url; }
    $asset = $size <= 32 ? 'lokus-icon-32.png' : ($size <= 180 ? 'lokus-icon-180.png' : 'lokus-icon-512.png');
    return get_template_directory_uri() . '/assets/' . $asset;
}, 10, 2);
add_action('customize_register', function ($customizer) {
    $customizer->add_setting('strojka_messenger_phone', ['default' => '+7 953 197-22-22', 'sanitize_callback' => 'sanitize_text_field']);
    $customizer->add_control('strojka_messenger_phone', ['label' => 'Телефон Telegram и MAX', 'description' => 'Telegram использует номер, если отдельная ссылка не указана. Для MAX укажите ссылку из профиля приложения.', 'section' => 'strojka_contacts', 'type' => 'tel']);
    foreach (['email' => ['Электронная почта', 'kursroman@yandex.ru'], 'legal_name' => ['Юридическое наименование', 'ИП Курсиков Роман Александрович'], 'inn' => ['ИНН', '710406672915']] as $key => $item) {
        $customizer->add_setting('strojka_' . $key, ['default' => $item[1], 'sanitize_callback' => $key === 'email' ? 'sanitize_email' : 'sanitize_text_field']);
        $customizer->add_control('strojka_' . $key, ['label' => $item[0], 'section' => 'strojka_contacts', 'type' => $key === 'email' ? 'email' : 'text']);
    }
});
