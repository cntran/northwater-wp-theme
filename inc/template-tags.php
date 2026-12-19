<?php
/**
 * Template output helpers.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render a template part and return the HTML instead of printing it.
 *
 * @param string $slug Template part slug, e.g. 'template-parts/components/button'.
 * @param array  $args Arguments passed to the part as $args.
 * @return string
 */
function sdbx_get_part( $slug, $args = array() ) {
	ob_start();
	get_template_part( $slug, null, $args );
	return (string) ob_get_clean();
}

/**
 * Attributes for an <a> built from a link array, including rel for new tabs.
 *
 * @param array{url:string,target:string} $link       Normalised link (see sdbx_normalize_link()).
 * @param string                          $class_name Class attribute.
 * @return string Escaped attribute string.
 */
function sdbx_link_attributes( $link, $class_name = '' ) {
	$attrs = sprintf( 'href="%s"', esc_url( $link['url'] ) );

	if ( '' !== $class_name ) {
		$attrs .= sprintf( ' class="%s"', esc_attr( $class_name ) );
	}

	if ( '_blank' === $link['target'] ) {
		$attrs .= ' target="_blank" rel="noopener noreferrer"';
	}

	return $attrs;
}

/**
 * Print the post date in a <time> element.
 */
function sdbx_posted_on() {
	printf(
		'<time datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Print pagination for archive and search templates.
 */
function sdbx_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => __( 'Previous', 'sdbx-theme' ),
			'next_text' => __( 'Next', 'sdbx-theme' ),
			'class'     => 'sdbx-pagination',
		)
	);
}
