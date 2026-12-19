# Project brief

<!--
Fill this in, then run `/build-site` in Claude Code from the theme folder.
The agent builds everything listed here from Figma (docs/build/README.md).

Required: Project, Local site, Figma, Templates, Pages.
Everything else is optional: leave a section out and the default in
"Decisions" applies. Delete these comments when you're done if you like.

Figma links: in Figma, select the frame, then Share → Copy link to
selection (the URL must contain node-id=).
-->

## Project

- Name: Client Name
- Type: Nonprofit marketing website
- Language: en-US

## Local site

- URL: https://client-name.local
<!-- The site must be running in Local, with this theme and ACF Pro active. -->

## Figma

- File: https://www.figma.com/design/FILEKEY/File-Name

### Design system (optional)

<!--
Frames with colours, type styles, buttons, components. Optional: without
links, the agent looks for a styles or components page in the file, then
infers the design system from the template frames.
-->
- Styles: https://www.figma.com/design/FILEKEY/File-Name?node-id=1-2
- Components: https://www.figma.com/design/FILEKEY/File-Name?node-id=1-3

### Global

<!--
Header and footer frames, and any navigation states (open menu, dropdowns).
All optional: without a link, the agent takes the header and footer from the
template frames, or derives them from the design system if no frame shows
them, and flags them for designer sign-off.
-->
- Header: https://www.figma.com/design/FILEKEY/File-Name?node-id=1-4
- Header over hero (optional): https://www.figma.com/design/FILEKEY/File-Name?node-id=1-5
- Dropdown / open menu (optional): https://www.figma.com/design/FILEKEY/File-Name?node-id=1-6
- Footer: https://www.figma.com/design/FILEKEY/File-Name?node-id=1-7

## Templates

<!--
One heading per unique page design. The names are used in Pages below.
Give at least one of Desktop or Mobile; add Tablet if it's designed.
A size that isn't given is extrapolated from the one that is (and from
templates that have both), so every template is fully responsive. The
agent records how in docs/design-notes.md for designer sign-off.
"Default" is the fallback for pages without their own design.
-->

### Homepage
- Desktop: https://www.figma.com/design/FILEKEY/File-Name?node-id=10-1
- Mobile: https://www.figma.com/design/FILEKEY/File-Name?node-id=10-2

### Landing
- Desktop: https://www.figma.com/design/FILEKEY/File-Name?node-id=11-1

### Default
- Desktop: https://www.figma.com/design/FILEKEY/File-Name?node-id=12-1

## Pages

<!--
Format: `- Page title — Template`. Indent two spaces for child pages.
Optional after the template, in brackets: [front page], [posts page],
[slug: custom-slug], [not in menu].
The primary menu follows this tree (top level + one level of children)
unless "Menus" below says otherwise.
-->

- Home — Homepage [front page]
- About — Landing
  - Our Story — Default
  - Team — Default
- Services — Landing
- News — Default [posts page]
- Contact — Default
- Privacy Policy — Default [not in menu]

## Content types (optional)

<!--
Posts and pages exist already. List anything else the design shows as a
repeated, listable thing (projects, events, team members, resources), with
its fields and any categories. Say "none" to keep to posts and pages.
-->

- Posts: news articles (category, featured image, excerpt)

## Menus (optional)

<!-- Only if the menus differ from the page tree, e.g. footer menus. -->
- Footer column 1: About, Our Story, Team
- Footer legal: Privacy Policy

## Content

<!-- Where real content comes from. -->
- Copy: use the text in the Figma designs (including placeholder text).
- Images: use the images in the Figma designs.
- Sample posts: 4 per post type, using design copy.

## Assets (optional)

<!-- Files the design needs that Figma can't provide. -->
- Fonts: none yet (licensed; reference by name with a fallback)
- Logo: from Figma

## Integrations (optional)

<!-- Forms, newsletter, maps, donations, analytics: provider and placement. -->
- Newsletter: link to a page for now

## Decisions

<!--
Defaults the agent uses instead of stopping to ask. Change any you
disagree with before running the build.
-->

- Breakpoints: Tailwind defaults (sm 640, md 768, lg 1024, xl 1280, 2xl 1536).
- Colours: every colour is a named token in `tailwind.config.js`; no hex in templates.
- Fonts without files: reference the family by name with the closest common fallback.
- Accessibility conflicts: WCAG 2.2 AA wins; the agent adjusts the design minimally and lists every change.
- Unknown content structure: the agent picks the simplest editable option and records it in `docs/content-model.md`.
- Missing sizes (desktop or mobile): extrapolated from the size that exists, following the rules in the build skill, and flagged for designer sign-off.
- Missing design system links: a styles or components page in the file is used, otherwise colours, type, spacing and components are inferred from the template frames.
- Missing header or footer: taken from the template frames, or derived from the design system, and flagged for designer sign-off.
- Missing pages (single post, archive, 404, search): the agent derives them from the other templates and the design system.
- Content: populate the local site with the design's content (additive; nothing is deleted).
- Commits: commit after each build phase on a `build/` branch. Never push.
- Review stop: none (build everything, then report). Set to "content model" to pause after the content model for approval.

## Requirements

- Match the approved Figma designs.
- Everything editable in WordPress (sections, menus, footer, calls to action).
- WCAG 2.2 AA.
- Lighthouse: Performance 95+, Accessibility, Best Practices and SEO 100.

## Restrictions

- Local development only. No deployment.
- No live email delivery or analytics.
