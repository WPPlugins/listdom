<?php
// no direct access
defined('ABSPATH') or die();
?>
<h2 class="nav-tab-wrapper">
    <a class="nav-tab <?php echo $this->tab == 'dashboard' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom')); ?>"><?php _e('Dashboard', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'changelog' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom&tab=changelog')); ?>"><?php _e('Change Log', 'listdom'); ?></a>
    <a class="nav-tab <?php echo $this->tab == 'credits' ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url('admin.php?page=listdom&tab=credits')); ?>"><?php _e('Credits', 'listdom'); ?></a>
    
    <?php
        /**
         * For showing new tabs in admin dashboard by third party plugins
         */
        do_action('lsd_admin_dashboard_tabs', $this->tab);
    ?>
</h2>