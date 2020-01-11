<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API_Controllers_Register')):

/**
 * Listdom API Register Controller Class.
 *
 * @class LSD_API_Controllers_Register
 * @version	1.0.0
 */
class LSD_API_Controllers_Register extends LSD_API_Controller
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

        $name = isset($vars['name']) ? base64_decode($vars['name']) : NULL;
        $email = isset($vars['email']) ? base64_decode($vars['email']) : NULL;
        $password = isset($vars['password']) ? base64_decode($vars['password']) : NULL;

        // Required Data
        if(trim($email) == '' or trim($password) == '') return new WP_Error('email_password_required', __('Email and Password are required!', 'listdom'));

        // Invalid Email
        if(filter_var($email, FILTER_VALIDATE_EMAIL)) return new WP_Error('invalid_email', __('Email is not valid!', 'listdom'));

        // Password is too Short
        if(strlen($password) < 6) return new WP_Error('short_password', __('Password should be at-least 6 characters!', 'listdom'));

        // Registration
        $response = wp_insert_user(array(
            'display_name' => $name,
            'user_login' => $email,
            'user_email '=> $email,
            'user_pass' => $password
        ));

        // Invalid Credentials
        if(is_wp_error($response)) return $response;

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1,
                'id' => $response,
                'token' => $this->getUserToken($response),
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