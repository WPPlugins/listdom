<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API_Routes')):

/**
 * Listdom API Routes Class.
 *
 * @class LSD_API_Routes
 * @version	1.0.0
 */
class LSD_API_Routes extends LSD_API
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
        add_action('rest_api_init', array($this, 'register'));
    }

    public function register()
    {
        // Validation Library
        $validation = new LSD_API_Validation();

        // Register Controller
        $register = new LSD_API_Controllers_Register();

        register_rest_route($this->namespace, 'register', array(
            'methods'  => 'POST',
            'callback' => array($register, 'perform'),
            'permission_callback' => array($register, 'permission'),
        ));

        // Login Controller
        $login = new LSD_API_Controllers_Login();

        register_rest_route($this->namespace, 'login', array(
            'methods'  => 'POST',
            'callback' => array($login, 'perform'),
            'permission_callback' => array($login, 'permission'),
        ));

        // Logout Controller
        $logout = new LSD_API_Controllers_Logout();

        register_rest_route($this->namespace, 'logout', array(
            'methods'  => 'POST',
            'callback' => array($logout, 'perform'),
            'permission_callback' => array($logout, 'permission'),
        ));

        // Profile Controller
        $profile = new LSD_API_Controllers_Profile();

        // Get Profile
        register_rest_route($this->namespace, 'profile', array(
            'methods'  => 'GET',
            'callback' => array($profile, 'get'),
            'permission_callback' => array($profile, 'permission'),
        ));

        // Update Profile
        register_rest_route($this->namespace, 'profile', array(
            'methods'  => 'PUT',
            'callback' => array($profile, 'update'),
            'permission_callback' => array($profile, 'permission'),
        ));

        // Taxonomies Controller
        $taxonomies = new LSD_API_Controllers_Taxonomies();

        // Get Taxonomies
        register_rest_route($this->namespace, 'taxonomies', array(
            'methods'  => 'GET',
            'callback' => array($taxonomies, 'get'),
            'permission_callback' => array($taxonomies, 'permission'),
        ));

        // Get Terms
        register_rest_route($this->namespace, 'taxonomies/(?P<taxonomy>[a-zA-Z0-9-]+)', array(
            'methods'  => 'GET',
            'callback' => array($taxonomies, 'terms'),
            'permission_callback' => array($taxonomies, 'permission'),
        ));

        // Images Controller
        $images = new LSD_API_Controllers_Images();

        // Upload Image
        register_rest_route($this->namespace, 'images', array(
            'methods'  => 'POST',
            'callback' => array($images, 'upload'),
            'permission_callback' => array($taxonomies, 'permission'),
        ));

        // Get Image
        register_rest_route($this->namespace, 'images/(?P<id>\d+)', array(
            'methods'  => 'GET',
            'callback' => array($images, 'get'),
            'permission_callback' => array($taxonomies, 'permission'),
            'args' => array(
                'id' => array(
                    'validate_callback' => array($validation, 'numeric')
                ),
            )
        ));

        // Search Modules Controller
        $sm = new LSD_API_Controllers_SearchModules();

        // Get All Search Modules
        register_rest_route($this->namespace, 'search-modules', array(
            'methods'  => 'GET',
            'callback' => array($sm, 'perform'),
            'permission_callback' => array($sm, 'permission'),
        ));

        // Get Search Module
        register_rest_route($this->namespace, 'search-modules/(?P<id>\d+)', array(
            'methods'  => 'GET',
            'callback' => array($sm, 'get'),
            'permission_callback' => array($sm, 'permission'),
            'args' => array(
                'id' => array(
                    'validate_callback' => array($validation, 'numeric')
                ),
            )
        ));

        // Listings Controller
        $listings = new LSD_API_Controllers_Listings();

        // Create Listing
        register_rest_route($this->namespace, 'listings', array(
            'methods'  => 'POST',
            'callback' => array($listings, 'create'),
            'permission_callback' => array($listings, 'permission'),
        ));

        // Edit Listing
        register_rest_route($this->namespace, 'listings', array(
            'methods'  => 'PUT',
            'callback' => array($listings, 'edit'),
            'permission_callback' => array($listings, 'permission'),
        ));

        // Trash Listing
        register_rest_route($this->namespace, 'listings/(?P<id>\d+)/trash', array(
            'methods'  => 'DELETE',
            'callback' => array($listings, 'trash'),
            'permission_callback' => array($listings, 'permission'),
            'args' => array(
                'id' => array(
                    'validate_callback' => array($validation, 'numeric')
                ),
            )
        ));

        // Delete Listing
        register_rest_route($this->namespace, 'listings/(?P<id>\d+)', array(
            'methods'  => 'DELETE',
            'callback' => array($listings, 'delete'),
            'permission_callback' => array($listings, 'permission'),
            'args' => array(
                'id' => array(
                    'validate_callback' => array($validation, 'numeric')
                ),
            )
        ));

        // Get Listing
        register_rest_route($this->namespace, 'listings/(?P<id>\d+)', array(
            'methods'  => 'GET',
            'callback' => array($listings, 'get'),
            'permission_callback' => array($listings, 'permission'),
            'args' => array(
                'id' => array(
                    'validate_callback' => array($validation, 'numeric')
                ),
            )
        ));

        // Search Controller
        $search = new LSD_API_Controllers_Search();

        // Current User Listings
        register_rest_route($this->namespace, 'my-listings', array(
            'methods'  => 'GET',
            'callback' => array($search, 'my'),
            'permission_callback' => array($search, 'permission'),
        ));

        // Current User Listings
        register_rest_route($this->namespace, 'search/(?P<page>\d+)', array(
            'methods'  => 'GET',
            'callback' => array($search, 'search'),
            'permission_callback' => array($search, 'permission'),
        ));
    }
}

endif;