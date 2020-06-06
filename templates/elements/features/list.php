<?php
// no direct access
defined('ABSPATH') or die();

$terms = wp_get_post_terms($post_id, LSD_Base::TAX_FEATURE, array());
if(!count($terms)) return '';
?>
<ul>
    <?php foreach($terms as $term): ?>
    <?php
        $icon = get_term_meta($term->term_id, 'lsd_icon', true);
        $itemprop = get_term_meta($term->term_id, 'lsd_itemprop', true);
    ?>
    <li <?php echo ($itemprop ? lsd_schema()->prop(esc_url($itemprop)) : ''); ?>><?php echo (($this->show_icons and trim($icon)) ? '<i class="lsd-icon '.esc_attr($icon).'" aria-hidden="true"></i> ' : ''); ?><a href="<?php echo esc_url(get_term_link($term->term_id)); ?>"><?php echo esc_html($term->name); ?></a></li>
    <?php endforeach; ?>
</ul>