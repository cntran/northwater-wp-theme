<?php
/**
 * Remove unneeded output from wp_head and the front end.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Strip head tags and emoji scripts the theme doesn't use.
 */
function sdbx_cleanup_head() {
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );

	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'sdbx_cleanup_head' );

/**
 * Don't output the WordPress version in feeds.
 */
add_filter( 'the_generator', '__return_empty_string' );
