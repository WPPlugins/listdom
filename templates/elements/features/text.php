<?php
// no direct access
defined('ABSPATH') or die();

$terms = wp_get_post_terms($post_id, LSD_Base::TAX_FEATURE, array());
if(!count($terms)) return '';

$text = '';
foreach($terms as $term)
{
    $itemprop = get_term_meta($term->term_id, 'lsd_itemprop', true);
    $text .= '<span'.($itemprop ? ' '.lsd_schema()->prop($itemprop) : '').'>'.$term->name.'</span> '.$this->separator.' ';
}
?>
<div><?php echo trim($text, ' '.$this->separator); ?></div>