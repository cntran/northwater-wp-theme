<?php
/**
 * Search results.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="container-site flex-1 py-12 lg:py-20">
	<header class="mb-10">
		<h1 class="text-headline font-normal tracking-body">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Search results for "%s"', 'sdbx-theme' ), esc_html( get_search_query() ) );
			?>
		</h1>
		<div class="mt-6 max-w-xl"><?php get_search_form(); ?></div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content' );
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
