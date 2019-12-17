<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Element_Gallery')):

/**
 * Listdom Gallery Element Class.
 *
 * @class LSD_Element_Gallery
 * @version	1.0.0
 */
class LSD_Element_Gallery extends LSD_Element
{
    public $key = 'gallery';
    public $label;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        // Call the parent constructor
        parent::__construct();

        $this->label = __('Image Gallery', 'listdom');
	}

    public function get($params = array(), $post_id = NULL)
    {
        if(is_null($post_id))
        {
            global $post;
            $post_id = $post->ID;
        }

        // Generate output
        ob_start();
        include lsd_template('elements/gallery.php');
        return ob_get_clean();
    }

    public function form($data = array())
    {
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
                    <label for="lsd_elements_'.$this->key.'_lightbox">'.__('Lightbox', 'listdom').'</label>
                    '.LSD_Form::select(array
                    (
                        'id'=>'lsd_elements_'.$this->key.'_lightbox',
                        'name'=>'lsd[elements]['.$this->key.'][lightbox]',
                        'value'=>(isset($data['lightbox']) ? $data['lightbox'] : 1),
                        'options'=>array
                        (
                            '1' => __('Enabled', 'listdom'),
                            '0' => __('Disabled', 'listdom')
                        )
                    )).'
                </div>
            </div>
            '.$additional.'
        </div>';
    }
}

endif;