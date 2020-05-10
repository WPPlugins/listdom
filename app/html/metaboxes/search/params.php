<?php
// no direct access
defined('ABSPATH') or die();

$title = isset($data['title']) ? $data['title'] : '';

$placeholder = isset($data['placeholder']) ? $data['placeholder'] : '';
$max_placeholder = isset($data['max_placeholder']) ? $data['max_placeholder'] : '';

$default_value = isset($data['default_value']) ? $data['default_value'] : '';
$max_default_value = isset($data['max_default_value']) ? $data['max_default_value'] : '';
$hide_empty = isset($data['hide_empty']) ? $data['hide_empty'] : 1;

$min = isset($data['min']) ? $data['min'] : 0;
$max = isset($data['max']) ? $data['max'] : 100;
$increment = isset($data['increment']) ? $data['increment'] : 10;
$th_separator = isset($data['th_separator']) ? $data['th_separator'] : 1;
?>
<div class="lsd-search-field" id="lsd_search_field_<?php echo $i; ?>_<?php echo $key; ?>" data-row="<?php echo $i; ?>" data-key="<?php echo $key; ?>">
    <ul class="lsd-search-field-actions">
        <li class="lsd-search-field-actions-sort lsd-field-handler" data-key="<?php echo $key; ?>"><i class="fa fa-arrows"></i></li>
        <li class="lsd-search-field-actions-delete" data-confirm="0" data-i="<?php echo $i; ?>" data-key="<?php echo $key; ?>"><i class="fa fa-trash"></i></li>
    </ul>
    <div class="lsd-row">
        <div class="lsd-col-9">
            <h4><?php echo $title; ?></h4>
        </div>
    </div>
    <div class="lsd-row">
        <div class="lsd-col-12">

            <input type="hidden" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][key]" value="<?php echo $key; ?>">
            <div class="lsd-search-field-param">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_title"><?php _e('Title', 'listdom'); ?></label>
                <input class="widefat" id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_title" type="text" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][title]" value="<?php echo $title; ?>" placeholder="<?php esc_attr_e('Field Title', 'listdom'); ?>">
            </div>
            <div class="lsd-search-field-param">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_method"><?php _e('Method', 'listdom'); ?></label>
                <select class="widefat lsd-search-method" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][method]" title="<?php esc_attr_e('Display Method', 'listdom'); ?>">
                    <?php foreach($methods as $method=>$method_title): ?>
                    <option value="<?php echo $method; ?>" <?php echo ((isset($data['method']) and $data['method'] == $method) ? 'selected="selected"' : ''); ?>><?php echo $method_title; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if($type == 'taxonomy' or strpos($key, 'att') !== false): ?>
            <div class="lsd-search-field-param">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_hide_empty"><?php _e('Hide Empty Terms', 'listdom'); ?></label>
                <select class="widefat" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][hide_empty]" title="<?php esc_attr_e('Only display those terms that have listings', 'listdom'); ?>">
                    <option value="1" <?php echo ($hide_empty == 1 ? 'selected="selected"' : ''); ?>><?php echo __('Yes', 'listdom'); ?></option>
                    <option value="0" <?php echo ($hide_empty == 0 ? 'selected="selected"' : ''); ?>><?php echo __('No', 'listdom'); ?></option>
                </select>
            </div>
            <?php endif; ?>

            <div class="lsd-search-field-param lsd-search-method-dependant lsd-search-method-text-input lsd-search-method-number-input lsd-search-method-dropdown lsd-search-method-dropdown-multiple lsd-search-method-dropdown-plus lsd-search-method-mm-input lsd-search-method-hierarchical">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_placeholder"><?php _e('Placeholder', 'listdom'); ?></label>
                <input class="widefat" id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_placeholder" type="text" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][placeholder]" value="<?php echo $placeholder; ?>" placeholder="<?php esc_attr_e('Optional Placeholder', 'listdom'); ?>">
            </div>
            <div class="lsd-search-field-param lsd-search-method-dependant lsd-search-method-mm-input">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_max_placeholder"><?php _e('Max Placeholder', 'listdom'); ?></label>
                <input class="widefat" id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_max_placeholder" type="text" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][max_placeholder]" value="<?php echo $max_placeholder; ?>" placeholder="<?php esc_attr_e('Optional Max Placeholder', 'listdom'); ?>">
            </div>

            <div class="lsd-search-field-param">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_default_value"><?php _e('Default Value', 'listdom'); ?></label>
                <input class="widefat" id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_default_value" type="text" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][default_value]" value="<?php echo $default_value; ?>" placeholder="<?php esc_attr_e('Optional', 'listdom'); ?>">
            </div>
            <div class="lsd-search-field-param lsd-search-method-dependant lsd-search-method-mm-input">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_max_default_value"><?php _e('Max Default Value', 'listdom'); ?></label>
                <input class="widefat" id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_max_default_value" type="text" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][max_default_value]" value="<?php echo $max_default_value; ?>" placeholder="<?php esc_attr_e('Optional', 'listdom'); ?>">
            </div>

            <div class="lsd-search-field-param lsd-search-method-dependant lsd-search-method-dropdown-plus">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_min"><?php _e('Min / Max / Increment', 'listdom'); ?></label>
                <div class="lsd-input-group">
                    <input id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_min" type="number" min="0" step="0.01" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][min]" value="<?php echo $min; ?>" title="<?php esc_attr_e('Min', 'listdom'); ?>">
                    <input id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_max" type="number" min="0" step="0.01" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][max]" value="<?php echo $max; ?>" title="<?php esc_attr_e('Max', 'listdom'); ?>">
                    <input id="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_increment" type="number" min="0" step="0.01" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][increment]" value="<?php echo $increment; ?>" title="<?php esc_attr_e('Increment', 'listdom'); ?>">
                </div>
            </div>
            <div class="lsd-search-field-param lsd-search-method-dependant lsd-search-method-dropdown-plus">
                <label for="lsd_fields_<?php echo $i; ?>_filters_<?php echo $key; ?>_th_separator"><?php _e('Thousands Separator', 'listdom'); ?></label>
                <select class="widefat" name="lsd[fields][<?php echo $i; ?>][filters][<?php echo $key; ?>][th_separator]" title="<?php esc_attr_e('Thousands Separator', 'listdom'); ?>">
                    <option value="1" <?php echo ($th_separator == 1 ? 'selected="selected"' : ''); ?>><?php echo __('Yes', 'listdom'); ?></option>
                    <option value="0" <?php echo ($th_separator == 0 ? 'selected="selected"' : ''); ?>><?php echo __('No', 'listdom'); ?></option>
                </select>
            </div>

        </div>
    </div>
</div>