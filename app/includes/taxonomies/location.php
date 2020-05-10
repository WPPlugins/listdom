<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Taxonomies_Location')):

/**
 * Listdom Location Taxonomy Class.
 *
 * @class LSD_Taxonomies_Location
 * @version	1.0.0
 */
class LSD_Taxonomies_Location extends LSD_Taxonomies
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

        add_action(LSD_Base::TAX_LOCATION.'_add_form_fields', array($this, 'add_form'));
        add_action(LSD_Base::TAX_LOCATION.'_edit_form_fields', array($this, 'edit_form'));
        add_action('created_'.LSD_Base::TAX_LOCATION, array($this, 'save_metadata'));
        add_action('edited_'.LSD_Base::TAX_LOCATION, array($this, 'save_metadata'));

        add_filter('manage_edit-'.LSD_Base::TAX_LOCATION.'_columns', array($this, 'filter_columns'));
        add_filter('manage_'.LSD_Base::TAX_LOCATION.'_custom_column', array($this, 'filter_columns_content'), 10, 3);
        add_filter('manage_edit-'.LSD_Base::TAX_LOCATION.'_sortable_columns', array($this, 'filter_sortable_columns'));
    }

    public function register()
    {
        $args = array(
            'label'=>__('Locations', 'listdom'),
            'labels'=>array(
                'name'=>__('Locations', 'listdom'),
                'singular_name'=>__('Location', 'listdom'),
                'all_items'=>__('All Locations', 'listdom'),
                'edit_item'=>__('Edit Location', 'listdom'),
                'view_item'=>__('View Location', 'listdom'),
                'update_item'=>__('Update Location', 'listdom'),
                'add_new_item'=>__('Add New Location', 'listdom'),
                'new_item_name'=>__('New Location Name', 'listdom'),
                'popular_items'=>__('Popular Locations', 'listdom'),
                'search_items'=>__('Search Locations', 'listdom'),
                'separate_items_with_commas'=>__('Separate locations with commas', 'listdom'),
                'add_or_remove_items'=>__('Add or remove locations', 'listdom'),
                'choose_from_most_used'=>__('Choose from the most used locations', 'listdom'),
                'not_found'=>__('No locations found.', 'listdom'),
                'back_to_items'=>__('← Back to Locations', 'listdom'),
                'parent_item'=>__('Parent Location', 'listdom'),
                'parent_item_colon'=>__('Parent Location:', 'listdom'),
                'no_terms'=>__('No Locations', 'listdom'),
            ),
            'public'=>true,
            'show_ui'=>true,
            'show_in_rest'=>false,
            'hierarchical'=>true,
            'has_archive'=>true,
            'rewrite'=>array('slug'=>LSD_Options::location_slug()),
        );

        register_taxonomy(
            LSD_Base::TAX_LOCATION,
            LSD_Base::PTYPE_LISTING,
            apply_filters('lsd_taxonomy_location_args', $args)
        );

        register_taxonomy_for_object_type(LSD_Base::TAX_CATEGORY, LSD_Base::PTYPE_LISTING);
    }

    public function add_form()
    {
        ?>
        <div class="form-field">
            <label for="lsd_image"><?php _e('Image', 'listdom'); ?></label>
            <?php echo LSD_Form::imagepicker(array(
                'name'=>'lsd_image',
                'id'=>'lsd_image',
                'value'=>'',
            )); ?>
        </div>
        <?php
    }

    public function edit_form($term)
    {
        $image = get_metadata('term', $term->term_id, 'lsd_image', true);
        ?>
        <tr class="form-field">
            <th scope="row">
                <label for="lsd_image"><?php _e('Image', 'listdom'); ?></label>
            </th>
            <td>
                <?php echo LSD_Form::imagepicker(array(
                    'name'=>'lsd_image',
                    'id'=>'lsd_image',
                    'value'=>$image,
                )); ?>
            </td>
        </tr>
        <?php
    }

    public function save_metadata($term_id)
    {
        // It's quick edit
        if(!isset($_POST['lsd_image'])) return false;

        $image = isset($_POST['lsd_image']) ? sanitize_text_field($_POST['lsd_image']) : '';
        update_term_meta($term_id, 'lsd_image', $image);

        return true;
    }

    public function get_terms()
    {
        return get_terms(array(
            'taxonomy' => LSD_Base::TAX_LOCATION,
            'hide_empty' => false,
        ));
    }

    public function filter_columns($columns)
    {
        $name = isset($columns['name']) ? $columns['name'] : NULL;
        $slug = isset($columns['slug']) ? $columns['slug'] : NULL;
        $posts = isset($columns['posts']) ? $columns['posts'] : NULL;

        unset($columns['name']);
        unset($columns['description']);
        unset($columns['slug']);
        unset($columns['posts']);

        $columns['image'] = __('Image', 'listdom');
        $columns['name'] = $name;
        $columns['slug'] = $slug;
        $columns['posts'] = $posts;

        return $columns;
    }

    public function filter_columns_content($content, $column_name, $term_id)
    {
        switch($column_name)
        {
            case 'image':

                $content = wp_get_attachment_image(get_metadata('term', $term_id, 'lsd_image', true), array(50, 50));
                break;

            default:
                break;
        }

        return $content;
    }
}

endif;