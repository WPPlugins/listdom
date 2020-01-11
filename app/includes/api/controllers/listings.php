<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API_Controllers_Listings')):

/**
 * Listdom API Listings Controller Class.
 *
 * @class LSD_API_Controllers_Listings
 * @version	1.0.0
 */
class LSD_API_Controllers_Listings extends LSD_API_Controller
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();
	}

    public function get(WP_REST_Request $request)
    {
        $id = $request->get_param('id');

        // Listing
        $listing = get_post($id);

        // Not Found!
        if(!$listing or ($listing and isset($listing->post_type) and $listing->post_type !== LSD_Base::PTYPE_LISTING)) return $this->response(array(
            'data' => new WP_Error('404', __('Listing not found!', 'listdom')),
            'status' => 404,
        ));

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1,
                'listings' => LSD_API_Resources_Listing::get($id),
            ),
            'status' => 200
        ));
    }

    public function create(WP_REST_Request $request)
    {
        $vars = $request->get_params();

        $tax = (isset($vars['taxonomies']) and is_array($vars['taxonomies'])) ? $vars['taxonomies'] : array();
        $post_title = isset($vars['title']) ? sanitize_text_field($vars['title']) : '';
        $post_content = isset($vars['content']) ? $vars['content'] : '';

        // Listing Title is Required
        if(!trim($post_title)) return $this->response(array(
            'data' => new WP_Error('400', __("Listing title field is required!", 'listdom')),
            'status' => 400
        ));

        // Post Status
        $status = 'pending';
        if(current_user_can('publish_posts')) $status = 'publish';

        // Create New Listing
        $post = array('post_title'=>$post_title, 'post_content'=>$post_content, 'post_type'=>LSD_Base::PTYPE_LISTING, 'post_status'=>$status);
        $id = wp_insert_post($post);

        // Tags
        $tags = isset($tax[LSD_Base::TAX_TAG]) ? sanitize_text_field($tax[LSD_Base::TAX_TAG]) : '';
        wp_set_post_terms($id, $tags, LSD_Base::TAX_TAG);

        // Locations
        $locations = (isset($tax[LSD_Base::TAX_LOCATION]) and is_array($tax[LSD_Base::TAX_LOCATION])) ? $tax[LSD_Base::TAX_LOCATION] : array();
        wp_set_post_terms($id, $locations, LSD_Base::TAX_LOCATION);

        // Features
        $features = (isset($tax[LSD_Base::TAX_FEATURE]) and is_array($tax[LSD_Base::TAX_FEATURE])) ? $tax[LSD_Base::TAX_FEATURE] : array();
        wp_set_post_terms($id, LSD_Taxonomies::name($features, LSD_Base::TAX_FEATURE), LSD_Base::TAX_FEATURE);

        // Labels
        $labels = (isset($tax[LSD_Base::TAX_LABEL]) and is_array($tax[LSD_Base::TAX_LABEL])) ? $tax[LSD_Base::TAX_LABEL] : array();
        wp_set_post_terms($id, LSD_Taxonomies::name($labels, LSD_Base::TAX_LABEL), LSD_Base::TAX_LABEL);

        // Featured Image
        $featured_image = isset($vars['featured_image']) ? sanitize_text_field($vars['featured_image']) : '';
        set_post_thumbnail($id, $featured_image);

        // Publish Listing
        if($status == 'publish' and get_post_status($id) != 'published') wp_publish_post($id);

        // Sanitization
        array_walk_recursive($vars, 'sanitize_text_field');

        // Save the Data
        $entity = new LSD_Entity_Listing($id);
        $entity->save($vars, true);

        $message = '';
        if($status == 'pending') $message = __('The listing submitted. It will publish as soon as possible.', 'listdom');
        elseif($status == 'publish') $message = __('The listing published.', 'listdom');

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1,
                'message' => $message,
                'listing' => LSD_API_Resources_Listing::get($id),
            ),
            'status' => 200
        ));
    }

    public function edit(WP_REST_Request $request)
    {
        $id = $request->get_param('id');

        // Current User is not Authorized to Edit this Listing
        if(!current_user_can('edit_post', $id)) return $this->response(array(
            'data' => new WP_Error('401', __("You're not authorized to edit this listing!", 'listdom')),
            'status' => 401,
        ));

        // Listing
        $listing = get_post($id);

        // Not Found!
        if(!$listing or ($listing and isset($listing->post_type) and $listing->post_type !== LSD_Base::PTYPE_LISTING)) return $this->response(array(
            'data' => new WP_Error('404', __('Listing not found!', 'listdom')),
            'status' => 404,
        ));

        $vars = $request->get_params();

        $tax = (isset($vars['taxonomies']) and is_array($vars['taxonomies'])) ? $vars['taxonomies'] : array();
        $post_title = isset($vars['title']) ? sanitize_text_field($vars['title']) : '';
        $post_content = isset($vars['content']) ? $vars['content'] : '';

        // Listing Title is Required
        if(!trim($post_title)) return $this->response(array(
            'data' => new WP_Error('400', __("Listing title field is required!", 'listdom')),
            'status' => 400
        ));

        wp_update_post(array('ID'=>$id, 'post_title'=>$post_title, 'post_content'=>$post_content));

        // Tags
        $tags = isset($tax[LSD_Base::TAX_TAG]) ? sanitize_text_field($tax[LSD_Base::TAX_TAG]) : '';
        wp_set_post_terms($id, $tags, LSD_Base::TAX_TAG);

        // Locations
        $locations = (isset($tax[LSD_Base::TAX_LOCATION]) and is_array($tax[LSD_Base::TAX_LOCATION])) ? $tax[LSD_Base::TAX_LOCATION] : array();
        wp_set_post_terms($id, $locations, LSD_Base::TAX_LOCATION);

        // Features
        $features = (isset($tax[LSD_Base::TAX_FEATURE]) and is_array($tax[LSD_Base::TAX_FEATURE])) ? $tax[LSD_Base::TAX_FEATURE] : array();
        wp_set_post_terms($id, LSD_Taxonomies::name($features, LSD_Base::TAX_FEATURE), LSD_Base::TAX_FEATURE);

        // Labels
        $labels = (isset($tax[LSD_Base::TAX_LABEL]) and is_array($tax[LSD_Base::TAX_LABEL])) ? $tax[LSD_Base::TAX_LABEL] : array();
        wp_set_post_terms($id, LSD_Taxonomies::name($labels, LSD_Base::TAX_LABEL), LSD_Base::TAX_LABEL);

        // Featured Image
        $featured_image = isset($vars['featured_image']) ? sanitize_text_field($vars['featured_image']) : '';
        set_post_thumbnail($id, $featured_image);

        // Sanitization
        array_walk_recursive($vars, 'sanitize_text_field');

        // Save the Data
        $entity = new LSD_Entity_Listing($id);
        $entity->save($vars, true);

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1,
                'listing' => LSD_API_Resources_Listing::get($id),
            ),
            'status' => 200
        ));
    }

    public function trash(WP_REST_Request $request)
    {
        $id = $request->get_param('id');

        // Current User is not Authorized to Delete this Listing
        if(!current_user_can('delete_post', $id)) return $this->response(array(
            'data' => new WP_Error('401', __("You're not authorized to trash this listing!", 'listdom')),
            'status' => 401,
        ));

        // Listing
        $listing = get_post($id);

        // Not Found!
        if(!$listing or ($listing and isset($listing->post_type) and $listing->post_type !== LSD_Base::PTYPE_LISTING)) return $this->response(array(
            'data' => new WP_Error('404', __('Listing not found!', 'listdom')),
            'status' => 404,
        ));

        // Trash
        wp_delete_post($id, false);

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1
            ),
            'status' => 200
        ));
    }

    public function delete(WP_REST_Request $request)
    {
        $id = $request->get_param('id');

        // Current User is not Authorized to Delete this Listing
        if(!current_user_can('delete_post', $id)) return $this->response(array(
            'data' => new WP_Error('401', __("You're not authorized to delete this listing!", 'listdom')),
            'status' => 401,
        ));

        // Listing
        $listing = get_post($id);

        // Not Found!
        if(!$listing or ($listing and isset($listing->post_type) and $listing->post_type !== LSD_Base::PTYPE_LISTING)) return $this->response(array(
            'data' => new WP_Error('404', __('Listing not found!', 'listdom')),
            'status' => 404,
        ));

        // Delete
        wp_delete_post($id, true);

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1
            ),
            'status' => 200
        ));
    }
}

endif;