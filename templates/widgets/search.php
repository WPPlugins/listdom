<?php
// no direct access
defined('ABSPATH') or die();

$search_id = isset($this->instance['search_id']) ? $this->instance['search_id'] : NULL;
if(!trim($search_id)) return;
?>
<div class="lsd-search-widget">
    <?php echo do_shortcode('[listdom-search id="'.$search_id.'"]'); ?>
</div>