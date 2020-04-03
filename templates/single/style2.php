<?php
// no direct access
defined('ABSPATH') or die();

// Element Options
$elements = isset($this->details_page_options['elements']) ? $this->details_page_options['elements'] : array();

$title = (isset($elements['title']) and isset($elements['title']['enabled']) and $elements['title']['enabled']) ? $this->title() : '';
$price = (isset($elements['price']) and isset($elements['price']['enabled']) and $elements['price']['enabled']) ? $this->price() : '';
$address = (isset($elements['address']) and isset($elements['address']['enabled']) and $elements['address']['enabled']) ? $this->address() : '';
$locations = (isset($elements['locations']) and isset($elements['locations']['enabled']) and $elements['locations']['enabled']) ? $this->locations() : '';
$share = (isset($elements['share']) and isset($elements['share']['enabled']) and $elements['share']['enabled']) ? $this->share() : '';
$categories = (isset($elements['categories']) and isset($elements['categories']['enabled']) and $elements['categories']['enabled']) ? $this->categories() : '';
$image = (isset($elements['image']) and isset($elements['image']['enabled']) and $elements['image']['enabled']) ? $this->image() : '';
$gallery = (isset($elements['gallery']) and isset($elements['gallery']['enabled']) and $elements['gallery']['enabled']) ? $this->gallery() : '';
$embeds = (isset($elements['embed']) and isset($elements['embed']['enabled']) and $elements['embed']['enabled']) ? $this->embeds() : '';
$labels = (isset($elements['labels']) and isset($elements['labels']['enabled']) and $elements['labels']['enabled']) ? $this->labels() : '';
$content = (isset($elements['content']) and isset($elements['content']['enabled']) and $elements['content']['enabled']) ? $this->content($this->filtered_content) : '';
$remark = (isset($elements['remark']) and isset($elements['remark']['enabled']) and $elements['remark']['enabled']) ? $this->remark() : '';
$tags = (isset($elements['tags']) and isset($elements['tags']['enabled']) and $elements['tags']['enabled']) ? $this->tags() : '';
$contact_info = (isset($elements['contact']) and isset($elements['contact']['enabled']) and $elements['contact']['enabled']) ? $this->contact_info() : '';
$features = (isset($elements['features']) and isset($elements['features']['enabled']) and $elements['features']['enabled']) ? $this->features() : '';
$attributes = (isset($elements['attributes']) and isset($elements['attributes']['enabled']) and $elements['attributes']['enabled']) ? $this->attributes() : '';

$map = (isset($elements['map']) and isset($elements['map']['enabled']) and $elements['map']['enabled']) ? $this->map() : '';

$owner = (isset($elements['owner']) and isset($elements['owner']['enabled']) and $elements['owner']['enabled']) ? $this->owner() : '';
$availability = (isset($elements['availability']) and isset($elements['availability']['enabled']) and $elements['availability']['enabled']) ? $this->availability() : '';
?>
<div class="lsd-row">
    <div class="lsd-col-8">
		<div class="lsd-single-page-section lsd-single-image-gallery">
			<div class="lsd-single-image-wrapper">
				<?php 
					if($image) echo $image; 
					if($labels) echo $labels;
				?>
			</div>
			<?php if($gallery): ?>
			<div class="lsd-single-gallery-box">
				<?php echo $gallery; ?>
			</div>
			<?php endif; ?>
		</div>
		
		<div class="lsd-single-page-title">
			<?php if($title) echo $title;  ?>
		</div>
		
		<div class="lsd-single-page-section lsd-single-page-top">
			<div class="lsd-single-page-top-bottom">
				<?php if($categories) echo $categories; ?>
				<?php if($price) echo $price; ?>
				<?php if($tags): ?>	
					<div class="lsd-single-tags-wrapper">
						<?php echo $tags;  ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		
		<?php if($content): ?>
		<div class="lsd-single-page-section lsd-single-page-section-content">
			<h2 class="lsd-single-page-section-title"><?php _e('Description', 'listdom') ?></h2>
			<div class="lsd-single-content-wrapper">
				<?php echo $content;  ?>
			</div>
		</div>
		<?php endif; ?>

        <?php if($embeds): ?>
        <div class="lsd-single-page-section lsd-single-page-embeds"> 
            <div class="lsd-single-embeds-box">
                <?php echo $embeds; ?>
            </div>
        </div>
        <?php endif; ?>

		<?php if($attributes): ?>
		<div class="lsd-single-page-section lsd-single-page-attributes">
			<h2 class="lsd-single-page-section-title"><?php _e('Listing Details', 'listdom') ?></h2>
			<div class="lsd-single-attributes-box">
				<?php echo $attributes; ?>
			</div>
		</div>
		<?php endif; ?>
		
		<?php if($remark): ?>
		<div class="lsd-single-page-section lsd-single-page-section-remark" <?php echo lsd_schema()->scope()->type('http://schema.org/UserComments', NULL); ?> >
			<h2 class="lsd-single-page-section-title"><?php _e('Author Remark', 'listdom') ?></h2>
			<div class="lsd-single-content-wrapper" <?php echo lsd_schema()->commentText(); ?> >
				<?php echo $remark; ?>
			</div>
		</div>
		<?php endif; ?>
		
		<div class="lsd-single-page-section lsd-single-page-section-map">
			
			<div class="lsd-single-page-section-map-top">
				<?php if($locations) echo $locations; ?>
				<?php if($address) echo $address; ?>
				<?php if($map): ?>
				<h2 class="lsd-single-page-section-title"><?php _e('Map View', 'listdom') ?></h2>
				<?php endif; ?>
			</div>
			<?php if($map): ?>
			<div class="lsd-listing-googlemap">
				<?php echo $map; ?>
			</div>
			<?php endif; ?>
		</div>
		
		<?php if($share): ?>
		<div class="lsd-single-page-section lsd-single-page-section-share">
			<h2 class="lsd-single-page-section-title"><?php _e('Share Listing', 'listdom') ?></h2>
			<div class="lsd-single-share-box">
				<?php echo $share; ?>
			</div>
		</div>
		<?php endif; ?>
		
    </div>
    <div class="lsd-col-4">
		
		<?php if($owner): ?>
		<div class="lsd-single-page-section lsd-single-page-section-right">
			<h2 class="lsd-single-page-section-title"><?php _e('Author Info', 'listdom') ?></h2>
			
			<div class="lsd-single-owner-box"><?php echo $owner; ?></div>
		</div>
		<?php endif; ?>
		
		<?php if($features): ?>
		<div class="lsd-single-page-section lsd-single-page-section-right lsd-single-page-section-features">
			<h2 class="lsd-single-page-section-title"><?php _e('Features', 'listdom') ?></h2>
			<div class="lsd-single-features-wrapper">
				<?php echo $features;  ?>
			</div>
		</div>
		<?php endif; ?>

        {locallogic}
		
		<?php if($availability): ?>
		<div class="lsd-single-page-section lsd-single-page-section-right lsd-single-page-section-availability">
			<h2 class="lsd-single-page-section-title"><?php _e('Availability Time', 'listdom') ?></h2>
		
			<div class="lsd-single-availability-box"><?php echo $availability; ?></div>
		</div>
		<?php endif; ?>
		
		<?php if($contact_info): ?>
		<div class="lsd-single-page-section lsd-single-page-section-right">
			<h2 class="lsd-single-page-section-title"><?php _e('Listing Contact', 'listdom') ?></h2>
			
			<div class="lsd-single-contact-box"><?php echo $contact_info; ?></div>
		</div>
		<?php endif; ?>
		
    </div>
</div>