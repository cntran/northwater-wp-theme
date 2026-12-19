<?php
/**
 * Flexible layout: projects.
 *
 * Heading, "View all" button and a horizontally scrolling row of project
 * cards (template-parts/components/card-scroller.php). Shows the picked
 * projects in order, or else the latest, optionally from one focus area.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields    = $args['fields'];
$sdbx_selection = array_filter( array_map( 'absint', (array) ( $sdbx_fields['selection'] ?? array() ) ) );
$sdbx_query     = array(
	'post_type'           => 'project',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( $sdbx_selection ) {
	$sdbx_query['post__in']       = $sdbx_selection;
	$sdbx_query['orderby']        = 'post__in';
	$sdbx_query['posts_per_page'] = count( $sdbx_selection );
} else {
	$sdbx_query['posts_per_page'] = max( 3, min( 12, (int) ( $sdbx_fields['count'] ?? 6 ) ) );
	$sdbx_focus_area              = (int) ( $sdbx_fields['focus_area'] ?? 0 );

	if ( $sdbx_focus_area ) {
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- one term, small post type.
		$sdbx_query['tax_query'] = array(
			array(
				'taxonomy' => 'focus_area',
				'terms'    => $sdbx_focus_area,
			),
		);
	}
}

get_template_part(
	'template-parts/components/card-scroller',
	null,
	array(
		'id'           => sdbx_section_id( $args ),
		'class'        => 'projects',
		'heading'      => $sdbx_fields['heading'] ?? '',
		'link'         => $sdbx_fields['link'] ?? null,
		'query'        => new WP_Query( $sdbx_query ),
		'card'         => 'template-parts/components/project-card',
		'list_label'   => __( 'Projects', 'sdbx-theme' ),
		'prev_label'   => __( 'Previous projects', 'sdbx-theme' ),
		'next_label'   => __( 'Next projects', 'sdbx-theme' ),
		'arrows_class' => 'top-[23vw] -translate-y-1/2 lg:top-[min(15.9vw,17.2rem)]',
	)
);
