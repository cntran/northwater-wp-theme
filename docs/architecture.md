# Architecture

## Folders

```
functions.php        Loads inc/ modules. Nothing else goes here.
inc/                 PHP modules, one responsibility each
page-templates/      Selectable page templates (Flexible Sections)
template-parts/
  site/              Header and footer
  content/           Post/page bodies used by the root templates
  components/        Reusable UI, added as designs need them (empty for now)
  flexible/          One file per ACF Flexible Content layout
acf-json/            ACF field groups (Local JSON, committed)
resources/           Source CSS and JS (development only)
assets/dist/         Compiled CSS/JS (generated, not in git)
assets/images|fonts  Static files shipped with the theme
config/              Development config (push-ignore rules)
scripts/             Build, push-ignore, release and new-project scripts
tools/               Development tools: tools/wp, browser checks, content seeder
seed/                Local content for this site (site.json; media/ not in git)
tests/               Unit, smoke and (future) integration tests
docs/                You are here
```

Development-only folders never reach WP Engine: see
[deployment.md](deployment.md).

## PHP modules (`inc/`)

| File | Responsibility |
|---|---|
| `helpers.php` | Pure helpers: environment checks, `sdbx_class_names()`, `sdbx_normalize_link()` |
| `setup.php` | Theme supports, menus, image sizes |
| `assets.php` | Enqueue compiled CSS/JS, cache busting, font stylesheets |
| `images.php` | `sdbx_image()`, `sdbx_acf_image()`, `sizes` presets |
| `icons.php` | `sdbx_icon()` / `sdbx_the_icon()`: inline SVGs from `assets/images/icons/` |
| `navigation.php` | Submenu toggle buttons for the primary menu (with `js/modules/nav.js`) |
| `template-tags.php` | `sdbx_get_part()`, `sdbx_link_attributes()`, dates, pagination |
| `acf.php` | Local JSON paths, Site Settings page, `sdbx_option()` |
| `flexible-content.php` | `sdbx_render_sections()`, `sdbx_has_overlay_header()` |
| `cleanup.php` | Remove unused `wp_head` output and emoji scripts |
| `admin.php` | Admin tidy-ups, development-build warning |
| `push-ignore.php` | Keep `.wpe-push-ignore` up to date on local sites |
| `shortcodes/sitemap.php` | `[html_sitemap]` |

To add a module: create `inc/name.php`, start it with
`defined( 'ABSPATH' ) || exit;`, and add `'name'` to the list in
`functions.php`.

## Conventions

- Prefix every global function, hook, handle and option with `sdbx_`.
  Text domain: `sdbx-theme`.
- WordPress Coding Standards (`composer phpcs`). Tabs in PHP.
- Template parts get data through `$args`, never globals:
  `get_template_part( 'template-parts/components/{name}', null, array( ... ) )`.
  Document the accepted `$args` in the part's header comment.
- Variables set in template files are prefixed `$sdbx_` (they share the
  global scope).
- Escape late: `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses_post()`
  at the point of output.
- No jQuery, React or page builders. Plain JavaScript modules only.
