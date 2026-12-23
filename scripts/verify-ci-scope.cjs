'use strict';

const assert = require('node:assert/strict');
const {plan} = require('./ci-scope.cjs');

const theme = 'wp-content/themes/mrseo-tech/';
const changed = (...files) => files.map(file => ({status: 'M', file: theme + file}));
const level = (...files) => plan(changed(...files)).level;

assert.equal(level('assets/signature-diagrams.css', 'inc/signature/content/uk.php'), 'demo');
assert.deepEqual(plan(changed('assets/seo-audit-uk.css', 'assets/ua-seo-visuals.css')).routes,
  ['ru/seo', 'ru/seo-audit', 'uk/seo', 'uk/seo-audit']);
assert.equal(level('assets/google-ads-uk.css', 'assets/ua-google-ads-pricing.css'), 'service');
assert.equal(level('assets/signature-diagrams.css', 'assets/ecommerce-uk.css'), 'full');
for (const file of [
  'functions.php', 'style.css', 'header.php', 'inc/international-seo.php', 'inc/international-sitemap.php',
  'inc/i18n-routing.php', 'inc/signature/system.php', 'inc/signature-seo-preview.php',
  'inc/signature/content/new.php', 'inc/ga4-direct.php', 'inc/contact-inbox.php',
]) assert.equal(level(file), 'full', file);

for (const status of ['A', 'D', 'R100', 'T']) {
  assert.equal(plan([{status, file: theme + 'assets/signature-diagrams.css'}]).level, 'full');
}
for (const path of ['.github/workflows/php-lint.yml', 'scripts/ci-scope.cjs', 'docs/content.md']) {
  assert.equal(plan([{status: 'M', file: path}]).level, 'full');
}
assert.deepEqual(plan([]).matrix.map(job => job.name), [
  'markets-0', 'markets-1', 'markets-2', 'markets-3',
  'core-desktop', 'core-wide', 'core-mobile', 'core-narrow',
]);
console.log('CI scope PASS: demo isolation, exact service dependencies, full fallback and shard coverage');

const preview = 'assets/complex-seo-preview.html';
const newPreview = 'assets/review-previews/new-concept.html';
for (const status of ['A', 'M']) {
  const result = plan([{status, file: theme + preview}]);
  assert.equal(result.level, 'standalone');
  assert.deepEqual(result.routes, [theme + preview]);
  assert.equal(result.matrix.length, 1);
}
assert.equal(level(preview, newPreview), 'standalone');
for (const file of ['functions.php', 'assets/review-previews/shared.js', 'assets/review-previews/a/b.html',
  'assets/review-previews/../foo.html', 'assets/foo-preview.html', 'assets/signature-diagrams.css']) {
  assert.equal(level(preview, file), 'full', file);
}
for (const status of ['D', 'R100', 'T']) {
  assert.equal(plan([{status, file: theme + preview}]).level, 'full');
}
console.log('Standalone preview scope PASS');
