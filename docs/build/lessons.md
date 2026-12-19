# Lessons from earlier builds

Problems that cost time in earlier Figma-to-WordPress builds, and what to do
instead. Add to this list when a build hits something new.

## Figma

- **Plan limits**: the Figma MCP tools need a paid seat. On a Starter plan,
  calls stop after a handful. Check access in preflight, before writing code.
- **Sparse context**: `get_design_context` on a whole page often returns only
  metadata. Call it on the section frames (children) in parallel.
- **Asset URLs expire** after 7 days. Download them as soon as you get them.
- **Exports**:
  - `download_assets` returns at most 20 SVGs.
  - A `use_figma` result is capped at 64 KB: export big SVGs in parts.
  - PNG exports of vector groups (logos, badges) can come back blank: export
    SVG and render PNG yourself if you need one.
  - A child vector exported alone loses `fill="none"` inherited from its
    parent and renders as a black shape: check composite SVGs in a browser.
- **Photos aren't always clean.** One hero "photo" was a screenshot of a
  lightbox, with a black band, viewer controls and a photographer's
  watermark. Look at every image. Crop and flag the licence.
- **Transforms**: a fill can be rotated 180° or cropped in the frame. Apply
  the same transform to the file you import.
- **Motion data** can be a placeholder (translate 0 → 0). Don't build animation
  for it.
- **Labels in the design**: underline colours, numbers and copy can be
  inconsistent between repeated cards. Follow the data (e.g. colour by
  category), not the mockup, and note it.

## Fonts

- When the licensed font files aren't there yet, the fallback is usually
  wider. Headlines and big numbers overflow at tablet widths. Size giant type
  with container queries (`font-size: min(token, 15cqi)`) on a
  `container-type: inline-size` parent, and test at 1024px.

## Tailwind

- Utilities override component classes of the same specificity. Don't put a
  `text-*` size utility on an element whose size a component rule sets.
- Elements hidden with the `hidden` attribute still show if a class sets
  `display` (`flex`, `inline-flex`). Add `.thing[hidden] { @apply hidden; }`.
- Only static class names are detected. Build variant maps in PHP
  (`'forest' => 'bg-forest'`), never `'bg-' . $color`.
- No hex colours outside `tailwind.config.js` (the theme-rules test fails).

## Accessibility

- Brand mid-tones (greens, terracottas, light blues) often fail 4.5:1 for
  white text or as text on white. Add `-dark` tokens for buttons and small
  text; keep the base colour for decoration (bars, borders, large text).
- Light text on a dark brand blue used for hover/current states fails for
  small text: use underline plus white instead.
- Use `currentColor` in icons. A white stroke vanished on a white header.
- Hover-only content (expanding panels, image swaps) must also respond to
  focus and tap, and show content by default on touch layouts.
- Carousels: no autoplay; labelled arrows and dots; slide changes announced
  in an `aria-live` region; hidden slides use the `hidden` attribute.
- Decorative images need `alt=""` (the image helper keeps it); content
  images need real alt text.

## Layout

- `sr-only` text inside a horizontally scrolling list made a phone page
  973px wide: give list items `position: relative`.
- Long words in big type overflow narrow columns: `min-w-0` on flex/grid
  children, and check 1024px.
- SVG "ridge" edges: an edge shape that's mostly solid fill adds a huge white
  block. Position it at the bottom and translate it down (`translate-y-[85%]`)
  inside an `overflow-hidden` section so only the edge shows.
- Decorative shapes over content (mountains in a footer) can cover links:
  put them in a positioned wrapper behind the content.

## WordPress

- **Permalinks** are Plain after a fresh install, so the smoke test's 404
  check fails. The seed sets `/%postname%/`.
- **Sample posts**: date them after "Hello world!" so they lead listings.
- **Custom post types**:
  - Flush rewrites after registering one (the seed does).
  - A taxonomy slug nested under the post type's slug (`projects/area`)
    404s, because the post rules match first. Give the taxonomy its own base.
- **Archive titles** read "Archives: Projects": filter
  `get_the_archive_title_prefix` for custom types.
- **Images**:
  - WordPress 6.7 adds `sizes="auto"` to lazy images. The theme turns this
    off and passes explicit `sizes`.
  - Images in hidden carousel slides stay lazy and never load in headless
    screenshots. The screenshot tool caps the wait.

## Verification

- Image viewers cache by file path. The screenshot tool writes a new folder
  each run. Don't reuse file names.
- Headless Chrome windows can't go below about 500px. The tools use device
  emulation instead (phones get mobile emulation below 768px).
- CDN scripts (axe from a CDN) can be blocked by agent safety rules. Run
  axe from `node_modules` only, after the developer approves installing it.
