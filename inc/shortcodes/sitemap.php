<?php
/**
 * [html_sitemap] shortcode: a cached HTML list of public content.
 *
 * Usage: [html_sitemap post_types="page,post" exclude="12,34"]
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the sitemap.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function sdbx_html_sitemap_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'post_types' => 'page,post',
			'exclude'    => '',
		),
		$atts,
		'html_sitemap'
	);

	$post_types = array_filter( array_map( 'sanitize_key', explode( ',', $atts['post_types'] ) ) );
	$exclude    = array_filter( array_map( 'absint', explode( ',', $atts['exclude'] ) ) );
	$cache_key  = 'sdbx_html_sitemap_' . md5( wp_json_encode( array( $post_types, $exclude ) ) );
	$cached     = get_transient( $cache_key );

	if ( false !== $cached ) {
		return $cached;
	}

	$out = '<nav class="html-sitemap" aria-label="' . esc_attr__( 'Sitemap', 'sdbx-theme' ) . '">';

	foreach ( $post_types as $type ) {
		$type_obj = get_post_type_object( $type );
		if ( ! $type_obj || ! $type_obj->public ) {
			continue;
		}

		if ( is_post_type_hierarchical( $type ) ) {
			$items = wp_list_pages(
				array(
					'post_type'   => $type,
					'title_li'    => '',
					'echo'        => 0,
					'exclude'     => implode( ',', $exclude ),
					'sort_column' => 'menu_order, post_title',
				)
			);
		} else {
			$items = '';
			$posts = get_posts(
				array(
					'post_type'      => $type,
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'orderby'        => 'title',
					'order'          => 'ASC',
					'post__not_in'   => $exclude, // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in
					'no_found_rows'  => true,
				)
			);
			foreach ( $posts as $p ) {
				$items .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
			}
		}

		if ( $items ) {
			$out .= '<h2>' . esc_html( $type_obj->labels->name ) . '</h2><ul>' . $items . '</ul>';
		}
	}

	$out .= '</nav>';

	set_transient( $cache_key, $out, DAY_IN_SECONDS );

	return $out;
}
add_shortcode( 'html_sitemap', 'sdbx_html_sitemap_shortcode' );

/**
 * Clear cached sitemaps when content changes.
 */
function sdbx_html_sitemap_clear_cache() {
	global $wpdb;

	$like         = $wpdb->esc_like( '_transient_sdbx_html_sitemap_' ) . '%';
	$like_timeout = $wpdb->esc_like( '_transient_timeout_sdbx_html_sitemap_' ) . '%';

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", $like, $like_timeout ) );
}
add_action( 'save_post', 'sdbx_html_sitemap_clear_cache' );
add_action( 'deleted_post', 'sdbx_html_sitemap_clear_cache' );
add_action( 'trashed_post', 'sdbx_html_sitemap_clear_cache' );
