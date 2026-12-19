<?php
/**
 * Post summary used in archives, the blog index and search results.
 *
 * Placeholder markup until the post card is built from Figma
 * (docs/content-model.md).
 *
 * @package SDBX_Theme
 */

?>
<article <?php post_class(); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<?php
		echo sdbx_featured_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image().
			null,
			'sdbx-card',
			array(
				'sizes' => 'card',
				'alt'   => '',
			)
		);
		?>
	<?php endif; ?>

	<?php if ( 'post' === get_post_type() ) : ?>
		<p class="eyebrow mt-4"><?php echo esc_html( get_the_date() ); ?></p>
	<?php endif; ?>

	<h2 class="mt-2 text-title font-bold">
		<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	</h2>

	<?php if ( has_excerpt() || get_the_content() ) : ?>
		<p class="mt-2"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>
</article>
