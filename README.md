# Northwater Conservancy — WordPress theme

A portfolio demo: a custom WordPress theme for **Northwater Conservancy**, a
fictional nonprofit that protects mountain lakes and forests. The organisation,
people, projects and copy are invented; the photos are CC0.

**Live demo:** [https://cntran.github.io/northwater-wp-theme/](https://cntran.github.io/northwater-wp-theme/)

![Northwater homepage on desktop](docs/screenshots/home-desktop.jpg)

<img src="docs/screenshots/home-mobile.jpg" alt="Northwater homepage on a phone" width="300">

## What it shows

- **My Figma-to-WordPress build pipeline.** I designed a build process for AI
  coding agents ([`docs/build/`](docs/build/README.md) and the skills in
  `.claude/`): it turns Figma frames into a theme, and the lint, unit, layout
  and accessibility checks below must pass before a build counts as done. The
  original site was built with it in Claude Code; this repo is a rebrand of that
  build with new colours, type, logo, graphics and copy.
- **ACF Pro flexible content.** Editors build pages from eight sections: hero
  carousel, page hero, statement (with optional video modal), focus areas,
  stats, link list, latest posts and projects. Field groups live in `acf-json/`
  and need no setup in the admin.
- **Custom post type.** Projects with a Focus Area taxonomy, cards and archive.
- **Tailwind CSS 3, no hard-coded colours.** Every colour, size and spacing value
  is a token in `tailwind.config.js`; fluid type scales from 375px to 1728px.
- **Vanilla JS, no jQuery.** Accessible dropdown navigation, carousel, card
  scrollers, expanding panels and a video dialog (`resources/js/modules/`).
- **Accessibility.** Keyboard support, visible focus, reduced-motion support and
  WCAG AA colour contrast.
- **Seeded content.** `seed/site.json` recreates every page, post, project, menu
  and image on an empty site.
- **Quality checks.** PHPCS (WordPress standards), PHPUnit, ESLint, Node tests
  and a headless Chrome page checker (`tools/browser/`, no dependencies) for overflow, headings, alt text and contrast.

## Run it locally

Requirements: [Local](https://localwp.com/) (or any WordPress 6.4+ site on PHP 8.1+),
ACF Pro, Node 20+.

1. Create a site in Local and clone this repo into `wp-content/themes/northwater`.
2. Install and activate ACF Pro, then activate the theme.
3. Build the assets and add the demo content:

   ```bash
   npm ci
   npm run build
   tools/wp eval-file tools/seed/apply.php seed/site.json
   tools/wp eval-file tools/seed/apply.php seed/site.json   # second run links pages created by the first
   ```

`npm run dev` rebuilds on change. `npm test` and `composer check` run the checks.
See [`docs/`](docs/README.md) for architecture, fields and conventions.

## Static demo

A static HTML copy of the seeded site is published with GitHub Pages at
**[https://cntran.github.io/northwater-wp-theme/](https://cntran.github.io/northwater-wp-theme/)** (from the `gh-pages` branch). Forms there are demos and
don't send anything. To rebuild it:

```sh
node tools/static-export.mjs http://northwater.local https://cntran.github.io/northwater-wp-theme/
```

That writes `.build/static/`, which is what goes on the `gh-pages` branch.

## Credits

- Photos: [WordPress Photo Directory](https://wordpress.org/photos/) (CC0), listed
  in [`seed/media/CREDITS.md`](seed/media/CREDITS.md).
- Font: [Outfit](https://github.com/Outfitio/Outfit-Fonts), SIL Open Font License
  (`assets/fonts/OFL.txt`).
- Theme code: GPL-2.0-or-later. Built by [SDBX Studio](https://sdbxstudio.com/).
