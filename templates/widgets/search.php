<?php
// no direct access
defined('ABSPATH') or die();

$action = isset($this->instance['page']) ? get_page_link($this->instance['page']) : home_url();
$shortcode = (isset($this->instance['shortcode']) and trim($this->instance['shortcode'])) ? $this->instance['shortcode'] : '';
$hide_empty = isset($this->instance['hide_empty']) ? $this->instance['hide_empty'] : 0;
$show_count = isset($this->instance['show_count']) ? $this->instance['show_count'] : 0;

$sf = $this->LSD->get_sf();
$fields = (isset($this->instance['sf']) and is_array($this->instance['sf']) and count($this->instance['sf'])) ? $this->instance['sf'] : array();
?>
<div class="lsd-search-widget">
    <form action="<?php echo esc_url($action); ?>" class="lsd-search-widget-form">
        <div class="lsd-row">

            <?php foreach($fields as $key=>$options): if(!isset($options['status']) or (isset($options['status']) and !$options['status'])) continue; ?>
                <?php if($key == 'textsearch'): ?>
                    <div class="lsd-col-6 lsd-search-widget-form-text">
						<input type="text" name="sf-s" placeholder="<?php esc_attr_e('Insert your keyword ...', 'listdom'); ?>" value="<?php echo isset($sf['s']) ? esc_attr($sf['s']) : ''; ?>">
                    </div>
                <?php elseif($key == LSD_Base::TAX_CATEGORY): ?>
                    <div class="lsd-col-3 lsd-search-widget-form-category">
                        <?php wp_dropdown_categories(array
                        (
                            'taxonomy'=>LSD_Base::TAX_CATEGORY,
                            'name'=>'sf-category',
                            'hierarchical'=>true,
                            'show_option_none'=>__('Category', 'listdom'),
                            'option_none_value'=>'',
                            'selected'=>(isset($sf[LSD_Base::TAX_CATEGORY]) ? $sf[LSD_Base::TAX_CATEGORY] : ''),
                            'orderby'=>'name',
                            'order'=>'ASC',
                            'hide_empty'=>$hide_empty,
                            'show_count'=>$show_count,
                        )); ?>
                    </div>
                <?php elseif($key == LSD_Base::TAX_LOCATION): ?>
                    <div class="lsd-col-3 lsd-search-widget-form-location">
                        <?php wp_dropdown_categories(array
                        (
                            'taxonomy'=>LSD_Base::TAX_LOCATION,
                            'name'=>'sf-location',
                            'hierarchical'=>true,
                            'show_option_none'=>__('Location', 'listdom'),
                            'option_none_value'=>'',
                            'selected'=>(isset($sf[LSD_Base::TAX_LOCATION]) ? $sf[LSD_Base::TAX_LOCATION] : ''),
                            'orderby'=>'name',
                            'order'=>'ASC',
                            'hide_empty'=>$hide_empty,
                            'show_count'=>$show_count,
                        )); ?>
                    </div>
                <?php elseif($key == LSD_Base::TAX_TAG): ?>
                    <div class="lsd-col-3 lsd-search-widget-form-tag">
                        <?php wp_dropdown_categories(array
                        (
                            'taxonomy'=>LSD_Base::TAX_TAG,
                            'name'=>'sf-tag',
                            'hierarchical'=>true,
                            'show_option_none'=>__('Tag', 'listdom'),
                            'option_none_value'=>'',
                            'selected'=>(isset($sf[LSD_Base::TAX_TAG]) ? $sf[LSD_Base::TAX_TAG] : ''),
                            'orderby'=>'name',
                            'order'=>'ASC',
                            'hide_empty'=>$hide_empty,
                            'show_count'=>$show_count,
                        )); ?>
                    </div>
                <?php elseif($key == LSD_Base::TAX_FEATURE): ?>
                    <div class="lsd-col-3 lsd-search-widget-form-feature">
                        <?php wp_dropdown_categories(array
                        (
                            'taxonomy'=>LSD_Base::TAX_FEATURE,
                            'name'=>'sf-feature',
                            'hierarchical'=>true,
                            'show_option_none'=>__('Feature', 'listdom'),
                            'option_none_value'=>'',
                            'selected'=>(isset($sf[LSD_Base::TAX_FEATURE]) ? $sf[LSD_Base::TAX_FEATURE] : ''),
                            'orderby'=>'name',
                            'order'=>'ASC',
                            'hide_empty'=>$hide_empty,
                            'show_count'=>$show_count,
                        )); ?>
                    </div>
                <?php elseif($key == LSD_Base::TAX_LABEL): ?>
                    <div class="lsd-col-3 lsd-search-widget-form-label">
                        <?php wp_dropdown_categories(array
                        (
                            'taxonomy'=>LSD_Base::TAX_LABEL,
                            'name'=>'sf-label',
                            'hierarchical'=>true,
                            'show_option_none'=>__('Label', 'listdom'),
                            'option_none_value'=>'',
                            'selected'=>(isset($sf[LSD_Base::TAX_LABEL]) ? $sf[LSD_Base::TAX_LABEL] : ''),
                            'orderby'=>'name',
                            'order'=>'ASC',
                            'hide_empty'=>$hide_empty,
                            'show_count'=>$show_count,
                        )); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

            <div class="lsd-col-3 lsd-search-widget-form-submit">
                <input type="hidden" name="sf-shortcode" value="<?php echo esc_attr($shortcode); ?>">
                <button type="submit" class="lsd-form-submit lsd-color-m-brd lsd-color-m-txt"><?php _e('Search', 'listdom'); ?></button>
            </div>
        </div>
    </form>
</div>