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
	}

    public function init()
    {
        // Contact Form
        add_action('wp_ajax_lsd_owner_contact', array($this, 'pre_contact'));
        add_action('wp_ajax_nopriv_lsd_owner_contact', array($this, 'pre_contact'));

        // Contact Email
        add_action('lsd_contact_owner', array($this, 'contact'));
	}

    public function pre_contact()
    {
        $name = isset($_POST['lsd_name']) ? sanitize_text_field($_POST['lsd_name']) : '';
        $email = isset($_POST['lsd_email']) ? sanitize_text_field($_POST['lsd_email']) : '';
        $phone = isset($_POST['lsd_phone']) ? sanitize_text_field($_POST['lsd_phone']) : '';
        $message = isset($_POST['lsd_message']) ? sanitize_text_field($_POST['lsd_message']) : '';
        $post_id = isset($_POST['lsd_post_id']) ? sanitize_text_field($_POST['lsd_post_id']) : '';

        // Post ID is not set
        if(!trim($post_id)) $this->response(array('success'=>0, 'message'=>__("Invalid request!", 'listdom')));

        // Check if security nonce is set
        if(!isset($_POST['_wpnonce'])) $this->response(array('success'=>0, 'message'=>__("Security nonce is required.", 'listdom')));

        // Verify that the nonce is valid
        if(!wp_verify_nonce(sanitize_text_field($_POST['_wpnonce']), 'lsd_contact_'.$post_id)) $this->response(array('success'=>0, 'message'=>__("Security nonce is invalid.", 'listdom')));

        $g_recaptcha_response = isset($_POST['g-recaptcha-response']) ? sanitize_text_field($_POST['g-recaptcha-response']) : NULL;
        if(!LSD_Main::grecaptcha_check($g_recaptcha_response)) $this->response(array('success'=>0, 'message'=>__("Google recaptcha is invalid.", 'listdom')));

        do_action('lsd_contact_owner', array(
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'post_id' => $post_id,
        ));

        $this->response(array('success'=>1, 'message'=>__("Your message sent successfully.", 'listdom')));
    }

	public function contact($args)
    {
        $post_id = isset($args['post_id']) ? $args['post_id'] : NULL;
        $owner_id = get_post_field('post_author', $post_id);

        $to = get_the_author_meta('email', $owner_id);
        $subject = __('New Contact Message', 'listdom');

        $template = "Hi,<br><br>Following contact received from [listing].<br><br>Name: [name]<br>Email: [email]<br>Phone: [phone]<br>Message: [message]<br><br>Regards";

        $name = isset($args['name']) ? $args['name'] : '';
        $email = isset($args['email']) ? $args['email'] : '';
        $phone = isset($args['phone']) ? $args['phone'] : '';
        $message = isset($args['message']) ? $args['message'] : '';

        $content = str_replace('[listing]', '<a href="'.get_permalink($post_id).'">'.get_the_title($post_id).'</a>', $template);
        $content = str_replace('[name]', $name, $content);
        $content = str_replace('[email]', $email, $content);
        $content = str_replace('[phone]', $phone, $content);
        $content = str_replace('[message]', $message, $content);

        // Set Email Type to HTML
        add_filter('wp_mail_content_type', array($this, 'html_email_type'));

        // Send the mail
        $mail = wp_mail($to, html_entity_decode(stripslashes($subject), ENT_HTML5), wpautop(stripslashes($content)));

        // Remove the HTML Email filter
        remove_filter('wp_mail_content_type', array($this, 'html_email_type'));

        return $mail;
    }

    public function html_email_type($content_type)
    {
        return 'text/html';
    }
}

endif;