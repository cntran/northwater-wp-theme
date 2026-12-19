<?php
/**
 * Flexible layout: stats.
 *
 * Large numbers with labels under a mountain ridge. Number colours cycle
 * through highlight, secondary and primary, as in the design.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'];
$sdbx_stats  = array_values( array_filter( (array) ( $sdbx_fields['stats'] ?? array() ), static fn( $stat ) => '' !== (string) ( $stat['value'] ?? '' ) ) );

if ( ! $sdbx_stats ) {
	return;
}

$sdbx_id      = sdbx_section_id( $args );
$sdbx_heading = trim( (string) ( $sdbx_fields['heading'] ?? '' ) );
$sdbx_colors  = array( 'text-highlight', 'text-secondary', 'text-highlight', 'text-primary' );
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="stats pb-[clamp(2rem,4vw,4rem)]" <?php echo '' !== $sdbx_heading ? 'aria-labelledby="' . esc_attr( $sdbx_id . '-title' ) . '"' : ''; ?>>
	<div class="bg-gradient-to-b from-divider/40 to-divider text-white" aria-hidden="true">
		<div class="h-[clamp(1.5rem,4vw,4rem)]"></div>
		<?php sdbx_the_icon( 'ridge', 'block h-auto w-full' ); ?>
	</div>

	<div class="container-site -mt-[clamp(4rem,12vw,13rem)] relative text-center">
		<?php if ( '' !== $sdbx_heading ) : ?>
			<h2 id="<?php echo esc_attr( $sdbx_id . '-title' ); ?>" class="eyebrow"><?php echo esc_html( $sdbx_heading ); ?></h2>
		<?php endif; ?>

		<dl class="mx-auto mt-[clamp(2.5rem,4vw,4rem)] grid max-w-[96rem] grid-cols-2 gap-x-[clamp(1.5rem,4vw,5rem)] gap-y-12 lg:grid-cols-4">
			<?php foreach ( $sdbx_stats as $sdbx_i => $sdbx_stat ) : ?>
				<div class="stat flex flex-col-reverse">
					<dt class="mt-4 text-title tracking-body"><?php echo esc_html( $sdbx_stat['label'] ?? '' ); ?></dt>
					<dd class="<?php echo esc_attr( sdbx_class_names( 'stat__value font-bold', $sdbx_colors[ $sdbx_i % 4 ] ) ); ?>"><?php echo esc_html( $sdbx_stat['value'] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
