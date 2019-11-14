<?php
// no direct access
defined('ABSPATH') or die();

// Get HTML of Listings
$listings_html = $this->listings_html();

// Add masonry assets to the page
$assets = new LSD_Assets();
$assets->isotope();

// Add Masonry Skin JS codes to footer
$assets->footer('<script type="text/javascript">
jQuery(document).ready(function()
{
    jQuery("#lsd_skin'.$this->id.'").listdomMasonrySkin(
    {
        id: "'.$this->id.'",
        ajax_url: "'.admin_url('admin-ajax.php', NULL).'",
        atts: "'.http_build_query(array('atts'=>$this->atts), '', '&').'",
    });
});
</script>');
?>
<div class="lsd-masonry-view-wrapper <?php echo esc_attr($this->html_class); ?> lsd-style-<?php echo esc_attr($this->style); ?> lsd-font-m" id="lsd_skin<?php echo esc_attr($this->id); ?>">

    <?php if($this->sm_shortcode and $this->sm_position == 'top') echo $this->get_search_module(); ?>

    <?php if(trim($this->filter_by)) echo $this->filters(); ?>

    <?php if($this->sm_shortcode and $this->sm_position == 'before_listview') echo $this->get_search_module(); ?>

    <div class="lsd-masonry-view-listings-wrapper">
        <div class="lsd-listing-wrapper lsd-row">
            <?php echo $listings_html; ?>
        </div>
    </div>

</div>