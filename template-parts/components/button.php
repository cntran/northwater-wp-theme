<?php
/**
 * Button link from an ACF link field.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type array|string $link    ACF link array or URL. Nothing is printed without one.
 *     @type string       $variant primary (default), light, forest, lake or experience.
 *     @type string       $class   Extra classes.
 *     @type string       $label   Override the link text.
 * }
 */

$sdbx_link = sdbx_normalize_link( $args['link'] ?? null );

if ( ! $sdbx_link ) {
	return;
}

$sdbx_variants = array(
	'primary'    => 'btn--primary',
	'light'      => 'btn--light',
	'forest'     => 'btn--forest',
	'lake'       => 'btn--lake',
	'experience' => 'btn--experience',
);
$sdbx_variant  = $sdbx_variants[ $args['variant'] ?? 'primary' ] ?? $sdbx_variants['primary'];
$sdbx_label    = ! empty( $args['label'] ) ? $args['label'] : $sdbx_link['title'];

if ( '' === $sdbx_label ) {
	$sdbx_label = __( 'Learn more', 'sdbx-theme' );
}
?>
<a <?php echo sdbx_link_attributes( $sdbx_link, sdbx_class_names( 'btn', $sdbx_variant, $args['class'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sdbx_link_attributes(). ?>><?php echo esc_html( $sdbx_label ); ?></a>
