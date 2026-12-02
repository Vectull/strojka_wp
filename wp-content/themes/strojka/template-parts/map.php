<?php
$address = get_theme_mod('strojka_address', '');
$key = trim(get_theme_mod('strojka_yandex_maps_key', ''));
$query = $address ?: 'Тула';
$widget = add_query_arg(['text' => $query, 'z' => $address ? 15 : 10], 'https://yandex.ru/map-widget/v1/');
$link = add_query_arg(['text' => $query], 'https://yandex.ru/maps/');
?>
<div class="contact-map yandex-contact-map">
<?php if ($key): ?><div class="yandex-map-canvas" data-yandex-map data-key="<?php echo esc_attr($key); ?>" data-address="<?php echo esc_attr($address); ?>" data-widget="<?php echo esc_url($widget); ?>" role="region" aria-label="Карта региона работы"><p>Карта загружается…</p></div><noscript><iframe title="Регион работы на Яндекс Картах" src="<?php echo esc_url($widget); ?>" loading="lazy" allowfullscreen></iframe></noscript><?php else: ?><iframe title="Регион работы на Яндекс Картах" src="<?php echo esc_url($widget); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe><?php endif; ?>
<a class="yandex-map-link" href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener noreferrer">Открыть в Яндекс Картах</a></div>
