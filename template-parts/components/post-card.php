<?php
/**
 * News card: image, title and "Read more". Used in the latest posts carousel.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type int|WP_Post $post    Post. Default current post.
 *     @type string      $heading Heading tag. Default h3.
 * }
 */

$sdbx_post = get_post( $args['post'] ?? null );

if ( ! $sdbx_post ) {
	return;
}

$sdbx_tag   = ( $args['heading'] ?? '' ) === 'h2' ? 'h2' : 'h3';
$sdbx_url   = get_permalink( $sdbx_post );
$sdbx_title = get_the_title( $sdbx_post );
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
	<<?php echo esc_html( $sdbx_tag ); ?> class="mt-[clamp(1.25rem,2vw,2.25rem)] text-title tracking-body">
		<a class="hover:text-primary" href="<?php echo esc_url( $sdbx_url ); ?>"><?php echo esc_html( $sdbx_title ); ?></a>
	</<?php echo esc_html( $sdbx_tag ); ?>>
	<p class="mt-4">
		<a class="text-link" href="<?php echo esc_url( $sdbx_url ); ?>">
			<?php esc_html_e( 'Read more', 'sdbx-theme' ); ?><span class="sr-only">: <?php echo esc_html( $sdbx_title ); ?></span>
		</a>
	</p>
</article>
