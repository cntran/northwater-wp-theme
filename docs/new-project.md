# Starting a client project

Use the automated flow: [build/README.md](build/README.md). In short:

```bash
npm run new-project -- ~/"Local Sites"/client-name client-theme "Client Name"
```

then fill in `docs/project-brief.md` in the new theme and run `/build-site`
in Claude Code.

## What `new-project` does

1. Copies the theme to `<site>/app/public/wp-content/themes/<slug>`, without
   `node_modules`, `vendor`, `assets/dist`, `.git`, `.build` or `seed`.
2. Renames it: `style.css` (Theme Name, Description, Version 0.1.0),
   `package.json` and `composer.json` (`name`, `description`). The push-ignore
   block and paths follow the folder name automatically.
3. Starts a fresh `docs/progress.md`. The brief template is kept.
4. `git init` with a first commit, then `npm install`, `composer install`,
   `npm run build`.

It keeps the `sdbx_` prefix and `sdbx-theme` text domain. If a client needs
its own, change them everywhere and in `phpcs.xml.dist`.

## By hand (without the build agent)

After `new-project`:

1. Activate the theme and ACF Pro.
2. Set the design tokens in `tailwind.config.js` (colours, fonts,
   `maxWidth.site`) and fonts via `sdbx_font_stylesheets`.
3. Replace `screenshot.png` (1200×900) if you add one.
4. Add `SDBX_GOOGLE_MAPS_API_KEY` (if needed) to `wp-config.php`.
5. Check `.wpe-push-ignore` in `app/public` has the theme's block.
6. Set menus and Site Settings, or describe content in `seed/site.json` and
   run `npm run seed` ([build/seed-format.md](build/seed-format.md)).
