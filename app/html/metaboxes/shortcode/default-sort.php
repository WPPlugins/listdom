<?php
// no direct access
defined('ABSPATH') or die();

// Sorts
$sorts = get_post_meta($post->ID, 'lsd_sorts', true);

// Apply default values
if(!is_array($sorts) or (is_array($sorts) and !count($sorts))) $sorts = LSD_Options::defaults('sorts');

// Available Options
$options = $this->get_available_sort_options();
?>
<div class="lsd-metabox lsd-metabox-sort-options">
    <div class="lsd-metabox-sort-options-default">
        <div class="lsd-metabox-sort-options-default-order lsd-mb-3 lsd-mt-3">
            <label for="lsd_sort_options_orderby"><?php _e('Order By', 'listdom'); ?></label>
            <select name="lsd[sorts][default][orderby]" id="lsd_sort_options_orderby">
                <?php foreach($options as $key=>$option): ?>
                <option value="<?php echo esc_attr($key); ?>" <?php echo ($sorts['default']['orderby'] == $key ? 'selected="selected"' : ''); ?>><?php echo $option['name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="lsd-metabox-sort-options-default-order lsd-mb-3">
            <label for="lsd_sort_options_order"><?php _e('Order', 'listdom'); ?></label>
            <select name="lsd[sorts][default][order]" id="lsd_sort_options_order">
                <option value="DESC" <?php echo ($sorts['default']['order'] == 'DESC' ? 'selected="selected"' : ''); ?>><?php echo __('Descending', 'listdom'); ?></option>
                <option value="ASC" <?php echo ($sorts['default']['order'] == 'ASC' ? 'selected="selected"' : ''); ?>><?php echo __('Ascending', 'listdom'); ?></option>
            </select>
        </div>
    </div>
</div>