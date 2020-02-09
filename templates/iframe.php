<?php
// no direct access
defined('ABSPATH') or die();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body>
	<?php echo $body; ?>
    <?php wp_footer(); ?>
</body>
</html>