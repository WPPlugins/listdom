<?php
// no direct access
defined('ABSPATH') or die();

$taxonomy = new LSD_Taxonomies_Attribute();
$attributes = $taxonomy->get_terms();
?>
<div class="lsd-metabox lsd-metabox-attributes">
    <?php if(!count($attributes)): ?>
        <p class="description"><?php esc_html_e("No attribute are available.", 'listdom'); ?></p>
    <?php else: ?>
        <?php foreach($attributes as $attribute): ?>
        <?php
            $type = get_term_meta($attribute->term_id, 'lsd_field_type', true);

            // Get all category status
            $all_categories = get_term_meta($attribute->term_id, 'lsd_all_categories', true);
            if(trim($all_categories) == '') $all_categories = 1;

            // Get specific categories
            $categories = get_term_meta($attribute->term_id, 'lsd_categories', true);
            if($all_categories) $categories = array();

            // Generate category specific class
            $categories_class = $all_categories ? 'lsd-category-specific-all' : '';
            foreach($categories as $category=>$status) $categories_class .= ' lsd-category-specific-'.esc_attr($category);

            $options = array();
            $options_str = get_term_meta($attribute->term_id, 'lsd_values', true);
            foreach(explode(',', trim($options_str, ', ')) as $option) $options[$option] = $option;

            $required = get_term_meta($attribute->term_id, 'lsd_required', true);
            if(trim($required) == '') $required = 0;
        ?>
        <div class="lsd-form-row lsd-category-specific <?php echo esc_attr(trim($categories_class)); ?>" id="lsd_attribute_<?php echo esc_attr($attribute->term_id); ?>">
            <?php if($type != 'separator'): ?>
            <div class="lsd-col-3 lsd-text-right">
                <?php echo LSD_Form::label(array(
                    'for'=>'lsd_listing_atributes'.$attribute->term_id,
                    'title'=>$attribute->name
                )); ?>
                <?php if($required): ?><span class="lsd-required">*</span><?php endif; ?>
            </div>
            <?php endif; ?>
            <div class="lsd-col-<?php echo ($type != 'separator' ? '9' : '12'); ?>">
                <?php
                    if($type == 'dropdown') echo LSD_Form::select(array(
                        'id'=>'lsd_listing_atributes'.$attribute->term_id,
                        'options'=>$options,
                        'name'=>'lsd[attributes]['.$attribute->term_id.']',
                        'required'=>$required,
                        'value'=>get_post_meta($post->ID, 'lsd_attribute_'.$attribute->term_id, true)
                    ));
                    elseif($type == 'separator') echo LSD_Form::separator(array(
                        'id'=>'lsd_listing_atributes'.$attribute->term_id,
                        'label'=>$attribute->name
                    ));
                    else echo LSD_Form::input(array(
                        'id'=>'lsd_listing_atributes'.$attribute->term_id,
                        'name'=>'lsd[attributes]['.$attribute->term_id.']',
                        'required'=>$required,
                        'value'=>get_post_meta($post->ID, 'lsd_attribute_'.$attribute->term_id, true)
                    ), $type);
                ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>