<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API_Resources_Image')):

/**
 * Listdom API Image Resource Class.
 *
 * @class LSD_API_Resources_Image
 * @version	1.0.0
 */
class LSD_API_Resources_Image extends LSD_API_Resource
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();
	}

    public static function get($id)
    {
        return array(
            'id' => $id,
            'url' => wp_get_attachment_url($id)
        );
	}

    public static function collection($ids)
    {
        $items = array();
        foreach($ids as $id) $items[] = self::get($id);

        return $items;
    }
}

endif;