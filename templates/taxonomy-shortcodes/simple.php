<?php
// no direct access
defined('ABSPATH') or die();

$grid = (isset($this->atts['grid']) ? $this->atts['grid'] : 1);
?>
<div class="lsd-taxonomy-shortcode-wrapper lsd-taxonomy-shortcode-simple lsd-font-m lsd-columns-<?php echo $this->columns; ?>">
    <?php if(!count($this->terms)): ?>
        <?php echo $this->alert(__('No item found!', 'listdom'), 'warning'); ?>
    <?php else: ?>
        <?php $i = 1; foreach($this->terms as $term): ?>

        <?php if($i == 1): ?><div class="lsd-row"><?php endif; ?>

        <div class="lsd-col-<?php echo (12/$grid); ?>">
            <a href="<?php echo get_term_link($term->term_id); ?>">

                <span class="lsd-title"><?php echo $term->name; ?></span>
				
				<?php if(!isset($this->atts['show_count']) or (isset($this->atts['show_count']) and $this->atts['show_count'])): ?>
                    <span class="lsd-count">
                        (<?php echo $term->count; ?>)
                    </span>
                <?php endif; ?>
				
            </a>
        </div>

        <?php if($i == $grid): $i = 0; ?></div><?php endif; ?>

        <?php $i++; endforeach; ?>

        <?php if($i != 1 and $i <= $grid) echo '<div class="lsd-col-transparent lsd-col-'.(12/$grid).'"></div></div>'; ?>

    <?php endif; ?>
</div>