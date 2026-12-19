#!/usr/bin/env node
/**
 * Write this theme's rules (config/push-ignore.txt) into a managed block in
 * the site's .wpe-push-ignore, which LocalWP passes to rsync when pushing
 * to WP Engine. Runs on `npm install`, `npm run dev` and `npm run build`.
 *
 * Only the block between the theme's markers is touched. If the theme isn't
 * inside a WordPress install (e.g. a standalone checkout or CI), it skips.
 * Set SDBX_SKIP_PUSH_IGNORE=1 to skip. The PHP twin is inc/push-ignore.php.
 */
import { existsSync, readFileSync, writeFileSync } from 'node:fs'
import path from 'node:path'
import { fileURLToPath } from 'node:url'

const MARK_START = '# >>> sdbx-theme:'
const MARK_END = '# <<< sdbx-theme:'

export function buildBlock(rulesTemplate, themePath, themeSlug) {
    const lines = rulesTemplate
        .split(/\r?\n/)
        .map((line) => line.trim())
        .filter((line) => line && !line.startsWith('#'))
        .map((line) => line.replaceAll('{{theme_path}}', themePath.replace(/^\/+|\/+$/g, '')))

    return (
        `${MARK_START}${themeSlug} (managed by the theme; edit config/push-ignore.txt, not this block)\n` +
        `${lines.join('\n')}\n` +
        `${MARK_END}${themeSlug}\n`
    )
}

export function mergeBlock(existing, block, themeSlug) {
    const slug = themeSlug.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')
    const pattern = new RegExp(
        // The slug must be followed by a space or end of line: 'demo' never matches 'demo-two'.
        `^# >>> sdbx-theme:${slug}(?=[ \\t]|$)[\\s\\S]*?^# <<< sdbx-theme:${slug}[ \\t]*$\\n?`,
        'm'
    )

    if (pattern.test(existing)) return existing.replace(pattern, () => block)
    if (existing.trim() === '') return block
    return `${existing.replace(/\n+$/, '')}\n\n${block}`
}

/** Walk up from the theme to the folder that holds wp-load.php (ABSPATH). */
export function findSiteRoot(start) {
    let dir = start
    for (;;) {
        if (existsSync(path.join(dir, 'wp-load.php'))) return dir
        const parent = path.dirname(dir)
        if (parent === dir) return null
        dir = parent
    }
}

function main() {
    if (process.env.SDBX_SKIP_PUSH_IGNORE === '1') return

    const themeDir = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
    const siteRoot = findSiteRoot(themeDir)
    if (!siteRoot) {
        console.log('[push-ignore] not inside a WordPress install; skipped')
        return
    }

    const themeSlug = path.basename(themeDir)
    const themePath = path.relative(siteRoot, themeDir).split(path.sep).join('/')
    const rules = readFileSync(path.join(themeDir, 'config/push-ignore.txt'), 'utf8')
    const target = path.join(siteRoot, '.wpe-push-ignore')
    const existing = existsSync(target) ? readFileSync(target, 'utf8') : ''
    const updated = mergeBlock(existing, buildBlock(rules, themePath, themeSlug), themeSlug)

    if (updated === existing) return

    try {
        writeFileSync(target, updated)
        console.log(`[push-ignore] updated ${target}`)
    } catch (error) {
        // Never fail an install or build over this; warn loudly instead.
        console.warn(`[push-ignore] WARNING: could not write ${target}: ${error.message}`)
        console.warn('[push-ignore] node_modules and dev files may be pushed to WP Engine.')
    }
}

if (process.argv[1] && path.resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
    main()
}
