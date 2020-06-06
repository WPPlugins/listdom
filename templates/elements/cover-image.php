<?php
// no direct access
defined('ABSPATH') or die();

$image = get_the_post_thumbnail($post_id, $size, (string) lsd_schema()->prop('contentUrl'));
?>
<a class="lsd-cover-img-wrapper <?php echo (trim($image) ? 'lsd-has-image' : ''); ?>" href="<?php echo esc_url(get_the_permalink($post_id)); ?>" <?php echo lsd_schema()->url()->scope()->type('http://schema.org/ImageObject'); ?>>
    <?php echo (trim($image) ? LSD_Kses::element($image) : '<div class="lsd-no-image"><i class="lsd-icon fa fa-camera fa-5x"></i></div>'); ?>
</a>