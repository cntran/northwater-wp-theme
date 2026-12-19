# Integration tests (not set up yet)

Unit tests in `tests/php/unit` run without WordPress. Tests that need a
real WordPress (queries, ACF field values, rendered templates) belong here.

They need the WordPress PHPUnit test library and a separate test database,
which a starter theme can't assume. When a project needs them:

1. Create an empty test database in Local's Adminer (never the site's own).
2. Install the test library: `bash bin/install-wp-tests.sh` from `wp scaffold theme-tests` (run it in a scratch copy and take `bin/` and `tests/bootstrap.php`).
3. Add a `integration` testsuite to `phpunit.xml.dist` with its own bootstrap.

Until then, `npm run test:smoke` covers "does the site render without errors".
