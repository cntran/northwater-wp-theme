<?php
/**
 * Shown when a query has no results.
 *
 * @package SDBX_Theme
 */

?>
<section class="max-w-prose">
	<h2 class="text-title font-bold"><?php esc_html_e( 'Nothing found', 'sdbx-theme' ); ?></h2>
	<p class="mt-4">
		<?php
		if ( is_search() ) {
			esc_html_e( 'No results matched your search. Try different keywords.', 'sdbx-theme' );
		} else {
			esc_html_e( 'There is nothing here yet.', 'sdbx-theme' );
		}
		?>
	</p>
	<?php if ( is_search() ) : ?>
		<div class="mt-6"><?php get_search_form(); ?></div>
	<?php endif; ?>
</section>
