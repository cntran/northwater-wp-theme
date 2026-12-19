# CSS and JavaScript

## Build

| Command | Output |
|---|---|
| `npm run dev` | Unminified CSS/JS plus JS source maps; rebuilds on change |
| `npm run build` | Minified CSS/JS, no source maps; deletes old output first |

Both write to `assets/dist/` and record the mode in `assets/dist/build.json`.
`inc/assets.php` enqueues the files with their modification time as the
version, so a new build busts browser and WP Engine caches.

Tooling (`scripts/build.mjs`):

- **CSS:** Tailwind CSS 3.4 CLI with `postcss.config.js` (Tailwind +
  Autoprefixer). Entry: `resources/css/app.css`.
- **JS:** esbuild bundles `resources/js/app.js` and its imports into one
  file. Target ES2020.

## Tailwind

- Config: `tailwind.config.js`. Replace the colour and font tokens per
  project.
- `content` lists only theme source folders. Don't add `./**/*.php`: it
  scans `node_modules` and `vendor`.
- Classes built in PHP from parts (`'bg-' . $color`) aren't found by the
  scanner. Write full class names in a map, or add them to `safelist`.
- Use utilities in templates. Use `@layer components` in `app.css` only for
  repeated patterns and HTML you don't control (WYSIWYG, menus).

## JavaScript

- One module per behaviour in `resources/js/modules/`, exporting an
  `init...()` function that returns early if its markup isn't on the page.
- Call it from `resources/js/app.js`.
- Hook behaviour to `data-*` attributes, not styling classes.
- `html.js` is added on load, so CSS can hide things only when JS runs.
- No jQuery. If a library is needed, `npm install` it and import it;
  esbuild bundles it.

## Fonts

Add stylesheet URLs (e.g. Adobe Fonts) with the `sdbx_font_stylesheets`
filter, and set the family in `tailwind.config.js`. Self-hosted font files
go in `assets/fonts/` with `@font-face` in `app.css`.
