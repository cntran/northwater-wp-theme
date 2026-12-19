<?php
/**
 * Flexible layout: statement.
 *
 * A large statement with an optional label and button. Four looks:
 * - with an image: image left (optionally playing a video), text right;
 * - with a label but no image: label left, statement right;
 * - with a button but neither: statement left, button right;
 * - with none of them: centred.
 *
 * After a hero carousel the image overlaps the hero's bottom edge.
 *
 * @package SDBX_Theme
 *
 * @var array $args See sdbx_render_sections().
 */

$sdbx_fields    = $args['fields'];
$sdbx_statement = trim( (string) ( $sdbx_fields['statement'] ?? '' ) );

if ( '' === $sdbx_statement ) {
	return;
}

$sdbx_id       = sdbx_section_id( $args );
$sdbx_heading  = trim( (string) ( $sdbx_fields['heading'] ?? '' ) );
$sdbx_image_id = (int) ( $sdbx_fields['image'] ?? 0 );
$sdbx_video    = (string) ( $sdbx_fields['video'] ?? '' );
$sdbx_overlap  = 'hero_carousel' === ( $args['previous'] ?? '' );
$sdbx_title_id = $sdbx_id . '-title';

$sdbx_text = static function () use ( $sdbx_heading, $sdbx_statement, $sdbx_fields, $sdbx_title_id ) {
	?>
	<?php if ( '' !== $sdbx_heading ) : ?>
		<h2 id="<?php echo esc_attr( $sdbx_title_id ); ?>" class="eyebrow"><?php echo esc_html( $sdbx_heading ); ?></h2>
	<?php endif; ?>
	<p class="<?php echo esc_attr( sdbx_class_names( 'text-statement tracking-body', '' !== $sdbx_heading ? 'mt-[clamp(1.5rem,4vw,4.5rem)]' : '' ) ); ?>"><?php echo esc_html( $sdbx_statement ); ?></p>
	<?php
	get_template_part(
		'template-parts/components/button',
		null,
		array(
			'link'  => $sdbx_fields['link'] ?? null,
			'class' => 'mt-[clamp(1.75rem,4vw,4.5rem)]',
		)
	);
};
?>
<?php if ( $sdbx_image_id ) : ?>
	<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="statement relative" <?php echo '' !== $sdbx_heading ? 'aria-labelledby="' . esc_attr( $sdbx_title_id ) . '"' : ''; ?>>
		<div class="grid lg:grid-cols-2 lg:items-center">
			<div class="<?php echo esc_attr( sdbx_class_names( 'relative mr-gutter lg:mr-0 lg:self-start', $sdbx_overlap ? '-mt-overlap' : '' ) ); ?>">
				<?php
				echo sdbx_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
					$sdbx_image_id,
					'sdbx-lg',
					array(
						'sizes' => 'split',
						'class' => 'aspect-[4/3] w-full object-cover lg:aspect-[762/582]',
					)
				);
				?>
				<?php if ( '' !== $sdbx_video ) : ?>
					<button type="button" class="group absolute inset-0 flex items-center justify-center text-white" data-video-open aria-haspopup="dialog" aria-controls="<?php echo esc_attr( $sdbx_id . '-video' ); ?>">
						<span class="sr-only"><?php esc_html_e( 'Play video', 'sdbx-theme' ); ?></span>
						<?php sdbx_the_icon( 'play', 'h-[clamp(3.5rem,6vw,6.25rem)] w-auto drop-shadow-lg transition-transform group-hover:scale-110' ); ?>
					</button>
				<?php endif; ?>
			</div>
			<div class="container-site py-[clamp(3rem,6vw,6rem)] lg:mx-0 lg:max-w-[50rem] lg:px-[clamp(2rem,4vw,4rem)]">
				<?php $sdbx_text(); ?>
			</div>
		</div>
		<?php if ( '' !== $sdbx_video ) : ?>
			<dialog id="<?php echo esc_attr( $sdbx_id . '-video' ); ?>" class="video-modal" aria-label="<?php esc_attr_e( 'Video', 'sdbx-theme' ); ?>" data-video-modal>
				<button type="button" class="video-modal__close" data-video-close>
					<span class="sr-only"><?php esc_html_e( 'Close video', 'sdbx-theme' ); ?></span>
					<span aria-hidden="true">&times;</span>
				</button>
				<div class="video-modal__frame" data-video-frame></div>
				<template data-video-template>
					<?php
					echo wp_kses(
						$sdbx_video,
						array(
							'iframe' => array(
								'src'             => true,
								'title'           => true,
								'width'           => true,
								'height'          => true,
								'allow'           => true,
								'allowfullscreen' => true,
								'frameborder'     => true,
								'referrerpolicy'  => true,
							),
						)
					);
					?>
				</template>
			</dialog>
		<?php endif; ?>
	</section>
<?php elseif ( '' !== $sdbx_heading ) : ?>
	<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="statement container-site py-[clamp(3rem,7vw,7rem)]" aria-labelledby="<?php echo esc_attr( $sdbx_title_id ); ?>">
		<div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)] lg:items-center">
			<h2 id="<?php echo esc_attr( $sdbx_title_id ); ?>" class="eyebrow lg:pl-[clamp(0rem,6vw,6.5rem)]"><?php echo esc_html( $sdbx_heading ); ?></h2>
			<div class="max-w-[52rem]">
				<p class="text-statement tracking-body"><?php echo esc_html( $sdbx_statement ); ?></p>
				<?php
				get_template_part(
					'template-parts/components/button',
					null,
					array(
						'link'  => $sdbx_fields['link'] ?? null,
						'class' => 'mt-8',
					)
				);
				?>
			</div>
		</div>
	</section>
<?php elseif ( sdbx_normalize_link( $sdbx_fields['link'] ?? null ) ) : ?>
	<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="statement container-site py-[clamp(3rem,7vw,7rem)]">
		<div class="flex flex-col items-center gap-8 text-center lg:flex-row lg:justify-between lg:gap-16">
			<p class="max-w-[60rem] text-statement tracking-body lg:max-w-none lg:flex-1 lg:pl-[clamp(0rem,6vw,6.5rem)] lg:pr-[clamp(0rem,10vw,11.5rem)]"><?php echo esc_html( $sdbx_statement ); ?></p>
			<?php
			get_template_part(
				'template-parts/components/button',
				null,
				array(
					'link'  => $sdbx_fields['link'],
					'class' => 'shrink-0 text-caption',
				)
			);
			?>
		</div>
	</section>
<?php else : ?>
	<section id="<?php echo esc_attr( $sdbx_id ); ?>" class="statement container-site py-[clamp(3rem,7vw,7rem)] text-center">
		<div class="mx-auto max-w-[56rem]">
			<?php $sdbx_text(); ?>
		</div>
	</section>
<?php endif; ?>
