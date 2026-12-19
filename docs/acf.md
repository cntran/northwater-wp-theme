# ACF Pro

## Local JSON

Field groups load from and save to `acf-json/`. When you edit a field group
in the admin, ACF rewrites its JSON file: commit that file.

When a JSON file is newer than the database copy, ACF shows **Sync
available** under Custom Fields → Field Groups. Sync it to edit it in the
admin. You don't need to sync for the fields to work on the front end.

Rules:

- Edit field groups in the admin on your local site, then commit the JSON.
  Don't edit field groups on WP Engine: those changes aren't saved to the
  theme and will be overwritten by the next push.
- Never rename a field's key. Renaming a field's *name* orphans stored values.
- Post types and taxonomies created in ACF are also saved to `acf-json/`.

## Field groups included

| Group | Shows on | Fields |
|---|---|---|
| Page Sections | Pages using the **Flexible Sections** template | `sections` (Flexible Content, no layouts yet) |
| Site Settings | Site Settings options page | None yet |

Read options with `sdbx_option( 'field_name', $fallback )`.

## Flexible Content

`page-templates/flexible.php` calls `sdbx_render_sections( 'sections' )`.
Each row renders `template-parts/flexible/{layout}.php`, where underscores in
the layout name become hyphens (`media_text` → `media-text.php`).

The part receives:

| `$args` key | Value |
|---|---|
| `fields` | The row's values keyed by field name, already formatted by ACF |
| `layout` | Layout name |
| `index` | Row position from 0. Use it to treat the first section as above the fold |

Every layout also has an `anchor` field; use `sdbx_section_id( $args )` for
the section's `id`.

No layouts yet. They are added as each template is built from Figma; see
[content-model.md](content-model.md).

### Adding a layout

1. Custom Fields → Page Sections → Sections → add a layout. Give it a
   `snake_case` name. Add an **Anchor ID** text field named `anchor`.
2. Save. ACF writes `acf-json/group_sdbx_page_sections.json`.
3. Create `template-parts/flexible/{name-with-hyphens}.php`. Start with a
   header comment listing the fields, and read them from `$args['fields']`.
4. Run `composer test`: a unit test fails if any layout has no template.

A layout without a template is skipped. Outside production an HTML comment
in the page source names the missing file.

### Image fields

Set image and gallery fields to return **Image ID**. IDs give responsive
`srcset` output through `sdbx_acf_image()`. See [images.md](images.md).
