# Testing

| Command | What | Needs |
|---|---|---|
| `npm run test:js` | Node's built-in test runner: `tests/js/` | Node |
| `composer test` | PHPUnit + Brain Monkey: `tests/php/unit/` | `composer install` |
| `npm test` | Both of the above | |
| `composer check` | PHP syntax lint + coding standards + unit tests | |
| `npm run test:smoke` | Requests the running local site and checks for errors | Site running in Local |
| `npm run check:pages -- URL…` | Accessibility, contrast, overflow, console, network and PHP checks in headless Chrome | Chrome, Node 22+ |
| `npm run screenshot -- URL…` | Full-page screenshots at several widths | Chrome, Node 22+ |

## Unit tests (`tests/php/unit`)

Run without WordPress. Brain Monkey stubs WordPress functions:

```php
Functions\when( 'wp_get_environment_type' )->justReturn( 'local' );
```

Keep logic you want to test in pure functions (input → output, no template
calls), like `sdbx_push_ignore_merge()` or `sdbx_flexible_template_slug()`.
Load new `inc/` files in `tests/php/bootstrap.php`.

Included checks worth knowing about:

- Every Flexible Content layout in `acf-json/` has a template part.
- Layout names can't point outside `template-parts/flexible/`.
- The PHP and Node versions of the push-ignore logic produce identical
  output (`tests/js/push-ignore.test.mjs`).
- Theme rules (`tests/js/theme-rules.test.mjs`): ACF keys are unique and
  prefixed, flexible layouts and template parts match one to one, and no
  hex colours appear outside `tailwind.config.js`.
- The content seeder's helpers (`tests/php/unit/SeedTest.php`).

## Page checks (`tools/browser/check.mjs`)

Loads each URL in headless Chrome at each width (phones emulated below
768px) and fails on:
- HTTP, console and network errors, and PHP errors in the HTML;
- horizontal overflow;
- landmark, heading, ID, ARIA reference, alt text and accessible name problems;
- text contrast below WCAG AA on solid backgrounds.

It warns on skipped heading levels, small targets, and text over images
(check those by eye). With `axe-core` installed it also runs axe's
WCAG 2.2 rules from `node_modules` (never a CDN).

## Smoke tests (`tests/smoke/smoke.sh`)

Read-only. Uses `wp` on PATH, or `tools/wp` (finds the Local site from any
terminal). Checks: theme active, ACF Pro active, home and search return 200,
a missing page returns 404, no PHP errors in the HTML, compiled CSS is
loaded. Add paths with `SMOKE_PATHS="/about/ /contact/" npm run test:smoke`.

PHP errors only appear in the HTML when `WP_DEBUG_DISPLAY` is on (see
[setup.md](setup.md)).

## Integration tests (`tests/php/integration`)

Not set up: see the README in that folder.
