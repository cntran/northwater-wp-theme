#!/usr/bin/env bash
# Start a client theme from this starter, inside a LocalWP site.
#
#   npm run new-project -- ~/"Local Sites"/client-name client-theme "Client Name"
#
# 1. Copies the theme (without dependencies, builds, git history or seed
#    media) to <site>/app/public/wp-content/themes/<theme-slug>.
# 2. Renames it (style.css, package.json, composer.json).
# 3. Resets per-project docs (brief template, empty progress log).
# 4. Creates a git repo with a first commit, installs dependencies, builds
#    (SKIP_INSTALL=1 skips installing and building).
#
# Then: activate the theme and ACF Pro in the new site, fill in
# docs/project-brief.md, and run /build-site in Claude Code.
set -euo pipefail

usage() { echo "Usage: npm run new-project -- <local-site-folder> <theme-slug> \"<Theme Name>\""; exit 2; }
[ $# -eq 3 ] || usage

site="${1%/}"
slug="$2"
name="$3"
starter="$(cd "$(dirname "$0")/.." && pwd)"

[[ "$slug" =~ ^[a-z0-9][a-z0-9-]*$ ]] || { echo "Theme slug must be lowercase letters, numbers and hyphens."; exit 2; }
[ -d "$site/app/public/wp-content/themes" ] || { echo "$site is not a LocalWP site folder (no app/public/wp-content/themes)."; exit 2; }

target="$site/app/public/wp-content/themes/$slug"
[ -e "$target" ] && { echo "$target already exists."; exit 2; }

echo "Copying the starter to $target"
rsync -a \
	--exclude node_modules --exclude vendor --exclude assets/dist --exclude dist \
	--exclude .git --exclude /.build --exclude /seed --exclude .phpunit.cache \
	--exclude .claude/settings.local.json \
	"$starter/" "$target/"

cd "$target"

# Names. The sdbx_ prefix and sdbx-theme text domain stay (see docs/new-project.md).
NAME="$name" SLUG="$slug" node -e '
	const fs = require("fs")
	const { NAME, SLUG } = process.env
	let css = fs.readFileSync("style.css", "utf8")
	css = css.replace(/^Theme Name:.*$/m, `Theme Name: ${NAME}`)
		.replace(/^Description:.*$/m, `Description: ${NAME} theme by SDBX Studio, built from the SDBX starter.`)
		.replace(/^Version:.*$/m, "Version: 0.1.0")
	fs.writeFileSync("style.css", css)
	for (const file of ["package.json", "composer.json"]) {
		const json = JSON.parse(fs.readFileSync(file, "utf8"))
		json.name = file === "composer.json" ? `sdbxstudio/${SLUG}` : SLUG
		json.description = `${NAME} WordPress theme`
		if (file === "package.json") json.version = "0.1.0"
		fs.writeFileSync(file, JSON.stringify(json, null, 4) + "\n")
	}
	if (fs.existsSync("package-lock.json")) {
		const lock = JSON.parse(fs.readFileSync("package-lock.json", "utf8"))
		lock.name = SLUG
		lock.version = "0.1.0"
		if (lock.packages && lock.packages[""]) Object.assign(lock.packages[""], { name: SLUG, version: "0.1.0" })
		fs.writeFileSync("package-lock.json", JSON.stringify(lock, null, 4) + "\n")
	}
'

# Per-project docs start fresh.
cat > docs/progress.md <<MD
# Progress

## $(date +%Y-%m-%d)

- Theme created from the SDBX starter (\`npm run new-project\`).
MD
rm -f docs/content-model.md docs/design-notes.md

git init -q
git add -A
git commit -qm "Start $name theme from the SDBX starter"

if [ -z "${SKIP_INSTALL:-}" ]; then
	echo "Installing dependencies"
	npm install --no-fund --no-audit
	if command -v composer >/dev/null; then
		composer install --no-interaction
	else
		# Fall back to the Composer and newest PHP bundled with Local.
		local_composer="/Applications/Local.app/Contents/Resources/extraResources/bin/composer/composer.phar"
		local_php="$(ls -d "$HOME/Library/Application Support/Local/lightning-services"/php-*/bin/darwin*/bin/php 2>/dev/null | sort -V | tail -1)"
		if [ -f "$local_composer" ] && [ -n "$local_php" ]; then
			"$local_php" "$local_composer" install --no-interaction
		else
			echo "Composer not found: install it, then run composer install here."
		fi
	fi
	npm run build
fi

cat <<MSG

Done: $target

Next:
  1. In Local, start the site. In WP Admin, activate "$name" and ACF Pro
     (or: cd "$target" && tools/wp theme activate $slug).
  2. Fill in docs/project-brief.md (Figma links, templates, page tree).
  3. In this folder, run Claude Code and type /build-site.
MSG
