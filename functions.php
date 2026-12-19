<?php
/**
 * Theme bootstrap.
 *
 * Keep this file small: it only defines constants and loads the modules in
 * inc/. Add new functionality as a new file in inc/ and list it below.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

define( 'SDBX_THEME_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'SDBX_THEME_DIR', get_template_directory() );
define( 'SDBX_THEME_URI', get_template_directory_uri() );

$sdbx_modules = array(
	'helpers',
	'setup',
	'assets',
	'images',
	'icons',
	'navigation',
	'projects',
	'template-tags',
	'acf',
	'flexible-content',
	'cleanup',
	'admin',
	'push-ignore',
	'shortcodes/sitemap',
);

foreach ( $sdbx_modules as $sdbx_module ) {
	require_once SDBX_THEME_DIR . '/inc/' . $sdbx_module . '.php';
}

unset( $sdbx_modules, $sdbx_module );
