<?php
/**
 * Standard page content from the editor (Figma "Default" template).
 *
 * Title, featured image and content in a single centred column.
 *
 * @package SDBX_Theme
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'container-site py-[clamp(2.5rem,4vw,4rem)] pb-section' ); ?>>
	<div class="mx-auto max-w-prose">
		<?php the_title( '<h1 class="text-headline font-normal tracking-body">', '</h1>' ); ?>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="mt-[clamp(1.5rem,3vw,3rem)]">
				<?php
				echo sdbx_featured_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
					null,
					'sdbx-lg',
					array(
						'sizes'    => 'prose',
						'class'    => 'w-full',
						'priority' => true,
					)
				);
				?>
			</figure>
		<?php endif; ?>

		<div class="wysiwyg mt-[clamp(2rem,4vw,4rem)] text-caption">
			<?php the_content(); ?>
			<?php wp_link_pages(); ?>
		</div>
	</div>
</article>
