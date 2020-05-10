<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Taxonomies_Feature')):

/**
 * Listdom Feature Taxonomy Class.
 *
 * @class LSD_Taxonomies_Feature
 * @version	1.0.0
 */
class LSD_Taxonomies_Feature extends LSD_Taxonomies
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

        add_action(LSD_Base::TAX_FEATURE.'_add_form_fields', array($this, 'add_form'));
        add_action(LSD_Base::TAX_FEATURE.'_edit_form_fields', array($this, 'edit_form'));
        add_action('created_'.LSD_Base::TAX_FEATURE, array($this, 'save_metadata'));
        add_action('edited_'.LSD_Base::TAX_FEATURE, array($this, 'save_metadata'));

        add_filter('manage_edit-'.LSD_Base::TAX_FEATURE.'_columns', array($this, 'filter_columns'));
        add_filter('manage_'.LSD_Base::TAX_FEATURE.'_custom_column', array($this, 'filter_columns_content'), 10, 3);
        add_filter('manage_edit-'.LSD_Base::TAX_FEATURE.'_sortable_columns', array($this, 'filter_sortable_columns'));
    }

    public function register()
    {
        $args = array(
            'label'=>__('Features', 'listdom'),
            'labels'=>array(
                'name'=>__('Features', 'listdom'),
                'singular_name'=>__('Feature', 'listdom'),
                'all_items'=>__('All Features', 'listdom'),
                'edit_item'=>__('Edit Feature', 'listdom'),
                'view_item'=>__('View Feature', 'listdom'),
                'update_item'=>__('Update Feature', 'listdom'),
                'add_new_item'=>__('Add New Feature', 'listdom'),
                'new_item_name'=>__('New Feature Name', 'listdom'),
                'popular_items'=>__('Popular Features', 'listdom'),
                'search_items'=>__('Search Features', 'listdom'),
                'separate_items_with_commas'=>__('Separate features with commas', 'listdom'),
                'add_or_remove_items'=>__('Add or remove features', 'listdom'),
                'choose_from_most_used'=>__('Choose from the most used features', 'listdom'),
                'not_found'=>__('No features found.', 'listdom'),
                'back_to_items'=>__('← Back to Features', 'listdom'),
                'parent_item'=>__('Parent Feature', 'listdom'),
                'parent_item_colon'=>__('Parent Feature:', 'listdom'),
                'no_terms'=>__('No Features', 'listdom'),
            ),
            'public'=>true,
            'hierarchical'=>false,
            'has_archive'=>true,
            'show_in_rest'=>false,
            'publicly_queryable'=>true,
            'rewrite'=>array('slug'=>LSD_Options::feature_slug()),
        );

        register_taxonomy(
            LSD_Base::TAX_FEATURE,
            LSD_Base::PTYPE_LISTING,
            apply_filters('lsd_taxonomy_feature_args', $args)
        );

        register_taxonomy_for_object_type(LSD_Base::TAX_FEATURE, LSD_Base::PTYPE_LISTING);
    }

    public function add_form()
    {
        ?>
        <div class="form-field">
            <label for="lsd_icon"><?php _e('Icon', 'listdom'); ?></label>
            <?php echo LSD_Form::iconpicker(array(
                'name'=>'lsd_icon',
                'id'=>'lsd_icon',
                'value'=>'',
            )); ?>
            <p class="description"><?php _e("The icon will show on the website frontend next to the feature.", 'listdom'); ?></p>
        </div>
        <?php if(!$this->isPro()): echo $this->alert($this->missFeatureMessage(__('SEO Schema', 'listdom')), 'warning'); ?>
        <?php else: ?>
        <div class="form-field">
            <label for="lsd_itemprop"><?php _e('Schema Property', 'listdom'); ?></label>
            <?php echo LSD_Form::text(array(
                'name'=>'lsd_itemprop',
                'id'=>'lsd_itemprop',
                'value'=>'',
                'placeholder'=>'additionalProperty',
            )); ?>
            <p class="description"><?php _e("Schema Item Property (https://schema.org/)", 'listdom'); ?></p>
        </div>
        <?php endif; ?>
        <?php
    }

    public function edit_form($term)
    {
        $icon = get_metadata('term', $term->term_id, 'lsd_icon', true);
        $itemprop = get_metadata('term', $term->term_id, 'lsd_itemprop', true);
        ?>
        <tr class="form-field">
            <th scope="row">
                <label for="lsd_icon"><?php _e('Icon', 'listdom'); ?></label>
            </th>
            <td>
                <?php echo LSD_Form::iconpicker(array(
                    'name'=>'lsd_icon',
                    'id'=>'lsd_icon',
                    'value'=>$icon,
                )); ?>
                <p class="description"><?php _e("The icon will show on the website frontend next to the feature.", 'listdom'); ?></p>
            </td>
        </tr>
        <?php if($this->isPro()): ?>
        <tr class="form-field">
            <th scope="row">
                <label for="lsd_itemprop"><?php _e('Schema Property', 'listdom'); ?></label>
            </th>
            <td>
                <?php echo LSD_Form::text(array(
                    'name'=>'lsd_itemprop',
                    'id'=>'lsd_itemprop',
                    'value'=>$itemprop,
                    'placeholder'=>'additionalProperty',
                )); ?>
                <p class="description"><?php _e("Schema Item Property (https://schema.org/)", 'listdom'); ?></p>
            </td>
        </tr>
        <?php endif; ?>
        <?php
    }

    public function save_metadata($term_id)
    {
        // It's quick edit
        if(!isset($_POST['lsd_icon'])) return false;

        $icon = isset($_POST['lsd_icon']) ? sanitize_text_field($_POST['lsd_icon']) : '';
        $itemprop = (isset($_POST['lsd_itemprop']) and trim($_POST['lsd_itemprop'])) ? sanitize_text_field($_POST['lsd_itemprop']) : '';

        update_term_meta($term_id, 'lsd_icon', $icon);
        update_term_meta($term_id, 'lsd_itemprop', $itemprop);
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

        $columns['icon'] = __('Icon', 'listdom');
        $columns['name'] = $name;
        $columns['slug'] = $slug;
        $columns['posts'] = $posts;

        return $columns;
    }

    public function filter_columns_content($content, $column_name, $term_id)
    {
        switch($column_name)
        {
            case 'icon':

                $content = '<i class="'.get_metadata('term', $term_id, 'lsd_icon', true).' fa-lg"></i>';
                break;

            default:
                break;
        }

        return $content;
    }
}

endif;