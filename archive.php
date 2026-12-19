<?php
/**
 * Archive template: categories, tags, dates, authors, post type archives.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="container-site flex-1 py-12 lg:py-20">
	<header class="mb-10">
		<?php the_archive_title( '<h1 class="text-headline font-normal tracking-body">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="wysiwyg mt-4 max-w-prose">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content', get_post_type() );
			endwhile;
			?>
		</div>
		<?php sdbx_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
