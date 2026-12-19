# Responsive images

Output every image with the helpers in `inc/images.php`. They produce
`srcset`, a correct `sizes`, `loading="lazy"`, `decoding="async"` and the
attachment's alt text.

```php
echo sdbx_acf_image( $fields['image'], 'sdbx-lg', array(
	'sizes' => 'half',          // preset or a raw sizes string
	'class' => 'w-full h-auto',
) );

echo sdbx_featured_image( null, 'sdbx-xl', array(
	'sizes'    => 'wide',
	'priority' => true,         // the page's main above-the-fold image only
) );
```

## Sizes

| Size | Dimensions | Use |
|---|---|---|
| `sdbx-sm` / `-md` / `-lg` / `-xl` | 640 / 1024 / 1600 / 2400 wide, uncropped | General content |
| `sdbx-card`, `sdbx-card-2x` | 800×533, 1600×1066 cropped (3:2) | Cards, galleries |

The `$size` argument is the **largest** file the browser may pick. WordPress
adds every other size with the same aspect ratio to `srcset`.

After adding or changing sizes, regenerate thumbnails locally:
`wp media regenerate --only-missing`.

## `sizes` presets

`sizes` tells the browser the image's rendered width at each breakpoint.
Presets in `sdbx_image_sizes()`: `full`, `wide`, `half`, `third`, `card`.
Add project presets with the `sdbx_image_sizes_presets` filter. If a preset
doesn't match the layout, the browser downloads the wrong file.

## `priority`

Set `priority => true` on the largest image visible without scrolling (the
LCP image): it loads eagerly with `fetchpriority="high"`. Use it once per
page.

## Alt text

The attachment's alt text is used by default. Pass `'alt' => ''` for
decorative images, such as a card image whose title already names the link.
