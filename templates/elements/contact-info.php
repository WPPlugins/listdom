<?php
// no direct access
defined('ABSPATH') or die();

$email = get_post_meta($post_id, 'lsd_email', true);
$phone = get_post_meta($post_id, 'lsd_phone', true);

// No data
if(!$email and !$phone) return '';
?>
<div class="lsd-contact-info">
    <ul>

        <?php if($phone): ?>
        <li><strong><i class="lsd-icon fas fa-phone-alt"></i></strong><span <?php echo lsd_schema()->telephone(); ?>><?php echo esc_html($phone); ?></span></li>
        <?php endif; ?>

        <?php if($email): ?>
        <li><strong><i class="lsd-icon fa fa-envelope"></i></strong><span <?php echo lsd_schema()->email(); ?>><?php echo esc_html($email); ?></span></li>
        <?php endif; ?>

    </ul>
</div>