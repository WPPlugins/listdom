<?php
// no direct access
defined('ABSPATH') or die();

$ids = $this->listings;
?>

<?php foreach($ids as $id): $listing = new LSD_Entity_Listing($id); ?>
	<tr class="lsd-listing">
		
		<td>
			<h3 class="lsd-listing-title">
				<a href="<?php echo get_the_permalink($id); ?>"><?php echo $listing->get_title(); ?></a>
			</h3>
		</td>
		
		<td class="lsd-listing-address">
			<?php echo $listing->get_address(false); ?>
		</td>
		
		<td>
			<?php echo $listing->get_price(); ?>
		</td>
		
		<td>
			<?php echo $listing->get_availability(true); ?>
		</td>
		
		<td class="lsd-listing-phone">
			<?php echo $listing->get_phone(); ?>
		</td>
		
	</tr>
<?php endforeach; ?>
	