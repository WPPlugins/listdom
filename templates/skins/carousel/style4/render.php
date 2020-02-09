<?php
// no direct access
defined('ABSPATH') or die();

$ids = $this->listings;
?>
<div class="lsd-skin-<?php echo $this->id; ?>-carousel lsd-owl-carousel">
    <?php foreach($ids as $id): $listing = new LSD_Entity_Listing($id); ?>
    <div class="lsd-listing" <?php echo lsd_schema()->scope()->type(NULL, $listing->get_data_category()); ?>>
		<div class="lsd-listing-image <?php echo $listing->image_class_wrapper(); ?>">
            <?php echo $listing->get_cover_image(); ?>
			
			<div class="lsd-listing-data-wrapper">
				
				<h3 class="lsd-listing-title" <?php echo lsd_schema()->name(); ?>>
					<a href="<?php echo get_the_permalink($id); ?>" <?php echo lsd_schema()->url(); ?>><?php echo get_the_title($id); ?></a>
				</h3>
				
				<?php if($address = $listing->get_address(false)): ?>
				<div class="lsd-listing-address" <?php echo lsd_schema()->address(); ?>>
					<?php echo $address; ?>
				</div>
				<?php endif; ?>
				
				
				<div class="las-listing-bottom">
					<div class="lsd-listing-price-categories">
					
						<?php if($listing->get_price()): ?>
						<div class="lsd-listing-price lsd-color-m-bg <?php echo $listing->get_text_class() ?>" <?php echo lsd_schema()->priceRange(); ?>>
							<?php echo $listing->get_price(); ?>
						</div>
						<?php endif; ?>
						
						<div class="lsd-listing-categories">
							<?php echo $listing->get_categories(); ?>
						</div>
						
					</div>
					
					<div class="lsd-listing-availability">
						<?php echo $listing->get_availability(true); ?>
					</div>
				</div>
				
				
			</div>
			
        </div>
    </div>
    <?php endforeach; ?>
</div>