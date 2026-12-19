<?php
/**
 * ACF Pro integration: Local JSON, options page, API keys.
 *
 * Field groups are stored as JSON in acf-json/ and committed to git.
 * See docs/acf.md.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether ACF Pro (or ACF) is active.
 *
 * @return bool
 */
function sdbx_acf_active() {
	return function_exists( 'get_field' );
}

/**
 * Save field groups, post types and taxonomies edited in the admin to acf-json/.
 *
 * @return string
 */
function sdbx_acf_json_save_path() {
	return SDBX_THEME_DIR . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'sdbx_acf_json_save_path' );

/**
 * Load field groups from acf-json/.
 *
 * @param string[] $paths Load paths.
 * @return string[]
 */
function sdbx_acf_json_load_paths( $paths ) {
	$paths[] = SDBX_THEME_DIR . '/acf-json';
	return array_unique( $paths );
}
add_filter( 'acf/settings/load_json', 'sdbx_acf_json_load_paths' );

/**
 * Register the Site Settings options page.
 */
function sdbx_acf_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title' => __( 'Site Settings', 'sdbx-theme' ),
			'menu_title' => __( 'Site Settings', 'sdbx-theme' ),
			'menu_slug'  => 'sdbx-site-settings',
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-admin-generic',
			'position'   => 59,
			'redirect'   => false,
		)
	);
}
add_action( 'acf/init', 'sdbx_acf_options_page' );

/**
 * Google Maps key for the ACF Google Map field.
 *
 * Define SDBX_GOOGLE_MAPS_API_KEY in wp-config.php: never commit keys to the theme.
 *
 * @param array $api ACF Google API settings.
 * @return array
 */
function sdbx_acf_google_map_key( $api ) {
	if ( defined( 'SDBX_GOOGLE_MAPS_API_KEY' ) && SDBX_GOOGLE_MAPS_API_KEY ) {
		$api['key'] = SDBX_GOOGLE_MAPS_API_KEY;
	}
	return $api;
}
add_filter( 'acf/fields/google_map/api', 'sdbx_acf_google_map_key' );

/**
 * Warn administrators when ACF Pro is not active.
 */
function sdbx_acf_missing_notice() {
	if ( sdbx_acf_active() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'SDBX Theme needs Advanced Custom Fields Pro. Page sections and site settings are disabled until it is active.', 'sdbx-theme' )
	);
}
add_action( 'admin_notices', 'sdbx_acf_missing_notice' );

/**
 * Read an option from the Site Settings page.
 *
 * @param string $name     Field name.
 * @param mixed  $fallback Value when ACF is missing or the field is empty.
 * @return mixed
 */
function sdbx_option( $name, $fallback = null ) {
	if ( ! sdbx_acf_active() ) {
		return $fallback;
	}

	$value = get_field( $name, 'option' );

	return ( null === $value || '' === $value || false === $value ) ? $fallback : $value;
}
