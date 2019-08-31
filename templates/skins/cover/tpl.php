<?php
// no direct access
defined('ABSPATH') or die();

// Get HTML of Listings
$listings_html = $this->listings_html();
?>
<div class="lsd-cover-view-wrapper <?php echo esc_attr($this->html_class); ?> lsd-style-<?php echo esc_attr($this->style); ?> lsd-font-m" id="lsd_skin<?php echo esc_attr($this->id); ?>">

    <div class="lsd-cover-view-listings-wrapper">
        <div class="lsd-listing-wrapper">
            <?php echo $listings_html; ?>
        </div>
    </div>

</div>