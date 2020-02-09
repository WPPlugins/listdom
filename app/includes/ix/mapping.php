<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_IX_Mapping')):

/**
 * Listdom IX Mapping Class.
 *
 * @class LSD_IX_Mapping
 * @version	1.0.0
 */
class LSD_IX_Mapping extends LSD_IX
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
        parent::__construct();
	}

    public function listdom_fields()
    {
        // Default Value
        $default = new LSD_IX_Mapping_Default();

        // Attributes
        $attr = new LSD_Taxonomies_Attribute();
        $attributes = $attr->get_terms();

        $fields = array(
            'unique_id' => array(
                'label' => __('Unique ID', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("It's required if you want to update the listings later. If you don't map it then listdom tries to update the existing listing with same title and content!", 'listdom'),
                'default' => false,
            ),
            'post_title' => array(
                'label' => __('Listing Title', 'listdom'),
                'type' => 'text',
                'mandatory' => true,
                'default' => false,
            ),
            'post_content' => array(
                'label' => __('Listing Content', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'default' => false,
            ),
            'post_date' => array(
                'label' => __('Listing Date', 'listdom'),
                'type' => 'date',
                'mandatory' => false,
                'description' => __("A date field should get mapped.", 'listdom'),
                'default' => array($default, 'date'),
            ),
            'post_author' => array(
                'label' => __('Listing Owner', 'listdom'),
                'type' => 'email',
                'mandatory' => false,
                'description' => __("An email field should get mapped. If mapped then listdom will create a user if not exists and assign the listing to the user.", 'listdom'),
                'default' => array($default, 'email'),
            ),
            'lsd_price' => array(
                'label' => __('Price', 'listdom'),
                'type' => 'number',
                'mandatory' => false,
                'description' => __("A numeric field should get mapped.", 'listdom'),
                'default' => array($default, 'number'),
            ),
            'lsd_price_max' => array(
                'label' => __('Price Max', 'listdom'),
                'type' => 'number',
                'mandatory' => false,
                'description' => __("A numeric field should get mapped.", 'listdom'),
                'default' => array($default, 'number'),
            ),
            'lsd_price_after' => array(
                'label' => __('Price After', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            'lsd_currency' => array(
                'label' => __('Currency', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped.", 'listdom'),
                'default' => array($default, 'currency'),
            ),
            'lsd_address' => array(
                'label' => __('Listing Address', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            'lsd_latitude' => array(
                'label' => __('Listing Latitude', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A latitude field should get mapped.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            'lsd_longitude' => array(
                'label' => __('Listing Longitude', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A longitude field should get mapped.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            'lsd_link' => array(
                'label' => __('Listing Link', 'listdom'),
                'type' => 'url',
                'mandatory' => false,
                'description' => __("A URL field should get mapped.", 'listdom'),
                'default' => array($default, 'url'),
            ),
            'lsd_email' => array(
                'label' => __('Listing Email', 'listdom'),
                'type' => 'email',
                'mandatory' => false,
                'description' => __("An email field should get mapped.", 'listdom'),
                'default' => array($default, 'email'),
            ),
            'lsd_phone' => array(
                'label' => __('Listing Phone', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("An phone field should get mapped.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            'lsd_remark' => array(
                'label' => __('Listing Remark', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("An text field should get mapped.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            'lsd_image' => array(
                'label' => __('Featured Image', 'listdom'),
                'type' => 'url',
                'mandatory' => false,
                'description' => __("A URL field should get mapped. It should contain image URL.", 'listdom'),
                'default' => array($default, 'url'),
            ),
            'lsd_gallery' => array(
                'label' => __('Listing Gallery', 'listdom'),
                'type' => 'url',
                'mandatory' => false,
                'description' => __("A URL field should get mapped. It should contain URLs to images.", 'listdom'),
                'default' => array($default, 'url'),
            ),
            LSD_Base::TAX_CATEGORY => array(
                'label' => __('Listing Category', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped. Listdom will create a category using the text if not exists and assign listing to that category.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            LSD_Base::TAX_LOCATION => array(
                'label' => __('Listing Locations', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped. Listdom will create locations using the text if not exists and assign listing to locations.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            LSD_Base::TAX_TAG => array(
                'label' => __('Listing Tags', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped. Listdom will create tags using the text if not exists and assign listing to tags.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            LSD_Base::TAX_FEATURE => array(
                'label' => __('Listing Features', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped. Listdom will create features using the text if not exists and assign listing to features.", 'listdom'),
                'default' => array($default, 'text'),
            ),
            LSD_Base::TAX_LABEL => array(
                'label' => __('Listing Labels', 'listdom'),
                'type' => 'text',
                'mandatory' => false,
                'description' => __("A text field should get mapped. Listdom will create labels using the text if not exists and assign listing to labels.", 'listdom'),
                'default' => array($default, 'text'),
            ),
        );

        foreach($attributes as $attribute)
        {
            $type = get_term_meta($attribute->term_id, 'lsd_field_type', true);
            if(in_array($type, array('separator'))) continue;

            $fields['lsd_attribute_'.$attribute->term_id] = array(
                'label' => $attribute->name,
                'type' => (in_array($type, array('number', 'email', 'url')) ? $type : 'text'),
                'mandatory' => false,
                'default' => array($default, (in_array($type, array('number', 'email', 'url')) ? $type : 'text')),
            );
        }

        // Apply Filters
        return apply_filters('lsd_ix_listdom_fields', $fields);
	}

    public function feed_fields($file)
    {
        $ex = explode('.', $file);
        $extension = strtolower(end($ex));

        $fields = array();
        switch($extension)
        {
            case 'csv':

                $fh = fopen($file, 'r');
                while(($row = fgetcsv($fh, 0, $this->delimiter($file))) !== false)
                {
                    $fields = array();
                    foreach($row as $k => $v) $fields[$k] = utf8_encode($this->unbom($v));

                    break;
                }

                fclose($fh);
                break;

            default:
                return $fields;
        }

        return $fields;
	}

    public function map(Array $raw, Array $mappings)
    {
        $mapped = array();
        foreach($mappings as $key => $mapping)
        {
            $field = (isset($mapping['map']) and trim($mapping['map']) != '') ? $mapping['map'] : NULL;
            $default = (isset($mapping['default']) and trim($mapping['default']) != '') ? $mapping['default'] : NULL;

            // Not Mapped
            if(is_null($field) and is_null($default)) continue;

            // Value
            $value = (!is_null($field) and isset($raw[$field]) and trim($raw[$field]) != '') ? $raw[$field] : $default;

            // Normalize the Value
            $value = !preg_match('!!u', $value) ? utf8_encode($value) : $value;

            // Add to Mapped Data
            $mapped[$key] = $value;
        }

        return $mapped;
    }

    public function unbom($text)
    {
        $bom = pack('H*','EFBBBF');

        $text = str_replace("\xEF\xBB\xBF",'', $text);
        return preg_replace("/^$bom/", '', $text);
    }

    public function delimiter($csv)
    {
        $delimiters = array(";" => 0, "," => 0, "\t" => 0, "|" => 0);

        $handle = fopen($csv, 'r');
        $firstLine = fgets($handle);
        fclose($handle);

        foreach($delimiters as $delimiter => &$count)
        {
            $count = count(str_getcsv($firstLine, $delimiter));
        }

        return array_search(max($delimiters), $delimiters);
    }
}

endif;