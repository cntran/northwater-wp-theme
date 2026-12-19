<?php
/**
 * Full single post or project. Projects show their focus area instead of
 * the date and a donate button after the content (no design yet).
 *
 * @package SDBX_Theme
 */

$sdbx_is_project = 'project' === get_post_type();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'py-12 lg:py-20' ); ?>>
	<header class="container-site max-w-prose">
		<?php if ( $sdbx_is_project ) : ?>
			<?php the_terms( get_the_ID(), 'focus_area', '<p class="eyebrow">', ', ', '</p>' ); ?>
		<?php else : ?>
			<p class="eyebrow"><?php sdbx_posted_on(); ?></p>
		<?php endif; ?>
		<?php the_title( '<h1 class="mt-2 text-headline font-normal tracking-body">', '</h1>' ); ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="container-site mt-10">
			<?php
			echo sdbx_featured_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() output.
				null,
				'sdbx-xl',
				array(
					'sizes'    => 'wide',
					'class'    => 'w-full h-auto',
					'priority' => true,
				)
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="wysiwyg container-site mt-10 max-w-prose">
		<?php the_content(); ?>
		<?php wp_link_pages(); ?>
	</div>

	<?php if ( $sdbx_is_project && sdbx_project_donate_link() ) : ?>
		<p class="container-site mt-10 max-w-prose">
			<?php
			get_template_part(
				'template-parts/components/button',
				null,
				array(
					'link'  => sdbx_project_donate_link(),
					'label' => __( 'Donate now', 'sdbx-theme' ),
				)
			);
			?>
		</p>
	<?php endif; ?>
</article>
