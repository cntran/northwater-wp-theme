#!/usr/bin/env node
/**
 * Automated page checks at several widths. Read-only.
 *
 *   node tools/browser/check.mjs URL [URL...] [--widths 375,1024,1440] [--json out.json]
 *
 * Errors (exit code 1):
 *   - HTTP errors, failed requests, browser console errors, PHP errors in the HTML
 *   - horizontal overflow (page wider than the viewport)
 *   - missing lang or title; not exactly one <main> and one <h1>
 *   - duplicate IDs; broken aria-controls/labelledby/describedby and label[for]
 *   - images without alt; links, buttons and form fields without a name
 *   - text contrast below WCAG AA (4.5:1, or 3:1 for large text) on solid
 *     backgrounds
 * Warnings: skipped heading levels, small targets (< 24px), text over images
 * (contrast must be checked by eye).
 *
 * If axe-core is installed (node_modules/axe-core) its WCAG 2.2 A/AA rules
 * run too. It is loaded from disk, never from a CDN.
 */
import { existsSync, readFileSync, writeFileSync } from 'node:fs'
import { resolve } from 'node:path'
import { launch, open, parseArgs, widthsFrom } from './lib.mjs'

const { options, positional: urls } = parseArgs(process.argv.slice(2))
if (!urls.length) {
    console.error(
        'Usage: node tools/browser/check.mjs URL [URL...] [--widths 375,1024,1440] [--json out.json]'
    )
    process.exit(2)
}
const widths = widthsFrom(options.widths, '375,1024,1440')
const axePath = resolve('node_modules/axe-core/axe.min.js')
const axeSource = existsSync(axePath) ? readFileSync(axePath, 'utf8') : null

// Runs in the page. Returns { errors: [], warnings: [] }.
const PAGE_CHECKS = `(() => {
    const errors = [], warnings = []
    const describe = (el) => {
        if (!el || !el.tagName) return ''
        const cls = typeof el.className === 'string' ? el.className.trim().split(/\\s+/).slice(0, 2).join('.') : ''
        const text = (el.textContent || '').trim().replace(/\\s+/g, ' ').slice(0, 40)
        return el.tagName.toLowerCase() + (el.id ? '#' + el.id : '') + (cls ? '.' + cls : '') + (text ? ' "' + text + '"' : '')
    }
    const error = (rule, message, el) => errors.push({ rule, message, at: describe(el) })
    const warn = (rule, message, el) => warnings.push({ rule, message, at: describe(el) })
    const visible = (el) => {
        const s = getComputedStyle(el), r = el.getBoundingClientRect()
        return s.display !== 'none' && s.visibility !== 'hidden' && r.width > 0 && r.height > 0
    }
    const srOnly = (el) => { const r = el.getBoundingClientRect(); return r.width <= 1 && r.height <= 1 }
    const hiddenFromAT = (el) => !!el.closest('[aria-hidden="true"], [hidden], [inert]')
    const accessibleName = (el) => {
        const labelledby = el.getAttribute('aria-labelledby')
        if (labelledby) return labelledby.split(/\\s+/).map((id) => document.getElementById(id)?.textContent || '').join(' ').trim()
        return (el.getAttribute('aria-label') || el.textContent || [...el.querySelectorAll('img[alt]')].map((i) => i.alt).join(' ') || el.getAttribute('title') || '').trim()
    }

    // Document
    if (!document.documentElement.lang) error('html-lang', 'html element has no lang')
    if (!document.title.trim()) error('title', 'Page has no title')
    const mains = document.querySelectorAll('main, [role=main]').length
    if (mains !== 1) error('landmark-main', mains + ' main landmarks (expected 1)')

    // Headings
    const headings = [...document.querySelectorAll('h1,h2,h3,h4,h5,h6')].filter((h) => !hiddenFromAT(h))
    const h1s = headings.filter((h) => h.tagName === 'H1').length
    if (h1s !== 1) error('h1', h1s + ' h1 elements (expected 1)')
    headings.reduce((prev, h) => {
        const level = +h.tagName[1]
        if (prev && level > prev + 1) warn('heading-order', 'Heading jumps from h' + prev + ' to h' + level, h)
        return level
    }, 0)

    // IDs and references
    const ids = [...document.querySelectorAll('[id]')].map((el) => el.id)
    ;[...new Set(ids.filter((id, i) => ids.indexOf(id) !== i))].forEach((id) => error('duplicate-id', 'Duplicate id "' + id + '"'))
    for (const attr of ['aria-controls', 'aria-labelledby', 'aria-describedby']) {
        document.querySelectorAll('[' + attr + ']').forEach((el) => {
            el.getAttribute(attr).split(/\\s+/).filter(Boolean).forEach((id) => {
                if (!document.getElementById(id)) error('aria-reference', attr + ' points to missing id "' + id + '"', el)
            })
        })
    }
    document.querySelectorAll('label[for]').forEach((label) => {
        if (!document.getElementById(label.htmlFor)) error('label-for', 'label for="' + label.htmlFor + '" has no matching field', label)
    })

    // Images, links, buttons, fields
    document.querySelectorAll('img').forEach((img) => { if (!img.hasAttribute('alt')) error('img-alt', 'Image has no alt (use alt="" if decorative)', img) })
    document.querySelectorAll('a[href], button, [role=button]').forEach((el) => {
        if (hiddenFromAT(el)) return
        if (!accessibleName(el)) error('name', 'Link or button has no accessible name', el)
    })
    document.querySelectorAll('input:not([type=hidden]):not([type=submit]):not([type=button]):not([type=reset]), select, textarea').forEach((field) => {
        if (hiddenFromAT(field)) return
        const labelled = field.closest('label') || (field.id && document.querySelector('label[for="' + CSS.escape(field.id) + '"]')) || field.getAttribute('aria-label') || field.getAttribute('aria-labelledby') || field.getAttribute('title')
        if (!labelled) error('field-label', 'Form field has no label', field)
    })

    // Target size (WCAG 2.5.8; inline links in text are exempt)
    document.querySelectorAll('a[href], button, input, select, textarea, [role=button]').forEach((el) => {
        if (!visible(el) || srOnly(el) || hiddenFromAT(el) || getComputedStyle(el).display === 'inline') return
        const r = el.getBoundingClientRect()
        if (r.width < 24 || r.height < 24) warn('target-size', 'Target is ' + Math.round(r.width) + 'x' + Math.round(r.height) + 'px (24px minimum unless spaced)', el)
    })

    // Horizontal overflow. VIEWPORT is the requested width: phone emulation
    // widens innerWidth to fit overflowing content.
    const VIEWPORT = __VIEWPORT__
    if (document.documentElement.scrollWidth > VIEWPORT + 1) {
        const culprits = [...document.body.querySelectorAll('*')].filter((el) => {
            const r = el.getBoundingClientRect()
            if (r.right <= VIEWPORT + 1 || !r.width) return false
            for (let p = el.parentElement; p && p !== document.body; p = p.parentElement) {
                if (/(hidden|auto|scroll|clip)/.test(getComputedStyle(p).overflowX)) return false
            }
            return true
        }).slice(0, 5)
        error('overflow', 'Page is ' + document.documentElement.scrollWidth + 'px wide in a ' + VIEWPORT + 'px viewport. Widest: ' + culprits.map(describe).join('; '))
    }

    // Text contrast
    const parse = (c) => { const m = c.match(/[\\d.]+/g); return m ? { r: +m[0], g: +m[1], b: +m[2], a: m[3] === undefined ? 1 : +m[3] } : null }
    const over = (fg, bg) => ({ r: fg.r * fg.a + bg.r * (1 - fg.a), g: fg.g * fg.a + bg.g * (1 - fg.a), b: fg.b * fg.a + bg.b * (1 - fg.a), a: 1 })
    const lum = (c) => { const f = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4 }; return 0.2126 * f(c.r) + 0.7152 * f(c.g) + 0.0722 * f(c.b) }
    const ratio = (a, b) => { const [x, y] = [lum(a), lum(b)].sort((m, n) => n - m); return (x + 0.05) / (y + 0.05) }
    const background = (el) => {
        const layers = []
        for (let node = el; node; node = node.parentElement) {
            const s = getComputedStyle(node)
            if (s.backgroundImage !== 'none') return null
            const media = [...node.children].some((child) => /^(IMG|VIDEO|PICTURE|svg)$/i.test(child.tagName) && /absolute|fixed/.test(getComputedStyle(child).position) && child.getBoundingClientRect().height > 40)
            if (media && node !== el) return null
            const c = parse(s.backgroundColor)
            if (c && c.a > 0) { layers.push(c); if (c.a >= 1) break }
        }
        return layers.reduceRight((acc, c) => over(c, acc), { r: 255, g: 255, b: 255, a: 1 })
    }
    const seen = new Set()
    let overImages = 0
    document.querySelectorAll('body *').forEach((el) => {
        if (!/\\S/.test([...el.childNodes].filter((n) => n.nodeType === 3).map((n) => n.textContent).join(''))) return
        if (!visible(el) || srOnly(el) || hiddenFromAT(el)) return
        const s = getComputedStyle(el)
        if (+s.opacity === 0) return
        const bg = background(el)
        if (!bg) { overImages++; return }
        const fg = over(parse(s.color), bg)
        const size = parseFloat(s.fontSize), bold = +s.fontWeight >= 700
        const large = size >= 24 || (size >= 18.66 && bold)
        const value = ratio(fg, bg), min = large ? 3 : 4.5
        const key = s.color + s.backgroundColor + size + bold
        if (value < min && !seen.has(key)) {
            seen.add(key)
            error('contrast', value.toFixed(2) + ':1 (needs ' + min + ') ' + s.color + ' on rgb(' + [bg.r, bg.g, bg.b].map(Math.round) + ') at ' + size + 'px' + (bold ? ' bold' : ''), el)
        }
    })
    if (overImages) warnings.push({ rule: 'contrast-over-image', message: overImages + ' text elements sit over images or gradients: check their contrast by eye', at: '' })

    return { errors, warnings }
})()`

const AXE_RUN = `axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'] } })
    .then((r) => r.violations.map((v) => ({ rule: 'axe:' + v.id, message: v.help + ' (' + v.impact + ', ' + v.nodes.length + ')', at: v.nodes.slice(0, 3).map((n) => n.target.join(' ')).join('; ') })))`

const report = []
let failed = false

const page = await launch()
try {
    const problems = { console: [], network: [] }
    page.on('Runtime.exceptionThrown', (p) =>
        problems.console.push(
            p.exceptionDetails?.exception?.description || p.exceptionDetails?.text
        )
    )
    page.on('Runtime.consoleAPICalled', (p) => {
        if (p.type === 'error')
            problems.console.push(p.args.map((a) => a.value ?? a.description).join(' '))
    })
    page.on('Log.entryAdded', (p) => {
        if (p.entry.level === 'error')
            problems.console.push(p.entry.text + (p.entry.url ? ' ' + p.entry.url : ''))
    })
    page.on('Network.responseReceived', (p) => {
        if (p.response.status >= 400)
            problems.network.push(p.response.status + ' ' + p.response.url)
    })
    page.on('Network.loadingFailed', (p) => {
        if (!p.canceled) problems.network.push('failed ' + p.errorText + ' ' + (p.type || ''))
    })
    await page.send('Runtime.enable')
    await page.send('Log.enable')
    await page.send('Network.enable')

    for (const url of urls) {
        for (const width of widths) {
            problems.console.length = 0
            problems.network.length = 0
            await open(page, url, width)

            const result = await page.evaluate(PAGE_CHECKS.replace('__VIEWPORT__', String(width)))
            const html = await page.evaluate('document.documentElement.outerHTML')
            if (
                /<b>(Fatal error|Parse error|Warning|Notice|Deprecated)<\/b>:|(Fatal error|Warning|Notice|Deprecated): .+ in \/.+ on line \d+/.test(
                    html
                )
            ) {
                result.errors.push({
                    rule: 'php',
                    message: 'PHP error or warning in the HTML',
                    at: '',
                })
            }
            problems.console.forEach((m) =>
                result.errors.push({ rule: 'console', message: String(m).slice(0, 200), at: '' })
            )
            problems.network.forEach((m) =>
                result.errors.push({ rule: 'network', message: m.slice(0, 200), at: '' })
            )

            if (axeSource) {
                await page.evaluate(axeSource + ';0')
                result.errors.push(...(await page.evaluate(AXE_RUN)))
            }

            report.push({ url, width, axe: !!axeSource, ...result })
            failed ||= result.errors.length > 0

            const status = result.errors.length ? '\x1b[31mFAIL\x1b[0m' : '\x1b[32mPASS\x1b[0m'
            console.log(
                `${status} ${url} @${width}px: ${result.errors.length} errors, ${result.warnings.length} warnings`
            )
            result.errors.forEach((e) =>
                console.log(`   error   [${e.rule}] ${e.message}${e.at ? ' — ' + e.at : ''}`)
            )
            result.warnings.forEach((w) =>
                console.log(`   warning [${w.rule}] ${w.message}${w.at ? ' — ' + w.at : ''}`)
            )
        }
    }
} finally {
    await page.close()
}

if (!axeSource) console.log('Note: axe-core is not installed, so only the checks above ran.')
if (options.json) writeFileSync(options.json, JSON.stringify(report, null, 1))
process.exitCode = failed ? 1 : 0
