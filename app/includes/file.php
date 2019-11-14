<?php
// no direct access
defined('ABSPATH') or die();

if(!class_exists('LSD_File')):

/**
 * Listdom File Class.
 *
 * @class LSD_File
 * @version	1.0.0
 */
class LSD_File extends LSD_Base
{
    /**
	 * Constructor method
	 */
	public function __construct()
    {
	}

    public static function read($path)
    {
        return file_get_contents($path);
    }

    public static function exists($path)
    {
        return file_exists($path);
    }

    public static function write($path, $content)
    {
        return file_put_contents($path, $content);
    }

    public static function append($path, $content)
    {
        return file_put_contents($path, $content, FILE_APPEND);
    }

    public static function delete($path)
    {
        unlink($path);
    }
}

endif;