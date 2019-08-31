<?php
// no direct access
defined('ABSPATH') or die();

$purchase_code = get_option('lsd_purchase_code', '');
?>
<div class="lsd-activation-wrap">
    <form id="lsd_activation_form">
        <h3><?php _e('Activation', 'listdom'); ?></h3>
        <div class="lsd-form-row">
            <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                'title' => __('Purchase Code', 'listdom'),
                'for' => 'lsd_activation_purchase_code',
            )); ?></div>
            <div class="lsd-col-4">
                <?php echo LSD_Form::text(array(
                    'id' => 'lsd_activation_purchase_code',
                    'name' => 'purchase_code',
                    'value' => $purchase_code
                )); ?>
                <p class="description"><?php _e("Purchase code is required for auto update and customer service!", 'listdom'); ?></p>
            </div>
            <div class="lsd-col-1 lsd-text-right">
                <?php LSD_Form::nonce('lsd_activation_form'); ?>
                <?php echo LSD_Form::submit(array(
                    'label' => __('Activate', 'listdom'),
                    'id' => 'lsd_activation_save_button'
                )); ?>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
jQuery('#lsd_activation_form').on('submit', function(event)
{
    event.preventDefault();

    // Add loading Class to the button
    jQuery("#lsd_activation_save_button").addClass('loading').html('<i class="fa fa-spinner fa-pulse fa-fw"></i>');

    var activation = jQuery("#lsd_activation_form").serialize();
    jQuery.ajax(
    {
        type: "POST",
        url: ajaxurl,
        data: "action=lsd_activation&" + activation,
        success: function()
        {
            // Remove loading Class from the button
            jQuery("#lsd_activation_save_button").removeClass('loading').html("<?php echo esc_js(esc_attr__('Activate', 'listdom')); ?>");
        },
        error: function()
        {
            // Remove loading Class from the button
            jQuery("#lsd_activation_save_button").removeClass('loading').html("<?php echo esc_js(esc_attr__('Activate', 'listdom')); ?>");
        }
    });
});
</script>