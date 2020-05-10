<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Taxonomies_Tag')):

/**
 * Listdom Tag Taxonomy Class.
 *
 * @class LSD_Taxonomies_Tag
 * @version	1.0.0
 */
class LSD_Taxonomies_Tag extends LSD_Taxonomies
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
        add_action('init', array($this, 'register'));
    }

    public function register()
    {
        $args = array(
            'label'=>__('Tags', 'listdom'),
            'labels'=>array(
                'name'=>__('Tags', 'listdom'),
                'singular_name'=>__('Tag', 'listdom'),
                'all_items'=>__('All Tags', 'listdom'),
                'edit_item'=>__('Edit Tag', 'listdom'),
                'view_item'=>__('View Tag', 'listdom'),
                'update_item'=>__('Update Tag', 'listdom'),
                'add_new_item'=>__('Add New Tag', 'listdom'),
                'new_item_name'=>__('New Tag Name', 'listdom'),
                'popular_items'=>__('Popular Tags', 'listdom'),
                'search_items'=>__('Search Tags', 'listdom'),
                'separate_items_with_commas'=>__('Separate tags with commas', 'listdom'),
                'add_or_remove_items'=>__('Add or remove tags', 'listdom'),
                'choose_from_most_used'=>__('Choose from the most used tags', 'listdom'),
                'not_found'=>__('No tags found.', 'listdom'),
                'back_to_items'=>__('← Back to Tags', 'listdom'),
                'parent_item'=>__('Parent Tag', 'listdom'),
                'parent_item_colon'=>__('Parent Tag:', 'listdom'),
                'no_terms'=>__('No Tags', 'listdom'),
            ),
            'public'=>true,
            'show_ui'=>true,
            'show_in_rest'=>false,
            'hierarchical'=>false,
            'has_archive'=>true,
            'rewrite'=>array('slug'=>LSD_Options::tag_slug())
        );

        register_taxonomy(
            LSD_Base::TAX_TAG,
            LSD_Base::PTYPE_LISTING,
            apply_filters('lsd_taxonomy_tag_args', $args)
        );

        register_taxonomy_for_object_type(LSD_Base::TAX_TAG, LSD_Base::PTYPE_LISTING);
    }
}

endif;