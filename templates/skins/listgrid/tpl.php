<?php
// no direct access
defined('ABSPATH') or die();

/** @var LSD_Skins_Listgrid $this */

// Get HTML of Listings
$listings_html = $this->listings_html();

// Add List Skin JS codes to footer
$assets = new LSD_Assets();
$assets->footer('<script>
jQuery(document).ready(function()
{
    jQuery("#lsd_skin'.$this->id.'").listdomListGridSkin(
    {
        id: "'.$this->id.'",
        load_more: '.($this->pagination === 'loadmore' ? 'true' : 'false').',
        infinite_scroll: '.($this->pagination === 'scroll' ? 'true' : 'false').',
        ajax_url: "'.admin_url('admin-ajax.php', null).'",
        atts: "'.http_build_query(['atts'=>$this->atts], '', '&').'",
        next_page: "'.$this->next_page.'",
        limit: "'.$this->limit.'",
        view: "'.$this->default_view.'",
        columns: "'.$this->columns.'",
    });
});
</script>');
?>
<div class="lsd-listgrid-view-wrapper <?php if($this->sm_shortcode) echo 'lsd-search-position-' . esc_attr($this->sm_position); ?> <?php echo esc_attr($this->html_class); ?> lsd-style-<?php echo esc_attr($this->style); ?> lsd-font-m" id="lsd_skin<?php echo esc_attr($this->id); ?>" data-next-page="<?php echo esc_attr($this->next_page); ?>" data-view="<?php echo esc_attr($this->default_view); ?>">

    <?php if($this->sm_shortcode and in_array($this->sm_position, ['top', 'left', 'right'])) echo LSD_Kses::form($this->get_search_module()); ?>

    <div class="lsd-list-wrapper">
        <?php
        /**
         * Top Position of List + Grid View
         */
        if($this->map_provider and isset($this->skin_options['map_position']) and $this->skin_options['map_position'] == 'top')
        {
            echo '<div class="lsd-listgrid-view-top-wrapper">';
            echo lsd_map($this->search(['posts_per_page'=>$this->skin_options['maplimit']]), [
                'provider'=>$this->map_provider,
                'clustering'=>(isset($this->skin_options['clustering']) ? $this->skin_options['clustering'] : true),
                'clustering_images'=>(isset($this->skin_options['clustering_images']) ? $this->skin_options['clustering_images'] : ''),
                'mapstyle'=>(isset($this->skin_options['mapstyle']) ? $this->skin_options['mapstyle'] : ''),
                'id'=>$this->id,
                'onclick'=>(isset($this->skin_options['mapobject_onclick']) ? $this->skin_options['mapobject_onclick'] : 'infowindow'),
                'mapcontrols'=>$this->mapcontrols,
                'atts'=>$this->atts,
                'mapsearch'=>$this->mapsearch,
                'autoGPS'=>$this->autoGPS,
                'max_bounds'=>$this->maxBounds,
            ]);
            echo '</div>';
        }
        ?>

        <?php if($this->sm_shortcode and $this->sm_position == 'before_listview') echo LSD_Kses::form($this->get_search_module()); ?>

        <?php echo LSD_Kses::form($this->get_switcher_buttons()); ?>

        <div class="lsd-listgrid-view-listings-wrapper lsd-viewstyle-<?php echo esc_attr($this->default_view); ?>">
            <div class="lsd-listing-wrapper">
                <?php echo LSD_Kses::page($listings_html); ?>
            </div>
        </div>

        <?php echo LSD_Kses::element($this->get_pagination()); ?>

        <?php
        /**
         * Bottom Position of List + Grid View
         */
        if($this->map_provider and isset($this->skin_options['map_position']) and $this->skin_options['map_position'] == 'bottom')
        {
            echo '<div class="lsd-listgrid-view-bottom-wrapper">';
            echo lsd_map($this->search(['posts_per_page'=>$this->skin_options['maplimit']]), [
                'provider'=>$this->map_provider,
                'clustering'=>(isset($this->skin_options['clustering']) ? $this->skin_options['clustering'] : true),
                'clustering_images'=>(isset($this->skin_options['clustering_images']) ? $this->skin_options['clustering_images'] : ''),
                'mapstyle'=>(isset($this->skin_options['mapstyle']) ? $this->skin_options['mapstyle'] : ''),
                'id'=>$this->id,
                'onclick'=>(isset($this->skin_options['mapobject_onclick']) ? $this->skin_options['mapobject_onclick'] : 'infowindow'),
                'mapcontrols'=>$this->mapcontrols,
                'atts'=>$this->atts,
                'mapsearch'=>$this->mapsearch,
                'autoGPS'=>$this->autoGPS,
                'max_bounds'=>$this->maxBounds,
            ]);
            echo '</div>';
        }
        ?>
    </div>

    <?php if($this->sm_shortcode and ($this->sm_position == 'bottom')) echo LSD_Kses::form($this->get_search_module()); ?>
</div>