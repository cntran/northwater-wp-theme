<?php
/**
 * ACF Flexible Content rendering.
 *
 * Each layout in the "Page Sections" field group maps to a template part:
 * layout `media_text` renders template-parts/flexible/media-text.php.
 * See docs/acf.md for adding a layout.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turn an ACF layout name into a safe template slug.
 *
 * Only lowercase letters, digits and hyphens survive, so a layout name can
 * never point outside template-parts/flexible/.
 *
 * @param string $layout ACF layout name, e.g. 'media_text'.
 * @return string Slug, e.g. 'media-text', or '' if nothing valid remains.
 */
function sdbx_flexible_template_slug( $layout ) {
	$slug = strtolower( str_replace( '_', '-', (string) $layout ) );
	$slug = preg_replace( '/[^a-z0-9-]/', '', $slug );

	return trim( (string) $slug, '-' );
}

/**
 * Render every row of a Flexible Content field.
 *
 * Each template part receives $args:
 *   - fields: the row's sub field values, keyed by field name (formatted).
 *   - layout: the ACF layout name.
 *   - index:  0-based row position (index 0 is usually above the fold).
 *   - previous: the layout name of the row before, or '' for the first row.
 *
 * @param string   $field   Flexible Content field name.
 * @param int|null $post_id Post ID. Default current post.
 */
function sdbx_render_sections( $field = 'sections', $post_id = null ) {
	if ( ! sdbx_acf_active() || ! have_rows( $field, $post_id ) ) {
		return;
	}

	$index    = 0;
	$previous = '';

	while ( have_rows( $field, $post_id ) ) {
		the_row();

		$layout = (string) get_row_layout();
		$slug   = sdbx_flexible_template_slug( $layout );
		$part   = 'template-parts/flexible/' . $slug;

		if ( '' === $slug || ! locate_template( $part . '.php' ) ) {
			if ( ! sdbx_is_production() ) {
				// Visible in page source only; never shown to visitors.
				printf( "\n<!-- sdbx: no template for layout \"%s\" (expected %s.php) -->\n", esc_html( $layout ), esc_html( $part ) );
			}
			++$index;
			$previous = $layout;
			continue;
		}

		get_template_part(
			$part,
			null,
			array(
				'fields'   => (array) get_row( true ),
				'layout'   => $layout,
				'index'    => $index,
				'previous' => $previous,
			)
		);

		++$index;
		$previous = $layout;
	}
}

/**
 * Id attribute value for a section: the editor's anchor, or a fallback.
 *
 * @param array $args Template part args from sdbx_render_sections().
 * @return string
 */
function sdbx_section_id( $args ) {
	$anchor = $args['fields']['anchor'] ?? '';

	return '' !== $anchor ? sanitize_title( $anchor ) : 'section-' . ( (int) ( $args['index'] ?? 0 ) + 1 );
}

/**
 * Layout name of the first Flexible Content row on a page.
 *
 * The header uses it to sit transparently over a full-bleed hero.
 *
 * @param int|null $post_id Post ID. Default current post.
 * @return string Layout name, or '' when the page has no sections.
 */
function sdbx_first_section_layout( $post_id = null ) {
	if ( ! sdbx_acf_active() || ! is_singular() ) {
		return '';
	}

	$sections = get_field( 'sections', $post_id ? $post_id : get_queried_object_id(), false );

	return is_array( $sections ) && isset( $sections[0]['acf_fc_layout'] ) ? (string) $sections[0]['acf_fc_layout'] : '';
}

/**
 * Whether the page starts with a full-bleed hero (header overlays it).
 *
 * @return bool
 */
function sdbx_has_overlay_header() {
	return in_array( sdbx_first_section_layout(), array( 'hero_carousel', 'page_hero' ), true );
}
