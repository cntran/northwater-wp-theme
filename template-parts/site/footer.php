<?php
/**
 * Site footer: sign-up row, contact details, three menus, partner logos.
 *
 * Content comes from Site Settings (sdbx_option()) and the three footer
 * menu locations. Empty fields and menus are skipped.
 *
 * @package SDBX_Theme
 */

$sdbx_signup_heading = sdbx_option( 'signup_heading' );
$sdbx_signup_text    = sdbx_option( 'signup_text' );
$sdbx_signup_link    = sdbx_option( 'signup_link' );
$sdbx_socials        = (array) sdbx_option( 'social_links', array() );
$sdbx_address        = sdbx_option( 'address' );
$sdbx_phone          = sdbx_option( 'phone' );
$sdbx_tax_id         = sdbx_option( 'tax_id' );
$sdbx_partners       = (array) sdbx_option( 'partner_logos', array() );
$sdbx_credit         = sdbx_normalize_link( sdbx_option( 'credit_link' ) );
$sdbx_network_names  = array(
	'instagram' => 'Instagram',
	'facebook'  => 'Facebook',
	'linkedin'  => 'LinkedIn',
);
$sdbx_footer_menus   = array(
	'footer_what_we_do'   => true,
	'footer_ways_to_give' => true,
	'footer'              => false,
);
?>
<footer class="site-footer mt-auto bg-primary text-white">
	<div class="container-site">
		<div class="flex flex-col gap-8 border-b-5 border-secondary/60 py-[clamp(3rem,6vw,6rem)] lg:flex-row lg:items-center lg:justify-between">
			<?php if ( $sdbx_signup_heading ) : ?>
				<h2 class="text-title font-bold uppercase tracking-heading lg:w-1/3"><?php echo esc_html( $sdbx_signup_heading ); ?></h2>
			<?php endif; ?>

			<?php if ( $sdbx_signup_text || $sdbx_signup_link ) : ?>
				<div class="flex flex-wrap items-center gap-x-10 gap-y-4">
					<?php if ( $sdbx_signup_text ) : ?>
						<p class="max-w-[10em] text-title leading-tight"><?php echo esc_html( $sdbx_signup_text ); ?></p>
					<?php endif; ?>
					<?php
					get_template_part(
						'template-parts/components/button',
						null,
						array(
							'link'    => $sdbx_signup_link,
							'variant' => 'light',
						)
					);
					?>
				</div>
			<?php endif; ?>

			<?php if ( $sdbx_socials ) : ?>
				<div class="flex items-center gap-6">
					<p class="whitespace-nowrap text-title" id="footer-social-label"><?php esc_html_e( 'Follow us:', 'sdbx-theme' ); ?></p>
					<ul class="flex items-center gap-5" aria-labelledby="footer-social-label">
						<?php
						foreach ( $sdbx_socials as $sdbx_social ) :
							$sdbx_network = $sdbx_social['network'] ?? '';
							if ( empty( $sdbx_social['url'] ) || ! isset( $sdbx_network_names[ $sdbx_network ] ) ) {
								continue;
							}
							?>
							<li>
								<a class="flex h-11 min-w-[1.5rem] items-center justify-center text-accent transition-colors hover:text-white" href="<?php echo esc_url( $sdbx_social['url'] ); ?>">
									<span class="sr-only"><?php echo esc_html( $sdbx_network_names[ $sdbx_network ] ); ?></span>
									<?php sdbx_the_icon( $sdbx_network, 'h-[clamp(2rem,2.9vw,3.125rem)] w-auto' ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>

		<div class="grid gap-10 py-[clamp(3rem,5vw,4.5rem)] text-caption sm:grid-cols-2 lg:grid-cols-[minmax(0,1.35fr)_repeat(3,minmax(0,1fr))]">
			<div class="flex flex-col gap-6 sm:col-span-2 sm:flex-row lg:col-span-1 lg:flex-col">
				<div class="site-logo site-logo--footer shrink-0">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<?php
						get_template_part(
							'template-parts/components/logo',
							null,
							array(
								'class'      => 'text-[1.5rem]',
								'mark_class' => 'text-accent',
							)
						);
						?>
					<?php endif; ?>
				</div>
				<div class="space-y-4">
					<?php if ( $sdbx_address ) : ?>
						<address class="not-italic"><?php echo nl2br( esc_html( $sdbx_address ) ); ?></address>
					<?php endif; ?>
					<?php if ( $sdbx_phone ) : ?>
						<p><a class="underline-offset-4 hover:underline" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $sdbx_phone ) ); ?>"><?php echo esc_html( $sdbx_phone ); ?></a></p>
					<?php endif; ?>
					<?php if ( $sdbx_tax_id ) : ?>
						<p class="whitespace-nowrap">
							<?php
							/* translators: %s: tax ID number. */
							echo esc_html( sprintf( __( 'Tax ID: %s', 'sdbx-theme' ), $sdbx_tax_id ) );
							?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<?php
			$sdbx_locations = get_nav_menu_locations();
			foreach ( $sdbx_footer_menus as $sdbx_location => $sdbx_show_title ) :
				if ( ! has_nav_menu( $sdbx_location ) ) {
					continue;
				}
				$sdbx_menu  = wp_get_nav_menu_object( $sdbx_locations[ $sdbx_location ] );
				$sdbx_title = $sdbx_menu ? $sdbx_menu->name : '';
				?>
				<nav aria-label="<?php echo esc_attr( $sdbx_title ? $sdbx_title : __( 'Footer', 'sdbx-theme' ) ); ?>">
					<?php if ( $sdbx_show_title && $sdbx_title ) : ?>
						<h2 class="mb-3 text-[1.25rem] font-bold uppercase tracking-body text-accent"><?php echo esc_html( $sdbx_title ); ?></h2>
					<?php endif; ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $sdbx_location,
							'container'      => false,
							'menu_class'     => 'space-y-2 font-semibold [&_a:hover]:underline [&_a]:underline-offset-4',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="relative">
		<div class="text-primary-dark" aria-hidden="true">
			<?php sdbx_the_icon( 'mountains', '-mb-px block h-auto w-full' ); ?>
		</div>
		<?php // From lg the bottom row sits over the lower half of the mountains, as in Figma. ?>
		<div class="bg-primary-dark lg:absolute lg:inset-x-0 lg:bottom-0 lg:bg-transparent">
		<div class="container-site flex flex-col items-center gap-8 pb-[clamp(2.5rem,3vw,3.5rem)] pt-4 lg:flex-row lg:justify-between">
			<p class="flex items-center gap-4 text-title font-bold">
				<span><?php esc_html_e( 'We', 'sdbx-theme' ); ?></span>
				<?php sdbx_the_icon( 'heart', 'h-[0.9em] w-auto text-experience' ); ?>
				<span class="sr-only"><?php esc_html_e( 'love', 'sdbx-theme' ); ?></span>
				<span><?php esc_html_e( 'wild places', 'sdbx-theme' ); ?></span>
			</p>

			<?php if ( $sdbx_partners ) : ?>
				<ul class="flex flex-wrap items-center justify-center gap-[clamp(2rem,5vw,5rem)]">
					<?php
					foreach ( $sdbx_partners as $sdbx_partner ) :
						$sdbx_logo = sdbx_acf_image(
							$sdbx_partner['image'] ?? 0,
							'sdbx-sm',
							array(
								'sizes' => '240px',
								'class' => 'h-[clamp(3.5rem,5.5vw,6.25rem)] w-auto',
							)
						);
						if ( '' === $sdbx_logo ) {
							continue;
						}
						$sdbx_partner_link = sdbx_normalize_link( $sdbx_partner['link'] ?? null );
						?>
						<li>
							<?php if ( $sdbx_partner_link ) : ?>
								<a <?php echo sdbx_link_attributes( $sdbx_partner_link, 'block transition-opacity hover:opacity-80' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sdbx_link_attributes(). ?>><?php echo $sdbx_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></a>
							<?php else : ?>
								<?php echo $sdbx_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="text-caption uppercase tracking-label">
				<?php if ( $sdbx_credit ) : ?>
					<p><a <?php echo sdbx_link_attributes( $sdbx_credit, 'underline-offset-4 hover:underline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in sdbx_link_attributes(). ?>><?php echo esc_html( $sdbx_credit['title'] ? $sdbx_credit['title'] : $sdbx_credit['url'] ); ?></a></p>
				<?php endif; ?>
			</div>
		</div>
		</div>
	</div>
</footer>
