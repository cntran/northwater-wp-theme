#!/usr/bin/env node
/**
 * Export the local WordPress site as static HTML, e.g. for GitHub Pages.
 *
 *   node tools/static-export.mjs http://site.local https://user.github.io/repo/ [--out .build/static]
 *
 * Crawls the sitemap and every same-site link, downloads pages and assets
 * (CSS url() references and srcset sizes included), and rewrites the local
 * origin to the public base URL. Admin, login, REST, feed and author URLs are
 * skipped and their <head> links removed. Forms that post to WordPress are
 * turned into demos that show a note instead of sending. Read-only: it only
 * makes GET requests to the local site.
 */
import { mkdirSync, rmSync, writeFileSync } from 'node:fs'
import { dirname, join, resolve } from 'node:path'

const args = process.argv.slice(2)
const flag = (name, fallback) => {
    const i = args.indexOf(`--${name}`)
    return i === -1 ? fallback : args.splice(i, 2)[1]
}
const outDir = resolve(flag('out', '.build/static'))
const [originArg, baseArg] = args
if (!originArg || !baseArg) {
    console.error(
        'Usage: node tools/static-export.mjs http://site.local https://user.github.io/repo/ [--out dir]'
    )
    process.exit(2)
}
const origin = new URL(originArg).origin
const base = baseArg.endsWith('/') ? baseArg : `${baseArg}/`
const host = new URL(origin).host
const hostRe = host.replace(/\./g, '\\.')

const SKIP =
    /^\/(wp-admin|wp-login\.php|xmlrpc\.php|wp-json|wp-sitemap|wp-comments-post|feed|comments\/feed|author\/|embed)|\/feed\/$|\/embed\/$|^\/wp-cron/
const TEXT = /^(text\/|application\/(javascript|json|xml)|image\/svg)/

// Absolute URLs on the local host, plain or JSON-escaped (http:\/\/site.local\/...).
const absUrlRe = new RegExp(`(?:https?:)?(?:\\\\?/){2}${hostRe}(?:\\\\?/[^"'\\s)<>,]*)?`, 'g')

const queue = []
const seen = new Set()
const failures = []

function enqueue(raw, from = origin) {
    let url
    try {
        url = new URL(raw.replace(/\\\//g, '/').replace(/&#0?38;|&amp;/g, '&'), from)
    } catch {
        return
    }
    if (url.host !== host) return
    if (SKIP.test(url.pathname) || url.searchParams.has('p') || url.searchParams.has('rest_route'))
        return
    url.hash = ''
    url.search = '' // ?ver= cache busters; the files are the same without them
    const key = url.href
    if (!seen.has(key)) {
        seen.add(key)
        queue.push(key)
    }
}

function localPath(url, isHtml) {
    let p = decodeURIComponent(new URL(url).pathname)
    if (p.endsWith('/')) p += 'index.html'
    else if (isHtml && !/\.[a-z0-9]+$/i.test(p)) p += '/index.html'
    return join(outDir, p)
}

function rewrite(text) {
    return text
        .replace(new RegExp(`https?:\\\\/\\\\/${hostRe}\\\\/`, 'g'), base.replace(/\//g, '\\/'))
        .replace(new RegExp(`https?://${hostRe}/`, 'g'), base)
        .replace(new RegExp(`https?%3A%2F%2F${hostRe}%2F`, 'gi'), encodeURIComponent(base))
        .replace(/(\.(?:css|js|woff2?|png|jpe?g|svg|webp|gif))\?ver=[^"'&\s)]*/g, '$1')
}

const DEMO_SCRIPT = `<script>document.addEventListener('submit',function(e){var f=e.target;if(!f.hasAttribute('data-static-demo'))return;e.preventDefault();e.stopImmediatePropagation();var n=document.createElement('p');n.setAttribute('role','status');n.textContent='This is a portfolio demo, so messages are not sent.';n.style.fontWeight='700';f.replaceWith(n);},true);</script>`

function cleanHtml(html) {
    let out = html
        .replace(
            /<link[^>]+rel=["'](?:EditURI|https:\/\/api\.w\.org\/|wlwmanifest|shortlink)["'][^>]*>\s*/g,
            ''
        )
        .replace(
            /<link[^>]+rel=["']alternate["'][^>]+(?:rss|oembed|application\/json)[^>]*>\s*/g,
            ''
        )
        .replace(/<meta[^>]+name=["']generator["'][^>]*>\s*/g, '')
        // Root-relative links would miss the /repo/ subpath on GitHub Pages.
        .replace(/\b(href|src|action)=(["'])\/(?!\/)/g, `$1=$2${base}`)
    let demo = false
    out = out.replace(
        /<form\b([^>]*)action=["'][^"']*(?:admin-post|wp-comments-post)\.php["']([^>]*)>/g,
        (m, a, b) => {
            demo = true
            return `<form${a}action="#"${b} data-static-demo>`
        }
    )
    out = out.replace(/<input[^>]+name=["'](?:sdbx_contact_nonce|_wp_http_referer)["'][^>]*>/g, '')
    if (demo) out = out.replace('</body>', `${DEMO_SCRIPT}</body>`)
    return out
}

function discover(text, from, isCss) {
    for (const m of text.matchAll(absUrlRe))
        enqueue(m[0].startsWith('/') ? `http:${m[0]}` : m[0], from)
    if (isCss) {
        for (const m of text.matchAll(/url\(\s*["']?([^"')]+)["']?\s*\)/g)) {
            if (!m[1].startsWith('data:')) enqueue(m[1], from)
        }
    } else {
        for (const m of text.matchAll(/(?:href|src|srcset|content)=["'](\/[^/"'][^"']*)["']/g)) {
            for (const part of m[1].split(',')) enqueue(part.trim().split(/\s+/)[0], from)
        }
    }
}

async function sitemap(url) {
    const xml = await (await fetch(url)).text()
    for (const m of xml.matchAll(/<loc>([^<]+)<\/loc>/g)) {
        if (/\.xml$/.test(m[1])) await sitemap(m[1])
        else enqueue(m[1])
    }
}

rmSync(outDir, { recursive: true, force: true })
mkdirSync(outDir, { recursive: true })
enqueue(`${origin}/`)
await sitemap(`${origin}/wp-sitemap.xml`).catch(() => {})

let pages = 0
let assets = 0
while (queue.length) {
    const url = queue.shift()
    const res = await fetch(url, { redirect: 'follow' })
    if (!res.ok) {
        failures.push(`${res.status} ${url}`)
        continue
    }
    const type = res.headers.get('content-type') || ''
    const isHtml = type.startsWith('text/html')
    const file = localPath(url, isHtml)
    mkdirSync(dirname(file), { recursive: true })
    if (TEXT.test(type)) {
        let text = await res.text()
        discover(text, url, type.startsWith('text/css'))
        if (isHtml) text = cleanHtml(text)
        writeFileSync(file, rewrite(text))
    } else {
        writeFileSync(file, Buffer.from(await res.arrayBuffer()))
    }
    isHtml ? pages++ : assets++
}

// GitHub Pages serves 404.html for missing paths.
const missing = await fetch(`${origin}/static-export-missing-page/`)
writeFileSync(join(outDir, '404.html'), rewrite(cleanHtml(await missing.text())))
writeFileSync(join(outDir, '.nojekyll'), '')

console.log(`${pages} pages, ${assets} assets -> ${outDir}`)
if (failures.length) {
    console.log(`Not exported (${failures.length}):\n  ${failures.join('\n  ')}`)
}
