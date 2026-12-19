#!/usr/bin/env node
/**
 * Load a URL at a width and print the result of a JavaScript expression
 * (JSON). Use it to measure layout or test interactions.
 *
 *   node tools/browser/eval.mjs URL WIDTH 'expression'
 *   node tools/browser/eval.mjs https://site.local/ 1440 \
 *     '(async () => { document.querySelector("[data-scroller-next]").click(); return scrollX })()'
 */
import { launch, open } from './lib.mjs'

const [url, width, expression] = process.argv.slice(2)
if (!url || !width || !expression) {
    console.error("Usage: node tools/browser/eval.mjs URL WIDTH 'expression'")
    process.exit(2)
}

const page = await launch()
try {
    await open(page, url, parseInt(width, 10))
    console.log(JSON.stringify(await page.evaluate(expression), null, 1))
} catch (error) {
    console.error(error.message)
    process.exitCode = 1
} finally {
    await page.close()
}
