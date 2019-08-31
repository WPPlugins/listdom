<?php
// no direct access
defined('ABSPATH') or die();
?>
<div class="lsd-dashboard-wrap">
    <div class="welcome-panel">
		<div class="welcome-panel-content">
            <h2><?php _e('Welcome to Listdom!', 'listdom'); ?></h2>
            <p class="about-description"><?php _e('We’ve assembled some links to get you started:', 'listdom'); ?></p>
            <div class="welcome-panel-column-container">
                <div class="welcome-panel-column">
                    <h3><?php _e('Get Started', 'listdom'); ?></h3>
                    <a class="button button-primary button-hero" href="https://totalery.com/listdom/documentation/"><?php _e('Check Documentation', 'listdom'); ?></a>
                    <p>or, <a href="https://totalery.com/support/"><?php _e('contact our support team!', 'listdom'); ?></a></p>
                </div>
                <div class="welcome-panel-column">
                    <h3><?php _e('Next Steps', 'listdom'); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_CATEGORY.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>" class="welcome-icon dashicons-category"><?php _e('Manage Categories', 'listdom'); ?></a></li>
                        <li><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_LOCATION.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>" class="welcome-icon dashicons-location"><?php _e('Manage Locations', 'listdom'); ?></a></li>
                        <?php if($this->isPro()): ?><li><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_ATTRIBUTE.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>" class="welcome-icon dashicons-nametag"><?php _e('Manage Attributes', 'listdom'); ?></a></li><?php endif; ?>
                    </ul>
                </div>
                <div class="welcome-panel-column">
                    <h3><?php _e('Listings', 'listdom'); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url(admin_url('edit.php?post_type='.LSD_Base::PTYPE_LISTING)); ?>" class="welcome-icon dashicons-media-text"><?php _e('Manage/Add Listings', 'listdom'); ?></a></li>
                        <li><a href="<?php echo esc_url(admin_url('edit.php?post_type='.LSD_Base::PTYPE_SHORTCODE)); ?>" class="welcome-icon dashicons-grid-view"><?php _e('Manage/Add Shortcodes', 'listdom'); ?></a></li>
                        <li><a href="<?php echo esc_url(admin_url('admin.php?page=lsd-settings')); ?>" class="welcome-icon dashicons-admin-settings"><?php _e('Configure the Listdom', 'listdom'); ?></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>