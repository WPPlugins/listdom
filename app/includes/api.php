<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API')):

/**
 * Listdom API Class.
 *
 * @class LSD_API
 * @version	1.0.0
 */
class LSD_API extends LSD_Base
{
    public $namespace = 'listdom/v1';
    public $version = '1';

    /**
     * @var LSD_db
     */
    protected $db;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();

        // DB Library
        $this->db = new LSD_db();
	}
    
    public function init()
    {
        $routes = new LSD_API_Routes();
        $routes->init();
    }
}

endif;