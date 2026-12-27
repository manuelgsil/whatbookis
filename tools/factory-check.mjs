// Validates the task cards in odd/tasks and keeps task status out of the handoff.
// Usage: node tools/factory-check.mjs [repository root]
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(process.argv[2] ?? fileURLToPath(new URL('..', import.meta.url)));
const TASKS = 'odd/tasks';
const HANDOFF = 'docs/AI_HANDOFF.md';
const HANDOFF_MAX_BYTES = 16_000;

const ENUMS = {
  type: ['task'],
  status: ['backlog', 'ready', 'in-progress', 'verifying', 'done', 'blocked'],
  priority: ['critical', 'high', 'medium', 'low'],
  area: ['game', 'catalogue', 'admin', 'users', 'data', 'platform'],
  tests_status: ['unknown', 'red', 'pass', 'fail'],
  verifier: ['none', 'pending', 'pass', 'block'],
};
const TEXT = ['id', 'title', 'owner', 'updated'];
const PRESENT = ['branch', 'hotspots', 'depende_de'];
const ACTIVE = ['in-progress', 'verifying'];

const errors = [];
const unquote = (value) => value.trim().replace(/^(["'])(.*)\1$/, '$2');
const list = (value) => value.replace(/^\[(.*)\]$/, '$1').split(',').map(unquote).filter(Boolean);
const overlaps = (a, b) => a === b || (a.endsWith('/') && b.startsWith(a)) || (b.endsWith('/') && a.startsWith(b));

const dir = path.join(root, TASKS);
const names = fs.existsSync(dir) ? fs.readdirSync(dir).filter((name) => name.endsWith('.md')).sort() : [];
if (!names.length) errors.push(`${TASKS}: no task cards found`);

const ids = new Map();
const claims = [];
for (const name of names) {
  const report = (message) => errors.push(`${TASKS}/${name}: ${message}`);
  const block = fs.readFileSync(path.join(dir, name), 'utf8').match(/^---\r?\n([\s\S]*?)\r?\n---/)?.[1];
  if (!block) {
    report('missing properties');
    continue;
  }
  const card = {};
  for (const line of block.split(/\r?\n/)) {
    const match = line.match(/^([a-z_]+):(?:\s+(.*))?$/);
    // One line per property, so that every tool reads the same value.
    if (match) card[match[1]] = match[2]?.trim() ?? '';
    else report(`cannot read "${line}"; write each property on one line, lists as [a, b]`);
  }
  for (const [field, allowed] of Object.entries(ENUMS)) {
    if (!allowed.includes(unquote(card[field] ?? ''))) report(`"${field}" must be one of ${allowed.join(', ')}`);
  }
  for (const field of TEXT) if (!unquote(card[field] ?? '')) report(`"${field}" is empty`);
  for (const field of PRESENT) if (!(field in card)) report(`missing "${field}"`);

  const id = unquote(card.id ?? '');
  if (ids.has(id)) report(`duplicate id ${id}, already used by ${ids.get(id)}`);
  ids.set(id, name);
  if (id && name !== `${id.toLowerCase()}.md`) report(`must be named ${id.toLowerCase()}.md`);

  const status = unquote(card.status ?? '');
  if (status === 'in-progress' && !unquote(card.branch ?? '')) report('an in-progress task needs its "branch"');
  for (const [, target] of (card.depende_de ?? '').matchAll(/\[\[([^\]|]+)/g)) {
    if (!names.includes(`${target}.md`)) report(`depends on ${target}, which does not exist`);
  }
  if (!ACTIVE.includes(status)) continue;
  for (const hotspot of list(card.hotspots ?? '')) {
    const other = claims.find((claim) => claim.id !== id && overlaps(claim.hotspot, hotspot));
    if (other) report(`${hotspot} is already claimed by ${other.id}`);
    claims.push({ id, hotspot });
  }
}

// The map links to cards; a renamed or deleted card must not leave a dead link.
const map = path.join(root, 'factory/Mapa.canvas');
if (fs.existsSync(map)) {
  const text = fs.readFileSync(map, 'utf8');
  try {
    JSON.parse(text);
  } catch (error) {
    errors.push(`factory/Mapa.canvas: invalid JSON, ${error.message}`);
  }
  for (const [, target] of text.matchAll(/\[\[([^\]|]+)/g)) {
    if (!fs.existsSync(path.join(root, `${target}.md`))) errors.push(`factory/Mapa.canvas: ${target} does not exist`);
  }
}

const handoff = path.join(root, HANDOFF);
if (!fs.existsSync(handoff)) {
  errors.push(`${HANDOFF}: missing`);
} else {
  const text = fs.readFileSync(handoff, 'utf8');
  if (Buffer.byteLength(text) > HANDOFF_MAX_BYTES) errors.push(`${HANDOFF}: over ${HANDOFF_MAX_BYTES} bytes; shorten it`);
  for (const [, id] of text.matchAll(/^\|\s*([A-Z][A-Z0-9]*-\d+)\s*\|/gm)) {
    errors.push(`${HANDOFF}: tracks ${id}; task status belongs in its card`);
  }
}

for (const error of errors) console.error(`- ${error}`);
console.log(errors.length ? `factory-check: FAIL (${errors.length})` : `factory-check: PASS (${names.length} cards)`);
process.exitCode = errors.length ? 1 : 0;
