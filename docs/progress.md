# Progress

- Built from Figma by the `/build-site` agent workflow (`docs/build/`).
- Rebranded as Northwater Conservancy for a portfolio: new palette, Outfit font,
  logo, decorative graphics, CC0 photos and boilerplate copy in `seed/site.json`.
- Checks: `npm test`, ESLint, `composer check` (PHPCS, PHPUnit) and
  `tools/browser/check.mjs` at 375, 1024 and 1440px. The checker reports the
  transparent header over hero photos as low contrast because it compares it with
  the white page behind; on screen it sits on the dark hero.
