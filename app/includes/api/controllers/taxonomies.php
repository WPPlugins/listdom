<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_API_Controllers_Taxonomies')):

/**
 * Listdom API Taxonomies Controller Class.
 *
 * @class LSD_API_Controllers_Taxonomies
 * @version	1.0.0
 */
class LSD_API_Controllers_Taxonomies extends LSD_API_Controller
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
        $taxonomies = array(
            array(
                'key' => LSD_Base::TAX_CATEGORY,
                'singular' => __('Category', 'listdom'),
                'plural' => __('Categories', 'listdom')
            ),
            array(
                'key' => LSD_Base::TAX_LOCATION,
                'singular' => __('Location', 'listdom'),
                'plural' => __('Locations', 'listdom')
            ),
            array(
                'key' => LSD_Base::TAX_TAG,
                'singular' => __('Tag', 'listdom'),
                'plural' => __('Tags', 'listdom')
            ),
            array(
                'key' => LSD_Base::TAX_FEATURE,
                'singular' => __('Feature', 'listdom'),
                'plural' => __('Features', 'listdom')
            ),
            array(
                'key' => LSD_Base::TAX_LABEL,
                'singular' => __('Label', 'listdom'),
                'plural' => __('Labels', 'listdom')
            ),
            array(
                'key' => LSD_Base::TAX_ATTRIBUTE,
                'singular' => __('Attribute', 'listdom'),
                'plural' => __('Attributes', 'listdom')
            ),
        );

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1,
                'taxonomies' => $taxonomies,
            ),
            'status' => 200
        ));
	}

    public function terms(WP_REST_Request $request)
    {
        $vars = $request->get_params();

        $taxonomy = isset($vars['taxonomy']) ? $vars['taxonomy'] : LSD_Base::TAX_CATEGORY;
        $hide_empty = isset($vars['hide_empty']) ? $vars['hide_empty'] : false;
        $parent = isset($vars['parent']) ? $vars['parent'] : 0;
        $orderby = isset($vars['orderby']) ? $vars['orderby'] : 'name';
        $order = isset($vars['order']) ? $vars['order'] : 'ASC';

        $terms = $this->hierarchy($taxonomy, $parent, $hide_empty, $orderby, $order);

        // Response
        return $this->response(array(
            'data' => array(
                'success' => 1,
                'terms' => LSD_API_Resources_Taxonomy::collection($terms),
            ),
            'status' => 200
        ));
    }

    public function hierarchy($taxonomy, $parent = 0, $hide_empty = false, $orderby = 'name', $order = 'ASC')
    {
        $terms = get_terms(array(
            'taxonomy' => $taxonomy,
            'parent' => $parent,
            'hide_empty' => $hide_empty,
            'orderby' => $orderby,
            'order' => $order,
        ));

        $ids = array();

        // Return Empty
        if(is_wp_error($terms)) return $ids;

        $i = 0;
        foreach($terms as $term)
        {
            $ids[$i] = array(
                'id' => $term->term_id
            );

            $children = get_term_children($term->term_id, $taxonomy);
            if(is_array($children) and count($children))
            {
                $ids[$i]['childs'] = $this->hierarchy($taxonomy, $term->term_id, $hide_empty, $orderby, $order);
            }

            $i++;
        }

        return $ids;
    }
}

endif;