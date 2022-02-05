<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Menus_Addons')):

/**
 * Listdom Addons Menu Class.
 *
 * @class LSD_Menus_Addons
 * @version	1.0.0
 */
class LSD_Menus_Addons extends LSD_Menus
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();
	}
    
    public function output()
    {
        // Generate output
        $this->include_html_file('menus/addons/tpl.php');
    }

    public function get()
    {
        $addons = get_transient('lsd_addons');
        if(!$addons)
        {
            $JSON = LSD_File::download('https://totalery.com/api/addons.php?'.rand(0, 10000));
            if(!$JSON or !trim($JSON)) return false;

            $response = json_decode($JSON);
            $addons = ((isset($response->addons) and is_object($response->addons)) ? $response->addons : false);

            set_transient('lsd_addons', $addons, DAY_IN_SECONDS);
        }

        return $addons;
    }
}

endif;