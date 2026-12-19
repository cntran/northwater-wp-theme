<?php
/**
 * Heading, optional button and a horizontally scrolling row of cards.
 * Arrows scroll one card at a time; the row also scrolls by swipe,
 * trackpad and keyboard. Used by the latest_posts and projects layouts.
 * Behaviour: resources/js/modules/scroller.js.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type string   $id           Section ID.
 *     @type string   $class        Extra section classes.
 *     @type string   $heading      Heading text (h2). Optional.
 *     @type mixed    $link         ACF link for the button. Optional.
 *     @type WP_Query $query        Posts to show.
 *     @type string   $card         Card template part, e.g. template-parts/components/post-card.
 *     @type string   $list_label   Accessible name of the row when there is no heading.
 *     @type string   $prev_label   Previous button text.
 *     @type string   $next_label   Next button text.
 *     @type string   $arrows_class Vertical position of the arrows (centre on the images).
 * }
 */

$sdbx_query = $args['query'] ?? null;

if ( ! $sdbx_query instanceof WP_Query || ! $sdbx_query->have_posts() ) {
	return;
}

$sdbx_id      = (string) $args['id'];
$sdbx_heading = trim( (string) ( $args['heading'] ?? '' ) );
$sdbx_track   = $sdbx_id . '-track';
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="<?php echo esc_attr( sdbx_class_names( 'pb-section', $args['class'] ?? '' ) ); ?>" <?php echo '' !== $sdbx_heading ? 'aria-labelledby="' . esc_attr( $sdbx_id . '-title' ) . '"' : ''; ?> data-scroller>
	<div class="container-site flex flex-wrap items-center justify-between gap-6">
		<?php if ( '' !== $sdbx_heading ) : ?>
			<h2 id="<?php echo esc_attr( $sdbx_id . '-title' ); ?>" class="eyebrow"><?php echo esc_html( $sdbx_heading ); ?></h2>
		<?php endif; ?>
		<?php
		get_template_part(
			'template-parts/components/button',
			null,
			array(
				'link'  => $args['link'] ?? null,
				'class' => 'text-caption',
			)
		);
		?>
	</div>

	<div class="relative mt-[clamp(1.5rem,3vw,3rem)]">
		<ul id="<?php echo esc_attr( $sdbx_track ); ?>" class="flex snap-x snap-mandatory gap-[clamp(0.75rem,1vw,1rem)] overflow-x-auto scroll-px-gutter px-gutter pb-4 [scrollbar-width:none]" data-scroller-track tabindex="0" aria-label="<?php echo esc_attr( '' !== $sdbx_heading ? $sdbx_heading : (string) ( $args['list_label'] ?? '' ) ); ?>">
			<?php
			while ( $sdbx_query->have_posts() ) :
				$sdbx_query->the_post();
				?>
				<li class="relative w-[80%] shrink-0 snap-start sm:w-[45%] lg:w-[31.5%]">
					<?php get_template_part( (string) $args['card'], null, array( 'post' => get_the_ID() ) ); ?>
				</li>
			<?php endwhile; ?>
		</ul>
		<?php wp_reset_postdata(); ?>

		<div class="<?php echo esc_attr( sdbx_class_names( 'pointer-events-none absolute inset-x-0 hidden justify-between px-2 text-[clamp(1rem,1.3vw,1.4rem)] md:flex', $args['arrows_class'] ?? 'top-[clamp(5rem,9vw,9.5rem)]' ) ); ?>">
			<button type="button" class="carousel-btn pointer-events-auto" data-scroller-prev aria-controls="<?php echo esc_attr( $sdbx_track ); ?>" disabled>
				<span class="sr-only"><?php echo esc_html( (string) ( $args['prev_label'] ?? __( 'Previous', 'sdbx-theme' ) ) ); ?></span>
				<?php sdbx_the_icon( 'arrow-left', 'h-[0.85em] w-auto' ); ?>
			</button>
			<button type="button" class="carousel-btn pointer-events-auto" data-scroller-next aria-controls="<?php echo esc_attr( $sdbx_track ); ?>">
				<span class="sr-only"><?php echo esc_html( (string) ( $args['next_label'] ?? __( 'Next', 'sdbx-theme' ) ) ); ?></span>
				<?php sdbx_the_icon( 'arrow-right', 'h-[0.85em] w-auto' ); ?>
			</button>
		</div>
	</div>
</section>
