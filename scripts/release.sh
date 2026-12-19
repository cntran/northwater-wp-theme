#!/usr/bin/env bash
# Build a production copy of the theme in dist/<theme>/ plus dist/<theme>.zip,
# containing only the files listed as release files (see .distignore).
# For uploads outside LocalWP (manual SFTP, client hand-off, another host).
set -euo pipefail

cd "$(dirname "$0")/.."
slug="$(basename "$PWD")"
out="dist/$slug"

npm run build

rm -rf dist
mkdir -p "$out"
rsync -a --exclude-from=.distignore ./ "$out/"
(cd dist && zip -qr "$slug.zip" "$slug")

echo "Release ready: dist/$slug/ and dist/$slug.zip"
