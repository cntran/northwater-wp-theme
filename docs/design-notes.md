# Design notes: Northwater Conservancy

Northwater Conservancy is a fictional brand used for this portfolio theme. The
layouts come from a Figma-to-WordPress build; colours, type, logo, graphics and
copy were replaced for the rebrand.

## Colour

Defined only in `tailwind.config.js` (no hex values in templates or CSS).

| Token | Hex | Use | Contrast |
|---|---|---|---|
| `primary` | #3b2140 | Buttons, footer, header button | White on it 14.2:1 |
| `primary-dark` | #2a1630 | Footer mountains, button hover | White on it 16.7:1 |
| `secondary` | #b4532a | Underlines, active nav, logo mark, stat | 5.0:1 on white |
| `accent` | #f2c4a0 | Icons and headings on the footer | 8.9:1 on `primary` |
| `divider` | #efe3dc | Divider lines | — |
| `highlight` | #9b3d1f | Stat numbers, donate underline | 6.6:1 on white |
| `forest`, `lake`, `experience` | #56691d, #36588a, #8c3a5e | Focus-area panels | White on them 6.1–7.3:1 |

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
