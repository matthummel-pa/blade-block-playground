import assert from 'node:assert/strict';
import { existsSync, readFileSync } from 'node:fs';
import test from 'node:test';
import { CATEGORIES, PATTERNS } from '../src/data/patterns.ts';

const read = (id: string, f: string) => readFileSync(new URL(`../src/patterns/${id}/${f}`, import.meta.url), 'utf8');

test('all eight patterns have three versions and notes', () => {
  assert.equal(PATTERNS.length, 8);
  for (const p of PATTERNS) {
    assert.ok(CATEGORIES.includes(p.category));
    assert.ok(p.a11y.length && p.diff.length);
    for (const f of ['tailwind.html', 'sage.blade.php', 'blocks.html'])
      assert.ok(existsSync(new URL(`../src/patterns/${p.id}/${f}`, import.meta.url)), `${p.id}/${f}`);
  }
});

test('block comments open and close in order', () => {
  for (const { id } of PATTERNS) {
    const stack: string[] = [];
    for (const [, close, name, self] of read(id, 'blocks.html').matchAll(/<!-- (\/)?wp:([a-z/-]+)(?: \{.*?\})? (\/)?-->/g)) {
      if (close) assert.equal(stack.pop(), name, id);
      else if (!self) stack.push(name);
    }
    assert.deepEqual(stack, [], id);
  }
});

test('Blade never prints an unescaped variable', () => {
  const safe = /^\s*(esc_url|wp_kses_post|wp_get_attachment_image|get_avatar)\(/;
  for (const { id } of PATTERNS)
    for (const [, inner] of read(id, 'sage.blade.php').matchAll(/\{!!([\s\S]*?)!!\}/g)) assert.match(inner, safe, id);
});
