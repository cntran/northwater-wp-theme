<?php
/**
 * Fallback template: blog index and anything without a more specific template.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="container-site flex-1 py-12 lg:py-20">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<h1 class="mb-10 text-headline font-normal tracking-body"><?php single_post_title(); ?></h1>
	<?php endif; ?>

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
