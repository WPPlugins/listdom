<?php
// no direct access
defined('ABSPATH') or die();

$ids = $this->listings;
?>

<?php foreach($ids as $id): $listing = new LSD_Entity_Listing($id); ?>
	<tr class="lsd-listing" <?php echo lsd_schema()->scope()->type(NULL, $listing->get_data_category()); ?>>
		
		<td>
			<h3 class="lsd-listing-title" <?php echo lsd_schema()->name(); ?>>
				<a href="<?php echo get_the_permalink($id); ?>" <?php echo lsd_schema()->url(); ?>><?php echo $listing->get_title(); ?></a>
			</h3>
		</td>
		
		<td class="lsd-listing-address" <?php echo lsd_schema()->address(); ?>>
			<?php echo $listing->get_address(false); ?>
		</td>
		
		<td <?php echo lsd_schema()->priceRange(); ?>>
			<?php echo $listing->get_price(); ?>
		</td>
		
		<td>
			<?php echo $listing->get_availability(true); ?>
		</td>
		
		<td class="lsd-listing-phone" <?php echo lsd_schema()->telephone(); ?>>
			<?php echo $listing->get_phone(); ?>
		</td>
		
	</tr>
<?php endforeach; ?>
	