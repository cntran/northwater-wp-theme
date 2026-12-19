<?php
/**
 * Flexible layout: latest_posts.
 *
 * Heading, "View all" button and a horizontally scrolling row of the
 * latest posts (template-parts/components/card-scroller.php).
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'];

get_template_part(
	'template-parts/components/card-scroller',
	null,
	array(
		'id'         => sdbx_section_id( $args ),
		'class'      => 'latest-posts',
		'heading'    => $sdbx_fields['heading'] ?? '',
		'link'       => $sdbx_fields['link'] ?? null,
		'query'      => new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => max( 3, min( 12, (int) ( $sdbx_fields['count'] ?? 6 ) ) ),
				'cat'                 => (int) ( $sdbx_fields['category'] ?? 0 ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		),
		'card'       => 'template-parts/components/post-card',
		'list_label' => __( 'Latest news', 'sdbx-theme' ),
		'prev_label' => __( 'Previous posts', 'sdbx-theme' ),
		'next_label' => __( 'Next posts', 'sdbx-theme' ),
	)
);
