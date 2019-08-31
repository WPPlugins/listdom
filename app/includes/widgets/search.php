<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Widgets_Search')):

/**
 * Listdom Widgets Search Class.
 *
 * @class LSD_Widgets_Search
 * @version	1.0.0
 */
class LSD_Widgets_Search extends WP_Widget
{
    public $LSD;
    public $instance;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct('LSD_Widgets_Search', __('(Listdom) Search', 'listdom'), array('description'=>__('A search form to filter listings!', 'listdom')));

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

        // Widget Instance
        $this->instance = $instance;

        // Search Form
        ob_start();
        include lsd_template('widgets/search.php');
        echo ob_get_clean();

        // After Widget
        echo (isset($args['after_widget']) ? $args['after_widget'] : '');
	}

    public function form($instance)
    {
        echo '<div id="'.$this->get_field_id('lsd_wrapper').'">';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('title').'">'.__('Title', 'listdom').'</label>
            <input class="widefat" type="text" id="'.$this->get_field_id('title').'" name="'.$this->get_field_name('title').'" value="'.(isset($instance['title']) ? $instance['title'] : '').'" />
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('page').'">'.__('Results Page', 'listdom').'</label>
            '.LSD_Form::pages(array(
                'id' => $this->get_field_id('page'),
                'name' => $this->get_field_name('page'),
                'value' => (isset($instance['page']) and $instance['page']) ? $instance['page'] : NULL,
                'class' => 'widefat',
            )).'
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('shortcode').'">'.__('Target Shortcode', 'listdom').'</label>
            '.LSD_Form::shortcodes(array(
                'id' => $this->get_field_id('shortcode'),
                'name' => $this->get_field_name('shortcode'),
                'value' => (isset($instance['shortcode']) and $instance['shortcode']) ? $instance['shortcode'] : NULL,
                'class' => 'widefat',
                'only_archive_skins' => true,
                'show_empty' => true,
            )).'
        </p>';

        echo '<p class="description">'.sprintf(__('The search widget send the query to %s option so you should select the page that you want to see results there! Also if there are multiple shortcode / widgets in your selected page, then you should specify %s too otherwise all the shortcodes / widgets will be filtered!', 'listdom'), '<strong>'.__('Results Page', 'listdom').'</strong>', '<strong>'.__('Target Shortcode', 'listdom').'</strong>').'</p>';
        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('hide_empty').'">'.__('Hide Empty Terms', 'listdom').'</label>
            '.LSD_Form::switcher(array(
                'id' => $this->get_field_id('hide_empty'),
                'name' => $this->get_field_name('hide_empty'),
                'value' => isset($instance['hide_empty']) ? $instance['hide_empty'] : 0,
            )).'
        </p>';

        echo '<p class="lsd-widget-row">
            <label for="'.$this->get_field_id('show_count').'">'.__('Show Listing Count', 'listdom').'</label>
            '.LSD_Form::switcher(array(
                'id' => $this->get_field_id('show_count'),
                'name' => $this->get_field_name('show_count'),
                'value' => isset($instance['show_count']) ? $instance['show_count'] : 0,
            )).'
        </p>';

        echo '<h3 class="lsd-mt-5">'.__('Search Fields', 'listdom').'</h3>';

        $fields = array(
            'textsearch' => array('title'=>__('Text Search', 'listdom'), 'methods'=>array('text-input'=>__('Text Input', 'listdom'))),
            LSD_Base::TAX_CATEGORY => array('title'=>__('Category', 'listdom'), 'methods'=>array('dropdown'=>__('Dropdown', 'listdom'))),
            LSD_Base::TAX_LOCATION => array('title'=>__('Location', 'listdom'), 'methods'=>array('dropdown'=>__('Dropdown', 'listdom'))),
            LSD_Base::TAX_TAG => array('title'=>__('Tag', 'listdom'), 'methods'=>array('dropdown'=>__('Dropdown', 'listdom'))),
            LSD_Base::TAX_FEATURE => array('title'=>__('Feature', 'listdom'), 'methods'=>array('dropdown'=>__('Dropdown', 'listdom'))),
            LSD_Base::TAX_LABEL => array('title'=>__('Label', 'listdom'), 'methods'=>array('dropdown'=>__('Dropdown', 'listdom'))),
        );

        $sf = (isset($instance['sf']) and is_array($instance['sf']) and count($instance['sf'])) ? $instance['sf'] : array(
            'textsearch' => array('status'=>1, 'method'=>'text-input'),
            LSD_Base::TAX_CATEGORY => array('status'=>1, 'method'=>'dropdown'),
            LSD_Base::TAX_LOCATION => array('status'=>1, 'method'=>'dropdown'),
            LSD_Base::TAX_TAG => array('status'=>0, 'method'=>'dropdown'),
            LSD_Base::TAX_FEATURE => array('status'=>0, 'method'=>'dropdown'),
            LSD_Base::TAX_LABEL => array('status'=>0, 'method'=>'dropdown'),
        );

        echo '<ul class="lsd-sortable lsd-search-fields">';
        foreach($sf as $key=>$options)
        {
            $field = (isset($fields[$key]) and is_array($fields[$key])) ? $fields[$key] : NULL;
            if(!$field) continue;

            echo '<li class="lsd-mb-4"><div class="lsd-row">
                <div class="lsd-col-5">
                    <div class="lsd-mb-2">
                        <i class="fa fa-arrows lsd-handler"></i> <label for="'.$this->get_field_id('sf_'.$key.'_status').'">'.$field['title'].'</label>
                    </div>
                    '.LSD_Form::switcher(array(
                        'id' => $this->get_field_id('sf_'.$key.'_status'),
                        'name' => $this->get_field_name('sf').'['.$key.'][status]',
                        'value' => $options['status'],
                    )).'
                </div>
                <div class="lsd-col-7 lsd-pt-4">
                    '.LSD_Form::select(array(
                        'id' => $this->get_field_id('sf_'.$key.'_method'),
                        'name' => $this->get_field_name('sf').'['.$key.'][method]',
                        'class' => 'widefat',
                        'value' => $options['method'],
                        'options' => $field['methods'],
                    )).'
                </div>
            </div></li>';
        }
        echo '</ul>';

        echo '</div>';
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = isset($new_instance['title']) ? $new_instance['title'] : '';
        $instance['page'] = isset($new_instance['page']) ? $new_instance['page'] : '';
        $instance['shortcode'] = isset($new_instance['shortcode']) ? $new_instance['shortcode'] : '';
        $instance['hide_empty'] = isset($new_instance['hide_empty']) ? $new_instance['hide_empty'] : 0;
        $instance['show_count'] = isset($new_instance['show_count']) ? $new_instance['show_count'] : 0;
        $instance['sf'] = isset($new_instance['sf']) ? $new_instance['sf'] : array();

        return $instance;
    }
}

endif;