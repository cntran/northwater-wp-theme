/**
 * Minimal headless Chrome driver over the DevTools protocol (no npm
 * dependencies: Node 22+ has fetch and WebSocket built in).
 *
 * Chrome: CHROME_PATH, else the usual macOS/Linux locations.
 * Local sites use self-signed certificates, so certificate errors are ignored.
 */
/* global WebSocket -- built into Node 22+. */
import { spawn } from 'node:child_process'
import { existsSync, mkdtempSync, rmSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join } from 'node:path'

const CANDIDATES = [
    process.env.CHROME_PATH,
    '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
    '/Applications/Chromium.app/Contents/MacOS/Chromium',
    '/usr/bin/google-chrome',
    '/usr/bin/chromium',
    '/usr/bin/chromium-browser',
].filter(Boolean)

export const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms))

/** Widths below this are emulated as phones (touch, mobile viewport). */
export const MOBILE_BELOW = 768

/**
 * Parse `--name value` and `--flag` options; everything else is positional.
 *
 * @param {string[]} argv
 */
export function parseArgs(argv) {
    const options = {}
    const positional = []
    for (let i = 0; i < argv.length; i++) {
        const arg = argv[i]
        if (arg.startsWith('--')) {
            const [key, inline] = arg.slice(2).split('=')
            if (inline !== undefined) options[key] = inline
            else if (argv[i + 1] && !argv[i + 1].startsWith('--')) options[key] = argv[++i]
            else options[key] = true
        } else {
            positional.push(arg)
        }
    }
    return { options, positional }
}

export const widthsFrom = (value, fallback) =>
    String(value || fallback)
        .split(',')
        .map((w) => parseInt(w, 10))
        .filter((w) => w > 0)

/**
 * Launch Chrome and return a page session.
 *
 * @returns {Promise<{send: Function, evaluate: Function, on: Function, close: Function}>}
 */
export async function launch() {
    const bin = CANDIDATES.find((path) => existsSync(path))
    if (!bin) throw new Error('Chrome not found. Set CHROME_PATH.')

    const profile = mkdtempSync(join(tmpdir(), 'sdbx-chrome-'))
    const port = 9300 + Math.floor(Math.random() * 600)
    const chrome = spawn(
        bin,
        [
            '--headless=new',
            '--disable-gpu',
            '--hide-scrollbars',
            '--ignore-certificate-errors',
            '--no-first-run',
            '--no-default-browser-check',
            `--remote-debugging-port=${port}`,
            `--user-data-dir=${profile}`,
            'about:blank',
        ],
        { stdio: 'ignore' }
    )

    let target
    for (let i = 0; i < 75 && !target; i++) {
        await sleep(200)
        try {
            const list = await (await fetch(`http://127.0.0.1:${port}/json`)).json()
            target = list.find((t) => t.type === 'page')
        } catch {
            // Chrome is still starting.
        }
    }
    if (!target) {
        chrome.kill()
        throw new Error('Chrome did not start.')
    }

    const ws = new WebSocket(target.webSocketDebuggerUrl)
    await new Promise((resolve, reject) => {
        ws.onopen = resolve
        ws.onerror = reject
    })

    let id = 0
    const pending = new Map()
    const listeners = new Map()
    ws.onmessage = (message) => {
        const data = JSON.parse(message.data)
        if (data.id && pending.has(data.id)) {
            pending.get(data.id)(data)
            pending.delete(data.id)
        } else if (data.method) {
            listeners.get(data.method)?.forEach((fn) => fn(data.params))
        }
    }

    const send = (method, params = {}) =>
        new Promise((resolve) => {
            const callId = ++id
            pending.set(callId, resolve)
            ws.send(JSON.stringify({ id: callId, method, params }))
        })

    const evaluate = async (expression) => {
        const response = await send('Runtime.evaluate', {
            expression,
            awaitPromise: true,
            returnByValue: true,
        })
        const result = response.result || {}
        if (result.exceptionDetails) {
            throw new Error(
                result.exceptionDetails.exception?.description || result.exceptionDetails.text
            )
        }
        return result.result?.value
    }

    const on = (method, fn) => {
        if (!listeners.has(method)) listeners.set(method, [])
        listeners.get(method).push(fn)
    }

    const close = async () => {
        ws.close()
        chrome.kill()
        await sleep(300)
        rmSync(profile, { recursive: true, force: true })
    }

    return { send, evaluate, on, close }
}

/**
 * Size the viewport and load a URL. Phones (< 768px) get mobile emulation.
 */
export async function open(page, url, width, { height = 900, wait = 2500 } = {}) {
    await page.send('Emulation.setDeviceMetricsOverride', {
        width,
        height,
        deviceScaleFactor: 1,
        mobile: width < MOBILE_BELOW,
        screenWidth: width,
        screenHeight: height,
    })
    await page.send('Page.enable')
    await page.send('Page.navigate', { url })
    await sleep(wait)
}

/**
 * Load every lazy image: switch them to eager, scroll through the page, and
 * wait (at most 4s: images in hidden carousel slides may never load).
 */
export async function loadAllImages(page) {
    await page.evaluate(`(async () => {
        document.querySelectorAll('img[loading=lazy]').forEach((img) => { img.loading = 'eager' })
        for (let y = 0; y < document.body.scrollHeight; y += 600) {
            scrollTo(0, y)
            await new Promise((r) => setTimeout(r, 100))
        }
        scrollTo(0, 0)
        await Promise.race([
            new Promise((r) => setTimeout(r, 4000)),
            Promise.all([...document.images].map((img) => img.complete ? 0 : new Promise((r) => { img.onload = img.onerror = r }))),
        ])
    })()`)
    await sleep(500)
}

/** "https://site.local/who-we-are/financials/" -> "who-we-are-financials" ("home" for /). */
export function slugFromUrl(url) {
    const path = new URL(url).pathname.replace(/^\/|\/$/g, '')
    return path ? path.replace(/[^a-z0-9]+/gi, '-').toLowerCase() : 'home'
}

/** Timestamp folder name, so every run writes new files (image viewers cache by path). */
export const runStamp = () => new Date().toISOString().replace(/[:T]/g, '-').slice(0, 19)
