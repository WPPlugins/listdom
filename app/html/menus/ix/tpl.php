<?php
// no direct access
defined('ABSPATH') or die();
?>
<div class="wrap about-wrap lsd-wrap">
    <h1><?php _e('Import / Export', 'listdom'); ?></h1>
    <div class="about-text">
		<?php echo __("Simply import / export listings in your desired format!", 'listdom'); ?>
    </div>

    <?php
        // Upgrade Message
        if($this->isLite())
        {
            echo $this->alert($this->missFeatureMessage(__('Import / Export', 'listdom')), 'error');
        }
        else
        {
            // IX Tabs
            $this->include_html_file('menus/ix/tabs.php');

            // IX Content
            $this->include_html_file('menus/ix/content.php');
        }
    ?>
    
</div>