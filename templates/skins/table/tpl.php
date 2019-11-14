<?php
// no direct access
defined('ABSPATH') or die();

// Get HTML of Listings
$listings_html = $this->listings_html();

// Add List Skin JS codes to footer
$assets = new LSD_Assets();
$assets->footer('<script type="text/javascript">
jQuery(document).ready(function()
{
    jQuery("#lsd_skin'.$this->id.'").listdomTableSkin(
    {
        id: "'.$this->id.'",
        load_more: '.($this->load_more ? 'true' : 'false').',
        ajax_url: "'.admin_url('admin-ajax.php', NULL).'",
        atts: "'.http_build_query(array('atts'=>$this->atts), '', '&').'",
        next_page: "'.$this->next_page.'",
        limit: "'.$this->limit.'",
    });
});
</script>');
?>
<div class="lsd-table-view-wrapper <?php echo esc_attr($this->html_class); ?> lsd-style-<?php echo esc_attr($this->style); ?> lsd-font-m" id="lsd_skin<?php echo esc_attr($this->id); ?>" data-next-page="<?php echo esc_attr($this->next_page); ?>">

    <?php if($this->sm_shortcode and $this->sm_position == 'top') echo $this->get_search_module(); ?>

    <?php echo $this->get_sortbar(); ?>

    <?php if($this->sm_shortcode and $this->sm_position == 'before_listview') echo $this->get_search_module(); ?>

    <div class="lsd-table-view-listings-wrapper">
        <div class="lsd-listing-wrapper">
			<table class="lsd-listing-table">
				<thead>
					<tr class="lsd-listing-head">
						<th>
							<?php _e('Tile', 'listdom'); ?> 
						</th>
						<th>
							<?php _e('Address', 'listdom'); ?> 
						</th>
						<th>
							<?php _e('Price', 'listdom'); ?> 
						</th>
						<th>
							<?php _e('Availability', 'listdom'); ?> 
						</th>
						<th>
							<?php _e('Contact', 'listdom'); ?> 
						</th>
					</tr>
				</thead>
				<tbody>
					<?php echo $listings_html; ?>
				</tbody>
			</table>
        </div>
    </div>

    <?php echo $this->get_loadmore_button(); ?>

</div>