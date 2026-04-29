<?php
/**
 * custom_theme functions include
 *
 * @package WordPress
 * @subpackage custom_theme
 * @author Webermelon
 */

// Exit if accessed directly.
defined('ABSPATH') || exit;

$includes = array(
	'/setup.php',
	'/enqueue.php',
	'/acf_theme_options.php',
	'/extras.php',
	'/tracking_scripts.php',
	'/menu.php',
	'/image_sizes.php',
	'/custom_posts.php',
	'/theme_functions.php',
);

foreach ($includes as $file) {
	require_once get_stylesheet_directory() . '/inc' . $file;
}


//

function custom_homepage_title($title)
{
	if (is_front_page()) {
		return 'Home' . ' | ' . get_bloginfo('name');
	}
	return $title;
}
add_filter('pre_get_document_title', 'custom_homepage_title');

// need other page title shoulbe the dynamic title of the page name then | the site name

function custom_dynamic_page_title($title)
{
	if (is_page() && !is_front_page()) {
		return get_the_title() . ' | ' . get_bloginfo('name');
	}
	return $title;
}
add_filter('pre_get_document_title', 'custom_dynamic_page_title');

// set the og:image to the featured image of the page or post

function custom_og_image()
{
	if (is_singular() || is_front_page()) {
		global $post;
		if (has_post_thumbnail($post->ID)) {
			$image_url = get_the_post_thumbnail_url($post->ID, 'full');
			echo '<meta property="og:image" content="' . esc_url($image_url) . '" />';
		}
	}
}
add_action('wp_head', 'custom_og_image');