<?php
/**
 * Tests for inc/push-ignore.php.
 *
 * @package SDBX_Theme
 */

namespace SDBX\Tests\Unit;

require_once __DIR__ . '/TestCase.php';

final class PushIgnoreTest extends TestCase {

	private function block(): string {
		return sdbx_push_ignore_block( "# comment\n\nnode_modules/\n/{{theme_path}}/resources/\n", 'wp-content/themes/demo', 'demo' );
	}

	public function test_block_skips_comments_and_fills_theme_path(): void {
		$block = $this->block();

		$this->assertStringContainsString( "node_modules/\n/wp-content/themes/demo/resources/\n", $block );
		$this->assertStringNotContainsString( '# comment', $block );
		$this->assertStringStartsWith( '# >>> sdbx-theme:demo', $block );
		$this->assertStringEndsWith( "# <<< sdbx-theme:demo\n", $block );
	}

	public function test_merge_into_empty_file(): void {
		$this->assertSame( $this->block(), sdbx_push_ignore_merge( '', $this->block(), 'demo' ) );
	}

	public function test_merge_appends_and_keeps_existing_rules(): void {
		$existing = "# mine\n*.log\n";
		$merged   = sdbx_push_ignore_merge( $existing, $this->block(), 'demo' );

		$this->assertStringStartsWith( "# mine\n*.log\n\n", $merged );
		$this->assertStringEndsWith( $this->block(), $merged );
	}

	public function test_merge_replaces_only_its_own_block(): void {
		$old      = "before\n# >>> sdbx-theme:demo (old)\nstale/\n# <<< sdbx-theme:demo\nafter\n# >>> sdbx-theme:other\nkeep/\n# <<< sdbx-theme:other\n";
		$merged   = sdbx_push_ignore_merge( $old, $this->block(), 'demo' );
		$expected = "before\n" . $this->block() . "after\n# >>> sdbx-theme:other\nkeep/\n# <<< sdbx-theme:other\n";

		$this->assertSame( $expected, $merged );
	}

	public function test_merge_is_idempotent(): void {
		$once  = sdbx_push_ignore_merge( "*.log\n", $this->block(), 'demo' );
		$twice = sdbx_push_ignore_merge( $once, $this->block(), 'demo' );

		$this->assertSame( $once, $twice );
	}

	public function test_similar_theme_slug_is_not_matched(): void {
		$other  = "# >>> sdbx-theme:demo-two\nx/\n# <<< sdbx-theme:demo-two\n";
		$merged = sdbx_push_ignore_merge( $other, $this->block(), 'demo' );

		$this->assertStringStartsWith( $other, $merged );
		$this->assertStringEndsWith( $this->block(), $merged );
	}
}
