#!/usr/bin/env node
/** Optional: NODE_PATH=/path/to/node_modules node scripts/prepare-hero-images.cjs
 * Requires sharp. 2x display exports are resampled, NOT native higher-detail originals.
 * Keep originals intact; do not repeatedly process generated exports.
 */
const sharp = require('sharp');
const path = require('node:path');
const fs = require('node:fs');
const root = path.resolve(__dirname, '..');
const files = ['hero-harrison.webp', 'work/glastonbury-remodel-detroit-9.webp', 'work/morrell-bathroom-remodel-detroit-6.webp', 'work/harrison-new-construction-detroit-11.webp'];
(async () => {
  fs.mkdirSync(path.join(root, 'assets/img/hero-display'), { recursive: true });
  for (const file of files) {
    const input = path.join(root, 'assets/img', file);
    const { width } = await sharp(input).metadata();
    const output = path.join(root, 'assets/img/hero-display', path.basename(file));
    await sharp(input).resize({ width: width * 2, kernel: 'lanczos3' }).sharpen({ sigma: 0.5 }).webp({ quality: 92, effort: 6 }).toFile(output);
    console.log(`${file}: ${width}px → ${width * 2}px display export`);
  }
})().catch(e => { console.error(e); process.exitCode = 1; });
