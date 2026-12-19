<?php
/**
 * Tests for inc/flexible-content.php.
 *
 * @package SDBX_Theme
 */

namespace SDBX\Tests\Unit;

use Brain\Monkey\Functions;

require_once __DIR__ . '/TestCase.php';

final class FlexibleContentTest extends TestCase {

	public function test_layout_names_map_to_template_slugs(): void {
		$this->assertSame( 'media-text', sdbx_flexible_template_slug( 'media_text' ) );
		$this->assertSame( 'hero', sdbx_flexible_template_slug( 'Hero' ) );
	}

	public function test_layout_names_cannot_escape_the_flexible_folder(): void {
		$slug = sdbx_flexible_template_slug( '../../functions' );
		$this->assertStringNotContainsString( '/', $slug );
		$this->assertStringNotContainsString( '.', $slug );
		$this->assertSame( '', sdbx_flexible_template_slug( '../' ) );
	}

	public function test_every_layout_in_acf_json_has_a_template(): void {
		$json    = json_decode( (string) file_get_contents( SDBX_THEME_DIR . '/acf-json/group_sdbx_page_sections.json' ), true );
		$this->assertIsArray( $json, 'Page Sections JSON is missing or invalid.' );
		$this->assertSame( 'flexible_content', $json['fields'][0]['type'] ?? null, 'Page Sections has no Flexible Content field.' );

		// No layouts yet is valid: they are added as templates are built from Figma.
		foreach ( (array) $json['fields'][0]['layouts'] as $layout ) {
			$file = SDBX_THEME_DIR . '/template-parts/flexible/' . sdbx_flexible_template_slug( $layout['name'] ) . '.php';
			$this->assertFileExists( $file, "Layout '{$layout['name']}' has no template part." );
		}
	}

	public function test_section_id_uses_anchor_or_position(): void {
		Functions\when( 'sanitize_title' )->alias(
			static function ( $value ) {
				return strtolower( str_replace( ' ', '-', $value ) );
			}
		);

		$this->assertSame( 'our-team', sdbx_section_id( array( 'fields' => array( 'anchor' => 'Our Team' ) ) ) );
		$this->assertSame(
			'section-3',
			sdbx_section_id(
				array(
					'fields' => array(),
					'index'  => 2,
				)
			)
		);
	}
}
