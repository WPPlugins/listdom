<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Widgets_TaxonomyCloud')):

/**
 * Listdom Widgets Ta Class.
 *
 * @class LSD_Widgets_TaxonomyCloud
 * @version	1.0.0
 */
class LSD_Widgets_TaxonomyCloud extends WP_Widget
{
    public $LSD;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct('LSD_Widgets_TaxonomyCloud', __('(Listdom) Cloud', 'listdom'), array('description'=>__('Put tag cloud of Listdom taxonomies into a sidebar/widget area.', 'listdom')));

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

        // Print the output
        $shortcode = new LSD_Shortcodes_TaxonomyCloud();
        echo $shortcode->output($instance);

        // After Widget
        echo (isset($args['after_widget']) ? $args['after_widget'] : '');
	}

    public function form($instance)
    {
        $taxonomies = array(
            LSD_Base::TAX_TAG => __('Tags', 'listdom'),
            LSD_Base::TAX_CATEGORY => __('Categories', 'listdom'),
            LSD_Base::TAX_LOCATION => __('Locations', 'listdom'),
            LSD_Base::TAX_FEATURE => __('Features', 'listdom'),
            LSD_Base::TAX_LABEL => __('Labels', 'listdom'),
        );

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('title').'">'.__('Title', 'listdom').'</label>
            <input class="widefat" type="text" id="'.$this->get_field_id('title').'" name="'.$this->get_field_name('title').'" value="'.(isset($instance['title']) ? $instance['title'] : '').'" />
        </p>';

        echo '<p class="lsd-widget-row">
                <label for="'.$this->get_field_id('taxonomy').'">'.__('Taxonomy', 'listdom').'</label>
                <select class="widefat" name="'.$this->get_field_name('taxonomy').'" id="'.$this->get_field_id('taxonomy').'">';

        foreach($taxonomies as $taxonomy=>$label) echo '<option value="'.$taxonomy.'"'.((isset($instance['taxonomy']) and $instance['taxonomy'] == $taxonomy) ? ' selected="selected"' : '').'>'.$label.'</option>';
        echo '</select></p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('show_count').'">'.__('Display Count', 'listdom').'</label>
            <select class="widefat" name="'.$this->get_field_name('show_count').'" id="'.$this->get_field_id('show_count').'">
                <option value="0">'.__('No', 'listdom').'</option>
                <option value="1"'.((isset($instance['show_count']) and $instance['show_count'] == 1) ? ' selected="selected"' : '').'>'.__('Yes', 'listdom').'</option>
            </select>
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('hide_empty').'">'.__('Hide Empty', 'listdom').'</label>
            <select class="widefat" name="'.$this->get_field_name('hide_empty').'" id="'.$this->get_field_id('hide_empty').'">
                <option value="1">'.__('Yes', 'listdom').'</option>
                <option value="0"'.((isset($instance['hide_empty']) and $instance['hide_empty'] == 0) ? ' selected="selected"' : '').'>'.__('No', 'listdom').'</option>
            </select>
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('orderby').'">'.__('Sort By', 'listdom').'</label>
            <select class="widefat" name="'.$this->get_field_name('orderby').'" id="'.$this->get_field_id('orderby').'">
                <option value="name">'.__('Name', 'listdom').'</option>
                <option value="count"'.((isset($instance['orderby']) and $instance['orderby'] == 'count') ? ' selected="selected"' : '').'>'.__('Count', 'listdom').'</option>
            </select>
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('limit').'">'.__('Limit', 'listdom').'</label>
            <input class="widefat" type="text" id="'.$this->get_field_id('limit').'" name="'.$this->get_field_name('limit').'" value="'.(isset($instance['limit']) ? $instance['limit'] : 24).'" />
        </p>';
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = isset($new_instance['title']) ? $new_instance['title'] : '';
        $instance['taxonomy'] = isset($new_instance['taxonomy']) ? $new_instance['taxonomy'] : LSD_Base::TAX_TAG;
        $instance['show_count'] = isset($new_instance['show_count']) ? $new_instance['show_count'] : 0;
        $instance['hide_empty'] = isset($new_instance['hide_empty']) ? $new_instance['hide_empty'] : 1;
        $instance['orderby'] = isset($new_instance['orderby']) ? $new_instance['orderby'] : 'name';
        $instance['limit'] = isset($new_instance['limit']) ? $new_instance['limit'] : 24;

        return $instance;
    }
}

endif;