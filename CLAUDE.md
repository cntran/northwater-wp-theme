# SDBX Studio WordPress theme

PHP 8.1, ACF Pro, Tailwind CSS 3.4.x, vanilla JS with esbuild, LocalWP and WP Engine.
Start with `docs/README.md`. Inspect existing code and reuse native WordPress APIs, functions and components. Keep changes simple and preserve the build process.

## Project

This is a custom WordPress theme developed
by SDBX Studio.

Read docs/project-brief.md before beginning
project-specific development.

To build a whole site from Figma, the developer fills in
docs/project-brief.md and runs `/build-site` (`.claude/skills/build-site/`,
guide: docs/build/README.md).

## Scope and approvals

- Work locally and edit only this theme. Leave core, plugins (including ACF),
  uploads, `wp-config.php` and the managed block in `app/public/.wpe-push-ignore`
  untouched. Change push exclusions in `config/push-ignore.txt`.
- Preserve client content. Never delete it. Write to the database only when the
  user requests that specific change. First verify the local URL with
  `wp option get home` in Local’s site shell, where WP-CLI is on PATH, or with
  `tools/wp option get home` from any terminal.
- Running `/build-site` or `npm run seed` is a request to add the brief's content
  to the local database through `tools/seed/apply.php`, which only adds and
  fills empty fields.
- Get approval before deploying, installing plugins, adding React, jQuery,
  page builders or new npm/Composer dependencies. Stay on Tailwind 3.4.x.
- Never access production credentials, expose secrets or commit database exports.
  Read secrets from constants defined outside the theme in `wp-config.php`.
- Never hand-edit generated files in `assets/dist/`.

## Figma and content

- Use Figma MCP to retrieve desktop and mobile screenshots and design context. Measure typography, spacing, colors and layout. Identify reusable components.
- Document missing requirements and flag accessibility conflicts. Preserve
  accessibility when designs conflict with it. Never invent brand assets.
- Keep client content editable. Use native menus and ACF Pro Flexible Content
  for modular sections unless directed otherwise. Store definitions in
  `acf-json/` with stable, unique keys. Handle missing or empty fields gracefully.

## Theme conventions

- **PHP** — Add features in `inc/` and register them in `functions.php`.
  Prefix custom identifiers with `sdbx_` and template variables with `$sdbx_`.
  Use the `sdbx-theme` text domain.
- **Components** — Put reusable markup in `template-parts/components/`.
  Pass data via `$args` and document keys in the header comment.
- **Sections** — Pair a layout in `acf-json/group_sdbx_page_sections.json`
  with `template-parts/flexible/{layout-with-hyphens}.php`. See `docs/acf.md`.
- **Images** — Return attachment IDs from ACF. Always use `sdbx_image()` or
  `sdbx_acf_image()` with a `sizes` preset. Use WordPress responsive image
  APIs such as `wp_get_attachment_image()` inside helpers.
- **CSS** — Use mobile-first, statically detectable Tailwind utilities and
  existing design tokens. Reserve `@layer components` in `resources/css/app.css`
  for repeated patterns or markup outside theme control. Minimize arbitrary
  values and redundant classes. Justify inline styles and `!important`.
  Avoid absolute positioning for normal flow and fixed heights for variable content.
- **JS** — Export `init...()` from `resources/js/modules/` and call it from
  `resources/js/app.js`. Use `data-*` hooks. Prefer native browser features
  and minimize DOM updates and event listeners.

## PHP and WordPress

- Follow WordPress PHP Coding Standards. Use descriptive names and strict
  comparisons where appropriate. Avoid deprecated APIs and unnecessary globals.
- Validate and sanitize input. Escape output by context with `esc_html()`,
  `esc_attr()`, `esc_url()` or `wp_kses_post()`. Use nonces and capability
  checks where appropriate. Prepare custom SQL.
- Minimize queries and AJAX requests. Avoid queries in loops. Reset post data
  after custom loops. Use WordPress caching APIs where useful and preserve
  WP Engine and Cloudflare compatibility. Verify features and plugin assets
  are unused before disabling them.

## Content Management & ACF

### General Principles

- Maximize content editability through the WordPress CMS.
- Assume non-technical staff will manage website content.
- Avoid hardcoding user-facing content into PHP templates.
- Prioritize an intuitive, uncluttered editing experience.
- Preserve design consistency while allowing content flexibility.
- Use native WordPress functionality wherever practical.
- Use ACF Pro for structured content and custom functionality.

### Native WordPress Content

Use native WordPress fields wherever appropriate:

- Post title for primary page headings.
- Default content editor (the_content) for primary body content,
  including paragraphs, headings, lists, links and inline images.
- Featured image for primary page imagery where appropriate.
- Excerpt for introductory text and listing summaries.
- WordPress menus for navigation.
- Categories and taxonomies for content classification.

Do not duplicate native WordPress fields in ACF without a
specific functional or design requirement.

### ACF Field Selection

Select the most appropriate field type based on the content
and intended editing experience:

- Text: Short headings, labels and subtitles.
- Textarea: Short multiline content without formatting.
- WYSIWYG: Secondary rich text content.
- Image: Editable photography, graphics and backgrounds.
- Gallery: Collections of images.
- Link: Buttons, CTAs and internal or external links.
- Repeater: Repeatable structured content such as FAQs,
  statistics, cards and testimonials.
- Flexible Content: Modular page sections that editors
  need to add, remove or reorder.
- Relationship: Curated collections of existing posts.
- Post Object: References to individual posts or pages.
- True/False: Optional features and visibility controls.
- Select: Predefined layout or style variations.
- Group: Related fields belonging to a single component.
- Options Pages: Shared sitewide content and settings.

### Field Organization

- Organize field groups logically by template and section.
- Match the CMS field order to the visual page order.
- Use descriptive, human-readable field labels.
- Provide concise instructions where necessary.
- Use tabs, accordions and conditional logic to reduce clutter.
- Use consistent snake_case field names.
- Reuse field definitions across common components.
- Store ACF field group definitions in version-controlled
  ACF Local JSON.
- Avoid unnecessary fields and excessive nesting.

### Template Architecture

- Analyze each Figma design before determining its
  content structure.
- Determine which content belongs in native WordPress
  fields and which requires ACF.
- Separate editable content from presentation and layout.
- Keep styling, spacing and responsive behavior in code.
- Avoid exposing arbitrary design controls to editors.
- Support variable content lengths and image dimensions.
- Gracefully handle empty optional fields.
- Do not render empty sections or unnecessary markup.
- Use dynamic WordPress queries for automatically
  populated content.
- Avoid duplicating content across pages.

### Implementation Workflow

Before implementing each unique template:

1. Analyze the Figma design.
2. Identify all editable content and reusable components.
3. Determine the appropriate native WordPress and ACF fields.
4. Document the proposed content structure in
   docs/content-model.md.
5. Implement the template and associated field groups.
6. Populate the fields with available design content
   in the local development environment.
7. Verify that content can be edited through WordPress
   without modifying code.
8. Verify that content changes do not break the layout.

## HTML and accessibility

Target WCAG 2.2 AA and follow the HTML Living Standard.

- Use semantic landmarks, one primary H1 per page, logical headings, unique IDs
  and valid, shallow nesting. Prefer native elements over ARIA. Use buttons for
  actions, links for navigation and associated labels for form controls.
- Provide a skip link, full keyboard access, visible focus and logical focus
  order across menus, accordions, dialogs and forms.
- Ensure adequate contrast and cues beyond color. Support zoom, text resizing
  and `prefers-reduced-motion`. Give informative images meaningful alt text
  and decorative images `alt=""`.

## Performance

Aim for Lighthouse Performance 95+ and 100 each for Accessibility, Best Practices
and SEO on mobile and desktop. Investigate Performance below 90.

- Target LCP ≤ 2.5 s, INP ≤ 200 ms, CLS ≤ 0.1, FCP ≤ 1.8 s and TBT ≤ 200 ms.
  Minimize TTFB.
- Serve appropriately sized images with `srcset`, `sizes` and dimensions.
  Prefer WebP or AVIF where supported. Optimize SVGs. Use HTML images for
  important content and likely LCP elements. Lazy-load below the fold, never
  the primary hero or LCP image. Apply `fetchpriority="high"` when beneficial.
- Enqueue only needed assets. Minify production CSS and JS, remove unused CSS,
  defer compatible noncritical scripts and limit render blocking, third-party
  overhead and long main-thread tasks. Prevent shifts from delayed CSS and fonts.
- Prefer licensed, self-hosted WOFF2 with limited variants and suitable
  `font-display`. Preload only critical resources with a measurable benefit.
- Never target Lighthouse detection or sacrifice functionality, analytics,
  consent or accessibility for scores. Preserve maintainability over marginal gains.

## Verification and handoff

Use `npm run dev` for watch mode. Run applicable checks before finishing.

1. Run `composer check` (PHP lint, WPCS and unit tests) and `npm test`
   (JS and PHP tests). Run `npm run lint:js` for JS changes.
2. Run `npm run build` for production assets and before every push. If the
   theme is active, run `npm run test:smoke` in Local’s site shell (read-only).
3. Validate rendered HTML and resolve errors. Check PHP warnings, notices,
   fatal errors and browser console errors. Compare mobile, tablet and desktop
   layouts with Figma. Test missing and long content, overflow and layout shifts.
4. Run `node tools/browser/check.mjs` on changed pages (it runs axe-core when
   installed). Manually check keyboard navigation, focus, headings and forms.
5. Audit completed templates with Lighthouse on mobile and desktop. Record
   initial and final scores. Identify the LCP element and investigate blocking
   resources, layout shifts, unused CSS/JS and oversized images.

For failures, diagnose the cause, fix it, rebuild affected assets, rerun failed
checks and check for regressions. Stop after five iterations or when meaningful
progress stops. Never change tests to hide failures.

Update `docs/` for behavior changes and `docs/progress.md` after each major task.
Report changes and files, assumptions, checks run and skipped (with reasons),
before/after scores, code and accessibility violations, remaining issues and
recommendations. Flag hosting, integration or client constraints. Only claim
a pass for checks actually run.
