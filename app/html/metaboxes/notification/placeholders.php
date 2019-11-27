<?php
// no direct access
defined('ABSPATH') or die();

$placeholders = LSD_Notifications::placeholders();
?>
<div class="lsd-metabox lsd-notification-placeholders-metabox">
    <div class="lsd-placeholders">
        <ul>
            <?php foreach($placeholders as $category => $items): foreach($items as $pattern => $description): ?>
            <li class="lsd-placeholder-item lsd-placeholder-<?php echo $category; ?>">
                <code>#<?php echo $pattern; ?>#</code>
                <span><?php echo $description; ?></span>
            </li>
            <?php endforeach; endforeach; ?>
        </ul>
    </div>
</div>