<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API_Resources_Attribute')):

/**
 * Listdom API Attribute Resource Class.
 *
 * @class LSD_API_Resources_Attribute
 * @version	1.0.0
 */
class LSD_API_Resources_Attribute extends LSD_API_Resource
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();
	}

    public static function listing($id)
    {
        $values = get_post_meta($id, 'lsd_attributes', true);

        $attributes = array();
        foreach($values as $attribute_id => $value)
        {
            // Term
            $term = get_term($attribute_id);

            $attributes[] = array(
                'id' => $attribute_id,
                'name' => $term->name,
                'value' => $value,
            );
        }

        return $attributes;
    }
}

endif;