<?php
/**
 * Tests for inc/helpers.php.
 *
 * @package SDBX_Theme
 */

namespace SDBX\Tests\Unit;

use Brain\Monkey\Functions;

require_once __DIR__ . '/TestCase.php';

final class HelpersTest extends TestCase {

	public function test_class_names_joins_strings_and_conditionals(): void {
		$this->assertSame(
			'btn btn--primary is-active extra',
			sdbx_class_names(
				'btn btn--primary',
				array(
					'is-active'   => true,
					'is-disabled' => false,
				),
				'extra'
			)
		);
	}

	public function test_class_names_removes_duplicates_and_blanks(): void {
		$this->assertSame( 'a b', sdbx_class_names( ' a  b ', array( 'a' ), '' ) );
	}

	public function test_normalize_link_accepts_acf_array(): void {
		$this->assertSame(
			array(
				'url'    => 'https://example.test',
				'title'  => 'Go',
				'target' => '_blank',
			),
			sdbx_normalize_link(
				array(
					'url'    => 'https://example.test',
					'title'  => 'Go',
					'target' => '_blank',
				)
			)
		);
	}

	public function test_normalize_link_accepts_url_string(): void {
		$this->assertSame( 'https://example.test', sdbx_normalize_link( 'https://example.test' )['url'] );
	}

	public function test_normalize_link_rejects_empty_values(): void {
		$this->assertNull( sdbx_normalize_link( null ) );
		$this->assertNull( sdbx_normalize_link( '' ) );
		$this->assertNull( sdbx_normalize_link( array( 'title' => 'No URL' ) ) );
	}

	public function test_environment_helpers(): void {
		Functions\when( 'wp_get_environment_type' )->justReturn( 'local' );
		$this->assertTrue( sdbx_is_local() );
		$this->assertFalse( sdbx_is_production() );
	}
}
