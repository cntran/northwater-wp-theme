<?php
/**
 * Pure helpers for tools/seed/apply.php (unit tested in
 * tests/php/unit/SeedTest.php). No database access here.
 *
 * @package SDBX_Theme
 */

/**
 * Flatten a nested page tree into parent-first order with full paths.
 *
 * @param array    $pages   Page specs: title, slug (optional), children (optional), any other keys.
 * @param callable $slugify Turns a title into a slug (sanitize_title in WordPress).
 * @param string   $parent  Parent path.
 * @return array[] Each spec plus 'slug', 'path' and 'parent_path'; without 'children'.
 */
function sdbx_seed_flatten_pages( array $pages, callable $slugify, $parent = '' ) {
	$flat = array();

	foreach ( $pages as $page ) {
		if ( empty( $page['title'] ) ) {
			continue;
		}

		$slug     = ! empty( $page['slug'] ) ? (string) $page['slug'] : (string) $slugify( $page['title'] );
		$path     = '' === $parent ? $slug : $parent . '/' . $slug;
		$children = isset( $page['children'] ) && is_array( $page['children'] ) ? $page['children'] : array();

		unset( $page['children'] );
		$page['slug']        = $slug;
		$page['path']        = $path;
		$page['parent_path'] = $parent;
		$flat[]              = $page;

		$flat = array_merge( $flat, sdbx_seed_flatten_pages( $children, $slugify, $path ) );
	}

	return $flat;
}

/**
 * Replace references in a value, recursively.
 *
 * A string "@type:ref" (e.g. "@media:hero", "@page:about/team",
 * "@url:page:contact") is passed to $resolver( 'type', 'ref' ). Anything
 * else is returned unchanged. Use "@@" to write a literal leading "@".
 *
 * @param mixed    $value    Value from the seed file.
 * @param callable $resolver Returns the replacement for a reference.
 * @return mixed
 */
function sdbx_seed_resolve( $value, callable $resolver ) {
	if ( is_array( $value ) ) {
		foreach ( $value as $key => $item ) {
			$value[ $key ] = sdbx_seed_resolve( $item, $resolver );
		}
		return $value;
	}

	if ( ! is_string( $value ) || '' === $value || '@' !== $value[0] ) {
		return $value;
	}

	if ( 0 === strpos( $value, '@@' ) ) {
		return substr( $value, 1 );
	}

	if ( ! preg_match( '/^@([a-z_]+):(.+)$/', $value, $matches ) ) {
		return $value;
	}

	return $resolver( $matches[1], $matches[2] );
}

/**
 * Turn plain text into block editor paragraphs. Text that already
 * contains markup is returned unchanged.
 *
 * @param string $text Paragraphs separated by blank lines, or HTML.
 * @return string
 */
function sdbx_seed_blocks( $text ) {
	$text = trim( (string) $text );

	if ( '' === $text || false !== strpos( $text, '<' ) ) {
		return $text;
	}

	$paragraphs = preg_split( '/\n\s*\n/', $text );
	$blocks     = array();

	foreach ( $paragraphs as $paragraph ) {
		$blocks[] = "<!-- wp:paragraph -->\n<p>" . trim( $paragraph ) . "</p>\n<!-- /wp:paragraph -->";
	}

	return implode( "\n\n", $blocks );
}

/**
 * Whether a stored field value counts as empty (and may be filled).
 *
 * @param mixed $value Raw stored value.
 * @return bool
 */
function sdbx_seed_is_empty( $value ) {
	return null === $value || false === $value || '' === $value || array() === $value;
}
