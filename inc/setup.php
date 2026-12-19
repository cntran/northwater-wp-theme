<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function sdbx_setup() {
	load_theme_textdomain( 'sdbx-theme', SDBX_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary'             => __( 'Primary', 'sdbx-theme' ),
			'footer_what_we_do'   => __( 'Footer: column 1', 'sdbx-theme' ),
			'footer_ways_to_give' => __( 'Footer: column 2', 'sdbx-theme' ),
			'footer'              => __( 'Footer: column 3', 'sdbx-theme' ),
		)
	);

	/*
	 * Image sizes. WordPress builds srcset from every size with the same
	 * aspect ratio, so keep a width-only ladder (height 0 = no crop) plus
	 * a few cropped sizes for fixed-ratio components. See docs/images.md.
	 */
	add_image_size( 'sdbx-sm', 640, 0 );
	add_image_size( 'sdbx-md', 1024, 0 );
	add_image_size( 'sdbx-lg', 1600, 0 );
	add_image_size( 'sdbx-xl', 2400, 0 );
	add_image_size( 'sdbx-card', 800, 533, true );
	add_image_size( 'sdbx-card-2x', 1600, 1066, true );
}
add_action( 'after_setup_theme', 'sdbx_setup' );

/**
 * Content width used by oEmbeds and some core blocks.
 */
function sdbx_content_width() {
	$GLOBALS['content_width'] = 1024; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
add_action( 'after_setup_theme', 'sdbx_content_width', 0 );

/**
 * Allow srcset to include images up to the largest custom size.
 *
 * @return int
 */
function sdbx_max_srcset_width() {
	return 2400;
}
add_filter( 'max_srcset_image_width', 'sdbx_max_srcset_width' );
