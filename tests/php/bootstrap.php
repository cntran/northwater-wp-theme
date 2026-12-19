<?php
/**
 * PHPUnit bootstrap for unit tests.
 *
 * Unit tests run without WordPress: Brain Monkey stubs WordPress functions.
 * Only load inc/ files whose functions are pure or easily stubbed.
 *
 * @package SDBX_Theme
 */

require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';

define( 'ABSPATH', '/tmp/wordpress/' );
define( 'SDBX_THEME_DIR', dirname( __DIR__, 2 ) );
define( 'SDBX_THEME_URI', 'https://example.test/wp-content/themes/sdbx-theme' );
define( 'SDBX_THEME_VERSION', '1.0.0' );

// Files register hooks when loaded; Brain Monkey must be active for that.
Brain\Monkey\setUp();
require_once SDBX_THEME_DIR . '/inc/helpers.php';
require_once SDBX_THEME_DIR . '/inc/flexible-content.php';
require_once SDBX_THEME_DIR . '/inc/push-ignore.php';
Brain\Monkey\tearDown();
