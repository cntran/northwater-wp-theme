<?php
/**
 * Template Name: Flexible Sections
 *
 * Builds the page from the ACF "Page Sections" Flexible Content field.
 * Each layout renders template-parts/flexible/{layout}.php.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="flex-1">
	<?php
	while ( have_posts() ) :
		the_post();

		if ( sdbx_acf_active() && have_rows( 'sections' ) ) {
			sdbx_render_sections( 'sections' );
		} else {
			// No sections yet: fall back to the editor content so the page is never blank.
			get_template_part( 'template-parts/content/content', 'page' );
		}
	endwhile;
	?>
</main>
<?php
get_footer();
