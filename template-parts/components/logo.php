<?php
/**
 * Northwater Conservancy logo: peak-and-waves mark + wordmark, linked home.
 *
 * The wordmark is live text in the theme font and takes the text colour.
 * Used when no custom logo is set in the Customizer.
 *
 * @package SDBX_Theme
 *
 * @var array $args {
 *     @type string $class      Classes for the link (sets size and text colour).
 *     @type string $mark_class Classes for the mark (sets its colour).
 * }
 */

$sdbx_class      = $args['class'] ?? '';
$sdbx_mark_class = $args['mark_class'] ?? 'text-secondary';
?>
<a class="<?php echo esc_attr( trim( 'inline-flex items-center gap-[0.45em] ' . $sdbx_class ) ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
	<?php sdbx_the_icon( 'logo-mark', trim( 'h-[1.75em] w-auto shrink-0 ' . $sdbx_mark_class ) ); ?>
	<span class="flex flex-col leading-none">
		<span class="font-bold uppercase tracking-heading"><?php esc_html_e( 'Northwater', 'sdbx-theme' ); ?></span>
		<span class="mt-[0.25em] text-[0.55em] font-semibold uppercase tracking-[0.3em]"><?php esc_html_e( 'Conservancy', 'sdbx-theme' ); ?></span>
	</span>
</a>
