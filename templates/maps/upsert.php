<?php
// no direct access
defined('ABSPATH') or die();

// Include Map Assets to the page
LSD_Assets::map(true);

$object_type = get_post_meta($this->id, 'lsd_object_type', true);
if(!trim($object_type)) $object_type = 'marker';

$zoomlevel = get_post_meta($this->id, 'lsd_zoomlevel', true);
if(!trim($zoomlevel)) $zoomlevel = $this->settings['map_backend_zl'];

$address = get_post_meta($this->id, 'lsd_address', true);

$latitude = get_post_meta($this->id, 'lsd_latitude', true);
if(!trim($latitude)) $latitude = $this->settings['map_backend_lt'];

$longitude = get_post_meta($this->id, 'lsd_longitude', true);
if(!trim($longitude)) $longitude = $this->settings['map_backend_ln'];

$shape_type = get_post_meta($this->id, 'lsd_shape_type', true);
$shape_paths = get_post_meta($this->id, 'lsd_shape_paths', true);
$shape_radius = get_post_meta($this->id, 'lsd_shape_radius', true);

// Get Shape
$shape = LSD_Shape::get(array(
    'type' => $shape_type,
    'paths' => $shape_paths,
    'radius' => $shape_radius,
));
?>
<style>
html, body{background: #fff !important; padding:10px}
#lsd_address_map{height: 300px !important;}
.lsd-object-type-map{margin-bottom: 0 !important;}
</style>
<div class="lsd-dashboard lsd-dashboard-form">
    <div class="lsd-dashboard-right-box lsd-dashboard-address">
        <div class="lsd-metabox">

            <div class="lsd-object-type-address">
                <div class="lsd-form-row">
                    <label for="lsd_object_type_address" class="lsd-address-label lsd-col-12"><?php _e('Address', 'listdom'); ?></label>
                    <div class="lsd-col-12">
                        <input class="lsd-update-listener" type="text" id="lsd_object_type_address" placeholder="<?php esc_attr_e('Listing Address', 'listdom'); ?>" value="<?php echo esc_attr($address); ?>" />
                    </div>
                </div>
                <div class="lsd-form-row">
                    <div class="lsd-col-12">
                        <input class="lsd-update-listener" type="text" id="lsd_object_type_latitude" placeholder="<?php esc_attr_e('Map Center Latitude', 'listdom'); ?>" value="<?php echo esc_attr($latitude); ?>" />
                    </div>
                </div>
				<div class="lsd-form-row">
					<div class="lsd-col-12">
                        <input class="lsd-update-listener" type="text" id="lsd_object_type_longitude" placeholder="<?php esc_attr_e('Map Center Longitude', 'listdom'); ?>" value="<?php echo esc_attr($longitude); ?>" />
                    </div>
				</div>
            </div>
            <div class="lsd-tabs lsd-object-type-tabs">
                <ul class="nav-tab-wrapper">
                    <li class="nav-tab <?php echo ($object_type == 'marker' ? 'nav-tab-active' : ''); ?>" id="lsd_metabox_object_type_marker" data-key="marker"><?php _e('Marker', 'listdom'); ?></li>
                    <li class="nav-tab <?php echo ($object_type == 'shape' ? 'nav-tab-active' : ''); ?>" id="lsd_metabox_object_type_shape" data-key="shape"><?php _e('Shape', 'listdom'); ?></li>
                </ul>
            </div>
            <div class="lsd-form-row lsd-object-type-map">
                <div class="lsd-col-12">
                    <div id="lsd_address_map"></div>
                </div>
            </div>
            <div class="lsd-metabox-contents">
                <div class="lsd-tab-content <?php echo ($object_type == 'marker' ? 'lsd-tab-content-active' : ''); ?>" id="lsd_tab_content_marker" data-key="marker"></div>
                <div class="lsd-tab-content <?php echo ($object_type == 'shape' ? 'lsd-tab-content-active' : ''); ?>" id="lsd_tab_content_shape" data-key="shape"></div>
            </div>

            <input type="hidden" class="lsd-update-listener" id="lsd_object_type" value="<?php echo esc_attr($object_type); ?>" />
            <input type="hidden" class="lsd-update-listener" id="lsd_object_type_zoomlevel" value="<?php echo esc_attr($zoomlevel); ?>" />

            <?php /* Shape Fields */ ?>
            <input type="hidden" class="lsd-update-listener" id="lsd_shape_type" value="<?php echo esc_attr($shape_type); ?>" />
            <input type="hidden" class="lsd-update-listener" id="lsd_shape_paths" value="<?php echo esc_attr($shape_paths); ?>" />
            <input type="hidden" class="lsd-update-listener" id="lsd_shape_radius" value="<?php echo esc_attr($shape_radius); ?>" />

        </div>
    </div>
</div>
<?php
$mp = new LSD_Map_Provider();
$mp->form($shape);
?>
<script>
(function($)
{
    // Post Message
    $('.lsd-update-listener').on('change', function(e)
    {
        var message = JSON.stringify(
        {
            address: $('#lsd_object_type_address').val(),
            latitude: $('#lsd_object_type_latitude').val(),
            longitude: $('#lsd_object_type_longitude').val(),
            object_type: $('#lsd_object_type').val(),
            zoomlevel: $('#lsd_object_type_zoomlevel').val(),
            shape_type: $('#lsd_shape_type').val(),
            shape_paths: $('#lsd_shape_paths').val(),
            shape_radius: $('#lsd_shape_radius').val(),
        });
		window.ReactNativeWebView.postMessage(message);
    });

    // Trigger on load
    $('#lsd_object_type_latitude').trigger('change');
}(jQuery));
</script>
