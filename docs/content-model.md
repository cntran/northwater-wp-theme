# Content model: Northwater Conservancy

Content is created by `seed/site.json`. Home and Our Work use the Flexible
Sections template (`page-templates/flexible.php`); other pages use the default
template (title, featured image and editor content).

## Page sections (`group_sdbx_page_sections`)

Every layout also has `anchor` (text).

| Layout | Fields | Notes |
|---|---|---|
| `hero_carousel` | slides (repeater: heading, text, image, link) | Full-bleed slides under the transparent header; one slide renders without controls |
| `page_hero` | heading, text, image | Photo with a ridge-shaped bottom edge |
| `statement` | heading, statement, link, image, video | With image: image beside text. Video adds a play button that opens a dialog |
| `focus_areas` | heading, areas (repeater: title, text, image, link, variation) | Panels that expand on hover/focus; `variation` picks forest, lake or experience colour |
| `stats` | heading, stats (repeater: value, label) | Large numbers under a ridge edge; colours cycle |
| `link_list` | heading, image, items (repeater: link, image) | Hovering a link swaps the image |
| `latest_posts` | heading, link, category, count | Card scroller of recent posts |
| `projects` | heading, link, selection, focus_area, count | Card scroller of projects, optionally filtered by focus area |

## Content types

- **Posts** (News): featured image, excerpt, category.
- **Projects** (`project`, archive at `/projects/`): featured image, excerpt,
  Focus Area taxonomy (`focus_area`: Forests, Waters, Communities) and an
  optional donate link (`group_sdbx_project`).

## Menus

- `primary`: About, What We Do, Get Involved, Events, News, each with a dropdown.
- `footer_what_we_do`, `footer_ways_to_give`: footer columns (the menu name is the heading).
- `footer`: the unheaded third column.

## Site Settings (options page)

Header button, newsletter sign-up row, social links, address, phone, tax ID,
partner logos and the footer credit link.
