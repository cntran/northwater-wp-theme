# Design notes: Northwater Conservancy

Northwater Conservancy is a fictional brand used for this portfolio theme. The
layouts come from a Figma-to-WordPress build; colours, type, logo, graphics and
copy were replaced for the rebrand.

## Colour

Defined only in `tailwind.config.js` (no hex values in templates or CSS).

| Token | Hex | Use | Contrast |
|---|---|---|---|
| `primary` | #1c3f4f | Buttons, footer, header button | White on it 11.2:1 |
| `primary-dark` | #132f3c | Footer mountains, button hover | White on it 14.0:1 |
| `secondary` | #3c8a83 | Underlines, active nav, logo mark, stat | 4.1:1 on white (large text and graphics only) |
| `accent` | #9fcfc5 | Icons and headings on the footer | 6.5:1 on `primary` |
| `divider` | #dde8e6 | Divider lines | — |
| `gold` | #b0661c | Stat numbers | 4.4:1 on white (large text) |
| `forest`, `lake`, `experience` | #4e7a2a, #1d6a86, #b0533b | Focus-area panels | White on them 5.1–6.1:1 |

Each focus-area colour has a `dark` hover shade.

## Type

[Outfit](https://github.com/Outfitio/Outfit-Fonts) variable font (SIL OFL),
Latin subset, self-hosted in `assets/fonts/` and preloaded. Fluid sizes from
375px to 1728px: `caption`, `body`, `button`, `title`, `statement`,
`headline`, `display`, `stat`.

## Graphics

- Logo: a peak-and-waves mark (`assets/images/icons/logo-mark.svg`) with a live
  text wordmark (`template-parts/components/logo.php`). A custom logo set in the
  Customizer replaces it.
- `ridge.svg` (page hero and stats edge) and `mountains.svg` (footer) are
  generated silhouettes that take `currentColor`.

## Photography

CC0 photos from the WordPress Photo Directory: `seed/media/CREDITS.md`.
