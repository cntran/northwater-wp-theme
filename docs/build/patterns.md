# Build patterns

How recurring parts of a design are built in this theme. Each entry points to
a working example in an earlier build (reference copies are not included in this portfolio repo).
Copy the structure and behaviour, not the colours, copy or brand assets.

## Tokens

- **Colours**: replace Tailwind's palette entirely. Give each design colour a
  name (`primary`, `secondary`, `accent`, `divider`), plus brand names for
  themed accents (`forest`, `lake`). Add `DEFAULT`/`dark` pairs where a colour
  needs an accessible shade for text or buttons.
  Example: `tailwind.config.js`.
- **Fluid type**: a `fluid(min, max)` helper returns
  `clamp(min, calc(...vw), max)` font sizes between the mobile and desktop
  designs. Name sizes by role (`display`, `headline`, `title`, `body`, `caption`).
- **Spacing**: `gutter` (side padding), `section` (vertical rhythm) and
  `overlap` as clamped tokens. `maxWidth.site` = design frame width.

## Global

- **Header over a hero**: the header is transparent with white text when the
  page's first section is a hero. Add the hero layouts with the
  `sdbx_overlay_header_layouts` filter, then branch on
  `sdbx_has_overlay_header()` in `template-parts/site/header.php`.
- **Dropdown navigation**: `inc/navigation.php` adds a chevron button after
  each top-level item with children. `resources/js/modules/nav.js` handles
  click, hover (with delay), Escape (focus returns), outside click and
  breakpoint changes. Style `.sub-menu.is-open` and `.submenu-toggle`.
  Example CSS: `resources/css/app.css` (nav section).
- **Footer**: global content in Site Settings (sign-up text and link, social
  links repeater, address, phone, partner logos repeater, credit link).
  Column menus are separate menu locations, and the menu's name is printed
  as the column heading. Example: `template-parts/site/footer.php`.

## Sections (Flexible Content layouts)

| Section | Pattern | Example |
|---|---|---|
| Hero slider | Slides repeater. Slides after the first carry `hidden`; prev/next/dots; `aria-roledescription="carousel"`; slide status in `aria-live`; first image `priority`; the h1 only when it's the first section | `flexible/hero-carousel.php`, `js/modules/hero-carousel.js` |
| Page hero | Image (falls back to the featured image), heading (falls back to the title) as h1, intro; an SVG edge on the bottom | `flexible/page-hero.php` |
| Statement | One layout, four looks chosen by which fields are filled (image, label, button, none) | `flexible/statement.php` |
| Expanding panels | Equal columns; the hovered, focused or tapped one widens and the others fade; everything visible on phones | `flexible/focus-areas.php`, `js/modules/focus-areas.js` |
| Stats | `dl` with `flex-col-reverse` so the value shows above its label but reads label first; big numbers sized with container queries | `flexible/stats.php` |
| Link list with image | List of links; hovering one swaps the image beside it | `flexible/link-list.php`, `js/modules/link-list.js` |
| Card row | Horizontal scroll-snap track with arrow buttons (hidden when all cards fit), keyboard and touch scrolling | `components/card-scroller.php`, `js/modules/scroller.js` |
| Latest posts / items | A WP_Query in the layout (count, category), or a Relationship field to pick and order items, rendered through the card row | `flexible/latest-posts.php`, `flexible/projects.php` |
| Video in a modal | Play button over an image; `<dialog>` with the iframe in a `<template>`, inserted on open and removed on close | `flexible/statement.php`, `js/modules/video-modal.js` |

Common to all layouts:

- `sdbx_section_id( $args )` for the id. Every layout has an `anchor` field.
- Return early when required fields are empty. Never print empty wrappers.
- `$args['previous']` is the layout before, for overlaps such as an image
  that overlaps the hero above it.
- `$args['index']`: 0 means above the fold, so the image is `priority` and
  the heading can be the h1.

## Components

- **Button**: `components/button.php` takes an ACF link and a variant. Each
  variant maps to a `.btn--*` class (a static map, so Tailwind finds it).
- **Cards**: image link (`tabindex="-1" aria-hidden="true"`, so only the title
  link is announced), heading link, then a text link with the title in
  `sr-only` (unique link names).
- **Icons**: `sdbx_the_icon( 'name', 'classes' )` prints
  `assets/images/icons/name.svg` inline.

## Content types

A custom post type with a taxonomy and one ACF field, the card colour driven
by the term slug, and the archive title prefix removed:
`inc/projects.php`.

## Documents

- The brief template: `docs/project-brief.md`.
- An example content model: `docs/content-model.md`.
