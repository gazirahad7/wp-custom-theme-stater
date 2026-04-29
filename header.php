<?php
/**
 * Header
 *
 * @package WordPress
 * @subpackage custom_theme
 * @author Webermelon
 */
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="<?php bloginfo('charset') ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
	<meta http-equiv="x-ua-compatible" content="ie=edge" />
	<meta name="author" content="Webermelon" />

	<?php wp_head() ?>

	<!-- FAVICONS  -->

	<!-- END FAVICONS -->

</head>

<body <?php body_class() ?>>
	<?php do_action('wp_body_open'); ?>

	<header class="site-header">
		<h1>Header</h1>
	</header>