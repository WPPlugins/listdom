<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Upgrade')):

/**
 * Listdom Upgrade Class.
 *
 * @class LSD_Upgrade
 * @version	1.0.0
 */
class LSD_Upgrade extends LSD_Base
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
        // Plugin is not installed yet or doing an AJAX call!
        if(!get_option('lsd_installation_time', 0)) return;

        // Run the Upgrade
        add_action('wp_loaded', array($this, 'upgrade'));
    }

    public function upgrade()
    {
        $version = get_option('lsd_version', '1.0.0');

        // It's updated to latest version
        if(version_compare($version, LSD_VERSION, '>=')) return;

        // Update to latest version
        update_option('lsd_version', LSD_VERSION);

        // Run the updates one by one
        if(version_compare($version, '1.2.1', '<')) $this->v121();
    }

    private function v121()
    {
        // Contact Notification
        $post_id = wp_insert_post(array
        (
            'post_type' => LSD_Base::PTYPE_NOTIFICATION,
            'post_status' => 'publish',
            'post_title' => 'New Contact By #name#!',
            'post_content' => '',
        ));

        update_post_meta($post_id, 'lsd_hook', 'lsd_contact_owner');
        update_post_meta($post_id, 'lsd_original_to', 1);
        update_post_meta($post_id, 'lsd_to', '');
        update_post_meta($post_id, 'lsd_cc', '');
        update_post_meta($post_id, 'lsd_bcc', '');
        update_post_meta($post_id, 'lsd_content', 'Hi,

        Following contact received for #listing_link#.
        
        Name: #name#
        Email: #email#
        Phone: #phone#
        Message: #message#
        
        Regards,
        #site_name#');

        // New Listing Notification
        $post_id = wp_insert_post(array
        (
            'post_type' => LSD_Base::PTYPE_NOTIFICATION,
            'post_status' => 'draft',
            'post_title' => 'New Listing Added!',
            'post_content' => '',
        ));

        update_post_meta($post_id, 'lsd_hook', 'lsd_new_listing');
        update_post_meta($post_id, 'lsd_original_to', 1);
        update_post_meta($post_id, 'lsd_to', '');
        update_post_meta($post_id, 'lsd_cc', '');
        update_post_meta($post_id, 'lsd_bcc', '');
        update_post_meta($post_id, 'lsd_content', 'Hi,

        Following listing gets added.
        #listing_link#
        
        Title: #listing_title#
        Status: #listing_status#
        Date: #listing_date#
        Owner Name: #owner_name#
        Owner Email: #owner_email#
        
        You can manage it using #admin_link# link.
        
        Regards,
        #site_name#');
    }
}

endif;