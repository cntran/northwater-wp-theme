<?php
/**
 * Inline SVG icons from assets/images/icons/.
 *
 * Icons use `currentColor`, so their colour comes from a text colour token
 * on the icon or its parent (e.g. `text-accent`). Icons are decorative
 * (`aria-hidden`); give the surrounding link or button an accessible name.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Markup for an icon.
 *
 * @param string $name       File name without `.svg`, e.g. 'arrow-right'.
 * @param string $class_name Class attribute for the <svg>.
 * @return string SVG markup, or '' if the icon doesn't exist.
 */
function sdbx_icon( $name, $class_name = '' ) {
	static $cache = array();

	$name = sanitize_file_name( (string) $name );

	if ( ! isset( $cache[ $name ] ) ) {
		$file           = SDBX_THEME_DIR . '/assets/images/icons/' . $name . '.svg';
		$cache[ $name ] = is_readable( $file ) ? trim( (string) file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	}

	$svg = $cache[ $name ];

	if ( '' === $svg || '' === $class_name ) {
		return $svg;
	}

	return (string) preg_replace( '/<svg\b/', '<svg class="' . esc_attr( $class_name ) . '"', $svg, 1 );
}

/**
 * Allowed tags and attributes for icon markup passed through wp_kses().
 *
 * @return array
 */
function sdbx_icon_kses() {
	$shape = array(
		'd'                 => true,
		'fill'              => true,
		'fill-rule'         => true,
		'clip-rule'         => true,
		'stroke'            => true,
		'stroke-width'      => true,
		'stroke-linecap'    => true,
		'stroke-linejoin'   => true,
		'stroke-miterlimit' => true,
		'transform'         => true,
		'opacity'           => true,
	);

	return array(
		'svg'    => array(
			'class'       => true,
			'width'       => true,
			'height'      => true,
			'viewbox'     => true,
			'fill'        => true,
			'xmlns'       => true,
			'aria-hidden' => true,
			'focusable'   => true,
		),
		'g'      => array( 'transform' => true ),
		'path'   => $shape,
		'rect'   => array_merge(
			$shape,
			array(
				'x'      => true,
				'y'      => true,
				'width'  => true,
				'height' => true,
				'rx'     => true,
			)
		),
		'circle' => array_merge(
			$shape,
			array(
				'cx' => true,
				'cy' => true,
				'r'  => true,
			)
		),
	);
}

/**
 * Print an icon.
 *
 * @param string $name       See sdbx_icon().
 * @param string $class_name See sdbx_icon().
 */
function sdbx_the_icon( $name, $class_name = '' ) {
	echo wp_kses( sdbx_icon( $name, $class_name ), sdbx_icon_kses() );
}
