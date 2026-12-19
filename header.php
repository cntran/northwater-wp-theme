<?php
/**
 * Document head and site header.
 *
 * @package SDBX_Theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'flex min-h-screen flex-col bg-white text-black antialiased' ); ?>>
<?php wp_body_open(); ?>
<a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:text-black focus:shadow" href="#main"><?php esc_html_e( 'Skip to content', 'sdbx-theme' ); ?></a>
<?php get_template_part( 'template-parts/site/header' ); ?>
