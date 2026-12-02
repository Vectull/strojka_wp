<?php
if (!defined('ABSPATH')) { exit; }
add_action('customize_register', function ($customizer) {
    $customizer->add_setting('strojka_metrika_id', ['default' => 0, 'sanitize_callback' => 'absint']);
    $customizer->add_control('strojka_metrika_id', ['label' => 'Номер счётчика Яндекс Метрики', 'section' => 'strojka_seo', 'type' => 'number']);
    $customizer->add_setting('strojka_analytics_domain', ['default' => 'kursikovos.ru', 'sanitize_callback' => 'sanitize_text_field']);
    $customizer->add_control('strojka_analytics_domain', ['label' => 'Домен для аналитики (без https://)', 'section' => 'strojka_seo']);
    $customizer->add_setting('strojka_analytics_enabled', ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);
    $customizer->add_control('strojka_analytics_enabled', ['label' => 'Включить Яндекс Метрику', 'description' => 'Нужны номер вашего счётчика, совпадение домена и опубликованная политика конфиденциальности. Загрузка только после согласия посетителя. На тестовом домене отключена.', 'section' => 'strojka_seo', 'type' => 'checkbox']);
});
function strojka_analytics_enabled() {
    $host = strtolower(wp_parse_url(home_url('/'), PHP_URL_HOST) ?: '');
    $allowed = strtolower(trim(get_theme_mod('strojka_analytics_domain', 'kursikovos.ru')));
    return get_theme_mod('strojka_analytics_enabled', false) && (int) get_theme_mod('strojka_metrika_id', 0) > 0
        && preg_replace('/^www\./', '', $host) === preg_replace('/^www\./', '', $allowed)
        && get_privacy_policy_url() && !current_user_can('manage_options');
}
add_action('wp_enqueue_scripts', function () {
    if (!strojka_analytics_enabled()) { return; }
    wp_enqueue_style('strojka-analytics', get_template_directory_uri() . '/assets/analytics.css', [], filemtime(get_template_directory() . '/assets/analytics.css'));
    wp_enqueue_script('strojka-analytics', get_template_directory_uri() . '/assets/analytics.js', [], filemtime(get_template_directory() . '/assets/analytics.js'), true);
    wp_localize_script('strojka-analytics', 'LokusAnalyticsConfig', ['counter' => (int) get_theme_mod('strojka_metrika_id', 0)]);
});
add_action('wp_footer', function () {
    if (!strojka_analytics_enabled()) { return; }
    ?>
    <aside class="analytics-consent" id="analytics-consent" aria-label="Настройки аналитики" hidden><p>Разрешить Яндекс Метрике собирать статистику посещений и действий на сайте? Это помогает улучшать сайт. <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Политика конфиденциальности</a></p><div><button type="button" data-analytics-choice="granted">Разрешить аналитику</button><button type="button" data-analytics-choice="denied">Только необходимое</button></div></aside><button type="button" class="analytics-preferences" id="analytics-preferences" hidden>Настройки аналитики</button>
    <?php
});
