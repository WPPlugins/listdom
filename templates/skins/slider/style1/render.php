<?php
// no direct access
defined('ABSPATH') or die();

$ids = $this->listings;
?>
<div class="lsd-skin-<?php echo $this->id; ?>-slider lsd-owl-carousel">
    <?php foreach($ids as $id): $listing = new LSD_Entity_Listing($id); ?>
    <div class="lsd-listing" <?php echo lsd_schema()->scope()->type(NULL, $listing->get_data_category()); ?>>
        <div class="lsd-listing-image">
		
            <?php echo $listing->get_cover_image(array(1100, 550)); ?>

			<div class="lsd-listing-detail">
				<h3 class="lsd-listing-title" <?php echo lsd_schema()->name(); ?>>
					<a href="<?php echo get_the_permalink($id); ?>" <?php echo lsd_schema()->url(); ?>><?php echo get_the_title($id); ?></a>
				</h3>

				<?php if($address = $listing->get_address(false)): ?>
				<div class="lsd-listing-address" <?php echo lsd_schema()->address(); ?>>
					<?php echo $address; ?>
				</div>
				<?php endif; ?>
				
				<div class="lsd-listing-link-button">
					<a href="<?php echo get_the_permalink($id); ?>" class="lsd-color-s-bg <?php echo $listing->get_text_class('secondary'); ?>" <?php echo lsd_schema()->url(); ?>>
						<?php _e('Read More', 'listdom'); ?>
					</a>
				</div>
				
			</div>
						
        </div>
    </div>
    <?php endforeach; ?>
</div>