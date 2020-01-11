<?php
// no direct access
defined('ABSPATH') or die();

$addon = apply_filters('lsd_is_addon_installed', false);
?>
<h2 class="nav-tab-wrapper">
    <a class="nav-tab <?php echo $this->tab == '' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings')); ?>"><?php _e('General', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'archive-pages' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings&tab=archive-pages')); ?>"><?php _e('Archive Pages', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'slugs' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings&tab=slugs')); ?>"><?php _e('Slugs', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'social-networks' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings&tab=social-networks')); ?>"><?php _e('Social', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'custom-styles' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings&tab=custom-styles')); ?>"><?php _e('Custom Styles', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'details-page' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings&tab=details-page')); ?>"><?php _e('Details Page', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'api' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings&tab=api')); ?>"><?php _e('API', 'listdom'); ?></a>

    <?php if($addon): ?>
    <a class="nav-tab <?php echo $this->tab == 'addons' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom-settings&tab=addons')); ?>"><?php _e('Addons', 'listdom'); ?></a>
    <?php endif; ?>

    <?php
        /**
         * For showing new tabs in settings menu by third party plugins
         */
        do_action('lsd_admin_settings_tabs');
    ?>
</h2>