<?php
// no direct access
defined('ABSPATH') or die();

$terms = wp_get_post_terms($post_id, LSD_Base::TAX_FEATURE, array());
if(!count($terms)) return '';
?>
<ul>
    <?php foreach($terms as $term): $icon = get_term_meta($term->term_id, 'lsd_icon', true); ?>
    <li><?php echo (($this->show_icons and trim($icon)) ? '<i class="'.esc_attr($icon).'" aria-hidden="true"></i> ' : ''); ?><a href="<?php echo esc_url(get_term_link($term->term_id)); ?>"><?php echo $term->name; ?></a></li>
    <?php endforeach; ?>
</ul>