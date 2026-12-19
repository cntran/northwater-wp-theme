<?php
/**
 * Single post template.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="flex-1">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content/content', 'single' );

		if ( comments_open() || get_comments_number() ) {
			echo '<div class="container-site max-w-prose pb-16">';
			comments_template();
			echo '</div>';
		}
	endwhile;
	?>
</main>
<?php
get_footer();
