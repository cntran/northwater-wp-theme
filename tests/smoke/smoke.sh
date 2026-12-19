#!/usr/bin/env bash
# Smoke test against the running local site (LocalWP).
#
# Checks the theme is active, key URLs return the expected status, and no
# PHP errors appear in the HTML. Read-only: it never writes to the database.
#
# Run from the theme folder (any terminal; Local's site shell not required):
#   npm run test:smoke
# Extra paths: SMOKE_PATHS="/about/ /contact/" npm run test:smoke
set -uo pipefail

theme="$(basename "$(cd "$(dirname "$0")/../.." && pwd)")"
fail=0

pass() { printf '  \033[32mPASS\033[0m %s\n' "$1"; }
bad()  { printf '  \033[31mFAIL\033[0m %s\n' "$1"; fail=1; }

# Use wp on PATH (Local's site shell), else tools/wp (finds the Local site).
if ! command -v wp >/dev/null; then
    wp() { "$(dirname "$0")/../../tools/wp" "$@"; }
fi

home="$(wp option get home 2>/dev/null)" || { echo "WP-CLI could not reach the site. Is it running in Local?"; exit 2; }
echo "Site: $home"

active="$(wp theme list --status=active --field=name 2>/dev/null)"
[ "$active" = "$theme" ] && pass "theme '$theme' is active" || bad "active theme is '$active', expected '$theme'"

wp plugin is-active advanced-custom-fields-pro 2>/dev/null && pass "ACF Pro active" || bad "ACF Pro is not active"

check() {
    local path="$1" expect="$2" body status
    body="$(mktemp)"
    status="$(curl -sk -o "$body" -w '%{http_code}' "$home$path")"
    if [ "$status" != "$expect" ]; then
        bad "$path returned $status (expected $expect)"
    elif grep -qE '(Fatal error|Parse error|Warning|Notice|Deprecated)</b>:|<b>(Fatal error|Warning|Notice|Deprecated)' "$body"; then
        bad "$path contains a PHP error"
    elif [ "$expect" = 200 ] && ! grep -q 'assets/dist/css/app.css' "$body"; then
        bad "$path does not load assets/dist/css/app.css (run npm run build)"
    else
        pass "$path -> $status"
    fi
    rm -f "$body"
}

check "/" 200
check "/?s=test" 200
check "/sdbx-smoke-test-missing-page/" 404
for p in ${SMOKE_PATHS:-}; do check "$p" 200; done

exit $fail
