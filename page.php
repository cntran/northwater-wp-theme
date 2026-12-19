<?php
/**
 * Default page template.
 *
 * Pages with flexible sections use page-templates/flexible.php instead.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="flex-1">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/content/content', 'page' );
	endwhile;
	?>
</main>
<?php
get_footer();
