<?php
/**
 * Responsive image helpers.
 *
 * Always output images through sdbx_image() / sdbx_acf_image() so they get
 * srcset, a `sizes` value that matches the layout, lazy loading and alt
 * text. See docs/images.md.
 *
 * @package SDBX_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Named `sizes` presets. The value tells the browser how wide the image is
 * rendered at each breakpoint so it can pick the right file from srcset.
 * Keep these in step with the layouts that use them.
 *
 * @param string $preset Preset name, or a raw sizes string.
 * @return string
 */
function sdbx_image_sizes( $preset ) {
	$presets = array(
		'full'  => '100vw',
		'wide'  => '(min-width: 1280px) 1216px, calc(100vw - 4rem)',
		'half'  => '(min-width: 1280px) 600px, (min-width: 768px) 50vw, 100vw',
		'third' => '(min-width: 1280px) 400px, (min-width: 768px) 33vw, 100vw',
		'card'  => '(min-width: 1024px) 32vw, (min-width: 768px) 50vw, 100vw',
		'split' => '(min-width: 1024px) 50vw, 100vw',
		'panel' => '(min-width: 1024px) 34vw, 100vw',
		'prose' => '(min-width: 1100px) 1008px, calc(100vw - 2.5rem)',
	);

	/**
	 * Filters the named sizes presets.
	 *
	 * @param array<string,string> $presets Preset name => sizes attribute.
	 */
	$presets = apply_filters( 'sdbx_image_sizes_presets', $presets );

	return $presets[ $preset ] ?? $preset;
}

/**
 * Render a responsive attachment image.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Largest registered size to use, e.g. 'sdbx-lg'.
 * @param array  $args {
 *     Optional.
 *
 *     @type string $sizes    Preset name (see sdbx_image_sizes()) or sizes string. Default 'full'.
 *     @type string $class    Class attribute.
 *     @type string $alt      Override alt text. Default: the attachment's alt text.
 *     @type bool   $priority True for the main above-the-fold image (LCP):
 *                            loads eagerly with fetchpriority="high". Default false.
 *     @type array  $attr     Any other attributes.
 * }
 * @return string HTML, or an empty string if the attachment is missing.
 */
function sdbx_image( $attachment_id, $size = 'sdbx-lg', $args = array() ) {
	$attachment_id = (int) $attachment_id;

	if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
		return '';
	}

	$args = wp_parse_args(
		$args,
		array(
			'sizes'    => 'full',
			'class'    => '',
			'alt'      => null,
			'priority' => false,
			'attr'     => array(),
		)
	);

	$attr = array_merge(
		array(
			'class'    => $args['class'],
			'sizes'    => sdbx_image_sizes( $args['sizes'] ),
			'decoding' => 'async',
		),
		$args['attr']
	);

	if ( null !== $args['alt'] ) {
		$attr['alt'] = $args['alt'];
	}

	if ( $args['priority'] ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
	} else {
		$attr['loading'] = 'lazy';
	}

	// Drop empty attributes, but keep alt="" (marks the image as decorative).
	$attr = array_filter(
		$attr,
		static function ( $value, $key ) {
			return 'alt' === $key ? null !== $value : ( null !== $value && '' !== $value );
		},
		ARRAY_FILTER_USE_BOTH
	);

	return wp_get_attachment_image( $attachment_id, $size, false, $attr );
}

/**
 * Render an image from an ACF image field value.
 *
 * Accepts the value in any ACF return format: ID (recommended), array or
 * URL. URLs can't be made responsive, so they are resolved back to an
 * attachment ID when possible.
 *
 * @param int|array|string $image ACF image value.
 * @param string           $size  See sdbx_image().
 * @param array            $args  See sdbx_image().
 * @return string
 */
function sdbx_acf_image( $image, $size = 'sdbx-lg', $args = array() ) {
	if ( is_array( $image ) ) {
		$image = $image['ID'] ?? ( $image['id'] ?? 0 );
	} elseif ( is_string( $image ) && ! is_numeric( $image ) ) {
		$image = attachment_url_to_postid( $image );
	}

	return sdbx_image( (int) $image, $size, $args );
}

/**
 * Render the featured image for a post.
 *
 * @param int|WP_Post|null $post Post. Default current post.
 * @param string           $size See sdbx_image().
 * @param array            $args See sdbx_image().
 * @return string
 */
function sdbx_featured_image( $post = null, $size = 'sdbx-lg', $args = array() ) {
	return sdbx_image( (int) get_post_thumbnail_id( $post ), $size, $args );
}

/*
 * WordPress 6.7+ adds sizes="auto" to lazy images, which makes the browser
 * pick a source for the image's current box. The theme already passes an
 * explicit sizes value (sdbx_image_sizes()), and some images grow after load
 * (focus areas expand to full width), so keep the explicit value.
 */
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
