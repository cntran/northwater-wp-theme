# Setup

## Requirements

- LocalWP site with PHP 8.1+ and WordPress 6.4+
- ACF Pro installed and active
- Node 20+ (`.nvmrc` pins the version we use) and npm
- Composer (Local ships one; any Composer 2 works)

## Steps

1. Put the theme in `wp-content/themes/` of the Local site.
2. From the theme folder:

   ```bash
   npm install
   composer install
   npm run build
   ```

   `npm install` also writes this theme's rules into the site's
   `.wpe-push-ignore` (see [deployment.md](deployment.md)). Check the
   output for `[push-ignore] updated ...`.
3. Activate the theme under Appearance → Themes.
4. Create menus and assign them to **Primary** and **Footer**.
5. Fill in **Site Settings** (left admin menu).

## WP-CLI

Local's WP-CLI is only on `PATH` inside the site shell (right-click the
site in Local → Open site shell). Smoke tests need it.

## Secrets

Keys such as `SDBX_GOOGLE_MAPS_API_KEY` go in `wp-config.php`, never in the
theme:

```php
define( 'SDBX_GOOGLE_MAPS_API_KEY', '...' );
```

## Debugging

Turn on WordPress debugging locally in `wp-config.php` so PHP warnings are
visible while you work:

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', true );
```
