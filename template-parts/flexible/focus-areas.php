<?php
/**
 * Flexible layout: focus_areas.
 *
 * Up to three photo panels ("The Forest", "The Lake", "The Experience").
 * Below lg they stack, with their text always visible. From lg they sit
 * side by side; hovering, focusing or tapping one expands its photo across
 * the row and shows its text and button.
 * Behaviour: resources/js/modules/focus-areas.js.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'];
$sdbx_areas  = array_values( array_filter( (array) ( $sdbx_fields['areas'] ?? array() ), static fn( $area ) => ! empty( $area['title'] ) ) );

if ( ! $sdbx_areas ) {
	return;
}

$sdbx_id      = sdbx_section_id( $args );
$sdbx_heading = trim( (string) ( $sdbx_fields['heading'] ?? '' ) );
// Complete class names so Tailwind can find them (see tailwind.config.js).
$sdbx_styles  = array(
	'forest'     => array( 'bg-forest', 'forest' ),
	'lake'       => array( 'bg-lake', 'lake' ),
	'experience' => array( 'bg-experience', 'experience' ),
);
$sdbx_columns = array( 'lg:left-0', 'lg:left-1/3', 'lg:left-2/3' );
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="focus-areas relative isolate grid overflow-hidden bg-black text-white lg:grid-cols-3" <?php echo '' !== $sdbx_heading ? 'aria-labelledby="' . esc_attr( $sdbx_id . '-title' ) . '"' : ''; ?> data-focus-areas>
	<?php if ( '' !== $sdbx_heading ) : ?>
		<h2 id="<?php echo esc_attr( $sdbx_id . '-title' ); ?>" class="sr-only"><?php echo esc_html( $sdbx_heading ); ?></h2>
	<?php endif; ?>

	<?php
	foreach ( $sdbx_areas as $sdbx_i => $sdbx_area ) :
		$sdbx_style = $sdbx_styles[ $sdbx_area['variation'] ?? 'forest' ] ?? $sdbx_styles['forest'];
		?>
		<article class="focus-area relative flex min-h-panel min-w-0 lg:static" data-focus-area>
			<div class="<?php echo esc_attr( sdbx_class_names( 'focus-area__media absolute inset-0 -z-10 lg:right-auto lg:w-1/3', $sdbx_columns[ $sdbx_i % 3 ] ) ); ?>">
				<?php
				echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
					$sdbx_area['image'] ?? 0,
					'sdbx-xl',
					array(
						'sizes' => '100vw',
						'alt'   => '',
						'class' => 'h-full w-full object-cover',
					)
				);
				?>
				<div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-black/50" aria-hidden="true"></div>
			</div>

			<div class="focus-area__content relative flex w-full flex-col justify-between gap-10 px-gutter py-[clamp(2rem,4vw,4rem)] lg:px-[clamp(1.5rem,3vw,3rem)]">
				<div class="self-start">
					<h3 class="focus-area__title transition-opacity lg:pr-10">
						<span class="block text-title font-bold uppercase tracking-heading"><?php esc_html_e( 'The', 'sdbx-theme' ); ?></span>
						<span class="focus-area__name block font-normal tracking-heading"><?php echo esc_html( $sdbx_area['title'] ); ?></span>
					</h3>
					<span class="<?php echo esc_attr( sdbx_class_names( 'focus-area__line mt-4 hidden h-[3px] lg:block', $sdbx_style[0] ) ); ?>" aria-hidden="true"></span>
				</div>
				<div class="focus-area__body max-w-[26rem] transition-opacity duration-300">
					<?php if ( ! empty( $sdbx_area['text'] ) ) : ?>
						<p class="font-semibold"><?php echo esc_html( $sdbx_area['text'] ); ?></p>
					<?php endif; ?>
					<?php
					get_template_part(
						'template-parts/components/button',
						null,
						array(
							'link'    => $sdbx_area['link'] ?? null,
							'variant' => $sdbx_style[1],
							'class'   => 'mt-8 text-caption',
							'label'   => ! empty( $sdbx_area['link']['title'] ) ? '' : __( 'Learn more', 'sdbx-theme' ),
						)
					);
					?>
				</div>
			</div>
		</article>
	<?php endforeach; ?>
</section>
