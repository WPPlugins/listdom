<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Endpoints_Claim')):

/**
 * Listdom Claim Endpoint Class.
 *
 * @class LSD_Endpoints_Claim
 * @version	1.0.0
 */
class LSD_Endpoints_Claim extends LSD_Endpoints
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
	}
    
    public function init()
    {
        add_filter('lsd_listing_endpoints_output', array($this, 'generate'), 10, 2);
    }

    public function generate($output, $endpoint)
    {
        if($endpoint == 'claim') $tpl = 'claim';
        else return $output;

        // Generate Output
        ob_start();
        include lsd_template('endpoints/'.$tpl.'.php');
        return ob_get_clean();
    }
}

endif;