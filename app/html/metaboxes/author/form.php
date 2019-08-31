<?php
// no direct access
defined('ABSPATH') or die();
?>
<div class="lsd-metabox">

    <h3><?php _e('Additional Information', 'listdom'); ?></h3>
    <table class="form-table">
        <tr>
            <th><label for="lsd_job_title"><?php _e('Job Title', 'listdom'); ?></label></th>
            <td>
                <input type="text" name="lsd_job_title" id="lsd_job_title" value="<?php echo esc_attr(get_the_author_meta('lsd_job_title', $user->ID)); ?>" class="regular-text">
                <p class="description"><?php _e('It shows below your name on your profile information.', 'listdom'); ?></p>
            </td>
        </tr>

        <?php do_action('lsd_social_networks_profile_form', $user); ?>

        <tr>
            <th><label for="lsd_phone"><?php _e('Phone', 'listdom'); ?></label></th>
            <td>
                <input type="tel" name="lsd_phone" id="lsd_phone" value="<?php echo esc_attr(get_the_author_meta('lsd_phone', $user->ID)); ?>" class="regular-text ltr">
            </td>
        </tr>
        <tr>
            <th><label for="lsd_mobile"><?php _e('Mobile', 'listdom'); ?></label></th>
            <td>
                <input type="tel" name="lsd_mobile" id="lsd_mobile" value="<?php echo esc_attr(get_the_author_meta('lsd_mobile', $user->ID)); ?>" class="regular-text ltr">
                <p class="description"><?php _e('Please insert your mobile number.', 'listdom'); ?></p>
            </td>
        </tr>
        <tr>
            <th><label for="lsd_fax"><?php _e('Fax', 'listdom'); ?></label></th>
            <td>
                <input type="tel" name="lsd_fax" id="lsd_fax" value="<?php echo esc_attr(get_the_author_meta('lsd_fax', $user->ID)); ?>" class="regular-text ltr">
            </td>
        </tr>
    </table>

</div>