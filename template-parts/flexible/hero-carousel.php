<?php
/**
 * Flexible layout: hero_carousel.
 *
 * Full-bleed photo slides with a heading, text and button. Slides change
 * only when the visitor uses the arrows or dots (no autoplay).
 * Behaviour: resources/js/modules/hero-carousel.js.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'];
$sdbx_slides = array_values( array_filter( (array) ( $sdbx_fields['slides'] ?? array() ), static fn( $slide ) => ! empty( $slide['heading'] ) ) );

if ( ! $sdbx_slides ) {
	return;
}

$sdbx_id    = sdbx_section_id( $args );
$sdbx_count = count( $sdbx_slides );
$sdbx_first = 0 === (int) $args['index'];
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="hero-carousel relative isolate bg-primary text-white" aria-roledescription="<?php esc_attr_e( 'carousel', 'sdbx-theme' ); ?>" aria-label="<?php esc_attr_e( 'Highlights', 'sdbx-theme' ); ?>" data-hero-carousel>
	<?php foreach ( $sdbx_slides as $sdbx_i => $sdbx_slide ) : ?>
		<div
			id="<?php echo esc_attr( $sdbx_id . '-slide-' . ( $sdbx_i + 1 ) ); ?>"
			class="relative flex min-h-hero items-end"
			role="group"
			aria-roledescription="<?php esc_attr_e( 'slide', 'sdbx-theme' ); ?>"
			aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: slide count. */ __( '%1$d of %2$d', 'sdbx-theme' ), $sdbx_i + 1, $sdbx_count ) ); ?>"
			<?php echo $sdbx_i > 0 ? 'hidden' : ''; ?>
			data-slide
		>
			<?php
			echo sdbx_acf_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
				$sdbx_slide['image'] ?? 0,
				'sdbx-xl',
				array(
					'sizes'    => 'full',
					'alt'      => '',
					'class'    => 'absolute inset-0 -z-10 h-full w-full object-cover',
					'priority' => $sdbx_first && 0 === $sdbx_i,
				)
			);
			?>
			<div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/50 via-black/20 to-transparent" aria-hidden="true"></div>

			<div class="container-site pb-[clamp(7.5rem,12vw,13rem)] pt-[clamp(3rem,14vw,16rem)]">
				<div class="max-w-[52rem]">
					<?php
					$sdbx_tag = ( $sdbx_first && 0 === $sdbx_i ) ? 'h1' : 'h2';
					printf( '<%1$s class="text-display font-bold uppercase tracking-display">%2$s</%1$s>', esc_html( $sdbx_tag ), esc_html( $sdbx_slide['heading'] ) );
					?>
					<?php if ( ! empty( $sdbx_slide['text'] ) ) : ?>
						<p class="mt-[clamp(1.25rem,3.5vw,4rem)] max-w-[48rem] text-title font-semibold leading-snug"><?php echo esc_html( $sdbx_slide['text'] ); ?></p>
					<?php endif; ?>
					<?php
					get_template_part(
						'template-parts/components/button',
						null,
						array(
							'link'  => $sdbx_slide['link'] ?? null,
							'class' => 'mt-[clamp(1.5rem,4vw,4rem)]',
						)
					);
					?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>

	<?php if ( $sdbx_count > 1 ) : ?>
		<div class="absolute inset-x-0 bottom-[clamp(2rem,6vw,6.5rem)] z-10">
			<div class="container-site flex items-center justify-center gap-2 text-[clamp(1rem,1.3vw,1.4rem)] md:justify-end md:gap-3">
				<button type="button" class="carousel-btn" data-prev>
					<span class="sr-only"><?php esc_html_e( 'Previous slide', 'sdbx-theme' ); ?></span>
					<?php sdbx_the_icon( 'arrow-left', 'h-[0.85em] w-auto' ); ?>
				</button>
				<?php for ( $sdbx_i = 0; $sdbx_i < $sdbx_count; $sdbx_i++ ) : ?>
					<button type="button" class="carousel-btn carousel-dot" aria-controls="<?php echo esc_attr( $sdbx_id . '-slide-' . ( $sdbx_i + 1 ) ); ?>" <?php echo 0 === $sdbx_i ? 'aria-current="true"' : ''; ?> data-dot="<?php echo esc_attr( (string) $sdbx_i ); ?>">
						<span class="sr-only"><?php echo esc_html( sprintf( /* translators: %d: slide number. */ __( 'Slide %d', 'sdbx-theme' ), $sdbx_i + 1 ) ); ?></span>
					</button>
				<?php endfor; ?>
				<button type="button" class="carousel-btn" data-next>
					<span class="sr-only"><?php esc_html_e( 'Next slide', 'sdbx-theme' ); ?></span>
					<?php sdbx_the_icon( 'arrow-right', 'h-[0.85em] w-auto' ); ?>
				</button>
			</div>
		</div>
		<p class="sr-only" aria-live="polite" data-status></p>
	<?php endif; ?>
</section>
