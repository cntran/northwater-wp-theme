# Deployment (LocalWP → WP Engine)

## Every push

1. `npm run build`
2. Push from LocalWP (Magic Sync or full push).

WP Engine never runs `npm` or a build. It serves the files in
`assets/dist/` exactly as they were on your machine when you pushed. If you
push after `npm run dev`, the live site gets unminified development files,
and the WordPress admin on WP Engine shows a warning until you build and
push again.

## What gets pushed

LocalWP copies the site folder (`app/public`) to WP Engine with rsync. It
does not use git, `.gitignore` or `.distignore`. It reads the site's
`app/public/.wpe-push-ignore` as an rsync exclude list.

Things you might expect to be skipped but are not, unless excluded:
`node_modules` (in a full push), source files, tests, docs, config files.

## How the theme keeps `.wpe-push-ignore` correct

The rules live in `config/push-ignore.txt`. The theme writes them into a
managed block in `app/public/.wpe-push-ignore`:

```
# >>> sdbx-theme:<theme-folder> (managed by the theme; ...)
node_modules/
/wp-content/themes/<theme-folder>/resources/
...
# <<< sdbx-theme:<theme-folder>
```

It happens automatically:

- on `npm install`, `npm run dev` and `npm run build`
  (`scripts/ensure-push-ignore.mjs`), and
- on theme activation and admin page loads, on local sites only
  (`inc/push-ignore.php`). If the file can't be written, an admin notice
  says so.

Only the theme's own block is ever changed. Your own lines above or below
it are kept. Each theme gets its own block, named after its folder.

To change the rules, edit `config/push-ignore.txt` and run
`npm run ensure:push-ignore`. Never edit inside the block.

### Pattern format

These are rsync patterns, relative to `app/public`:

| Pattern | Matches |
|---|---|
| `/wp-content/themes/x/resources/` | That one folder |
| `node_modules/` | Any folder named `node_modules` |
| `/wp-content/themes/x/.*` | Dotfiles in the theme root |

Excluded files already on WP Engine are left alone, not deleted.

### Sites not built on this theme

The rule only covers sites using this theme. For other sites, add at least
`node_modules/` to `app/public/.wpe-push-ignore` by hand.

## Checking before a push

Dry-run what a full push would send from the theme, using Local's bundled rsync:

```bash
RSYNC="/Applications/Local.app/Contents/Resources/extraResources/bin/rsync/darwin/rsync"
cd "path/to/app/public"
"$RSYNC" -rn --exclude-from=.wpe-push-ignore --out-format='%n' ./ /tmp/empty/ | grep "themes/<theme-folder>/"
```

## Outside LocalWP

`npm run release` builds and writes `dist/<theme>/` and `dist/<theme>.zip`
with only release files (rules in `.distignore`). Use it for SFTP uploads or
hand-offs.
