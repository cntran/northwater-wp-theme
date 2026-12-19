<?php
/**
 * Small, dependency-free helpers used across the theme.
 *
 * Functions here must not call WordPress template functions directly so
 * they stay easy to unit test.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the site is running locally (LocalWP sets WP_ENVIRONMENT_TYPE=local).
 *
 * @return bool
 */
function sdbx_is_local() {
	return 'local' === wp_get_environment_type();
}

/**
 * Whether the site is running in production.
 *
 * @return bool
 */
function sdbx_is_production() {
	return 'production' === wp_get_environment_type();
}

/**
 * Build a class attribute value from strings and conditional arrays.
 *
 * Example: sdbx_class_names( 'btn', array( 'btn--active' => $active ), $extra )
 *
 * @param mixed ...$args Strings, arrays of strings, or arrays of class => bool.
 * @return string Space-separated, de-duplicated class names.
 */
function sdbx_class_names( ...$args ) {
	$classes = array();

	foreach ( $args as $arg ) {
		if ( is_string( $arg ) ) {
			$classes = array_merge( $classes, preg_split( '/\s+/', $arg, -1, PREG_SPLIT_NO_EMPTY ) );
		} elseif ( is_array( $arg ) ) {
			foreach ( $arg as $key => $value ) {
				if ( is_int( $key ) ) {
					$classes = array_merge( $classes, preg_split( '/\s+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY ) );
				} elseif ( $value ) {
					$classes = array_merge( $classes, preg_split( '/\s+/', (string) $key, -1, PREG_SPLIT_NO_EMPTY ) );
				}
			}
		}
	}

	return implode( ' ', array_unique( $classes ) );
}

/**
 * Normalise an ACF link field (array) or a plain URL into a link array.
 *
 * @param array|string|null $link ACF link array, URL string or empty.
 * @return array{url:string,title:string,target:string}|null
 */
function sdbx_normalize_link( $link ) {
	if ( is_string( $link ) && '' !== $link ) {
		return array(
			'url'    => $link,
			'title'  => '',
			'target' => '',
		);
	}

	if ( ! is_array( $link ) || empty( $link['url'] ) ) {
		return null;
	}

	return array(
		'url'    => (string) $link['url'],
		'title'  => isset( $link['title'] ) ? (string) $link['title'] : '',
		'target' => isset( $link['target'] ) ? (string) $link['target'] : '',
	);
}

/**
 * URL of a file in the theme's assets folder.
 *
 * @param string $path Path relative to assets/, e.g. 'images/logo.svg'.
 * @return string
 */
function sdbx_asset_url( $path ) {
	return SDBX_THEME_URI . '/assets/' . ltrim( $path, '/' );
}
