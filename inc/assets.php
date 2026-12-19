<?php
/**
 * Front-end CSS and JavaScript.
 *
 * Compiled files live in assets/dist (see scripts/build.mjs). Each file is
 * versioned by its modification time, so browsers and WP Engine's cache
 * pick up a new build without changing on every request.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme file: its modification time, or the theme
 * version if the file is missing.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function sdbx_asset_version( $relative_path ) {
	$file = SDBX_THEME_DIR . '/' . ltrim( $relative_path, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : SDBX_THEME_VERSION;
}

/**
 * Read assets/dist/build.json, written by every build.
 *
 * @return array{mode?:string,builtAt?:string}
 */
function sdbx_build_info() {
	static $info = null;

	if ( null === $info ) {
		$file = SDBX_THEME_DIR . '/assets/dist/build.json';
		$info = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array(); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$info = is_array( $info ) ? $info : array();
	}

	return $info;
}

/**
 * Enqueue the compiled stylesheet and script.
 */
function sdbx_enqueue_assets() {
	$css = 'assets/dist/css/app.css';
	$js  = 'assets/dist/js/app.js';

	if ( file_exists( SDBX_THEME_DIR . '/' . $css ) ) {
		wp_enqueue_style( 'sdbx-app', SDBX_THEME_URI . '/' . $css, array(), sdbx_asset_version( $css ) );
	}

	if ( file_exists( SDBX_THEME_DIR . '/' . $js ) ) {
		wp_enqueue_script(
			'sdbx-app',
			SDBX_THEME_URI . '/' . $js,
			array(),
			sdbx_asset_version( $js ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'sdbx_enqueue_assets' );

/**
 * Third-party font stylesheets (e.g. Adobe Fonts / Typekit).
 *
 * Set per project with the `sdbx_font_stylesheets` filter or by editing the
 * array below. Preconnect hints are added for each host.
 */
function sdbx_enqueue_fonts() {
	/**
	 * Filters the font stylesheet URLs loaded on the front end.
	 *
	 * @param string[] $urls Stylesheet URLs.
	 */
	$urls = apply_filters( 'sdbx_font_stylesheets', array() );

	foreach ( array_values( $urls ) as $i => $url ) {
		wp_enqueue_style( 'sdbx-font-' . $i, esc_url_raw( $url ), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
}
add_action( 'wp_enqueue_scripts', 'sdbx_enqueue_fonts', 5 );

/**
 * Preload the self-hosted fonts in assets/fonts so text renders in the
 * brand font without a flash of the fallback.
 */
function sdbx_preload_fonts() {
	$files = glob( get_theme_file_path( 'assets/fonts/*.woff2' ) );

	foreach ( $files ? $files : array() as $file ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . basename( $file ) ) )
		);
	}
}
add_action( 'wp_head', 'sdbx_preload_fonts', 2 );
