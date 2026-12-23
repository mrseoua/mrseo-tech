'use strict';

const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');

const theme = 'wp-content/themes/mrseo-tech/';
const demos = new Set([
  'assets/signature-pilot.css',
  'assets/signature-diagrams.css',
  'assets/signature-motion.js',
  'inc/signature/diagram.php',
  'inc/signature/quality-art.php',
  'inc/signature/seo-art.php',
  'inc/signature/seo-hero.php',
  'inc/signature/content/uk.php',
  'inc/signature/content/uk-services.php',
].map(file => theme + file));

// These CSS files are enqueued only for the listed services. The service set
// also includes the catalogue pages that link to those services.
const services = new Map(Object.entries({
  'seo-audit-uk.css': ['uk/seo-audit', 'ru/seo-audit', 'uk/seo', 'ru/seo'],
  'ecommerce-uk.css': ['uk/ecommerce-seo', 'ru/ecommerce-seo', 'uk/seo', 'ru/seo'],
  'google-ads-uk.css': ['uk/google-ads', 'ru/google-ads'],
  'ua-google-ads-pricing.css': ['uk/google-ads'],
  'ua-seo-visuals.css': ['uk/seo'],
}).map(([file, pages]) => [theme + 'assets/' + file, pages]));

const variants = ['desktop', 'wide', 'mobile', 'narrow'];

function isStandalonePreview(file) {
  return file === theme + 'assets/complex-seo-preview.html' ||
    (file.startsWith(theme + 'assets/review-previews/') &&
      /^[a-z0-9]+(?:-[a-z0-9]+)*\.html$/.test(file.slice((theme + 'assets/review-previews/').length)));
}

function plan(changes) {
  if (changes.length && changes.every(({status, file}) =>
    ['A', 'M'].includes(status) && isStandalonePreview(file))) {
    return {level: 'standalone', routes: changes.map(({file}) => file).sort(),
      matrix: [{name: 'standalone', shard: 0, viewport: ''}]};
  }
  const scoped = changes.length > 0 && changes.every(({status}) => status === 'M');
  if (scoped && changes.every(({file}) => demos.has(file))) {
    return {level: 'demo', routes: [], matrix: [{name: 'demo', shard: 0, viewport: ''}]};
  }
  if (scoped && changes.every(({file}) => services.has(file))) {
    const routes = [...new Set(changes.flatMap(({file}) => services.get(file)))].sort();
    return {level: 'service', routes, matrix: [{name: 'service', shard: 3, viewport: ''}]};
  }
  return {
    level: 'full',
    routes: [],
    matrix: [
      ...[0, 1, 2, 3].map(shard => ({name: 'markets-' + shard, shard, viewport: ''})),
      ...variants.map(viewport => ({name: 'core-' + viewport, shard: 3, viewport})),
    ],
  };
}

function readChanges(base, head) {
  if (!/^[\da-f]{40}$/i.test(base) || !/^[\da-f]{40}$/i.test(head)) return [];
  const output = execFileSync('git', [
    'diff', '--name-status', '-z', '--no-renames', base + '...' + head, '--',
  ], {encoding: 'utf8'});
  const tokens = output ? output.slice(0, -1).split('\0') : [];
  assert.equal(tokens.length % 2, 0, 'Expected Git status/path pairs');
  const changes = [];
  for (let i = 0; i < tokens.length; i += 2) changes.push({status: tokens[i], file: tokens[i + 1]});
  return changes;
}

if (require.main === module) {
  // Workflow calls may select a benchmark only on an explicit manual event.
  const benchmark = {
    demo: theme + 'assets/signature-diagrams.css',
    service: theme + 'assets/seo-audit-uk.css',
  }[process.env.CI_BENCHMARK];
  let changes = [];
  try {
    changes = benchmark
      ? [{status: 'M', file: benchmark}]
      : readChanges(process.env.CI_BASE_SHA || '', process.env.CI_HEAD_SHA || '');
  } catch (error) {
    console.warn('Unable to identify the changed paths; running full checks.', error.message);
  }
  const result = plan(changes);
  console.log('CI scope:', result.level, result.routes.join(', '));
  if (process.env.GITHUB_OUTPUT) {
    fs.appendFileSync(process.env.GITHUB_OUTPUT,
      'level=' + result.level + '\nroutes=' + JSON.stringify(result.routes) +
      '\nmatrix=' + JSON.stringify({include: result.matrix}) + '\n');
  }
}

module.exports = {plan, readChanges, isStandalonePreview};
