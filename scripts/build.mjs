#!/usr/bin/env node
/**
 * Asset build: Tailwind CSS (via its CLI + postcss.config.js) and esbuild.
 *
 *   node scripts/build.mjs           production: minified, no source maps
 *   node scripts/build.mjs --watch   development: unminified, source maps, rebuild on change
 *
 * Output goes to assets/dist/. assets/dist/build.json records which mode
 * produced the files; the admin warns if a non-local site serves a
 * development build (inc/admin.php).
 */
import { spawn } from 'node:child_process'
import { mkdir, rm, writeFile } from 'node:fs/promises'
import { createRequire } from 'node:module'
import path from 'node:path'
import { fileURLToPath } from 'node:url'
import * as esbuild from 'esbuild'

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..')
const dist = path.join(root, 'assets/dist')
const watch = process.argv.includes('--watch')
const mode = watch ? 'development' : 'production'
const require = createRequire(import.meta.url)

const writeBuildInfo = () =>
    writeFile(
        path.join(dist, 'build.json'),
        JSON.stringify({ mode, builtAt: new Date().toISOString() }, null, 4) + '\n'
    )

function runTailwind() {
    const cli = require.resolve('tailwindcss/lib/cli.js')
    const args = [
        cli,
        '-i', 'resources/css/app.css',
        '-o', 'assets/dist/css/app.css',
        '--postcss',
        watch ? '--watch=always' : '--minify',
    ]
    const child = spawn(process.execPath, args, {
        cwd: root,
        stdio: 'inherit',
        env: { ...process.env, NODE_ENV: mode },
    })
    return new Promise((resolve, reject) => {
        child.on('error', reject)
        child.on('exit', (code) =>
            code === 0 ? resolve() : reject(new Error(`tailwindcss exited with code ${code}`))
        )
    })
}

const esbuildOptions = {
    entryPoints: [path.join(root, 'resources/js/app.js')],
    outfile: path.join(dist, 'js/app.js'),
    bundle: true,
    format: 'iife',
    target: ['es2020'],
    minify: !watch,
    sourcemap: watch ? 'linked' : false,
    legalComments: 'none',
    logLevel: 'info',
}

async function main() {
    if (!watch) {
        // Start clean so no development files (source maps) ship.
        await rm(dist, { recursive: true, force: true })
    }
    await mkdir(path.join(dist, 'css'), { recursive: true })
    await mkdir(path.join(dist, 'js'), { recursive: true })
    await writeBuildInfo()

    if (watch) {
        const ctx = await esbuild.context(esbuildOptions)
        await ctx.watch()
        console.log('[build] watching resources/ (Ctrl+C to stop)')
        await runTailwind()
        return
    }

    await Promise.all([esbuild.build(esbuildOptions), runTailwind()])
    console.log('[build] production build complete: assets/dist/')
}

main().catch((error) => {
    console.error(`[build] ${error.message}`)
    process.exit(1)
})
