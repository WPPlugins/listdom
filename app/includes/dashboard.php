<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Dashboard')):

/**
 * Listdom Dashboard Class.
 *
 * @class LSD_Dashboard
 * @version	1.0.0
 */
class LSD_Dashboard extends LSD_Base
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();
	}
    
    public function init()
    {
        // Dashboard Shortcode
        $Dashboard = new LSD_Shortcodes_Dashboard();
        $Dashboard->init();
    }

    public function modules()
    {
        $modules = array(
            array('label' => __('Address / Map', 'listdom'), 'key' => 'address'),
            array('label' => __('Price Options', 'listdom'), 'key' => 'price'),
            array('label' => __('Work Hours', 'listdom'), 'key' => 'availability'),
            array('label' => __('Contact Details', 'listdom'), 'key' => 'contact'),
            array('label' => __('Remark', 'listdom'), 'key' => 'remark'),
            array('label' => __('Gallery', 'listdom'), 'key' => 'gallery'),
            array('label' => __('Attributes', 'listdom'), 'key' => 'attributes'),
            array('label' => __('Locations', 'listdom'), 'key' => 'locations'),
            array('label' => __('Tags', 'listdom'), 'key' => 'tags'),
            array('label' => __('Features', 'listdom'), 'key' => 'features'),
            array('label' => __('Labels', 'listdom'), 'key' => 'labels'),
            array('label' => __('Featured Image', 'listdom'), 'key' => 'image'),
            array('label' => __('Embed Codes', 'listdom'), 'key' => 'embed')
        );

        return apply_filters('lsd_dashboard_modules', $modules);
    }
}

endif;