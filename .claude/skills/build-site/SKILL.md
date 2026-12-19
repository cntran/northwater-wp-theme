---
name: build-site
description: Build or continue the whole WordPress site described in docs/project-brief.md from its Figma designs, end to end, into this theme and the local site. Use when the user runs /build-site, or asks to build, continue or resume the site build from the brief.
---

# Build the site from the brief

Build everything `docs/project-brief.md` lists: design tokens, global header and
footer, every template, the content model, and the local content, then verify
it. Work through the phases below in order without stopping to ask: the
brief's **Decisions** section answers the usual questions. Record every
assumption and deviation in the docs instead. Stop only for the blockers in
Phase 0, or after the content model if the brief sets `Review stop: content model`.

Follow `CLAUDE.md` throughout. Read these before Phase 1:

- `docs/build/lessons.md`: problems earlier builds hit and how to avoid them.
- `docs/build/patterns.md`: how common sections are built in this theme.
- `docs/build/seed-format.md`: the content seed file.
- `docs/build/reference/`: a complete earlier build to copy patterns from
  (read-only; never copy its colours, copy or brand assets).

## Resuming

The build is long. Keep state in files, not in conversation memory.
`docs/progress.md` holds a **Build checklist**. If it exists, continue from the
first unchecked item: re-run that phase's checks first, since a previous
session may have stopped midway. Tick items as you finish them and commit at
the end of each phase (if the brief allows commits), so any session can pick
up with `/build-site`.

## Tools

Run everything from the theme folder.

| Need | Use |
|---|---|
| WP-CLI | `tools/wp …` (finds the Local site; no site shell needed) |
| Content | `tools/wp eval-file tools/seed/apply.php seed/site.json [dry-run]` |
| Screenshots | `node tools/browser/screenshot.mjs URL… --widths 375,1024,1440` (prints PNG paths; open them with Read) |
| Page checks | `node tools/browser/check.mjs URL… --widths 375,1024,1440` (exit 1 on errors) |
| Measure / interact | `node tools/browser/eval.mjs URL WIDTH 'js'` |
| Code checks | `npm run build`, `composer check`, `npm test`, `npm run lint:js` |
| Smoke | `PATH="$PWD/tools:$PATH" SMOKE_PATHS="/a/ /b/" npm run test:smoke` |
| Figma | Figma MCP. Load the figma-design-to-code skill before `get_design_context` |

Scratch files go in `.build/` (git-ignored). Figma screenshots:
`.build/figma/`. Images for the site: `seed/media/`.

## Phase 0: Preflight

1. Read `docs/project-brief.md`. It must have a Figma file, at least one
   template with a Desktop or Mobile link (containing `node-id=`), and a page
   tree. Any
   `FILEKEY` placeholders mean it isn't filled in: stop and say what's missing.
2. `tools/wp option get home` must match the brief's Local URL. Check the
   active theme is this folder and ACF Pro is active
   (`tools/wp plugin is-active advanced-custom-fields-pro`).
3. `node_modules/` and `vendor/` exist and `npm run build` passes. If they're
   missing, stop and ask the developer to run `npm install && composer install`.
4. Figma: call `whoami`, then `create_session` with the file key and pass the
   session ID to every Figma call. Fetch one template's metadata to prove
   access. A plan or seat that blocks the MCP tools is a blocker: say so.
5. Git: the working tree must be clean. If the brief allows commits and you're
   on `main`/`master`, create `build/<project-slug>`.
6. Write the **Build checklist** into `docs/progress.md`: one line per phase,
   and in Phases 5–8 one line per template. Commit.

Only the failures above stop the build. Everything else is decided and recorded.

## Phase 1: Design inventory → `docs/design-notes.md`

For every frame in the brief (design system, global, each template at each size).
Header and footer links are optional; if missing, read them from the
template frames (Phase 5, "Missing header or footer frames"):

1. `get_metadata` for structure, then `get_design_context` with a screenshot.
   If the response is sparse, request the visible child frames in parallel.
2. Save the screenshot to `.build/figma/<template>-<size>.png`
   (`get_screenshot`, then curl the URL). These are the comparison targets.
3. Download every asset URL right away (they expire): `.build/figma/assets/`.
4. `get_variable_defs` for colours, type and spacing. If the file has no
   variables, read values from the design context.
5. If the context says nodes are animated, call `get_motion_context`. For
   prototype links or hover states, call `get_interaction_context`.

### Missing design system links

The brief's Styles and Components links are optional. Without them, infer
the design system from the template, header and footer frames:

1. **Look for one first.** `get_metadata` on the file's pages: a page or
   frame named like "Styles", "Design system", "Components", "Foundations"
   or "UI kit" is used as if it were linked. `get_variable_defs` on the
   template frames returns the variables and styles they use.
2. **Otherwise collect from the frames:**
   - **Colours**: every fill and text colour used, grouped where they differ
     only slightly (one token, the most used value). Name by role: page
     background, text, headings, primary/accent (buttons and links),
     dividers, plus brand names for the rest.
   - **Type**: group text by role (display, headline, title, body, caption,
     eyebrow, button, nav) using family, weight, size and line height. Sizes
     within ~2px of each other in the same role are one style.
   - **Spacing**: the common section padding, gaps and gutters, rounded to
     a consistent scale; container width from the content width.
   - **Components**: instances of the same main component, or elements that
     repeat with the same structure (buttons, cards, links, form fields,
     tags), each with the variants seen (primary, secondary, on dark).
   - **States** not shown (hover, focus, active, disabled): derive from the
     component's colours (e.g. darker fill or underline on hover, a visible
     focus outline in the accent colour), checked for contrast.
3. Record each token and component in `docs/design-notes.md` with its
   source (*design system*, *variables* or *inferred from frames*) and the
   frames it was seen in. List inferred states for designer sign-off.

Write `docs/design-notes.md`:

- **Tokens**: each colour (hex + proposed token name), type styles (family,
  weight, size and line height at desktop and mobile), spacing rhythm,
  container width and gutters.
- **Components**: header (states), footer, buttons (variants, hover), cards,
  links, form fields, icons.
- **Templates**: per template, the sections top to bottom, with measurements,
  content and behaviour (carousel, hover, expand, video).
- **Repeats**: sections that appear in more than one template become one
  layout with options.
- **Responsive plan**: for every template, each section at phone (<768),
  tablet (768–1279) and desktop (1280+): column count, stacking order,
  image size and crop, type sizes, spacing, and what changes form (nav,
  carousels, tables, tabs). Sizes taken from Figma are marked *designed*;
  the rest *extrapolated* (see below).
- **Unknown**: what the design doesn't show (states, missing pages) and the
  default you'll use.

### Extrapolating a missing size

When a template has only a desktop or only a mobile frame, derive the other.
Never drop content or invent new content, sections or decoration.

1. **Copy the file's own patterns first.** If another template, or the
   design system, shows how a similar section changes size (a card grid, a
   media-and-text row, the hero), do the same.
2. **Desktop → mobile**:
   - multi-column rows stack into one column, in source (reading) order;
     media goes above its text unless the design implies otherwise;
   - card grids go to one column (two from 640px when cards are small), or
     a swipeable row when the desktop is a scroller;
   - type steps down along the fluid scale (display and headline shrink
     most, body stays 16–18px); spacing uses the section and gutter tokens;
   - navigation collapses into the menu toggle; side or jump menus become a
     disclosure or a horizontal scroller;
   - tables become stacked rows or scroll inside their container;
   - hover-only behaviour gets a tap or always-visible equivalent; targets
     at least 24×24px (44 for primary controls).
3. **Mobile → desktop**:
   - content sits in the `maxWidth.site` container with the gutter tokens;
   - repeated items (cards, stats, logos, team) become a grid: 2–4 columns
     by item width; a lone text block keeps a readable measure
     (about 65–75 characters);
   - a stacked media-and-text pair goes side by side; alternate sides only
     if the file does this elsewhere;
   - type steps up to the design system's desktop sizes, or else a
     consistent ratio across all styles; the mobile menu becomes the inline
     nav at `lg`.
4. **Tablet** (unless designed) sits between the two: grids drop a column,
   side-by-side pairs stay side by side when each half is ≥ 320px.
5. Record each extrapolated decision in the responsive plan, and list them
   in `docs/content-model.md` under "Extrapolated sizes" for designer sign-off.

## Phase 2: Content model → `docs/content-model.md`

Follow CLAUDE.md "Content Management & ACF". Write:

- Global: menus and locations, Site Settings fields, header behaviour.
- Each template: section → layout → fields (name, type, notes), native
  fields used, and the WordPress template file:
  - templates made of distinct sections → `page-templates/flexible.php`
    (Flexible Sections);
  - "Default" → `page.php` with native fields (title, featured image, editor).
- Content types and taxonomies from the brief, or ones the design implies
  (repeated, listable items with their own pages). Prefer native posts with
  categories when they're enough.
- **Accessibility flags**: compute the contrast of every text/background
  pair the design uses (node one-liner with the WCAG formula). Anything
  below AA gets the minimal fix: a darker token variant, bold or larger
  text, or an underline instead of a colour change.
- **Open questions**: each with the default you're building.

If the brief says `Review stop: content model`, stop here and ask for approval.

## Phase 3: Foundations

- `tailwind.config.js`: replace the colour palette with the design's tokens
  (add `-dark` variants where Phase 2 needs them), font family with
  fallback, fluid font sizes (`clamp()` from mobile to desktop size),
  letter spacing, spacing tokens (gutter, section), `maxWidth.site`.
  Keep Tailwind's default breakpoints unless the brief says otherwise.
- `resources/css/app.css`: base styles and components (container, buttons and
  variants, text links, eyebrow, rich text). Fonts: `@font-face` for files in
  `assets/fonts/`, or a commented placeholder.
- Update starter placeholders (header, footer, archive, single, search, 404,
  content parts) to the new tokens so nothing uses removed classes.

## Phase 4: Assets

- **Icons**: SVG to `assets/images/icons/<name>.svg`: `currentColor` for
  every fill and stroke, `aria-hidden="true" focusable="false"`, keep the
  viewBox. Output with `sdbx_icon()` / `sdbx_the_icon()`.
- **Logos and badges**: SVG first (PNG exports of vector groups can come back
  blank). Check composite SVGs render: open them in the browser.
- **Photos**: use the raw image fills. Look at every photo: crop out browser
  or lightbox chrome, black bands and watermarks, and flag the licence in the
  docs. Apply the design's rotation or flip. Save as JPEG, at most 2400px
  wide, to `seed/media/<slug>.jpg`, and write alt text from what the photo
  shows.
- Never invent brand assets. Note anything missing.

## Phase 5: Global

### Missing header or footer frames

The brief's header and footer links are optional. When one isn't given:

1. **Find it in the template frames.** Most page frames include the header
   and footer: use the top and bottom of the Homepage frame (then the
   others), at each size given. If the frames show different versions
   (e.g. over a hero and on a plain page), build both states.
2. **If no frame shows it, derive it** from the design system and the
   templates: logo, type, colours, button style and spacing.
   - Header: logo (linked home), primary navigation from the page tree,
     a call-to-action button if the designs use one (e.g. Contact), the
     menu toggle on phones.
   - Footer: logo, footer menu, contact details and social links from the
     brief or outline, legal links (Privacy Policy, Terms), copyright with
     the current year. Use the darkest brand colour or the base text colour
     as the background, checked for contrast.
   Never invent content (addresses, phone numbers, social accounts): leave
   those fields empty in Site Settings and list them as missing.
3. Apply the size rules above (desktop ↔ mobile) to the result.
4. Record the source of each part (*designed*, *taken from a template
   frame*, or *derived*) in `docs/design-notes.md`, and list derived parts
   for designer sign-off with the extrapolated sizes.

### Build

Header (with the overlay variant if heroes sit under it: add hero layouts to
the `sdbx_overlay_header_layouts` filter), primary navigation with dropdowns
(`inc/navigation.php` + `nav.js`; set `data-nav-desktop` to the breakpoint you
use), the phone menu, footer, menu locations (`inc/setup.php`), Site Settings
fields (`acf-json/group_sdbx_site_settings.json`), shared components
(`template-parts/components/`).

## Phase 6: Templates

Start with the template most pages use (usually Default), then the rest in
brief order. For each:

1. Add its layouts to `acf-json/group_sdbx_page_sections.json` with stable
   keys: `layout_sdbx_<layout>`, `field_sdbx_<layout>_<field>`. Edit the JSON
   with a script, keep field order matching the page, and set `modified`.
2. Write `template-parts/flexible/<layout-with-hyphens>.php` and any
   components and JS modules (`resources/js/modules/`, init from `app.js`).
3. Content types: `inc/<type>.php` (register on `init`, add to
   `functions.php`), ACF group, single/archive output.
4. Run `npm run build` and `npm test` (the theme-rules test checks keys,
   layout/template pairs and hex colours).

## Phase 7: Content

Write `seed/site.json` (`docs/build/seed-format.md`) from the brief and the
designs: options (permalinks `/%postname%/`, front page, posts page, site
title), media, terms, the full page tree with templates, sample posts (dated
after WordPress's "Hello world!" so they lead listings), ACF fields for every
page's sections and Site Settings using the design's copy, and menus.

`tools/wp eval-file tools/seed/apply.php seed/site.json dry-run`, read the
plan, then run it without `dry-run`. It's additive and safe to re-run.

CLAUDE.md allows database writes only on a specific request. The request is
the brief's **Content** decision ("populate the local site…") together with the
developer running `/build-site`. If the brief's Content section says not to
populate, skip this phase. Write nothing outside the seed, and delete nothing.

## Phase 8: Verify and fix

For each template, then the whole site:

1. `npm run build`, `composer check`, `npm test`, `npm run lint:js`.
2. Smoke every page in the brief (Tools table).
3. Screenshots at 375, 1024 and 1440 (and each Figma frame's width). For
   designed sizes, open each next to the Figma screenshot and compare:
   layout, spacing, type sizes, colours, image crops, alignment. For
   extrapolated sizes, check against the responsive plan: nothing missing
   or reordered, consistent with the designed size, readable line length,
   no cramped or stretched elements. Also check widths in between (320, 640,
   768, 1280) for awkward breakpoints. Fix differences and re-capture.
4. `check.mjs` on every page at all three widths: zero errors. Review the
   warnings (text over images: check by eye).
5. Interactions with `eval.mjs`: menus (click, hover, Escape returns focus),
   carousels, expanding panels, dialogs. Every control works by keyboard.
6. Robustness: long titles, missing optional images or links (read the
   template code paths), no horizontal scroll at 320px.
7. If axe-core or Lighthouse are installed, run them. If not, record that
   they were skipped.

Fix, rebuild, re-run. Stop after five rounds on one problem and record it.

## Phase 9: Handoff

- Update `docs/content-model.md` (what was built, deviations, missing content),
  `docs/acf.md` (field group table), `docs/progress.md` (checklist done, checks
  run) and `docs/architecture.md` if you added modules.
- If you worked around a Figma tool problem, call `send_feedback`.
- Commit (if allowed). Never push or deploy.
- Report to the developer: what was built (templates, layouts, content
  types), content added locally, design deviations for designer sign-off
  (contrast, missing states, extrapolated sizes, derived header or footer,
  inferred design system),
  missing content or assets,
  open questions with
  the defaults used, and the checks run and skipped. Only claim checks that ran.
