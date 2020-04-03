<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_PTypes_Listing_Single')):

/**
 * Listdom Listing Post Types Single Class.
 *
 * @class LSD_PTypes_Listing_Single
 * @version	1.0.0
 */
class LSD_PTypes_Listing_Single extends LSD_PTypes_Listing
{
    protected $pattern;
    public $details_page_options;

    /**
     * @var LSD_Entity_Listing
     */
    public $entity;
    public $style;
    protected $filtered_content;

    /**
	 * Constructor method
	 */
	public function __construct()
    {
        // Call the parent constructor
        parent::__construct();

        // Details Page options
        $this->details_page_options = LSD_Options::details_page();
	}

    public function add_comments_support($supports)
    {
        $comments = (isset($this->details_page_options['general']) and isset($this->details_page_options['general']['comments']) and $this->details_page_options['general']['comments']) ? true : false;
        if($comments) $supports[] = 'comments';

        return $supports;
	}

    public function template($template)
    {
        // We're in an embed post
        if(is_embed()) return $template;

        if(is_single() and get_post_type() == LSD_Base::PTYPE_LISTING)
        {
            $theme_template = (isset($this->details_page_options['general']) and isset($this->details_page_options['general']['theme_template']) and trim($this->details_page_options['general']['theme_template'])) ? $this->details_page_options['general']['theme_template'] : NULL;
            if($theme_template)
            {
                $located_template = locate_template($theme_template);

                // Template Found
                if($located_template) $template = $located_template;
            }
        }

        return $template;
    }
    
    public function filter_content($content)
    {
        // It's not singular page of listing
        if(!is_singular($this->PT)) return $content;

        // Is it an endpoint?
        if($ep = LSD_Endpoints::is()) return LSD_Endpoints::output($ep);

        // Single Page Pattern
        $this->pattern = LSD_Options::details_page_pattern();

        global $post;

        // Apply Listing Display Options
        if($this->isPro() and isset($this->details_page_options['general']['displ']) and $this->details_page_options['general']['displ'])
        {
            $displ = get_post_meta($post->ID, 'lsd_displ', true);

            $this->details_page_options['general']['style'] = isset($displ['style']) ? $displ['style'] : $this->details_page_options['general']['style'];
            if(isset($displ['elements']) and is_array($displ['elements']) and count($displ['elements']))
            {
                $this->pattern = '';
                foreach($displ['elements'] as $key=>$elm)
                {
                    if(isset($elm['enabled']))
                    {
                        $this->details_page_options['elements'][$key]['enabled'] = $elm['enabled'];
                        if($elm['enabled']) $this->pattern .= '{'.$key.'}';
                    }
                }
            }
        }

        $this->style = isset($this->details_page_options['general']['style']) ? $this->details_page_options['general']['style'] : 'style1';
        $this->filtered_content = $content;

        $this->entity = new LSD_Entity_Listing($post);

        // Filtered Content
        if($filtered = apply_filters('lsd_listing_single_content', false, $this)) return $filtered;

        // Update Total Visits of a Listing
        $this->entity->update_visits();

        switch($this->style)
        {
            case 'style2':

                $output = $this->style2();
                break;

            default:

                $output = $this->style1();
                break;
        }

        return $output;
    }

    public function style1()
    {
        // Rendered Listing Content
        $rendered = $this->pattern;
		
		// Listing Labels
        if(strpos($this->pattern, '{labels}') !== false)
        {
			$labels = $this->labels();
			if(trim($labels)) $labels = '<div class="lsd-single-labels-wrapper">'.$labels.'</div>';
				
            $rendered = str_replace('{labels}', $labels, $rendered);
        }
		
		// Listing Featured Image
        if(strpos($this->pattern, '{image}') !== false)
        {
            $rendered = str_replace('{image}', $this->image(), $rendered);
        }
		
		// Listing Gallery
        if(strpos($this->pattern, '{gallery}') !== false)
        {
			$gallery = $this->gallery();
			if(trim($gallery)) $gallery = '<div class="lsd-single-gallery-box">'.$gallery.'</div>';

            $rendered = str_replace('{gallery}', $gallery, $rendered);
        }

        // Listing Embeds
        if(strpos($this->pattern, '{embed}') !== false)
        {
            $embeds = $this->embeds();
            if(trim($embeds)) $embeds = '<div class="lsd-single-embeds-box">'.$embeds.'</div>';

            $rendered = str_replace('{embed}', $embeds, $rendered);
        }
		
        // Listing Address
        if(strpos($this->pattern, '{address}') !== false)
        {
			$address = $this->address();
            $rendered = str_replace('{address}', $address, $rendered);
        }

        // Listing Locations
        if(strpos($this->pattern, '{locations}') !== false)
        {
			$locations = $this->locations();
			if(trim($locations)) $locations = '<div class="lsd-single-locations-box">'.$locations.'</div>';
			
            $rendered = str_replace('{locations}', $locations, $rendered);
        }

        // Listing Owner
        if(strpos($this->pattern, '{owner}') !== false)
        {
            $owner = $this->owner();
            if(trim($owner)) $owner = '<div class="lsd-single-page-section lsd-single-page-owner">
                <h2 class="lsd-single-page-section-title">' . __('Author Info', 'listdom') . '</h2>
                <div class="lsd-single-owner-box">
                    '.$owner.'
                </div>
            </div>';

            $rendered = str_replace('{owner}', $owner, $rendered);
        }

        // Listing Attributes
        if(strpos($this->pattern, '{attributes}') !== false)
        {
            $attributes = $this->attributes();
            if(trim($attributes)) $attributes = ' <div class="lsd-single-page-section lsd-single-page-attributes">
                <h2 class="lsd-single-page-section-title">' . __('Listing Details', 'listdom') . '</h2>
                <div class="lsd-single-attributes-box">
                    '.$attributes.'
                </div>
            </div>';

            $rendered = str_replace('{attributes}', $attributes, $rendered);
        }

        // Listing Availability
        if(strpos($this->pattern, '{availability}') !== false)
        {
            $availability = $this->availability();
            if(trim($availability)) $availability = '<div class="lsd-single-page-section lsd-single-page-section-availability">
                <h2 class="lsd-single-page-section-title">' . __('Availability Time', 'listdom') . '</h2>
                <div class="lsd-single-availability-box">
                    '.$availability.'
                </div>
            </div>';

            $rendered = str_replace('{availability}', $availability, $rendered);
        }

        // Listing Categories
        if(strpos($this->pattern, '{categories}') !== false)
        {
            $categories = $this->categories();

            $rendered = str_replace('{categories}', $categories, $rendered);
        }

        // Post Content
        if(strpos($this->pattern, '{content}') !== false)
        {
			$content = $this->content($this->filtered_content);
			if(trim($content)) $content = '	<div class="lsd-single-page-section lsd-single-page-section-content">
                <h2 class="lsd-single-page-section-title">' . __('Description', 'listdom') . '</h2>
                <div class="lsd-single-content-wrapper">
                    '.$content.'
                </div>
            </div>';
			
            $rendered = str_replace('{content}', $content, $rendered);
        }

        // Remark
        if(strpos($this->pattern, '{remark}') !== false)
        {
			$remark = $this->remark();
			if(trim($remark)) $remark = '<div class="lsd-single-page-section lsd-single-page-section-remark" '.lsd_schema()->scope()->type('http://schema.org/UserComments', NULL).'>
                <h2 class="lsd-single-page-section-title">' . __('Author Remark', 'listdom') . '</h2>
                <div class="lsd-single-content-wrapper" '.lsd_schema()->commentText().' >
                    '.$remark.'
                </div>
            </div>';
			
            $rendered = str_replace('{remark}', $remark, $rendered);
        }

        // Listing Features
        if(strpos($this->pattern, '{features}') !== false)
        {
            $features = $this->features();
            if(trim($features)) $features = '<div class="lsd-single-page-section lsd-single-page-section-features">
                <h2 class="lsd-single-page-section-title">' . __('Listing Features', 'listdom') . '</h2>
                <div class="lsd-single-features-wrapper">
                    '.$features.'
                </div>
            </div>';

            $rendered = str_replace('{features}', $features, $rendered);
        }

        // Listing Map
        if(strpos($this->pattern, '{map}') !== false)
        {
            $map = $this->map();
            if(trim($map)) $map = '<div class="lsd-single-page-section lsd-single-page-section-map">
                <h2 class="lsd-single-page-section-title">' . __('Map View', 'listdom') . '</h2>
                <div class="lsd-listing-googlemap">
                    '.$map.'
                </div>
            </div>';

            $rendered = str_replace('{map}', $map, $rendered);
        }
		
		// Listing Title
        if(strpos($this->pattern, '{title}') !== false)
        {
			$title = $this->title();
			
            $rendered = str_replace('{title}', $title, $rendered);
        }
        
        // Listing Price
        if(strpos($this->pattern, '{price}') !== false)
        {
            $rendered = str_replace('{price}', $this->price(), $rendered);
        }

        // Listing Share
        if(strpos($this->pattern, '{share}') !== false)
        {
			$share = $this->share();
			if(trim($share)) $share = '<div class="lsd-single-page-section lsd-single-page-section-share">
                <h2 class="lsd-single-page-section-title">' . __('Share Listing', 'listdom') . '</h2>
                <div class="lsd-single-share-box">
                    '.$share.'
                </div>
            </div>';
			
            $rendered = str_replace('{share}', $share, $rendered);
        }

        // Listing Tags
        if(strpos($this->pattern, '{tags}') !== false)
        {
            $tags = $this->tags();
            if(trim($tags)) $tags = '<div class="lsd-single-tags-wrapper">'.$tags.'</div>';

            $rendered = str_replace('{tags}', $tags, $rendered);
        }

        // Listing Contact Info
        if(strpos($this->pattern, '{contact}') !== false)
        {
            $contact_info = $this->contact_info();
            if(trim($contact_info)) $contact_info = '<div class="lsd-single-page-section lsd-single-page-section-contact">
                <h2 class="lsd-single-page-section-title">' . __('Listing Contact', 'listdom') . '</h2>
                <div class="lsd-single-contact-box">
                    '.$contact_info.'
                </div>
            </div>';

            $rendered = str_replace('{contact}', $contact_info, $rendered);
        }

        // Wrap the content
        return $this->wrapper($rendered);
    }

    public function style2()
    {
        // Generate Output
        ob_start();
        include lsd_template('single/style2.php');
        $output = ob_get_clean();

        return $this->wrapper($output);
    }

    public function wrapper($content)
    {
		$schema = lsd_schema()->scope()->type(NULL, $this->entity->get_data_category());
        $rendered = '<div class="lsd-single-page-wrapper lsd-font-m lsd-single-'.$this->style.'" '.$schema.'>'.$content.'</div>';

        // Remove remained placeholders
        $rendered = preg_replace('/{.*}/', '', apply_filters('lsd_listing_single_content', $rendered, $this));

        return $rendered;
    }

    public function address()
    {
        $address = $this->entity->get_address(false);
		
        // Don't show anything when there is no Address!
        if(!trim($address)) return '';

        // Schema
        $schema = lsd_schema()->address();

        $output = '';
        if($this->details_page_options['elements']['address']['show_title']) $output .= '<div class="lsd-single-label">'.__('Address', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-address" '.$schema.'>'.$address.'</div>';

        return $output;
    }

    public function locations()
    {
        $locations = $this->entity->get_locations();

        // Don't show anything when there is no locations!
        if(!trim($locations)) return '';

        $output = '';
        if($this->details_page_options['elements']['locations']['show_title']) $output .= '<div class="lsd-single-label-inline">'.__('Locations', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-locations">'.$locations.'</div>';

        return $output;
    }

    public function owner()
    {
        $owner = $this->entity->get_owner('details', $this->details_page_options['elements']['owner']);

        // Don't show anything if nothing found
        if(trim($owner) == '') return '';

        $output = '';
        if($this->details_page_options['elements']['owner']['show_title']) $output .= '<div class="lsd-single-label">'.__('Listing Owner', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-owner">'.$owner.'</div>';

        return $output;
    }

    public function attributes()
    {
        $show_icons = isset($this->details_page_options['elements']['attributes']['show_icons']) ? $this->details_page_options['elements']['attributes']['show_icons'] : 0;
        $attributes = $this->entity->get_attributes($show_icons);

        // Don't show anything when there is no attribute!
        if(!trim($attributes)) return '';

        $output = '';
        if($this->details_page_options['elements']['attributes']['show_title']) $output .= '<div class="lsd-single-label">'.__('Listing Details', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-attributes">'.$attributes.'</div>';

        return $output;
    }

    public function availability()
    {
        $availability = $this->entity->get_availability();

        // Don't show anything if nothing found
        if(trim($availability) == '') return '';

        $output = '';
        if($this->details_page_options['elements']['availability']['show_title']) $output .= '<div class="lsd-single-label">'.__('Availability Time', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-availability">'.$availability.'</div>';

        return $output;
    }

    public function categories()
    {
        $categories = $this->entity->get_categories();

        // Don't show anything when there is no category!
        if(!trim($categories)) return '';

        $output = '';
        if($this->details_page_options['elements']['categories']['show_title']) $output .= '<div class="lsd-single-label-inline"><i class="fa fa-folder-o fa-lg" aria-hidden="true"></i> '.__('Category', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-category lsd-listing-category">'.$categories.'</div>';

        return $output;
    }

    public function content($content)
    {
        $content = $this->entity->get_content($content);

        // Don't show anything when there is no content!
        if(!trim($content)) return '';

        // Schema
        $schema = lsd_schema()->description();

        $output = '';
        if($this->details_page_options['elements']['content']['show_title']) $output .= '<div class="lsd-single-label">'.__('Description', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-content" '.$schema.'>'.$content.'</div>';

        return $output;
    }

    public function remark()
    {
        $remark = $this->entity->get_remark();

        // Don't show anything when there is no remark!
        if(!trim($remark)) return '';

        $output = '';
        if($this->details_page_options['elements']['remark']['show_title']) $output .= '<div class="lsd-single-label">'.__('Owner Message', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-remark">'.$remark.'</div>';

        return $output;
    }

    public function features()
    {
        $show_icons = isset($this->details_page_options['elements']['features']['show_icons']) ? $this->details_page_options['elements']['features']['show_icons'] : 0;
        $features = $this->entity->get_features($show_icons);

        // Don't show anything when there is no features!
        if(!trim($features)) return '';

        $output = '';
        if($this->details_page_options['elements']['features']['show_title']) $output .= '<div class="lsd-single-label">'.__('Features', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-features">'.$features.'</div>';

        return $output;
    }

    public function map()
    {
        $map = $this->entity->get_map(array
        (
            'provider'=>(isset($this->details_page_options['elements']['map']['map_provider']) ? $this->details_page_options['elements']['map']['map_provider'] : LSD_Map_Provider::def()),
            'style'=>(isset($this->details_page_options['elements']['map']['style']) ? $this->details_page_options['elements']['map']['style'] : NULL),
            'gplaces'=>(isset($this->details_page_options['elements']['map']['gplaces']) ? $this->details_page_options['elements']['map']['gplaces'] : 0),
            'mapcontrols'=>array
            (
                'zoom'=>(isset($this->details_page_options['elements']['map']['control_zoom']) ? $this->details_page_options['elements']['map']['control_zoom'] : 'RIGHT_BOTTOM'),
                'maptype'=>(isset($this->details_page_options['elements']['map']['control_maptype']) ? $this->details_page_options['elements']['map']['control_maptype'] : 'TOP_LEFT'),
                'streetview'=>(isset($this->details_page_options['elements']['map']['control_streetview']) ? $this->details_page_options['elements']['map']['control_streetview'] : 'RIGHT_BOTTOM'),
                'scale'=>(isset($this->details_page_options['elements']['map']['control_scale']) ? $this->details_page_options['elements']['map']['control_scale'] : '0'),
                'fullscreen'=>(isset($this->details_page_options['elements']['map']['control_fullscreen']) ? $this->details_page_options['elements']['map']['control_fullscreen'] : '1'),
            ),
            'args' => $this->details_page_options['elements']['map']
        ));

        // Don't show anything when there is no Map!
        if(!trim($map)) return '';

        // Include Map Assets to the page
        LSD_Assets::map();

        $output = '';
        if($this->details_page_options['elements']['map']['show_title']) $output .= '<div class="lsd-single-label">'.__('See on the Map', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-map">'.$map.'</div>';

        return $output;
    }

    public function image()
    {
        $featured_image = $this->entity->get_featured_image('full');

        // Don't show anything when there is no Featured Image!
        if(!trim($featured_image)) return '';

        $output = '';
        if($this->details_page_options['elements']['image']['show_title']) $output .= '<div class="lsd-single-label">'.__('Listing Image', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-featured-image" '.lsd_schema()->scope()->type('http://schema.org/ImageObject').'>'.$featured_image.'</div>';

        return $output;
    }

    public function gallery()
    {
        $gallery = $this->entity->get_gallery(array(
            'lightbox' => (isset($this->details_page_options['elements']['gallery']['lightbox']) ? $this->details_page_options['elements']['gallery']['lightbox'] : 1)
        ));

        // Don't show anything when there is no Gallery!
        if(!trim($gallery)) return '';

        $output = '';
        if($this->details_page_options['elements']['gallery']['show_title']) $output .= '<div class="lsd-single-label">'.__('Listing Gallery', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-gallery">'.$gallery.'</div>';

        return $output;
    }

    public function embeds()
    {
        $embeds = $this->entity->get_embeds();

        // Don't show anything when there is no Embeds!
        if(!trim($embeds)) return '';

        $output = '';
        if($this->details_page_options['elements']['embed']['show_title']) $output .= '<div class="lsd-single-label">'.__('Embed Codes', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-embed">'.$embeds.'</div>';

        return $output;
    }

    public function labels()
    {
        $labels = $this->entity->get_labels();

        // Don't show anything when nothing found!
        if(!trim($labels)) return '';

        $output = '';
        if($this->details_page_options['elements']['labels']['show_title']) $output .= '<div class="lsd-single-label">'.__('Labels', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-labels">'.$labels.'</div>';

        return $output;
    }

    public function price()
    {
        $price = $this->entity->get_price();
		
        // Don't show anything when nothing found!
        if(!trim($price)) return '';

        // Schema
        $schema = lsd_schema()->priceRange();

        $output = '';
        if($this->details_page_options['elements']['price']['show_title']) $output .= '<div class="lsd-single-label">'.__('Price', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-price lsd-color-m-bg ' . $this->get_text_class() . '" '.$schema.'>'.$price.'</div>';

        return $output;
    }

    public function share()
    {
        $share = $this->entity->get_share_buttons('single');

        // Don't show anything when nothing found!
        if(!trim($share)) return '';

        $output = '';
        if($this->details_page_options['elements']['share']['show_title']) $output .= '<div class="lsd-single-label">'.__('Share', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-share">'.$share.'</div>';

        return $output;
    }

    public function tags()
    {
        $tags = $this->entity->get_tags();

        // Don't show anything when there is no tag!
        if(!trim($tags)) return '';

        $output = '';
        if($this->details_page_options['elements']['tags']['show_title']) $output .= '<div class="lsd-single-label-inline"><i class="fa fa-tags fa-lg" aria-hidden="true"></i> <span>'.__('Tags', 'listdom').'</span></div>';
        $output .= '<div class="lsd-single-element lsd-single-tags">'.$tags.'</div>';

        return $output;
    }

    public function title()
    {
        $title = $this->entity->get_title();

        // Don't show anything when there is no title!
        if(!trim($title)) return '';

        // Schema
        $schema = lsd_schema()->name();

        $output = '';
        if($this->details_page_options['elements']['title']['show_title']) $output .= '<div class="lsd-single-label">'.__('Title', 'listdom').'</div>';
        $output .= '<h1 class="lsd-single-element lsd-single-title" '.$schema.'>'.$title.'</h1>';

        // Claim
        $output .= $this->entity->get_claim();

        // Favorite
        $output .= $this->entity->get_favorite_button('button');

        return $output;
    }

    public function contact_info()
    {
        $contact = $this->entity->get_contact_info();

        // Don't show anything when there is no contact information!
        if(!trim($contact)) return '';

        $output = '';
        if($this->details_page_options['elements']['contact']['show_title']) $output .= '<div class="lsd-single-label">'.__('Contact Info', 'listdom').'</div>';
        $output .= '<div class="lsd-single-element lsd-single-contact-info">'.$contact.'</div>';

        return $output;
    }
}

endif;