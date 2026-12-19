<?php
/**
 * Projects: the `project` post type and its `focus_area` taxonomy.
 *
 * A project is a fundraising project ("Projects that need your support").
 * Native fields: title, editor, excerpt, featured image. ACF adds a donate
 * link (acf-json/group_sdbx_project.json). Focus area terms whose slug is
 * forest, lake or experience pick the matching accent colour.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the post type and taxonomy.
 */
function sdbx_register_projects() {
	register_post_type(
		'project',
		array(
			'labels'        => array(
				'name'               => __( 'Projects', 'sdbx-theme' ),
				'singular_name'      => __( 'Project', 'sdbx-theme' ),
				'add_new_item'       => __( 'Add New Project', 'sdbx-theme' ),
				'edit_item'          => __( 'Edit Project', 'sdbx-theme' ),
				'new_item'           => __( 'New Project', 'sdbx-theme' ),
				'view_item'          => __( 'View Project', 'sdbx-theme' ),
				'view_items'         => __( 'View Projects', 'sdbx-theme' ),
				'search_items'       => __( 'Search Projects', 'sdbx-theme' ),
				'not_found'          => __( 'No projects found.', 'sdbx-theme' ),
				'not_found_in_trash' => __( 'No projects found in Trash.', 'sdbx-theme' ),
				'all_items'          => __( 'All Projects', 'sdbx-theme' ),
				'archives'           => __( 'Projects', 'sdbx-theme' ),
			),
			'public'        => true,
			'has_archive'   => 'projects',
			'rewrite'       => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_position' => 21,
			'menu_icon'     => 'dashicons-location-alt',
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		'focus_area',
		array( 'project' ),
		array(
			'labels'            => array(
				'name'          => __( 'Focus Areas', 'sdbx-theme' ),
				'singular_name' => __( 'Focus Area', 'sdbx-theme' ),
				'all_items'     => __( 'All Focus Areas', 'sdbx-theme' ),
				'edit_item'     => __( 'Edit Focus Area', 'sdbx-theme' ),
				'add_new_item'  => __( 'Add New Focus Area', 'sdbx-theme' ),
				'search_items'  => __( 'Search Focus Areas', 'sdbx-theme' ),
				'not_found'     => __( 'No focus areas found.', 'sdbx-theme' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'focus-area',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'sdbx_register_projects' );

/**
 * Refresh permalinks when the theme is switched on, so /projects/ works.
 */
function sdbx_projects_flush_rewrites() {
	sdbx_register_projects();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'sdbx_projects_flush_rewrites' );

/**
 * Accent colour for a project: its first focus area that has one.
 *
 * @param int|WP_Post|null $post Project. Default current post.
 * @return string forest, lake, experience or '' (none).
 */
function sdbx_project_variant( $post = null ) {
	$terms = get_the_terms( $post, 'focus_area' );

	if ( ! is_array( $terms ) ) {
		return '';
	}

	foreach ( $terms as $term ) {
		if ( in_array( $term->slug, array( 'forest', 'lake', 'experience' ), true ) ) {
			return $term->slug;
		}
	}

	return '';
}

/**
 * The project's donate link, falling back to the header button
 * (Site Settings → Header → Button).
 *
 * @param int|WP_Post|null $post Project. Default current post.
 * @return array|null Normalised link (see sdbx_normalize_link()), or null.
 */
function sdbx_project_donate_link( $post = null ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return null;
	}

	$link = sdbx_acf_active() ? sdbx_normalize_link( get_field( 'donate_link', $post->ID ) ) : null;

	if ( ! $link ) {
		$link = sdbx_normalize_link( sdbx_option( 'header_cta' ) );
	}

	return $link;
}

/**
 * Title the projects list and focus area pages "Projects" and "Lake",
 * not "Archives: Projects" and "Focus Area: Lake".
 *
 * @param string $prefix Archive title prefix.
 * @return string
 */
function sdbx_projects_archive_title_prefix( $prefix ) {
	return is_post_type_archive( 'project' ) || is_tax( 'focus_area' ) ? '' : $prefix;
}
add_filter( 'get_the_archive_title_prefix', 'sdbx_projects_archive_title_prefix' );
