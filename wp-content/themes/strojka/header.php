<?php if (!defined('ABSPATH')) { exit; } ?>
<!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main">Перейти к содержимому</a>
<header class="site-header"><div class="wrap"><div class="site-header-top">
<a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="site-brand-mark"><?php echo esc_html(mb_substr(get_theme_mod('strojka_brand', 'Локус'), 0, 1)); ?></span><span><strong><?php echo esc_html(get_theme_mod('strojka_brand', 'Локус')); ?></strong><small><?php echo esc_html(get_theme_mod('strojka_tagline', 'Строительство домов в Туле и области')); ?></small></span></a>
<div class="site-meta"><span><?php echo esc_html(get_theme_mod('strojka_address', '') ?: get_theme_mod('strojka_region', 'Тула и Тульская область')); ?></span><?php if ($hours = get_theme_mod('strojka_hours', '')): ?><span><?php echo esc_html($hours); ?></span><?php endif; ?></div>
<?php $phone = get_theme_mod('strojka_phone', '+7 999 389-77-00'); ?><a class="site-phone" href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>"><?php echo esc_html($phone); ?><small><?php echo esc_html(get_theme_mod('strojka_phone_note', 'Прямая линия инженеров')); ?></small></a>
<a class="button header-cta" href="<?php echo esc_url(home_url('/#request')); ?>">Вызвать замерщика</a></div>
<div class="site-header-bottom"><nav class="site-nav" aria-label="Основное меню"><?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'primary-menu', 'fallback_cb' => false]); ?></nav><span class="engineer-status"><i></i><?php echo esc_html(get_theme_mod('strojka_availability', 'Дежурный инженер на связи')); ?></span></div>
</div></header>
