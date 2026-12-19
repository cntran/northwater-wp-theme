#!/usr/bin/env node
/**
 * Full-page screenshots of local URLs at several widths, for comparing with
 * Figma. Lazy images are loaded first. Tall pages are also cut into
 * segments that are easier to view.
 *
 *   node tools/browser/screenshot.mjs URL [URL...] [--widths 375,1024,1440]
 *        [--segment 1600] [--out .build/screens]
 *
 * Writes to <out>/<timestamp>/<page>-<width>.png and -<width>-<n>.png, and
 * prints the file paths. A new folder per run avoids stale cached images.
 */
import { mkdirSync, writeFileSync } from 'node:fs'
import { join, resolve } from 'node:path'
import {
    launch,
    loadAllImages,
    open,
    parseArgs,
    runStamp,
    slugFromUrl,
    widthsFrom,
} from './lib.mjs'

const { options, positional: urls } = parseArgs(process.argv.slice(2))
if (!urls.length) {
    console.error(
        'Usage: node tools/browser/screenshot.mjs URL [URL...] [--widths 375,1024,1440] [--segment 1600] [--out dir]'
    )
    process.exit(2)
}

const widths = widthsFrom(options.widths, '375,1024,1440')
const segment = parseInt(options.segment || '1600', 10)
const outDir = resolve(options.out || '.build/screens', runStamp())
mkdirSync(outDir, { recursive: true })

const page = await launch()
try {
    for (const url of urls) {
        for (const width of widths) {
            await open(page, url, width)
            await loadAllImages(page)
            const height = await page.evaluate('document.documentElement.scrollHeight')
            const base = `${slugFromUrl(url)}-${width}`

            const full = await page.send('Page.captureScreenshot', {
                format: 'png',
                captureBeyondViewport: true,
                clip: { x: 0, y: 0, width, height, scale: 1 },
            })
            const fullPath = join(outDir, `${base}.png`)
            writeFileSync(fullPath, Buffer.from(full.result.data, 'base64'))
            console.log(`${fullPath} (${width}x${height})`)

            if (segment > 0 && height > segment) {
                for (let y = 0, n = 0; y < height; y += segment, n++) {
                    const part = await page.send('Page.captureScreenshot', {
                        format: 'png',
                        captureBeyondViewport: true,
                        clip: { x: 0, y, width, height: Math.min(segment, height - y), scale: 1 },
                    })
                    const partPath = join(outDir, `${base}-${n}.png`)
                    writeFileSync(partPath, Buffer.from(part.result.data, 'base64'))
                    console.log(`  ${partPath}`)
                }
            }
        }
    }
} finally {
    await page.close()
}
