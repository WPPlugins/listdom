<?php
// no direct access
defined('ABSPATH') or die();

$availability = $this->listing->get_availability(true);
?>
<div class="lsd-infowindow-wrapper">
    <div class="lsd-infowindow-container lsd-font-m lsd-color-m-brd <?php echo ($this->listing->is_shape() ? 'lsd-shape' : ''); ?>">
        
		<div class="lsd-listing-image">
            <?php echo $this->listing->get_cover_image(array(300, 160)); ?>
        </div>
        
		<h4 class="lsd-listing-title">
            <a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo $this->listing->get_title(); ?></a>
        </h4>
        
		<div class="lsd-listing-address">
			<?php echo $this->listing->get_address(false); ?>
		</div>
		
        <?php if(trim($availability)): ?>
		<div class="lsd-listing-availability">
			<?php echo $availability; ?>
		</div>
        <?php endif; ?>
		
		
    </div>
	
</div>