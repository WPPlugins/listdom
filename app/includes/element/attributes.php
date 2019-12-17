<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Element_Attributes')):

/**
 * Listdom Attributes Element Class.
 *
 * @class LSD_Element_Attributes
 * @version	1.0.0
 */
class LSD_Element_Attributes extends LSD_Element
{
    public $key = 'attributes';
    public $label;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        // Call the parent constructor
        parent::__construct();

        $this->label = __('Attributes', 'listdom');
	}

    public function get($post_id = NULL, $show_icons = 0)
    {
        // Disabled in Lite
        if($this->isLite()) return false;

        if(is_null($post_id))
        {
            global $post;
            $post_id = $post->ID;
        }

        // Generate output
        ob_start();
        include lsd_template('elements/attributes.php');
        return ob_get_clean();
    }

    public function form($data = array())
    {
        // Disabled in Lite
        if($this->isLite()) return '<div class="lsd-form-row">
            <div class="lsd-col-12 lsd-handler">
                <input type="hidden" name="lsd[elements]['.$this->key.']" />
                <input type="hidden" name="lsd[elements]['.$this->key.'][enabled]" value="0" />
                '.$this->missFeatureMessage(__('Attributes Element', 'listdom')).'
            </div>
        </div>';

        // Third Party Fields
        ob_start();
        do_action('lsd_element_form_options', $this->key, $data);
        $additional = ob_get_clean();

        return '<div class="lsd-form-row">
            <div class="lsd-col-10 lsd-handler">
                <input type="hidden" name="lsd[elements]['.$this->key.']" />
                <input type="hidden" name="lsd[elements]['.$this->key.'][enabled]" value="'.$data['enabled'].'" />
                '.$this->label.'
            </div>
            <div class="lsd-col-2 lsd-actions lsd-details-page-element-toggle-status" id="lsd_actions_'.$this->key.'" data-key="'.$this->key.'">
                <span class="lsd-toggle lsd-mr-2" data-for="#lsd_options_'.$this->key.'" data-all=".lsd-element-options">
                    <i class="fa fa-cog fa-lg"></i>
                </span>
                <strong class="lsd-enabled '.($data['enabled'] ? '' : 'lsd-util-hide').'"><i class="fa fa-check"></i></strong>
                <strong class="lsd-disabled '.($data['enabled'] ? 'lsd-util-hide' : '').'"><i class="fa fa-minus-circle"></i></strong>
            </div>
        </div>
        <div class="lsd-element-options lsd-util-hide" id="lsd_options_'.$this->key.'">
            <div class="lsd-form-row">
                <div class="lsd-col-2">
                    <label for="lsd_elements_'.$this->key.'_show_title">'.__('Show Title', 'listdom').'</label>
                    <select name="lsd[elements]['.$this->key.'][show_title]" id="lsd_elements_'.$this->key.'_show_title">
                        <option value="1" '.((isset($data['show_title']) and $data['show_title'] == 1) ? 'selected="selected"' : '').'>'.__('Yes', 'listdom').'</option>
                        <option value="0" '.((isset($data['show_title']) and $data['show_title'] == 0) ? 'selected="selected"' : '').'>'.__('No', 'listdom').'</option>
                    </select>
                </div>
                <div class="lsd-col-2">
                    <label for="lsd_elements_'.$this->key.'_show_icons">'.__('Show Icons', 'listdom').'</label>
                    <select name="lsd[elements]['.$this->key.'][show_icons]" id="lsd_elements_'.$this->key.'_show_icons">
                        <option value="0" '.((isset($data['show_icons']) and $data['show_icons'] == 0) ? 'selected="selected"' : '').'>'.__('No', 'listdom').'</option>
                        <option value="1" '.((isset($data['show_icons']) and $data['show_icons'] == 1) ? 'selected="selected"' : '').'>'.__('Yes', 'listdom').'</option>
                    </select>
                </div>
            </div>
            '.$additional.'
        </div>';
    }
}

endif;