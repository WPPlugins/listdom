<?php
// no direct access
defined('ABSPATH') or die();
?>
<div class="lsd-metabox lsd-metabox-shortcode">
    <div class="lsd-shortcode"><?php echo '[listdom id="'.$post->ID.'"]'; ?></div>
    <p class="description"><?php _e('Insert this shortcode inside of your desired pages for showing filtered listings with your selected style into the page.', 'listdom'); ?></p>
    <?php /* Security Nonce */ LSD_Form::nonce('lsd_shortcode_cpt', '_lsdnonce'); ?>
</div>