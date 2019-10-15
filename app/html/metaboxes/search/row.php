<?php
// no direct access
defined('ABSPATH') or die();
?>
<div class="lsd-search-row-params">
    <?php echo LSD_Form::switcher(array(
        'id' => 'lsd_fields_'.$i.'_buttons',
        'name' => 'lsd[fields]['.$i.'][buttons]',
        'value' => (isset($row['buttons']) ? $row['buttons'] : 0),
    )); ?>
    <label for="lsd_fields_<?php echo $i; ?>_buttons"><?php _e('Search Buttons', 'listdom'); ?></label>
</div>