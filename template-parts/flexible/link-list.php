<?php
/**
 * Flexible layout: link_list.
 *
 * Image left, heading and a list of large links right. A link with its own
 * image shows it in place of the main image while hovered or focused.
 * Behaviour: resources/js/modules/link-list.js.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields = $args['fields'];
$sdbx_items  = array();

foreach ( (array) ( $sdbx_fields['items'] ?? array() ) as $sdbx_item ) {
	$sdbx_link = sdbx_normalize_link( $sdbx_item['link'] ?? null );
	if ( $sdbx_link && '' !== $sdbx_link['title'] ) {
		$sdbx_items[] = array(
			'link'  => $sdbx_link,
			'image' => (int) ( $sdbx_item['image'] ?? 0 ),
		);
	}
}

if ( ! $sdbx_items ) {
	return;
}

$sdbx_id      = sdbx_section_id( $args );
$sdbx_heading = trim( (string) ( $sdbx_fields['heading'] ?? '' ) );
$sdbx_image   = array(
	'sizes' => 'split',
	'alt'   => '',
	'class' => 'absolute inset-0 h-full w-full object-cover transition-opacity duration-500',
);
?>
<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="link-list py-section" <?php echo '' !== $sdbx_heading ? 'aria-labelledby="' . esc_attr( $sdbx_id . '-title' ) . '"' : ''; ?> data-link-list>
	<div class="grid lg:grid-cols-2 lg:items-center">
		<div class="relative mr-gutter aspect-[4/3] overflow-hidden lg:mr-0 lg:aspect-[764/686]">
			<?php echo sdbx_image( (int) ( $sdbx_fields['image'] ?? 0 ), 'sdbx-lg', $sdbx_image ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
			<?php foreach ( $sdbx_items as $sdbx_i => $sdbx_item ) : ?>
				<?php if ( $sdbx_item['image'] ) : ?>
					<?php
					echo sdbx_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
						$sdbx_item['image'],
						'sdbx-lg',
						array_merge(
							$sdbx_image,
							array(
								'class' => $sdbx_image['class'] . ' opacity-0',
								'attr'  => array( 'data-link-image' => (string) $sdbx_i ),
							)
						)
					);
					?>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<div class="container-site pt-10 lg:mx-0 lg:max-w-[46rem] lg:px-[clamp(2rem,4vw,4rem)] lg:pt-0">
			<?php if ( '' !== $sdbx_heading ) : ?>
				<h2 id="<?php echo esc_attr( $sdbx_id . '-title' ); ?>" class="eyebrow"><?php echo esc_html( $sdbx_heading ); ?></h2>
			<?php endif; ?>
			<ul class="mt-[clamp(1rem,3vw,3rem)]">
				<?php foreach ( $sdbx_items as $sdbx_i => $sdbx_item ) : ?>
					<li class="border-b-5 border-divider">
						<a <?php echo sdbx_link_attributes( $sdbx_item['link'], 'block py-[clamp(1.25rem,2.4vw,2.6rem)] text-title tracking-body transition-colors hover:text-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sdbx_link_attributes(). ?> data-link-item="<?php echo esc_attr( (string) $sdbx_i ); ?>"><?php echo esc_html( $sdbx_item['link']['title'] ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
