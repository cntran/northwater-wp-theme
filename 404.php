<?php
/**
 * Page not found.
 *
 * @package SDBX_Theme
 */

get_header();
?>
<main id="main" class="container-site flex-1 py-20 lg:py-32">
	<div class="max-w-prose">
		<p class="eyebrow"><?php esc_html_e( 'Error 404', 'sdbx-theme' ); ?></p>
		<h1 class="mt-2 text-headline font-normal tracking-body"><?php esc_html_e( 'Page not found', 'sdbx-theme' ); ?></h1>
		<p class="mt-6 text-title"><?php esc_html_e( 'The page you were looking for has moved or no longer exists. Try a search, or head back to the home page.', 'sdbx-theme' ); ?></p>
		<div class="mt-8"><?php get_search_form(); ?></div>
		<p class="mt-8"><a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'sdbx-theme' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
