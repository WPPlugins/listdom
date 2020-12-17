<?php
// no direct access
defined('ABSPATH') or die();

$carousel = isset($options['carousel']) ? $options['carousel'] : array();
?>
<div class="lsd-form-row lsd-form-row-separator">
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"></div>
    <div class="lsd-col-10">
        <p class="description"><?php echo sprintf(esc_html__('Using %s skin, you can show a carousel of istings with different styles.', 'listdom'), '<strong>'.esc_html__('Carousel', 'listdom').'</strong>'); ?></p>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => esc_html__('Style', 'listdom'),
        'for' => 'lsd_display_options_skin_carousel_style',
    )); ?></div>
    <div class="lsd-col-6 lsd-style-picker">
        <?php echo LSD_Form::select(array(
            'id' => 'lsd_display_options_skin_carousel_style',
            'name' => 'lsd[display][carousel][style]',
            'options' => array('style1'=>esc_html__('Style 1', 'listdom'), 'style2'=>esc_html__('Style 2', 'listdom'), 'style3'=>esc_html__('Style 3', 'listdom'), 'style4'=>esc_html__('Style 4', 'listdom'), 'style5'=>esc_html__('Style 5', 'listdom')),
            'value' => (isset($carousel['style']) ? $carousel['style'] : 'style1')
        )); ?>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => esc_html__('Listings Per Row', 'listdom'),
        'for' => 'lsd_display_options_skin_carousel_columns',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::select(array(
            'id' => 'lsd_display_options_skin_carousel_columns',
            'name' => 'lsd[display][carousel][columns]',
            'options' => array('1'=>1, '2'=>2, '3'=>3, '4'=>4, '6'=>6),
            'value' => (isset($carousel['columns']) ? $carousel['columns'] : '3')
        )); ?>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => esc_html__('Limit', 'listdom'),
        'for' => 'lsd_display_options_skin_carousel_limit',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::text(array(
            'id' => 'lsd_display_options_skin_carousel_limit',
            'name' => 'lsd[display][carousel][limit]',
            'value' => (isset($carousel['limit']) ? $carousel['limit'] : '8')
        )); ?>
    </div>
</div>
<div class="lsd-form-row lsd-not-for-style lsd-not-for-style-style2">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => esc_html__('Display Labels', 'listdom'),
        'for' => 'lsd_display_options_skin_carousel_display_labels',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::switcher(array(
            'id' => 'lsd_display_options_skin_carousel_display_labels',
            'name' => 'lsd[display][carousel][display_labels]',
            'value' => (isset($carousel['display_labels']) ? $carousel['display_labels'] : '0')
        )); ?>
        <p class="description"><?php esc_html_e("Display listing labels on the image or not.", 'listdom'); ?></p>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => esc_html__('Display Share Buttons', 'listdom'),
        'for' => 'lsd_display_options_skin_carousel_display_share_buttons',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::switcher(array(
            'id' => 'lsd_display_options_skin_carousel_display_share_buttons',
            'name' => 'lsd[display][carousel][display_share_buttons]',
            'value' => (isset($carousel['display_share_buttons']) ? $carousel['display_share_buttons'] : '0')
        )); ?>
        <p class="description"><?php esc_html_e("Display share buttons on the image or not.", 'listdom'); ?></p>
    </div>
</div>