<?php
// no direct access
defined('ABSPATH') or die();

$cover = isset($options['cover']) ? $options['cover'] : array();
?>
<div class="lsd-form-row lsd-form-row-separator">
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"></div>
    <div class="lsd-col-10">
        <p class="description"><?php echo sprintf(__("Using %s skin, you can show only 1 listing in a nice style. You can use multiple cover shortcode in one page to show more listings.", 'listdom'), '<strong>'.__('Cover', 'listdom').'</strong>'); ?></p>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => __('Style', 'listdom'),
        'for' => 'lsd_display_options_skin_cover_style',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::select(array(
            'id' => 'lsd_display_options_skin_cover_style',
            'name' => 'lsd[display][cover][style]',
            'options' => array('style1'=>__('Style 1', 'listdom'), 'style2'=>__('Style 2', 'listdom'), 'style3'=>__('Style 3', 'listdom')),
            'value' => (isset($cover['style']) ? $cover['style'] : 'style1')
        )); ?>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => __('Listing', 'listdom'),
        'for' => 'lsd_display_options_skin_cover_listing',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::listings(array(
            'id' => 'lsd_display_options_skin_cover_style',
            'name' => 'lsd[display][cover][listing]',
            'value' => (isset($cover['listing']) ? $cover['listing'] : NULL),
            'has_post_thumbnail' => true
        )); ?>
        <p class="description"><?php echo __("You can select only listings with featured image here!", 'listdom'); ?></p>
    </div>
</div>