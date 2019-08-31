<?php
// no direct access
defined('ABSPATH') or die();

$terms = wp_get_post_terms($post_id, LSD_Base::TAX_FEATURE, array());
if(!count($terms)) return '';

$text = '';
foreach($terms as $term) $text .= $term->name.' '.$this->separator.' ';
?>
<div><?php echo trim($text, ' '.$this->separator); ?></div>