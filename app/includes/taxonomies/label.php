<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Taxonomies_Label')):

/**
 * Listdom Label Taxonomy Class.
 *
 * @class LSD_Taxonomies_Label
 * @version	1.0.0
 */
class LSD_Taxonomies_Label extends LSD_Taxonomies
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

        add_action(LSD_Base::TAX_LABEL.'_add_form_fields', array($this, 'add_form'));
        add_action(LSD_Base::TAX_LABEL.'_edit_form_fields', array($this, 'edit_form'));
        add_action('created_'.LSD_Base::TAX_LABEL, array($this, 'save_metadata'));
        add_action('edited_'.LSD_Base::TAX_LABEL, array($this, 'save_metadata'));
    }

    public function register()
    {
        $args = array(
            'label'=>__('Labels', 'listdom'),
            'labels'=>array(
                'name'=>__('Labels', 'listdom'),
                'singular_name'=>__('Label', 'listdom'),
                'all_items'=>__('All Labels', 'listdom'),
                'edit_item'=>__('Edit Label', 'listdom'),
                'view_item'=>__('View Label', 'listdom'),
                'update_item'=>__('Update Label', 'listdom'),
                'add_new_item'=>__('Add New Label', 'listdom'),
                'new_item_name'=>__('New Label Name', 'listdom'),
                'popular_items'=>__('Popular Labels', 'listdom'),
                'search_items'=>__('Search Labels', 'listdom'),
                'separate_items_with_commas'=>__('Separate labels with commas', 'listdom'),
                'add_or_remove_items'=>__('Add or remove labels', 'listdom'),
                'choose_from_most_used'=>__('Choose from the most used labels', 'listdom'),
                'not_found'=>__('No labels found.', 'listdom'),
                'back_to_items'=>__('← Back to Labels', 'listdom'),
                'parent_item'=>__('Parent Label', 'listdom'),
                'parent_item_colon'=>__('Parent Label:', 'listdom'),
                'no_terms'=>__('No Labels', 'listdom'),
            ),
            'public'=>true,
            'show_ui'=>true,
            'show_in_rest'=>false,
            'hierarchical'=>false,
            'has_archive'=>true,
            'rewrite'=>array('slug'=>LSD_Options::label_slug()),
        );

        register_taxonomy(
            LSD_Base::TAX_LABEL,
            LSD_Base::PTYPE_LISTING,
            apply_filters('lsd_taxonomy_label_args', $args)
        );

        register_taxonomy_for_object_type(LSD_Base::TAX_LABEL, LSD_Base::PTYPE_LISTING);
    }

    public function add_form()
    {
        ?>
        <div class="form-field">
            <label for="lsd_color"><?php _e('Color', 'listdom'); ?></label>
            <?php echo LSD_Form::colorpicker(array(
                'name'=>'lsd_color',
                'id'=>'lsd_color',
                'default'=>'#1d7ed3',
                'value'=>'#1d7ed3',
            )); ?>
        </div>
        <?php
    }

    public function edit_form($term)
    {
        $color = get_metadata('term', $term->term_id, 'lsd_color', true);
        ?>
        <tr class="form-field">
            <th scope="row">
                <label for="lsd_color"><?php _e('Color', 'listdom'); ?></label>
            </th>
            <td>
                <?php echo LSD_Form::colorpicker(array(
                    'name'=>'lsd_color',
                    'id'=>'lsd_color',
                    'default'=>'#1d7ed3',
                    'value'=>$color,
                )); ?>
            </td>
        </tr>
        <?php
    }

    public function save_metadata($term_id)
    {
        // It's quick edit
        if(!isset($_POST['lsd_color'])) return false;

        $color = isset($_POST['lsd_color']) ? sanitize_text_field($_POST['lsd_color']) : '';
        update_term_meta($term_id, 'lsd_color', $color);
    }

    public function get_terms()
    {
        return get_terms(array(
            'taxonomy' => LSD_Base::TAX_LABEL,
            'hide_empty' => false,
        ));
    }
}

endif;