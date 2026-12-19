<?php
/**
 * Site header: logo, primary navigation and the header button.
 *
 * On pages that start with a full-bleed hero the header sits over the
 * image from xl up (transparent, white text). Everywhere else, and below
 * xl, it is white. Menu behaviour: resources/js/modules/nav.js.
 *
 * @package SDBX_Theme
 */

$sdbx_overlay = sdbx_has_overlay_header();
$sdbx_cta     = sdbx_option( 'header_cta' );
?>
<header class="<?php echo esc_attr( sdbx_class_names( 'site-header relative z-40 bg-white text-black', $sdbx_overlay ? 'xl:absolute xl:inset-x-0 xl:top-0 xl:bg-transparent xl:text-white' : '' ) ); ?>">
	<div class="container-site flex items-center justify-between gap-4 py-3 xl:py-[clamp(1.5rem,2vw,2.25rem)]">
		<div class="site-logo shrink-0">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<?php
				get_template_part(
					'template-parts/components/logo',
					null,
					array(
						'class'      => 'text-[clamp(0.875rem,0.7rem+0.9vw,1.625rem)]',
						'mark_class' => $sdbx_overlay ? 'text-secondary xl:text-white' : 'text-secondary',
					)
				);
				?>
			<?php endif; ?>
		</div>

		<div class="flex items-center gap-2 sm:gap-3 xl:gap-[clamp(1rem,2.5vw,3.5rem)]">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'sdbx-theme' ); ?>" data-nav>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'site-nav__menu',
							'depth'          => 2,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<?php
			get_template_part(
				'template-parts/components/button',
				null,
				array(
					'link'  => $sdbx_cta,
					'class' => 'text-caption',
				)
			);
			?>

			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<button type="button" class="nav-toggle xl:hidden" aria-controls="site-nav" aria-expanded="false" data-nav-toggle>
					<span class="sr-only"><?php esc_html_e( 'Menu', 'sdbx-theme' ); ?></span>
					<span class="nav-toggle__bar" aria-hidden="true"></span>
				</button>
			<?php endif; ?>
		</div>
	</div>
</header>
