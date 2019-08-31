<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Widgets_Terms')):

/**
 * Listdom Widgets Terms Class.
 *
 * @class LSD_Widgets_Terms
 * @version	1.0.0
 */
class LSD_Widgets_Terms extends WP_Widget
{
    public $LSD;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct('LSD_Widgets_Terms', __('(Listdom) Terms', 'listdom'), array('description'=>__('Put list or dropdown of Listdom taxonomies into a sidebar/widget area. Works exactly like WordPress Categories widget.', 'listdom')));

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
        $shortcode = new LSD_Shortcodes_Terms();
        echo '<div class="lsd-taxonomy-shortcode-wrapper lsd-taxonomy-shortcode-cloud lsd-font-m">'.$shortcode->output($instance).'</div>';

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
            <label for="'.$this->get_field_id('dropdown').'">'.__('Display as Dropdown', 'listdom').'</label>
            <select class="widefat" name="'.$this->get_field_name('dropdown').'" id="'.$this->get_field_id('dropdown').'">
                <option value="0">'.__('No', 'listdom').'</option>
                <option value="1"'.((isset($instance['dropdown']) and $instance['dropdown'] == 1) ? ' selected="selected"' : '').'>'.__('Yes', 'listdom').'</option>
            </select>
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('show_count').'">'.__('Display Count', 'listdom').'</label>
            <select class="widefat" name="'.$this->get_field_name('show_count').'" id="'.$this->get_field_id('show_count').'">
                <option value="0">'.__('No', 'listdom').'</option>
                <option value="1"'.((isset($instance['show_count']) and $instance['show_count'] == 1) ? ' selected="selected"' : '').'>'.__('Yes', 'listdom').'</option>
            </select>
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('hierarchical').'">'.__('Hierarchical', 'listdom').'</label>
            <select class="widefat" name="'.$this->get_field_name('hierarchical').'" id="'.$this->get_field_id('hierarchical').'">
                <option value="0">'.__('No', 'listdom').'</option>
                <option value="1"'.((isset($instance['hierarchical']) and $instance['hierarchical'] == 1) ? ' selected="selected"' : '').'>'.__('Yes', 'listdom').'</option>
            </select>
        </p>';
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = isset($new_instance['title']) ? $new_instance['title'] : '';
        $instance['taxonomy'] = isset($new_instance['taxonomy']) ? $new_instance['taxonomy'] : LSD_Base::TAX_TAG;
        $instance['show_count'] = isset($new_instance['show_count']) ? $new_instance['show_count'] : 0;
        $instance['dropdown'] = isset($new_instance['dropdown']) ? $new_instance['dropdown'] : 0;
        $instance['hierarchical'] = isset($new_instance['hierarchical']) ? $new_instance['hierarchical'] : 0;

        return $instance;
    }
}

endif;