<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API_Controllers_Login')):

/**
 * Listdom API Login Controller Class.
 *
 * @class LSD_API_Controllers_Login
 * @version	1.0.0
 */
class LSD_API_Controllers_Login extends LSD_API_Controller
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();
	}

    public function perform(WP_REST_Request $request)
    {
        $vars = $request->get_params();

        $username = isset($vars['username']) ? base64_decode($vars['username']) : NULL;
        $password = isset($vars['password']) ? base64_decode($vars['password']) : NULL;

        // Login
        $response = wp_signon(array(
            'user_login' => $username,
            'user_password' => $password,
            'remember' => false
        ), is_ssl());

        // Invalid Credentials
        if(is_wp_error($response)) return $response;

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1,
                'id' => $response->ID,
                'token' => $this->getUserToken($response->ID),
            ),
            'status' => 200
        ));
	}

    public function permission(WP_REST_Request $request)
    {
        // Validate API Token
        if(!$this->validate->APIToken($request)) return new WP_Error('invalid_api_token', __('Invalid API Token!', 'listdom'));

        return true;
    }
}

endif;