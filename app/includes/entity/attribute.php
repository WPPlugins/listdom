<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Entity_Attribute')):

/**
 * Listdom Attribute Entity Class.
 *
 * @class LSD_Entity_Attribute
 * @version	1.0.0
 */
class LSD_Entity_Attribute extends LSD_Base
{
    protected $term_id;
    public $type;

    /**
     * LSD_Entity_Attribute constructor.
     * @param $term_id
     */
	public function __construct($term_id)
    {
        parent::__construct();

        $this->term_id = $term_id;
        $this->type = get_term_meta($this->term_id, 'lsd_field_type', true);
    }
    
    public function render($data, $args = array())
    {
        switch($this->type)
        {
            case 'number':

                return (int) $data;
                break;

            case 'email':

                return '<a href="mailto:'.$data.'">'.$data.'</a>';
                break;

            case 'url':

                return '<a href="'.$data.'">'.$data.'</a>';
                break;

            case 'separator':

                return '<div class="lsd-separator">'.$data.'</div>';
                break;

            case 'dropdown':
            default:

                return $data;
                break;
        }
    }

    public function icon()
    {
        $icon = get_term_meta($this->term_id, 'lsd_icon', true);
        return '<i class="'.$icon.'" aria-hidden="true"></i>';
    }

    public function schema()
    {
        $itemprop = get_term_meta($this->term_id, 'lsd_itemprop', true);
        if(!trim($itemprop)) return NULL;

        return lsd_schema()->prop($itemprop);
    }
}

endif;