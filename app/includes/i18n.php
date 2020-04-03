<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_i18n')):

/**
 * Listdom i18n Class.
 *
 * @class LSD_i18n
 * @version	1.0.0
 */
class LSD_i18n extends LSD_Base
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
        // Register Language Files
        add_action('plugins_loaded', array($this, 'load_languages'));
	}

    public function load_languages()
    {
        // Listdom File library
        $file = new LSD_File();

        // Get current locale
        $locale = apply_filters('plugin_locale', get_locale(), 'listdom');

        // WordPress language directory /wp-content/languages/listdom-en_US.mo
        $language_filepath = WP_LANG_DIR.'/listdom-'.$locale.'.mo';

        // If language file exists on WordPress language directory use it
        if($file->exists($language_filepath))
        {
            load_textdomain('listdom', $language_filepath);
        }
        // Otherwise use Listdom plugin directory /path/to/plugin/i18n/languages/listdom-en_US.mo
        else
        {
            load_plugin_textdomain('listdom', false, dirname(LSD_BASENAME).'/i18n/languages/');
        }
    }
}

endif;