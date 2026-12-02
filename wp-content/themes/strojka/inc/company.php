<?php
if (!defined('ABSPATH')) { exit; }
add_action('customize_register', function ($customizer) {
    foreach (['email' => ['Электронная почта', 'kursroman@yandex.ru'], 'legal_name' => ['Юридическое наименование', 'ИП Курсиков Роман Александрович'], 'inn' => ['ИНН', '710406672915']] as $key => $item) {
        $customizer->add_setting('strojka_' . $key, ['default' => $item[1], 'sanitize_callback' => $key === 'email' ? 'sanitize_email' : 'sanitize_text_field']);
        $customizer->add_control('strojka_' . $key, ['label' => $item[0], 'section' => 'strojka_contacts', 'type' => $key === 'email' ? 'email' : 'text']);
    }
});
