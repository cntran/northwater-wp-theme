<?php
/**
 * Flexible layout: page_hero.
 *
 * Full-width photo with a mountain-ridge bottom edge: the page heading on
 * the left, an intro on the right. Use it as the first section: the header
 * then overlays it (sdbx_has_overlay_header()) and the heading is the h1.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields   = $args['fields'];
$sdbx_post_id  = get_queried_object_id();
$sdbx_heading  = trim( (string) ( $sdbx_fields['heading'] ?? '' ) );
$sdbx_text     = trim( (string) ( $sdbx_fields['text'] ?? '' ) );
$sdbx_image_id = (int) ( $sdbx_fields['image'] ?? 0 );
$sdbx_first    = 0 === (int) ( $args['index'] ?? 0 );
$sdbx_tag      = $sdbx_first ? 'h1' : 'h2';

if ( '' === $sdbx_heading ) {
	$sdbx_heading = get_the_title( $sdbx_post_id );
}

if ( ! $sdbx_image_id ) {
	$sdbx_image_id = (int) get_post_thumbnail_id( $sdbx_post_id );
}
?>
<section id="<?php echo esc_attr( sdbx_section_id( $args ) ); ?>" class="page-hero relative isolate overflow-hidden bg-primary text-white">
	<?php if ( $sdbx_image_id ) : ?>
		<?php
		echo sdbx_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
			$sdbx_image_id,
			'sdbx-xl',
			array(
				'sizes'    => 'full',
				'alt'      => '',
				'class'    => 'absolute inset-0 -z-20 h-full w-full object-cover',
				'priority' => $sdbx_first,
			)
		);
		?>
		<div class="absolute inset-0 -z-10 bg-gradient-to-b from-black/50 via-black/20 to-transparent" aria-hidden="true"></div>
	<?php endif; ?>

	<div class="container-site grid gap-6 pb-[clamp(5rem,12vw,13rem)] pt-[clamp(3.5rem,15vw,16.25rem)] lg:grid-cols-[minmax(0,1fr)_minmax(0,1.75fr)] lg:items-center lg:gap-12">
		<<?php echo esc_html( $sdbx_tag ); ?> class="eyebrow lg:text-center"><?php echo esc_html( $sdbx_heading ); ?></<?php echo esc_html( $sdbx_tag ); ?>>
		<?php if ( '' !== $sdbx_text ) : ?>
			<p class="max-w-[61rem] text-title tracking-body"><?php echo esc_html( $sdbx_text ); ?></p>
		<?php endif; ?>
	</div>

	<?php // Only the ridge's top edge shows: the rest of the shape is below the section. ?>
	<?php sdbx_the_icon( 'ridge', 'absolute inset-x-0 -bottom-px block h-auto w-full translate-y-[85%] text-white' ); ?>
</section>
