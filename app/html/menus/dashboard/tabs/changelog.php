<?php
// no direct access
defined('ABSPATH') or die();
?>
<div class="lsd-changelog-wrap">
    <h2>V1.0.2 <span>September 7th, 2019</span></h2>
    <ul class="lsd-changelog">
        <li>
            <span class="lsd-changelog-updated"><?php _e('[PRO] Improved design of GPS icon in map module.', 'listdom'); ?></span>
        </li>
        <li>
            <span class="lsd-changelog-fixed"><?php _e('Fixed some tiny issues.', 'listdom'); ?></span>
        </li>
    </ul>

    <h2>V1.0.1 <span>September 2nd, 2019</span></h2>
    <ul class="lsd-changelog">
        <li>
            <span class="lsd-changelog-updated"><?php _e('[PRO] Improved activation and update process!', 'listdom'); ?></span>
        </li>
    </ul>

    <h2>V1.0.0 <span>August 25th, 2019</span></h2>
    <ul class="lsd-changelog">
        <li>
            <span class="lsd-changelog-added"><a href="<?php echo esc_url(admin_url('edit.php?post_type='.LSD_Base::PTYPE_SHORTCODE)); ?>"><?php _e('Added Shortcode Generator', 'listdom'); ?></a></span>
            <ul class="lsd-sub-changelog">
                <li><?php _e('Ability to select shortcode skin from 10 different skins and many styles.', 'listdom'); ?></li>
                <li><?php _e('Ability to filter listings using category, tag, label, location, feature and author filter options!', 'listdom'); ?></li>
                <li><?php _e('Ability to select default order options.', 'listdom'); ?></li>
                <li><?php _e('Ability to disable / enable sort bar and its options!', 'listdom'); ?></li>
                <li><?php _e('Ability to select map provider per shortcode!', 'listdom'); ?></li>
                <li><?php _e('Added many configuration options to achieve your desired look and feel!', 'listdom'); ?></li>
            </ul>
        </li>
        <li>
            <span class="lsd-changelog-added"><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_CATEGORY.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>"><?php _e('Added Listing Category', 'listdom'); ?></a></span>
            <ul class="lsd-sub-changelog">
                <li><?php _e('Ability to select an icon for each category. The icon will show in category shortcodes and map markers.', 'listdom'); ?></li>
                <li><?php _e('Ability to select a color for each category. It use in markers.', 'listdom'); ?></li>
                <li><?php _e('Ability to select an image for each category. The image will show in category shortcodes.', 'listdom'); ?></li>
                <li><?php _e('Added ability to filter listings by one or multiple categories in the shortcode generator.', 'listdom'); ?></li>
            </ul>
        </li>
        <li>
            <span class="lsd-changelog-added"><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_LOCATION.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>"><?php _e('Added Hierarchical Listing Location', 'listdom'); ?></a></span>
            <ul class="lsd-sub-changelog">
                <li><?php _e('Ability to select an image for each location. The image will show in location shortcodes.', 'listdom'); ?></li>
                <li><?php _e('Added ability to filter listings by one or multiple locations in the shortcode generator.', 'listdom'); ?></li>
            </ul>
        </li>
        <li>
            <span class="lsd-changelog-added"><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_TAG.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>"><?php _e('Added Listing Tags', 'listdom'); ?></a></span>
        </li>
        <li>
            <span class="lsd-changelog-added"><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_FEATURE.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>"><?php _e('Added Listing Features', 'listdom'); ?></a></span>
        </li>
        <li>
            <span class="lsd-changelog-added"><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_LABEL.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>"><?php _e('Added Listing Labels', 'listdom'); ?></a></span>
        </li>
        <li>
            <span class="lsd-changelog-added"><a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy='.LSD_Base::TAX_ATTRIBUTE.'&post_type='.LSD_Base::PTYPE_LISTING)); ?>"><?php _e('Added Attributes', 'listdom'); ?></a></span>
            <ul class="lsd-sub-changelog">
                <li><?php _e('Ability to create personalized fields for listing using attributes feature.', 'listdom'); ?></li>
                <li><?php _e('Added ability to create attributes per category!', 'listdom'); ?></li>
            </ul>
        </li>
        <li>
            <span class="lsd-changelog-fixed"><?php _e('Fixed an issue in listing link!', 'listdom'); ?></span>
        </li>
        <li>
            <span class="lsd-changelog-updated"><?php _e('Improved clustering feature of Google Maps.', 'listdom'); ?></span>
        </li>
    </ul>
</div>