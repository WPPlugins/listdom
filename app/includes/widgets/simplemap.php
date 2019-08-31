<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Widgets_SimpleMap')):

/**
 * Listdom Widgets SimpleMap Class.
 *
 * @class LSD_Widgets_SimpleMap
 * @version	1.0.0
 */
class LSD_Widgets_SimpleMap extends WP_Widget
{
    public $LSD;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct('LSD_Widgets_SimpleMap', __('(Listdom) Simple Map', 'listdom'), array('description'=>__('Show a certain address on map.', 'listdom')));

        // Listdom Object
        $this->LSD = new LSD_Widgets();
	}

    public function widget($args, $instance)
    {
        // Before Widget
        echo (isset($args['before_widget']) ? $args['before_widget'] : '');

        // Print the widget title
        if(!empty($instance['title']))
        {
            echo (isset($args['before_title']) ? $args['before_title'] : '').apply_filters('widget_title', $instance['title']).(isset($args['after_title']) ? $args['after_title'] : '');
        }

        $address = isset($instance['address']) ? $instance['address'] : '';
        $map_provider = isset($instance['map_provider']) ? $instance['map_provider'] : 'leaflet';
        $style = isset($instance['style']) ? $instance['style'] : '';
        $name = isset($instance['name']) ? $instance['name'] : '';
        $zoomlevel = isset($instance['zoomlevel']) ? $instance['zoomlevel'] : 14;

        // Print the shortcode output
        echo do_shortcode('[listdom_simplemap address="'.$address.'" provider="'.$map_provider.'" style="'.$style.'" title="'.$name.'" zoomlevel="'.$zoomlevel.'"]');

        // After Widget
        echo (isset($args['after_widget']) ? $args['after_widget'] : '');
	}

    public function form($instance)
    {
        $provider = (isset($instance['map_provider']) ? $instance['map_provider'] : 'leaflet');

        echo '<div id="'.$this->get_field_id('lsd_wrapper').'">';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('title').'">'.__('Title', 'listdom').'</label>
            <input class="widefat" type="text" id="'.$this->get_field_id('title').'" name="'.$this->get_field_name('title').'" value="'.(isset($instance['title']) ? $instance['title'] : '').'" />
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('address').'">'.__('Address', 'listdom').'</label>
            <input class="widefat" type="text" id="'.$this->get_field_id('address').'" name="'.$this->get_field_name('address').'" value="'.(isset($instance['address']) ? $instance['address'] : '').'" />
            <p class="description">'.__('The address that you want to show on the map!', 'listdom').'</p>
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('map_provider').'">'.__('Map Provider', 'listdom').'</label>
            '.LSD_Form::providers(array(
                'id' => $this->get_field_id('map_provider'),
                'name' => $this->get_field_name('map_provider'),
                'class' => 'widefat lsd-map-provider-toggle',
                'value' => $provider,
                'attributes' => array(
                    'data-parent' => '#'.$this->get_field_id('lsd_wrapper')
                )
            )).'
        </p>';

        echo '<p class="lsd-widget-row lsd-map-provider-dependency lsd-map-provider-dependency-googlemap">
            <label for="'.$this->get_field_id('style').'">'.__('Style', 'listdom').'</label>
            '.LSD_Form::mapstyle(array(
                'id' => $this->get_field_id('style'),
                'name' => $this->get_field_name('style'),
                'class' => 'widefat',
                'value' => (isset($instance['style']) ? $instance['style'] : '')
            )).'
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('name').'">'.__('Location Name', 'listdom').'</label>
            <input class="widefat" type="text" id="'.$this->get_field_id('name').'" name="'.$this->get_field_name('name').'" value="'.(isset($instance['name']) ? $instance['name'] : '').'" placeholder="'.esc_attr__("Our Office", 'listdom').'" />
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('zoomlevel').'">'.__('Map Zoom Level', 'listdom').'</label>
            '.LSD_Form::select(array(
                'id' => $this->get_field_id('zoomlevel'),
                'name' => $this->get_field_name('zoomlevel'),
                'class' => 'widefat',
                'value' => (isset($instance['zoomlevel']) ? $instance['zoomlevel'] : 14),
                'options' => array(
                    5 => 5,
                    6 => 6,
                    7 => 7,
                    8 => 8,
                    9 => 9,
                    10 => 10,
                    11 => 11,
                    12 => 12,
                    13 => 13,
                    14 => 14,
                    15 => 15,
                    16 => 16,
                    17 => 17,
                ),
            )).'
        </p>';

        echo '</div>';
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = isset($new_instance['title']) ? $new_instance['title'] : '';
        $instance['address'] = isset($new_instance['address']) ? $new_instance['address'] : '';
        $instance['map_provider'] = isset($new_instance['map_provider']) ? $new_instance['map_provider'] : 'leaflet';
        $instance['style'] = isset($new_instance['style']) ? $new_instance['style'] : '';
        $instance['name'] = isset($new_instance['name']) ? $new_instance['name'] : '';
        $instance['zoomlevel'] = isset($new_instance['zoomlevel']) ? $new_instance['zoomlevel'] : 14;

        return $instance;
    }
}

endif;