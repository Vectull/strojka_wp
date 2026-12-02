<?php
$email = sanitize_email(get_theme_mod('strojka_email', 'kursroman@yandex.ru'));
$phone = get_theme_mod('strojka_phone', '+7 999 389-77-00');
$legal = get_theme_mod('strojka_legal_name', 'ИП Курсиков Роман Александрович');
$inn = get_theme_mod('strojka_inn', '710406672915');
?>
<div class="company-details"><a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a><?php if ($email): ?><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a><?php endif; ?><?php if ($legal): ?><p><?php echo esc_html($legal); ?><?php if ($inn): ?><br>ИНН <?php echo esc_html($inn); ?><?php endif; ?></p><?php endif; ?></div>
