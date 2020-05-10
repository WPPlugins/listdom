<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_Search_Builder')):

/**
 * Listdom Search Builder Class.
 *
 * @class LSD_Search_Builder
 * @version	1.0.0
 */
class LSD_Search_Builder extends LSD_Base
{
    /**
     * @var LSD_Search_Helper
     */
    public $helper;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();

        $this->helper = new LSD_Search_Helper();
	}

    public function getAvailableFields($existingFields = array())
    {
        $existings = array();
        foreach($existingFields as $row)
        {
            if(!isset($row['filters'])) continue;

            foreach($row['filters'] as $key=>$data)
            {
                $existings[] = $key;
            }
        }

        $fields = array();

        // Text Search
        if(!in_array('s', $existings)) $fields[] = array(
            'type' => 'textsearch',
            'key' => 's',
            'title' => __('Text Search', 'listdom'),
            'methods' => $this->getFieldMethods('textsearch'),
        );

        // Category Taxonomy
        if(!in_array(LSD_Base::TAX_CATEGORY, $existings)) $fields[] = array(
            'type' => 'taxonomy',
            'key' => LSD_Base::TAX_CATEGORY,
            'title' => __('Categories', 'listdom'),
            'methods' => $this->getFieldMethods('taxonomy'),
        );

        // Location Taxonomy
        if(!in_array(LSD_Base::TAX_LOCATION, $existings)) $fields[] = array(
            'type' => 'taxonomy',
            'key' => LSD_Base::TAX_LOCATION,
            'title' => __('Locations', 'listdom'),
            'methods' => $this->getFieldMethods('taxonomy'),
        );

        // Tag Taxonomy
        if(!in_array(LSD_Base::TAX_TAG, $existings)) $fields[] = array(
            'type' => 'taxonomy',
            'key' => LSD_Base::TAX_TAG,
            'title' => __('Tags', 'listdom'),
            'methods' => $this->getFieldMethods('taxonomy'),
        );

        // Feature Taxonomy
        if(!in_array(LSD_Base::TAX_FEATURE, $existings)) $fields[] = array(
            'type' => 'taxonomy',
            'key' => LSD_Base::TAX_FEATURE,
            'title' => __('Features', 'listdom'),
            'methods' => $this->getFieldMethods('taxonomy'),
        );

        // Label Taxonomy
        if(!in_array(LSD_Base::TAX_LABEL, $existings)) $fields[] = array(
            'type' => 'taxonomy',
            'key' => LSD_Base::TAX_LABEL,
            'title' => __('Labels', 'listdom'),
            'methods' => $this->getFieldMethods('taxonomy'),
        );

        // Attributes
        if($this->isPro())
        {
            $attributes = new LSD_Taxonomies_Attribute();
            foreach($attributes->get_terms() as $attribute)
            {
                $type = get_term_meta($attribute->term_id, 'lsd_field_type', true);
                $key = 'att-'.$attribute->term_id;

                // Skip URL, Email and Separator Fields
                if(in_array($type, array('url', 'email', 'separator'))) continue;
                if(in_array($key, $existings)) continue;

                $fields[] = array(
                    'type' => 'attribute',
                    'key' => $key,
                    'title' => $attribute->name,
                    'methods' => $this->getFieldMethods($type),
                );
            }
        }

        // Price
        if(!in_array('price', $existings)) $fields[] = array(
            'type' => 'price',
            'key' => 'price',
            'title' => __('Price', 'listdom'),
            'methods' => $this->getFieldMethods('price'),
        );

        // Address
        if(!in_array('address', $existings)) $fields[] = array(
            'type' => 'address',
            'key' => 'address',
            'title' => __('Address', 'listdom'),
            'methods' => $this->getFieldMethods('address'),
        );

        return $fields;
	}

    public function getFieldMethods($type)
    {
        // Methods
        $methods =  array(
            'taxonomy' => array(
                'dropdown' => __('Dropdown', 'listdom'),
                'dropdown-multiple' => __('Dropdown (Multiple Selection)', 'listdom'),
                'checkboxes' => __('Checkboxes', 'listdom'),
                'radio' => __('Radio Buttons', 'listdom'),
                'text-input' => __('Text Input', 'listdom'),
            ),
            'textsearch' => array(
                'text-input' => __('Text Input', 'listdom')
            ),
            'text' => array(
                'text-input' => __('Text Input', 'listdom'),
            ),
            'number' => array(
                'number-input' => __('Number Input', 'listdom'),
                'dropdown' => __('Dropdown', 'listdom'),
                'dropdown-plus' => __('Dropdown+', 'listdom'),
            ),
            'dropdown' => array(
                'dropdown' => __('Dropdown', 'listdom'),
                'dropdown-multiple' => __('Dropdown (Multiple Selection)', 'listdom'),
                'text-input' => __('Text Input', 'listdom'),
                'checkboxes' => __('Checkboxes', 'listdom'),
                'radio' => __('Radio Buttons', 'listdom'),
            ),
            'address' => array(
                'text-input' => __('Text Input', 'listdom'),
            ),
            'price' => array(
                'dropdown-plus' => __('Dropdown+', 'listdom'),
                'mm-input' => __('Min/Max Input', 'listdom'),
            ),
        );

        // Pro Methods
        if($this->isPro())
        {
            $methods['taxonomy']['hierarchical'] = __('Hierarchical Dropdowns', 'listdom');
        }

        return isset($methods[$type]) ? $methods[$type] : array();
	}

    public function params($key, $data, $index)
    {
        $type = $this->helper->get_type_by_key($key);
        $methods = $this->getFieldMethods($type);

        // Generate output
        return $this->include_html_file('metaboxes/search/params.php', array
        (
            'return_output' => true,
            'parameters' => array
            (
                'key' => $key,
                'data' => $data,
                'type' => $type,
                'i' => $index,
                'methods' => $methods,
            )
        ));
	}

    public function row($row, $index)
    {
        // Generate output
        return $this->include_html_file('metaboxes/search/row.php', array
        (
            'return_output' => true,
            'parameters' => array
            (
                'row' => $row,
                'i' => $index,
            )
        ));
    }
}

endif;