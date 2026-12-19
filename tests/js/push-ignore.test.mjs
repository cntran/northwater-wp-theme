/**
 * Tests for scripts/ensure-push-ignore.mjs, including a parity check that
 * the Node script and inc/push-ignore.php produce identical output.
 *
 * Run: npm run test:js
 */
import assert from 'node:assert/strict'
import { execFileSync } from 'node:child_process'
import { readFileSync } from 'node:fs'
import path from 'node:path'
import { test } from 'node:test'
import { fileURLToPath } from 'node:url'
import { buildBlock, mergeBlock } from '../../scripts/ensure-push-ignore.mjs'

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..')
const rules = readFileSync(path.join(root, 'config/push-ignore.txt'), 'utf8')
const block = buildBlock(rules, 'wp-content/themes/demo', 'demo')

test('block contains node_modules and theme-specific paths, no comments', () => {
    assert.match(block, /^node_modules\/$/m)
    assert.match(block, /^\/wp-content\/themes\/demo\/resources\/$/m)
    assert.doesNotMatch(block, /\{\{theme_path\}\}/)
    assert.equal(block.split('\n').filter((l) => l.startsWith('#')).length, 2)
})

test('merge keeps user rules and is idempotent', () => {
    const once = mergeBlock('# mine\n*.log\n', block, 'demo')
    assert.ok(once.startsWith('# mine\n*.log\n\n'))
    assert.equal(mergeBlock(once, block, 'demo'), once)
})

test('merge replaces only its own block', () => {
    const old =
        'a\n# >>> sdbx-theme:demo (old)\nstale/\n# <<< sdbx-theme:demo\nb\n' +
        '# >>> sdbx-theme:demo-two\nkeep/\n# <<< sdbx-theme:demo-two\n'
    const merged = mergeBlock(old, block, 'demo')
    assert.equal(
        merged,
        `a\n${block}b\n# >>> sdbx-theme:demo-two\nkeep/\n# <<< sdbx-theme:demo-two\n`
    )
})

test('PHP and Node produce identical output', (t) => {
    const php = `
        define('ABSPATH', '/tmp/');
        function add_action() {}
        require ${JSON.stringify(path.join(root, 'inc/push-ignore.php'))};
        $b = sdbx_push_ignore_block(file_get_contents(${JSON.stringify(
            path.join(root, 'config/push-ignore.txt')
        )}), 'wp-content/themes/demo', 'demo');
        echo sdbx_push_ignore_merge("# mine\\n*.log\\n", $b, 'demo');
    `
    let out
    try {
        out = execFileSync('php', ['-r', php], { encoding: 'utf8' })
    } catch {
        t.skip('php not available')
        return
    }
    assert.equal(out, mergeBlock('# mine\n*.log\n', block, 'demo'))
})
