<?php
$messenger_phone = get_theme_mod('strojka_messenger_phone', '+7 953 197-22-22');
$messenger_digits = preg_replace('/\D+/', '', $messenger_phone);
?>
<div class="contact-messengers" aria-label="Мессенджеры: <?php echo esc_attr($messenger_phone); ?>">
<?php foreach (['telegram' => ['Telegram', '<path d="M22 3 18.8 20c-.2 1-1 1.2-1.8.6l-5-3.7-2.4 2.3c-.3.3-.5.5-1 .5l.4-5.1L18.5 6c.4-.4-.1-.6-.6-.3L6.2 13.1 1.3 11.6c-1-.3-1-1 .2-1.4L20.8 2.7c.9-.3 1.6.2 1.2.3Z"/>'], 'max' => ['MAX', '<path fill-rule="evenodd" d="M12 1a10.5 10.5 0 0 0-8.1 17.2L3 23l5.1-1.4A10.5 10.5 0 1 0 12 1Zm0 5a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0-11Z"/>']] as $key => $icon): $url = get_theme_mod('strojka_' . $key, ''); ?>
<?php
if (!$url && $key === 'telegram' && preg_match('/^[1-9][0-9]{6,14}$/', $messenger_digits)) {
    $url = 'https://t.me/+' . $messenger_digits;
}
$label = $icon[0] . ' — ' . $messenger_phone . ($url ? '' : '. Ссылка на профиль пока не указана');
?>
<?php if ($url): ?><a class="messenger-icon messenger-<?php echo esc_attr($key); ?>" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($label); ?>" title="<?php echo esc_attr($label); ?>"><?php else: ?><span class="messenger-icon messenger-<?php echo esc_attr($key); ?>" role="img" aria-label="<?php echo esc_attr($label); ?>" title="<?php echo esc_attr($label); ?>" aria-disabled="true"><?php endif; ?><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon[1]; ?></svg><?php echo $url ? '</a>' : '</span>'; ?>
<?php endforeach; ?></div>
