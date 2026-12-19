<?php
/**
 * Keep development files out of LocalWP pushes to WP Engine.
 *
 * LocalWP passes the site's .wpe-push-ignore to rsync as an exclude list.
 * This module writes the rules from config/push-ignore.txt into a managed
 * block in that file. It only ever runs on local sites and only touches
 * its own block. scripts/ensure-push-ignore.mjs does the same on
 * `npm install`, `npm run dev` and `npm run build`. See docs/deployment.md.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the managed block for a theme.
 *
 * @param string $rules_template Contents of config/push-ignore.txt.
 * @param string $theme_path     Theme path relative to the site root, e.g. 'wp-content/themes/sdbx-theme'.
 * @param string $theme_slug     Theme folder name, used in the block markers.
 * @return string Block including start and end markers, ending in a newline.
 */
function sdbx_push_ignore_block( $rules_template, $theme_path, $theme_slug ) {
	$lines = array();

	foreach ( preg_split( '/\R/', $rules_template ) as $line ) {
		$line = trim( $line );
		if ( '' === $line || str_starts_with( $line, '#' ) ) {
			continue;
		}
		$lines[] = str_replace( '{{theme_path}}', trim( $theme_path, '/' ), $line );
	}

	return '# >>> sdbx-theme:' . $theme_slug . " (managed by the theme; edit config/push-ignore.txt, not this block)\n"
		. implode( "\n", $lines ) . "\n"
		. '# <<< sdbx-theme:' . $theme_slug . "\n";
}

/**
 * Insert or replace a theme's managed block in .wpe-push-ignore contents.
 *
 * Text outside the block is preserved exactly.
 *
 * @param string $existing   Current file contents ('' if missing).
 * @param string $block      Block from sdbx_push_ignore_block().
 * @param string $theme_slug Theme folder name used in the markers.
 * @return string New file contents.
 */
function sdbx_push_ignore_merge( $existing, $block, $theme_slug ) {
	$slug = preg_quote( $theme_slug, '/' );
	// The slug must be followed by a space or the end of the line, so 'demo' never matches 'demo-two'.
	$pattern = '/^# >>> sdbx-theme:' . $slug . '(?=[ \t]|$).*?^# <<< sdbx-theme:' . $slug . '[ \t]*$\n?/ms';

	if ( preg_match( $pattern, $existing ) ) {
		return (string) preg_replace_callback(
			$pattern,
			static function () use ( $block ) {
				return $block;
			},
			$existing,
			1
		);
	}

	if ( '' === trim( $existing ) ) {
		return $block;
	}

	return rtrim( $existing, "\n" ) . "\n\n" . $block;
}

/**
 * Write the theme's block into the site's .wpe-push-ignore (local sites only).
 *
 * @return bool|null True if written or already current, false on failure,
 *                   null if skipped (not a local site).
 */
function sdbx_ensure_push_ignore() {
	if ( ! sdbx_is_local() ) {
		return null;
	}

	$rules_file = SDBX_THEME_DIR . '/config/push-ignore.txt';
	$target     = ABSPATH . '.wpe-push-ignore';

	if ( ! is_readable( $rules_file ) ) {
		return false;
	}

	// phpcs:disable WordPress.WP.AlternativeFunctions -- local-only write outside the uploads dir.
	$theme_path = ltrim( str_replace( wp_normalize_path( ABSPATH ), '', wp_normalize_path( SDBX_THEME_DIR ) ), '/' );
	$theme_slug = basename( SDBX_THEME_DIR );
	$block      = sdbx_push_ignore_block( (string) file_get_contents( $rules_file ), $theme_path, $theme_slug );
	$existing   = file_exists( $target ) ? (string) file_get_contents( $target ) : '';
	$updated    = sdbx_push_ignore_merge( $existing, $block, $theme_slug );

	if ( $updated === $existing ) {
		return true;
	}

	$ok = false !== @file_put_contents( $target, $updated ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	// phpcs:enable

	if ( ! $ok ) {
		set_transient( 'sdbx_push_ignore_failed', $target, DAY_IN_SECONDS );
	}

	return $ok;
}
add_action( 'after_switch_theme', 'sdbx_ensure_push_ignore' );
add_action( 'admin_init', 'sdbx_ensure_push_ignore' );

/**
 * Tell administrators if the file couldn't be written.
 */
function sdbx_push_ignore_notice() {
	$target = get_transient( 'sdbx_push_ignore_failed' );

	if ( ! $target || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: %s: path to .wpe-push-ignore */
				__( 'SDBX Theme could not update %s. Development files (including node_modules) may be pushed to WP Engine. Run "npm run ensure:push-ignore" or add the rules from config/push-ignore.txt by hand.', 'sdbx-theme' ),
				$target
			)
		)
	);
}
add_action( 'admin_notices', 'sdbx_push_ignore_notice' );
