<?php
/**
 * Primary navigation markup.
 *
 * Adds a disclosure button after each top-level primary menu item that has
 * children, so dropdowns open by keyboard and touch as well as hover.
 * Behaviour: resources/js/modules/nav.js.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Append a submenu toggle button to top-level parent items in the primary menu.
 *
 * @param string   $item_output Item HTML.
 * @param WP_Post  $item        Menu item.
 * @param int      $depth       Depth, 0 for top level.
 * @param stdClass $args        wp_nav_menu() arguments.
 * @return string
 */
function sdbx_primary_menu_toggle( $item_output, $item, $depth, $args ) {
	$is_primary = isset( $args->theme_location ) && 'primary' === $args->theme_location;
	$has_kids   = in_array( 'menu-item-has-children', (array) $item->classes, true );

	if ( ! $is_primary || 0 !== (int) $depth || ! $has_kids ) {
		return $item_output;
	}

	$submenu_id = 'submenu-' . (int) $item->ID;

	return $item_output . sprintf(
		'<button type="button" class="submenu-toggle" aria-expanded="false" aria-controls="%1$s" data-submenu-toggle><span class="sr-only">%2$s</span>%3$s</button>',
		esc_attr( $submenu_id ),
		/* translators: %s: menu item title. */
		esc_html( sprintf( __( '%s submenu', 'sdbx-theme' ), wp_strip_all_tags( $item->title ) ) ),
		wp_kses( sdbx_icon( 'chevron-down' ), sdbx_icon_kses() )
	);
}
add_filter( 'walker_nav_menu_start_el', 'sdbx_primary_menu_toggle', 10, 4 );

/**
 * Add an id to the first <ul class="sub-menu"> after each toggle button.
 *
 * WordPress has no filter for submenu attributes, so the ids are added to
 * the finished menu HTML.
 *
 * @param string   $nav_menu Menu HTML.
 * @param stdClass $args     wp_nav_menu() arguments.
 * @return string
 */
function sdbx_primary_submenu_ids( $nav_menu, $args ) {
	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $nav_menu;
	}

	return (string) preg_replace(
		'/(aria-controls="(submenu-\d+)"[^>]*>.*?<\/button>\s*)<ul class="sub-menu"/s',
		'$1<ul id="$2" class="sub-menu"',
		$nav_menu
	);
}
add_filter( 'wp_nav_menu', 'sdbx_primary_submenu_ids', 10, 2 );
