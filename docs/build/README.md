# Automated site builds (Figma → WordPress)

Describe the site in one file, then let Claude Code build it: tokens,
header, footer, every template, ACF fields, a filled-in local site, and a
verification pass. The developer reviews the result.

## Start a new site

1. **Create the site in Local** (PHP 8.1+), install and activate ACF Pro.
2. **Create the theme** from this starter:

   ```bash
   npm run new-project -- ~/"Local Sites"/client-name client-theme "Client Name"
   ```

   It copies and renames the theme into the site, starts a git repo and
   installs dependencies. Activate the theme in WP Admin (or
   `tools/wp theme activate client-theme`).
3. **Fill in `docs/project-brief.md`** in the new theme:
   - the Figma file;
   - design system frames (optional: found in the file, or inferred from
     the templates, if missing);
   - one link per template: desktop, mobile, or both. A missing size is
     extrapolated so every page is responsive, and flagged for the designer;
   - header and footer frames (optional: taken from the template frames,
     or derived, if missing);
   - the page tree, with each page's template.

   In Figma, use Share → Copy link to selection, so the link has a `node-id`.
   Check the **Decisions** defaults.
4. **Run the build.** Open Claude Code in the theme folder and type:

   ```
   /build-site
   ```

   It runs without stopping (unless the brief asks for a review stop),
   commits each phase on a `build/<project>` branch, and ends with a report.
   If a session ends midway, run `/build-site` again: it resumes from the
   checklist in `docs/progress.md`.
5. **Review**:
   - the report;
   - `docs/content-model.md` (deviations, missing content, open questions);
   - the site at phone, tablet and desktop sizes.

   Then merge the branch.

Requirements: Figma MCP connected with a paid Figma seat, Google Chrome,
Node 22+, Composer.

## What the agent does

| Phase | Output |
|---|---|
| 0. Preflight | Checks the brief, Local site, ACF, Figma access, git; writes the build checklist |
| 1. Design inventory | `docs/design-notes.md`; Figma screenshots in `.build/figma/` |
| 2. Content model | `docs/content-model.md`: layouts, fields, content types, accessibility fixes |
| 3. Foundations | `tailwind.config.js` tokens, base and component CSS |
| 4. Assets | Icons (`assets/images/icons/`), logos, photos (`seed/media/`) |
| 5. Global | Header, navigation, footer, menu locations, Site Settings |
| 6. Templates | ACF layouts (`acf-json/`), `template-parts/flexible/`, components, JS |
| 7. Content | `seed/site.json`, applied to the local site |
| 8. Verify | Code checks, smoke test, screenshots compared with Figma, page checks, interaction tests |
| 9. Handoff | Docs updated, commits, report |

The steps are in `.claude/skills/build-site/SKILL.md`. Edit that file to
change how every future site is built.

## Tools (usable by hand too)

Run these from the theme folder.

| Command | Does |
|---|---|
| `tools/wp …` | WP-CLI for this theme's Local site from any terminal |
| `npm run seed` (or `… dry-run`) | Applies `seed/site.json` (additive, never deletes): [seed-format.md](seed-format.md) |
| `npm run screenshot -- URL --widths 375,1024,1440` | Full-page screenshots in `.build/screens/<time>/` |
| `npm run check:pages -- URL…` | Accessibility, contrast, overflow, console, network and PHP checks |
| `node tools/browser/eval.mjs URL WIDTH 'js'` | Runs JavaScript on a page (measure, click, test) |

None of `tools/`, `seed/` or `.build/` is deployed or released.

## Improving the system

After each build, add what went wrong to [lessons.md](lessons.md) and new
reusable sections to [patterns.md](patterns.md). If a site is a good
example, copy its key files into `reference/<site>/`. Changes to the
starter reach new sites through `npm run new-project`.

## Optional extras (need approval to install)

- `axe-core` (dev dependency): `check:pages` then also runs axe's WCAG 2.2 rules.
- `lighthouse` (dev dependency): Lighthouse scores in Phase 8.
