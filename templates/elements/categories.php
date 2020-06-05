<?php
// no direct access
defined('ABSPATH') or die();

/** @var LSD_Element_Categories $this */
?>
<a href="<?php echo esc_url(get_term_link($category->term_id)); ?>" <?php if($this->show_color) echo LSD_Element_Categories::styles($category->term_id); ?> <?php echo lsd_schema()->category(); ?> ><?php echo esc_html($category->name); ?></a>