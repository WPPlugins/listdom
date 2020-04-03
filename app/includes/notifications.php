<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Notifications')):

/**
 * Listdom Notifications Class.
 *
 * @class LSD_Notifications
 * @version	1.0.0
 */
class LSD_Notifications extends LSD_Base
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
        // Notification Post Type
        $PType = new LSD_PTypes_Notification();
        $PType->init();

        // Dispatcher
        $Dispatcher = new LSD_Notifications_Dispatcher();
        $Dispatcher->init();

        // Send Emails
        $EmailPrepare = new LSD_Notifications_Email_Prepare();
        $EmailPrepare->init();
	}

    public static function get_notification_hooks()
    {
        $hooks = array(
            'lsd_contact_owner' => __('Contact Owner', 'listdom'),
            'lsd_new_listing' => __('New Listing', 'listdom'),
        );

        return apply_filters('lsd_notification_hooks', $hooks);
    }

    public static function placeholders()
    {
        $placeholders = array(
            'lsd_contact_owner' => array(
                'name' => __('Name field of contact form', 'listdom'),
                'email' => __('Email field of contact form', 'listdom'),
                'phone' => __('Phone field of contact form', 'listdom'),
                'message' => __('Sent message', 'listdom'),
                'listing_link' => __('Link to the listing', 'listdom'),
            ),
            'lsd_new_listing' => array(
                'listing_status' => __('Status of new listing', 'listdom'),
                'listing_date' => __('Listing creation date', 'listdom'),
                'listing_title' => __('Title to the listing', 'listdom'),
                'owner_name' => __('Name of listing owner', 'listdom'),
                'owner_email' => __('Email or listing owner', 'listdom'),
                'listing_link' => __('Link to the listing', 'listdom'),
                'admin_link' => __('Link to the listing manage page in WordPress backend', 'listdom'),
            ),
            'general' => array(
                'date' => __('Current date while sending', 'listdom'),
                'time' => __('Current time while sending', 'listdom'),
                'datetime' => __('Current date & time while sending', 'listdom'),
                'admin_email' => __('Email of website Admin', 'listdom'),
                'site_name' => __('Subject of the website', 'listdom'),
                'site_url' => __('Home URL of the website', 'listdom'),
                'site_description' => __('Description of the website', 'listdom'),
                'site_link' => __('Link to the website. Subject of website will use as link title', 'listdom'),
            ),
        );

        return apply_filters('lsd_notification_placeholders', $placeholders);
    }

    public function get($hook)
    {
        return get_posts(array(
            'post_type' => LSD_Base::PTYPE_NOTIFICATION,
            'posts_per_page' => '-1',
            'post_status' => 'publish',
            'meta_query' => array(
                array(
                    'key' => 'lsd_hook',
                    'value' => $hook,
                ),
            )
        ));
    }
}

endif;