# Seed file format (`seed/site.json`)

`tools/seed/apply.php` creates a site's local content from this file:

```bash
tools/wp eval-file tools/seed/apply.php seed/site.json dry-run   # show the plan
tools/wp eval-file tools/seed/apply.php seed/site.json           # apply
tools/wp eval-file tools/seed/apply.php seed/site.json force-fields  # also overwrite filled ACF fields
```

It's additive and safe to re-run. It creates what's missing, fills empty
ACF fields, adds menu items only to menus it creates, and never deletes
anything. Images go in `seed/media/` (git-ignored, not deployed).

## References

Any string value can point at other content. References are resolved at
run time, after earlier parts of the file are created:

| Reference | Becomes |
|---|---|
| `@media:hero-lake` | Attachment ID of the seeded image with that slug |
| `@page:about/team` | Page ID (by path) |
| `@post:project/lake-clean-up` | Post ID (`type/slug`) |
| `@term:category/news` | Term ID (`taxonomy/slug`) |
| `@url:page:contact` | Page URL (also `@url:post:type/slug`, `@url:archive:project`, `@url:term:category/news`, `@url:home`) |
| `@@text` | The literal string `@text` |

## Example

```json
{
    "options": {
        "blogname": "Client Name",
        "permalink_structure": "/%postname%/",
        "show_on_front": "page",
        "page_on_front": "@page:home",
        "page_for_posts": "@page:news"
    },
    "media": [
        { "slug": "hero-lake", "file": "media/hero-lake.jpg", "alt": "Clear blue water along a rocky shore" },
        { "slug": "logo", "file": "media/logo.png", "alt": "Client Name" },
        { "slug": "texture", "file": "media/texture.jpg", "decorative": true }
    ],
    "terms": [
        { "taxonomy": "category", "slug": "news", "name": "News" }
    ],
    "pages": [
        { "title": "Home", "template": "page-templates/flexible.php" },
        {
            "title": "About",
            "template": "page-templates/flexible.php",
            "children": [
                { "title": "Our Story", "content": "First paragraph.\n\nSecond paragraph.", "image": "@media:hero-lake" },
                { "title": "Team", "slug": "our-team" }
            ]
        },
        { "title": "News" },
        { "title": "Privacy Policy", "status": "draft" }
    ],
    "posts": [
        {
            "type": "post",
            "title": "Lake clean-up raises record funds",
            "date": "2026-12-01 09:00:00",
            "excerpt": "Short summary.",
            "content": "Body text.",
            "image": "@media:hero-lake",
            "terms": { "category": ["news"] }
        }
    ],
    "fields": {
        "options": {
            "header_cta": { "title": "Donate", "url": "@url:page:donate", "target": "" }
        },
        "page:home": {
            "sections": [
                {
                    "acf_fc_layout": "hero",
                    "heading": "Keep the lake blue",
                    "image": "@media:hero-lake",
                    "link": { "title": "Learn more", "url": "@url:page:about", "target": "" }
                }
            ]
        }
    },
    "menus": [
        {
            "name": "Primary",
            "location": "primary",
            "items": [
                { "page": "about", "children": [ { "page": "about/our-story" }, { "page": "about/our-team" } ] },
                { "page": "news" },
                { "title": "Donate", "url": "https://example.org/donate" }
            ]
        }
    ]
}
```

## Parts

All parts are optional. They're applied in this order.

- **options**: WordPress options by name. Set when different. Permalinks are
  flushed at the end.
- **media**: `slug` (your reference name), `file` (relative to the seed file),
  `alt` (required unless `"decorative": true`), optional `title` and `caption`.
  Matched to earlier runs by slug.
- **terms**: `taxonomy`, `slug`, `name`, optional `parent` (slug) and `description`.
  The taxonomy must be registered by the theme.
- **pages**: a tree. Each page has `title` and optionally:
  - `slug` (defaults to the title);
  - `template` (a file such as `page-templates/flexible.php`; omit or
    `"default"` for `page.php`);
  - `content` (plain paragraphs separated by blank lines, or block HTML);
  - `excerpt`, `image`, `status` (default `publish`), `menu_order`;
  - `children`.

  Existing pages (same path) are left alone, except that a missing template
  or featured image is filled in.
- **posts**: any post type (`type`, default `post`). `title`, optional `slug`,
  `date`, `status`, `content`, `excerpt`, `image`, `terms`
  (`{ "taxonomy": ["slug"] }`). Skipped if the slug exists.
- **fields**: ACF values by target: `options`, `page:<path>`,
  `post:<type>/<slug>` or `term:<taxonomy>/<slug>`. Use field names, not
  keys. Flexible Content rows need `acf_fc_layout`. Image fields take
  `@media:` references; link fields take `{ "title", "url", "target" }`.
- **menus**: `name`, optional `location` (assigned if the location is empty),
  and `items`. Each item is one of `page`, `post` (`type/slug`), `archive`
  (post type), `term` (`taxonomy/slug`) or `url` (with `title`), plus
  optional `title` and `children`. Items are added only when the menu is new.
