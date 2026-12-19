/**
 * Guardrails for generated code (automated builds rely on these):
 * - ACF JSON parses, keys are unique across all groups and correctly prefixed.
 * - Every flexible template part has a layout, and every layout a template part.
 * - No hex colours in templates, PHP or CSS: colours live in tailwind.config.js.
 */
import { test } from 'node:test'
import assert from 'node:assert/strict'
import { readdirSync, readFileSync, existsSync, statSync } from 'node:fs'
import { join, dirname } from 'node:path'
import { fileURLToPath } from 'node:url'

const root = join(dirname(fileURLToPath(import.meta.url)), '..', '..')
const acfDir = join(root, 'acf-json')

const groups = readdirSync(acfDir)
    .filter((f) => f.endsWith('.json'))
    .map((f) => ({ file: f, json: JSON.parse(readFileSync(join(acfDir, f), 'utf8')) }))

function collectKeys(node, keys = []) {
    if (Array.isArray(node)) node.forEach((n) => collectKeys(n, keys))
    else if (node && typeof node === 'object') {
        if (typeof node.key === 'string') keys.push(node.key)
        Object.values(node).forEach((v) => collectKeys(v, keys))
    }
    return keys
}

test('ACF keys are unique across all field groups', () => {
    const keys = groups.flatMap(({ json }) => collectKeys(json))
    const duplicates = [...new Set(keys.filter((k, i) => keys.indexOf(k) !== i))]
    assert.deepEqual(duplicates, [], `Duplicate ACF keys: ${duplicates.join(', ')}`)
})

test('ACF keys use the group_/field_/layout_ prefixes', () => {
    for (const { file, json } of groups) {
        assert.match(json.key, /^group_/, `${file}: group key`)
        const bad = collectKeys(json.fields).filter((k) => !/^(field|layout)_/.test(k))
        assert.deepEqual(bad, [], `${file}: keys without field_/layout_ prefix`)
    }
})

test('flexible template parts and layouts match', () => {
    const sections = groups.find(({ file }) => file === 'group_sdbx_page_sections.json')
    if (!sections) return
    const layouts = Object.values(sections.json.fields?.[0]?.layouts || {}).map((l) =>
        l.name.replace(/_/g, '-')
    )
    const dir = join(root, 'template-parts', 'flexible')
    const parts = existsSync(dir)
        ? readdirSync(dir)
              .filter((f) => f.endsWith('.php'))
              .map((f) => f.replace(/\.php$/, ''))
        : []
    assert.deepEqual(
        parts.filter((p) => !layouts.includes(p)),
        [],
        'Template parts without a layout in acf-json'
    )
    assert.deepEqual(
        layouts.filter((l) => !parts.includes(l)),
        [],
        'Layouts without a template part'
    )
})

test('no hex colours outside tailwind.config.js', () => {
    const scan = ['inc', 'template-parts', 'page-templates', 'resources/css', 'resources/js']
    const rootFiles = readdirSync(root).filter((f) => f.endsWith('.php'))
    const files = [...rootFiles.map((f) => join(root, f))]
    const walk = (dir) => {
        if (!existsSync(dir)) return
        for (const name of readdirSync(dir)) {
            const path = join(dir, name)
            if (statSync(path).isDirectory()) walk(path)
            else if (/\.(php|css|js)$/.test(name)) files.push(path)
        }
    }
    scan.forEach((d) => walk(join(root, d)))

    const offenders = []
    for (const file of files) {
        readFileSync(file, 'utf8')
            .split('\n')
            .forEach((line, i) => {
                // #abc / #aabbcc / #aabbccdd as a colour value, not an id selector or URL fragment.
                if (
                    /(?:[:\s(,'"[]|^)#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})\b(?![\w-])/i.test(
                        line.replace(/\/\/.*|\/\*.*?\*\/|<!--.*?-->/g, '')
                    )
                ) {
                    offenders.push(`${file.replace(root + '/', '')}:${i + 1}`)
                }
            })
    }
    assert.deepEqual(offenders, [], 'Hex colours found (use a token from tailwind.config.js)')
})
