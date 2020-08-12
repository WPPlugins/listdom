<?php
// no direct access
defined('ABSPATH') or die();

/** @var LSD_Shortcodes_Dashboard $this */

// Add JS codes to footer
$assets = new LSD_Assets();
$assets->footer('<script>
jQuery(document).ready(function()
{
    jQuery("#lsd_dashboard").listdomDashboard(
    {
        ajax_url: "'.admin_url('admin-ajax.php', NULL).'",
        page: '.json_encode($this->page).',
        nonce: "'.wp_create_nonce('lsd_dashboard').'"
    });
});
</script>');
?>
<div class="lsd-dashboard" id="lsd_dashboard">

    <div class="lsd-row">
        <div class="lsd-col-2">
            <?php echo LSD_Kses::element($this->menus()); ?>
        </div>
        <div class="lsd-col-10">

            <div class="lsd-row lsd-dashboard-listings-list">
                <div class="lsd-col-12">

                    <?php if(count($this->listings)): ?>
                    <ul>
                        <?php foreach($this->listings as $listing): $status = get_post_status_object(get_post_status($listing->ID)); ?>
                        <li id="lsd_dashboard_listing_<?php echo esc_attr($listing->ID); ?>">
                            <div class="lsd-row">
                                <div class="lsd-col-6">

                                    <span class="lsd-dashboard-status" title="<?php echo esc_attr($status->label); ?>">
                                        <?php if($listing->post_status == 'publish'): ?>
                                            <i class="lsd-icon far fa-check-circle"></i>
                                        <?php else: ?>
                                            <i class="lsd-icon far fa-file-alt"></i>
                                        <?php endif; ?>
                                    </span>

                                    <?php if(current_user_can('edit_posts')): ?>
                                        <a class="lsd-dashboard-edit-link" href="<?php echo esc_url($this->get_form_link($listing->ID)); ?>"><?php echo get_the_title($listing->ID); ?></a>
                                    <?php else: echo get_the_title($listing->ID); ?>
                                    <?php endif; ?>

                                </div>
                                <div class="lsd-col-6 lsd-dashboard-listing-actions">

                                    <span class="lsd-dashboard-actions">
                                        <?php do_action('lsd_dashboard_actions', $listing); ?>
                                    </span>

                                    <a class="lsd-dashboard-view" href="<?php echo esc_url(get_post_permalink($listing->ID)); ?>" target="_blank" title="<?php esc_attr_e('View', 'listdom'); ?>">
                                        <i class="lsd-icon fa fa-eye"></i>
                                    </a>

                                    <?php if(current_user_can('delete_posts')): ?>
                                        <span class="lsd-dashboard-delete" data-id="<?php echo esc_attr($listing->ID); ?>" data-confirm="0" title="<?php esc_attr_e('Delete', 'listdom'); ?>"><i class="lsd-icon fas fa-trash-alt"></i></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: echo LSD_Base::alert(sprintf(esc_html__("No listing found! %s your first listing now.", 'listdom'), '<a href="'.esc_url($this->get_form_link()).'">'.esc_html__('Add', 'listdom').'</a>'), 'info'); ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>