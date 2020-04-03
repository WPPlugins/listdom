<?php
// no direct access
defined('ABSPATH') or die();

$style = '';
if($this->show_color) $style = $this->styles($category->term_id);
?>
<a href="<?php echo get_term_link($category->term_id); ?>" <?php echo $style; ?> <?php echo lsd_schema()->category(); ?> ><?php echo $category->name; ?></a>