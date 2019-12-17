<?php
// no direct access
defined('ABSPATH') or die();

$settings = LSD_Options::settings();
?>
<div class="lsd-settings-wrap">
    <form id="lsd_settings_form">
        <div class="lsd-settings-form-group">
            <h3><?php _e('Map Module', 'listdom'); ?></h3>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Default Map Provider', 'listdom'),
                    'for' => 'lsd_settings_map_provider',
                )); ?></div>
                <div class="lsd-col-4">
                    <?php echo LSD_Form::providers(array(
                        'id' => 'lsd_settings_map_provider',
                        'name' => 'lsd[map_provider]',
                        'value' => (isset($settings['map_provider']) ? $settings['map_provider'] : 'leaflet')
                    )); ?>
                    <p class="description"><?php _e("You can change the map provider in certain shortcodes!", 'listdom'); ?></p>
                </div>
            </div>
            <div class="lsd-map-provider-dependency lsd-map-provider-dependency-googlemap">
                <div class="lsd-form-row">
                    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                        'title' => __('Google Maps API key', 'listdom'),
                        'for' => 'lsd_settings_googlemaps_api_key',
                    )); ?></div>
                    <div class="lsd-col-10">
                        <?php echo LSD_Form::text(array(
                            'id' => 'lsd_settings_googlemaps_api_key',
                            'name' => 'lsd[googlemaps_api_key]',
                            'value' => (isset($settings['googlemaps_api_key']) ? $settings['googlemaps_api_key'] : '')
                        )); ?>
                        <p class="description"><?php _e("Google API Key is mandatory otherwise Google Maps doesn't work. You can get a free key from Google.", 'listdom'); ?></p>
                    </div>
                </div>
            </div>

            <?php if($this->isPro()): ?>
            <div class="lsd-map-provider-dependency lsd-map-provider-dependency-leaflet">
                <div class="lsd-form-row">
                    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                        'title' => __('Mapbox Access Token', 'listdom'),
                        'for' => 'lsd_settings_mapbox_access_token',
                    )); ?></div>
                    <div class="lsd-col-10">
                        <?php echo LSD_Form::text(array(
                            'id' => 'lsd_settings_mapbox_access_token',
                            'name' => 'lsd[mapbox_access_token]',
                            'value' => (isset($settings['mapbox_access_token']) ? $settings['mapbox_access_token'] : '')
                        )); ?>
                        <p class="description"><?php echo sprintf(__("If you want to use mapbox tiles you can get one from %s website otherwise OSM tiles will load in the maps.", 'listdom'), '<a href="https://mapbox.com" target="_blank">mapbox.com</a>'); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Default Zoom Level', 'listdom'),
                    'for' => 'lsd_settings_map_backend_zl',
                )); ?></div>
                <div class="lsd-col-1">
                    <?php echo LSD_Form::select(array(
                        'id' => 'lsd_settings_map_backend_zl',
                        'name' => 'lsd[map_backend_zl]',
                        'value' => (isset($settings['map_backend_zl']) ? $settings['map_backend_zl'] : ''),
                        'options' => array('4' => 4, '5' => 5, '6' => 6, '7' => 7, '8' => 8, '9' => 9, '10' => 10, '11' => 11, '12' => 12, '13' => 13, '14' => 14)
                    )); ?>
                </div>
                <div class="lsd-col-9 lsd-pl-4">
                    <p class="description"><?php _e("It's for Google Maps in Add/Edit Map Objects menu.", 'listdom'); ?></p>
                </div>
            </div>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Default Latitude', 'listdom'),
                    'for' => 'lsd_settings_map_backend_lt',
                )); ?></div>
                <div class="lsd-col-4">
                    <?php echo LSD_Form::text(array(
                        'id' => 'lsd_settings_map_backend_lt',
                        'name' => 'lsd[map_backend_lt]',
                        'value' => (isset($settings['map_backend_lt']) ? $settings['map_backend_lt'] : ''),
                        'placeholder' => __("It's for Google Maps in Add/Edit Map Objects menu.", 'listdom')
                    )); ?>
                </div>
            </div>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Default Longitude', 'listdom'),
                    'for' => 'lsd_settings_map_backend_ln',
                )); ?></div>
                <div class="lsd-col-4">
                    <?php echo LSD_Form::text(array(
                        'id' => 'lsd_settings_map_backend_ln',
                        'name' => 'lsd[map_backend_ln]',
                        'value' => (isset($settings['map_backend_ln']) ? $settings['map_backend_ln'] : ''),
                        'placeholder' => __("It's for Google Maps in Add/Edit Listing menu.", 'listdom')
                    )); ?>
                </div>
            </div>
            <div class="lsd-form-row lsd-form-row-shape-display-options">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Shape Display Options', 'listdom'),
                    'for' => 'lsd_settings_map_shape_options_fill_color',
                    'class' => 'lsd-shape-display-options-heading'
                )); ?></div>
                <div class="lsd-col-10">
					<div class="lsd-form-row">
						<div class="lsd-col-3">
							<?php echo LSD_Form::label(array(
								'title' => __('Fill Color', 'listdom'),
								'for' => 'lsd_settings_map_shape_options_fill_color',
							)); ?>
							<?php echo LSD_Form::colorpicker(array(
								'id' => 'lsd_settings_map_shape_options_fill_color',
								'name' => 'lsd[map_shape_fill_color]',
								'default' => '#1e90ff',
								'value' => (isset($settings['map_shape_fill_color']) ? $settings['map_shape_fill_color'] : '#1e90ff'),
							)); ?>
						</div>
						<div class="lsd-col-2">
							<?php echo LSD_Form::label(array(
								'title' => __('Fill Opacity', 'listdom'),
								'for' => 'lsd_settings_map_shape_options_fill_opacity',
							)); ?>
							<?php echo LSD_Form::select(array(
								'id' => 'lsd_settings_map_shape_options_fill_opacity',
								'name' => 'lsd[map_shape_fill_opacity]',
								'options' => array('0.3'=>'0.3', '0.4'=>'0.4', '0.5'=>'0.5', '0.6'=>'0.6', '0.7'=>'0.7', '0.8'=>'0.8'),
								'value' => (isset($settings['map_shape_fill_opacity']) ? $settings['map_shape_fill_opacity'] : '0.3'),
							)); ?>
						</div>
						<div class="lsd-col-3 lsd-pl-3">
							<?php echo LSD_Form::label(array(
								'title' => __('Border Color', 'listdom'),
								'for' => 'lsd_settings_map_shape_options_stroke_color',
							)); ?>
							<?php echo LSD_Form::colorpicker(array(
								'id' => 'lsd_settings_map_shape_options_stroke_color',
								'name' => 'lsd[map_shape_stroke_color]',
								'default' => '#1e74c7',
								'value' => (isset($settings['map_shape_stroke_color']) ? $settings['map_shape_stroke_color'] : '#1e74c7'),
							)); ?>
						</div>
						<div class="lsd-col-2">
							<?php echo LSD_Form::label(array(
								'title' => __('Border Opacity', 'listdom'),
								'for' => 'lsd_settings_map_shape_options_stroke_opacity',
							)); ?>
							<?php echo LSD_Form::select(array(
								'id' => 'lsd_settings_map_shape_options_stroke_opacity',
								'name' => 'lsd[map_shape_stroke_opacity]',
								'options' => array('0.3'=>'0.3', '0.4'=>'0.4', '0.5'=>'0.5', '0.6'=>'0.6', '0.7'=>'0.7', '0.8'=>'0.8'),
								'value' => (isset($settings['map_shape_stroke_opacity']) ? $settings['map_shape_stroke_opacity'] : '0.8'),
							)); ?>
						</div>
						<div class="lsd-col-2 lsd-pl-3">
							<?php echo LSD_Form::label(array(
								'title' => __('Border Weight', 'listdom'),
								'for' => 'lsd_settings_map_shape_options_stroke_weight',
							)); ?>
							<?php echo LSD_Form::select(array(
								'id' => 'lsd_settings_map_shape_options_stroke_weight',
								'name' => 'lsd[map_shape_stroke_weight]',
								'options' => array('1'=>'1', '2'=>'2', '3'=>'3', '4'=>'4', '5'=>'5'),
								'value' => (isset($settings['map_shape_stroke_weight']) ? $settings['map_shape_stroke_weight'] : '2'),
							)); ?>
						</div>
					</div>
                </div>
            </div>
        </div>
        <div class="lsd-settings-form-group">
            <h3><?php _e('Frontend Submission', 'listdom'); ?></h3>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Page', 'listdom'),
                    'for' => 'lsd_settings_submission_page',
                )); ?></div>
                <div class="lsd-col-4">
                    <?php echo LSD_Form::pages(array(
                        'id' => 'lsd_settings_submission_page',
                        'value' => (isset($settings['submission_page']) ? $settings['submission_page'] : NULL),
                        'name' => 'lsd[submission_page]',
                        'show_empty' => true,
                    )); ?>
                    <p class="description"><?php echo sprintf(__("Put %s shortcode into the page.", 'listdom'), '<code>[listdom-dashboard]</code>'); ?></p>
                </div>
            </div>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Guest', 'listdom'),
                    'for' => 'lsd_settings_submission_guest',
                )); ?></div>
                <div class="lsd-col-4">
                    <?php echo LSD_Form::switcher(array(
                        'id' => 'lsd_settings_submission_guest',
                        'value' => (isset($settings['submission_guest']) ? $settings['submission_guest'] : 0),
                        'name' => 'lsd[submission_guest]',
                    )); ?>
                    <p class="description"><?php _e("Enable listing submission for guest users!", 'listdom'); ?></p>
                </div>
            </div>

            <?php foreach(array(
                array('label' => __('Address / Map', 'listdom'), 'key' => 'address'),
                array('label' => __('Price Options', 'listdom'), 'key' => 'price'),
                array('label' => __('Work Hours', 'listdom'), 'key' => 'availability'),
                array('label' => __('Contact Details', 'listdom'), 'key' => 'contact'),
                array('label' => __('Remark', 'listdom'), 'key' => 'remark'),
                array('label' => __('Gallery', 'listdom'), 'key' => 'gallery'),
                array('label' => __('Attributes', 'listdom'), 'key' => 'attributes'),
                array('label' => __('Locations', 'listdom'), 'key' => 'locations'),
                array('label' => __('Tags', 'listdom'), 'key' => 'tags'),
                array('label' => __('Features', 'listdom'), 'key' => 'features'),
                array('label' => __('Labels', 'listdom'), 'key' => 'labels'),
                array('label' => __('Featured Image', 'listdom'), 'key' => 'image'),
            ) as $module): ?>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => $module['label'],
                )); ?></div>
                <div class="lsd-col-4">
                    <div class="lsd-radio-toggle">
                        <input type="radio" name="lsd[submission_module][<?php echo $module['key']; ?>]" value="1" id="lsd_settings_submission_module_<?php echo $module['key']; ?>_1" <?php echo ((isset($settings['submission_module']) and isset($settings['submission_module'][$module['key']]) and $settings['submission_module'][$module['key']] == 1) ? 'checked="checked"' : ''); ?>>
                        <label for="lsd_settings_submission_module_<?php echo $module['key']; ?>_1"><?php _e('Enabled', 'listdom'); ?></label>
                        <input type="radio" name="lsd[submission_module][<?php echo $module['key']; ?>]" value="2" id="lsd_settings_submission_module_<?php echo $module['key']; ?>_2" <?php echo ((isset($settings['submission_module']) and isset($settings['submission_module'][$module['key']]) and $settings['submission_module'][$module['key']] == 2) ? 'checked="checked"' : ''); ?>>
                        <label for="lsd_settings_submission_module_<?php echo $module['key']; ?>_2"><?php _e('Editor + Admin', 'listdom'); ?></label>
                        <input type="radio" name="lsd[submission_module][<?php echo $module['key']; ?>]" value="0" id="lsd_settings_submission_module_<?php echo $module['key']; ?>_0" <?php echo ((isset($settings['submission_module']) and isset($settings['submission_module'][$module['key']]) and !$settings['submission_module'][$module['key']]) ? 'checked="checked"' : ''); ?>>
                        <label for="lsd_settings_submission_module_<?php echo $module['key']; ?>_0"><?php _e('Disabled', 'listdom'); ?></label>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
        <div class="lsd-settings-form-group">
            <h3><?php _e('Display Options', 'listdom'); ?></h3>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Main Color', 'listdom'),
                    'for' => 'lsd_settings_display_options_main_color',
                )); ?></div>
                <div class="lsd-col-10">
                    <div class="lsd-color-palette">
                        <?php echo LSD_Form::colorpalette(array(
                            'for' => '#lsd_settings_display_options_main_color',
                            'value' => (isset($settings['dply_main_color']) ? $settings['dply_main_color'] : '#2b93ff')
                        )); ?>
                        <p class="description"><?php _e("Choose from one of predefined colors in order to match it with your theme and acheive your desired look.", 'listdom'); ?></p>
                    </div>
                    <h3><?php _e('Or', 'listdom'); ?></h3>
                    <div>
                        <p class="description lsd-mb-2"><?php _e("Manually select your desired color.", 'listdom'); ?></p>
                        <?php echo LSD_Form::colorpicker(array(
                            'id' => 'lsd_settings_display_options_main_color',
                            'name' => 'lsd[dply_main_color]',
                            'default' => '#2b93ff',
                            'value' => (isset($settings['dply_main_color']) ? $settings['dply_main_color'] : '#2b93ff')
                        )); ?>
                    </div>
                </div>
            </div>
            <div class="lsd-form-row lsd-mt-4 lsd-mb-4">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Secondary Color', 'listdom'),
                    'for' => 'lsd_settings_display_options_secondary_color',
                )); ?></div>
                <div class="lsd-col-10">
                    <div class="lsd-color-palette">
                        <?php echo LSD_Form::colorpalette(array(
                            'for' => '#lsd_settings_display_options_secondary_color',
                            'value' => (isset($settings['dply_secondary_color']) ? $settings['dply_secondary_color'] : '#f43d3d')
                        )); ?>
                        <p class="description"><?php _e("Choose secondary color from one of predefined colors.", 'listdom'); ?></p>
                    </div>
                    <h3><?php _e('Or', 'listdom'); ?></h3>
                    <div>
                        <p class="description lsd-mb-2"><?php _e("Manually select your desired color.", 'listdom'); ?></p>
                        <?php echo LSD_Form::colorpicker(array(
                            'id' => 'lsd_settings_display_options_secondary_color',
                            'name' => 'lsd[dply_secondary_color]',
                            'default' => '#f43d3d',
                            'value' => (isset($settings['dply_secondary_color']) ? $settings['dply_secondary_color'] : '#f43d3d')
                        )); ?>
                    </div>
                </div>
            </div>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Main Font', 'listdom'),
                    'for' => 'lsd_settings_display_options_main_font',
                )); ?></div>
                <div class="lsd-col-4">
                    <?php echo LSD_Form::fontpicker(array(
                        'id' => 'lsd_settings_display_options_main_font',
                        'name' => 'lsd[dply_main_font]',
                        'value' => (isset($settings['dply_main_font']) ? $settings['dply_main_font'] : 'lato')
                    )); ?>
                    <p class="description"><?php _e("Use your theme / desired font if you don't like the default font.", 'listdom'); ?></p>
                </div>
            </div>
        </div>
        <div class="lsd-settings-form-group">
            <h3><?php _e('Google recaptcha', 'listdom'); ?></h3>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Status', 'listdom'),
                    'for' => 'lsd_settings_grecaptcha_status',
                )); ?></div>
                <div class="lsd-col-10">
                    <?php echo LSD_Form::switcher(array(
                        'id' => 'lsd_settings_grecaptcha_status',
                        'value' => (isset($settings['grecaptcha_status']) ? $settings['grecaptcha_status'] : false),
                        'name' => 'lsd[grecaptcha_status]',
                        'toggle' => '#lsd_settings_grecaptcha_options'
                    )); ?>
                    <p class="description"><?php _e("Protect Listdom forms against spammer robots using Google recaptcha feature.", 'listdom'); ?></p>
                </div>
            </div>
            <div id="lsd_settings_grecaptcha_options" <?php echo ((isset($settings['grecaptcha_status']) and $settings['grecaptcha_status']) ? '' : 'style="display: none;"'); ?>>
                <div class="lsd-form-row">
                    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                        'title' => __('Site Key', 'listdom'),
                        'for' => 'lsd_settings_grecaptcha_sitekey',
                    )); ?></div>
                    <div class="lsd-col-4">
                        <?php echo LSD_Form::text(array(
                            'id' => 'lsd_settings_grecaptcha_sitekey',
                            'value' => (isset($settings['grecaptcha_sitekey']) ? $settings['grecaptcha_sitekey'] : ''),
                            'name' => 'lsd[grecaptcha_sitekey]'
                        )); ?>
                    </div>
                </div>
                <div class="lsd-form-row">
                    <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                        'title' => __('Secret Key', 'listdom'),
                        'for' => 'lsd_settings_grecaptcha_secretkey',
                    )); ?></div>
                    <div class="lsd-col-4">
                        <?php echo LSD_Form::text(array(
                            'id' => 'lsd_settings_grecaptcha_secretkey',
                            'value' => (isset($settings['grecaptcha_secretkey']) ? $settings['grecaptcha_secretkey'] : ''),
                            'name' => 'lsd[grecaptcha_secretkey]'
                        )); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="lsd-settings-form-group">
            <h3><?php _e('Integrations', 'listdom'); ?></h3>
            <div class="lsd-form-row">
                <div class="lsd-col-2"><?php echo LSD_Form::label(array(
                    'title' => __('Block Editor', 'listdom'),
                    'for' => 'lsd_settings_blockeditor_status',
                )); ?></div>
                <div class="lsd-col-10">
                    <?php echo LSD_Form::switcher(array(
                        'id' => 'lsd_settings_blockeditor_status',
                        'value' => (isset($settings['blockeditor_status']) ? $settings['blockeditor_status'] : false),
                        'name' => 'lsd[blockeditor_status]',
                    )); ?>
                    <p class="description"><?php _e("Enable block editor for listings", 'listdom'); ?></p>
                </div>
            </div>
        </div>
        <div class="lsd-spacer-10"></div>
        <div class="lsd-form-row">
			<div class="lsd-col-12">
				<?php LSD_Form::nonce('lsd_settings_form'); ?>
				<?php echo LSD_Form::submit(array(
					'label' => __('Save', 'listdom'),
					'id' => 'lsd_settings_save_button'
				)); ?>
			</div>
        </div>
    </form>
</div>
<script type="text/javascript">
jQuery('#lsd_settings_form').on('submit', function(event)
{
    event.preventDefault();

    // Add loading Class to the button
    jQuery("#lsd_settings_save_button").addClass('loading').html('<i class="fa fa-spinner fa-pulse fa-fw"></i>');

    var settings = jQuery("#lsd_settings_form").serialize();
    jQuery.ajax(
    {
        type: "POST",
        url: ajaxurl,
        data: "action=lsd_save_settings&" + settings,
        success: function()
        {
            // Remove loading Class from the button
            jQuery("#lsd_settings_save_button").removeClass('loading').html("<?php echo esc_js(esc_attr__('Save', 'listdom')); ?>");
        },
        error: function()
        {
            // Remove loading Class from the button
            jQuery("#lsd_settings_save_button").removeClass('loading').html("<?php echo esc_js(esc_attr__('Save', 'listdom')); ?>");
        }
    });
});
</script>