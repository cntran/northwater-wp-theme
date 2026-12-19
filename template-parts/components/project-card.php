<?php
/**
 * Project card: image, title, "View project" and "Donate now". Used in the
 * projects carousel. The "View project" underline takes the colour of the
 * project's focus area.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type int|WP_Post $post    Project. Default current post.
 *     @type string      $heading Heading tag. Default h3.
 * }
 */

$sdbx_post = get_post( $args['post'] ?? null );

if ( ! $sdbx_post ) {
	return;
}

$sdbx_tag     = ( $args['heading'] ?? '' ) === 'h2' ? 'h2' : 'h3';
$sdbx_url     = get_permalink( $sdbx_post );
$sdbx_title   = get_the_title( $sdbx_post );
$sdbx_donate  = sdbx_project_donate_link( $sdbx_post );
$sdbx_borders = array(
	'forest'     => 'border-forest',
	'lake'       => 'border-lake',
	'experience' => 'border-experience',
);
$sdbx_border  = $sdbx_borders[ sdbx_project_variant( $sdbx_post ) ] ?? '';
?>
<article class="flex h-full flex-col">
	<a class="block overflow-hidden bg-divider" href="<?php echo esc_url( $sdbx_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		echo sdbx_featured_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
			$sdbx_post,
			'sdbx-card',
			array(
				'sizes' => 'card',
				'alt'   => '',
				'class' => 'aspect-card w-full object-cover transition-transform duration-500 hover:scale-105',
			)
		);
		?>
	</a>
	<<?php echo esc_html( $sdbx_tag ); ?> class="mt-[clamp(1.25rem,2vw,2.25rem)] text-title font-semibold tracking-body">
		<a class="hover:text-primary" href="<?php echo esc_url( $sdbx_url ); ?>"><?php echo esc_html( $sdbx_title ); ?></a>
	</<?php echo esc_html( $sdbx_tag ); ?>>
	<p class="mt-4 flex flex-wrap gap-x-[clamp(1rem,1.5vw,1.75rem)] gap-y-3">
		<a class="<?php echo esc_attr( sdbx_class_names( 'text-link', $sdbx_border ) ); ?>" href="<?php echo esc_url( $sdbx_url ); ?>">
			<?php esc_html_e( 'View project', 'sdbx-theme' ); ?><span class="sr-only">: <?php echo esc_html( $sdbx_title ); ?></span>
		</a>
		<?php if ( $sdbx_donate ) : ?>
			<a <?php echo sdbx_link_attributes( $sdbx_donate, 'text-link border-highlight' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sdbx_link_attributes(). ?>>
				<?php esc_html_e( 'Donate now', 'sdbx-theme' ); ?><span class="sr-only">: <?php echo esc_html( $sdbx_title ); ?></span>
			</a>
		<?php endif; ?>
	</p>
</article>
