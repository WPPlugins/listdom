<?php
// no direct access
defined('ABSPATH') or die();

$ids = $this->listings;
?>
<div class="lsd-skin-<?php echo $this->id; ?>-carousel lsd-owl-carousel">
    <?php foreach($ids as $id): $listing = new LSD_Entity_Listing($id); ?>
    <div class="lsd-listing">
		
			
        <div class="lsd-listing-image <?php echo $listing->image_class_wrapper(); ?>">
            <?php echo $listing->get_cover_image(); ?>
			
			<div class="lsd-listing-data-wrapper">
				
				<h3 class="lsd-listing-title">
					<a href="<?php echo get_the_permalink($id); ?>"><?php echo get_the_title($id); ?></a>
				</h3>
				
				<?php if($address = $listing->get_address(false)): ?>
				<div class="lsd-listing-address">
					<?php echo $address; ?>
				</div>
				<?php endif; ?>
				
				<p class="lsd-listing-content">
                    <?php echo $listing->get_excerpt(12, true); ?>
                </p>
				
			</div>
			
        </div>
		
    </div>
    <?php endforeach; ?>
</div>