<?php
/**
 * Tests for tools/seed/lib.php (local content seeding).
 *
 * @package SDBX_Theme
 */

namespace SDBX\Tests\Unit;

require_once __DIR__ . '/TestCase.php';
require_once SDBX_THEME_DIR . '/tools/seed/lib.php';

final class SeedTest extends TestCase {


	public function test_flatten_pages_orders_parents_first_with_paths(): void {
		$flat = sdbx_seed_flatten_pages(
			array(
				array(
					'title'    => 'Who We Are',
					'children' => array(
						array( 'title' => 'Our Story' ),
						array(
							'title' => 'Board',
							'slug'  => 'board-of-directors',
						),
					),
				),
				array(
					'title'    => 'Contact',
					'template' => 'page-templates/flexible.php',
				),
				array( 'slug' => 'no-title' ),
			),
			static function ( $title ) {
				return trim( preg_replace( '/[^a-z0-9]+/', '-', strtolower( $title ) ), '-' );
			}
		);

		$this->assertSame(
			array( 'who-we-are', 'who-we-are/our-story', 'who-we-are/board-of-directors', 'contact' ),
			array_column( $flat, 'path' )
		);
		$this->assertSame( 'who-we-are', $flat[1]['parent_path'] );
		$this->assertSame( 'page-templates/flexible.php', $flat[3]['template'] );
		$this->assertArrayNotHasKey( 'children', $flat[0] );
	}

	public function test_resolve_replaces_references_recursively(): void {
		$resolved = sdbx_seed_resolve(
			array(
				'image' => '@media:hero',
				'link'  => array(
					'title' => 'About',
					'url'   => '@url:page:about',
				),
				'rows'  => array( array( 'page' => '@page:about/team' ) ),
				'email' => '@@handle',
				'plain' => 'text @media:not-at-start',
				'count' => 3,
			),
			static function ( $type, $ref ) {
				return "$type|$ref";
			}
		);

		$this->assertSame( 'media|hero', $resolved['image'] );
		$this->assertSame( 'url|page:about', $resolved['link']['url'] );
		$this->assertSame( 'page|about/team', $resolved['rows'][0]['page'] );
		$this->assertSame( '@handle', $resolved['email'] );
		$this->assertSame( 'text @media:not-at-start', $resolved['plain'] );
		$this->assertSame( 3, $resolved['count'] );
	}

	public function test_blocks_wraps_plain_paragraphs_and_keeps_markup(): void {
		$this->assertSame(
			"<!-- wp:paragraph -->\n<p>One.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Two.</p>\n<!-- /wp:paragraph -->",
			sdbx_seed_blocks( "One.\n\nTwo." )
		);
		$this->assertSame( '<p>Already HTML</p>', sdbx_seed_blocks( '<p>Already HTML</p>' ) );
		$this->assertSame( '', sdbx_seed_blocks( '  ' ) );
	}

	public function test_is_empty(): void {
		$this->assertTrue( sdbx_seed_is_empty( '' ) );
		$this->assertTrue( sdbx_seed_is_empty( array() ) );
		$this->assertTrue( sdbx_seed_is_empty( null ) );
		$this->assertFalse( sdbx_seed_is_empty( '0' ) );
		$this->assertFalse( sdbx_seed_is_empty( array( 'x' ) ) );
	}
}
