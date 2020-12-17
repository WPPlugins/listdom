<?php
// no direct access
defined('ABSPATH') or die();

$slider = isset($options['slider']) ? $options['slider'] : array();
?>
<div class="lsd-form-row lsd-form-row-separator">
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"></div>
    <div class="lsd-col-10">
        <p class="description"><?php echo sprintf(esc_html__('Using %s skin, you can show a slider of istings with different styles.', 'listdom'), '<strong>'.esc_html__('Slider', 'listdom').'</strong>'); ?></p>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => esc_html__('Style', 'listdom'),
        'for' => 'lsd_display_options_skin_slider_style',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::select(array(
            'id' => 'lsd_display_options_skin_slider_style',
            'name' => 'lsd[display][slider][style]',
            'options' => array('style1'=>esc_html__('Style 1', 'listdom'), 'style2'=>esc_html__('Style 2', 'listdom'), 'style3'=>esc_html__('Style 3', 'listdom'), 'style4'=>esc_html__('Style 4', 'listdom'), 'style5'=>esc_html__('Style 5', 'listdom')),
            'value' => (isset($slider['style']) ? $slider['style'] : 'style1')
        )); ?>
    </div>
</div>
<div class="lsd-form-row">
    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
        'title' => esc_html__('Limit', 'listdom'),
        'for' => 'lsd_display_options_skin_slider_limit',
    )); ?></div>
    <div class="lsd-col-6">
        <?php echo LSD_Form::text(array(
            'id' => 'lsd_display_options_skin_slider_limit',
            'name' => 'lsd[display][slider][limit]',
            'value' => (isset($slider['limit']) ? $slider['limit'] : '6')
        )); ?>
    </div>
</div>