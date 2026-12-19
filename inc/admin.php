<?php
/**
 * Admin tweaks and notices.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hide the core Custom Fields box: ACF manages post meta.
 */
function sdbx_remove_custom_fields_box() {
	foreach ( array( 'post', 'page' ) as $post_type ) {
		remove_meta_box( 'postcustom', $post_type, 'normal' );
	}
}
add_action( 'add_meta_boxes', 'sdbx_remove_custom_fields_box', 99 );

/**
 * Warn when a non-local site is serving a development build.
 *
 * `npm run dev` writes {"mode":"development"} to assets/dist/build.json;
 * `npm run build` writes "production". Run `npm run build` before pushing.
 */
function sdbx_dev_build_notice() {
	if ( sdbx_is_local() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$info = sdbx_build_info();

	if ( empty( $info ) ) {
		$message = __( 'SDBX Theme: no compiled assets found in assets/dist. Run "npm run build" locally and push again.', 'sdbx-theme' );
	} elseif ( 'production' !== ( $info['mode'] ?? '' ) ) {
		$message = __( 'SDBX Theme: this site is serving a development build (unminified CSS/JS). Run "npm run build" locally and push again.', 'sdbx-theme' );
	} else {
		return;
	}

	printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $message ) );
}
add_action( 'admin_notices', 'sdbx_dev_build_notice' );
