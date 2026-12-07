#!/usr/bin/env node
/** Optional media build: NODE_PATH=/path/to/media/node_modules node scripts/render-motion.cjs
 * Dependencies: sharp, @ffmpeg-installer/linux-x64. No dependencies run in the browser.
 * Outputs are intentional theme assets. Temporary frames are removed after encoding.
 */
const fs = require('node:fs');
const path = require('node:path');
const os = require('node:os');
const { execFileSync } = require('node:child_process');
const sharp = require('sharp');
const ffmpeg = path.join(path.dirname(require.resolve('@ffmpeg-installer/linux-x64/package.json')), 'ffmpeg');
const root = path.resolve(__dirname, '..');
const out = path.join(root, 'assets/video');
const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'dcs-motion-'));
fs.mkdirSync(out, { recursive: true });
const encode = args => execFileSync(ffmpeg, ['-hide_banner', '-loglevel', 'error', '-y', ...args], { stdio: 'inherit' });
(async () => {
  try {
    const photos = [
      'assets/img/hero-harrison.webp',
      'assets/img/work/glastonbury-remodel-detroit-9.webp',
      'assets/img/work/morrell-bathroom-remodel-detroit-6.webp',
      'assets/img/work/balfour-remodel-detroit-12.webp',
    ];
    for (let i = 0; i < photos.length; i++) {
      const image = path.join(tmp, `photo-${i}.jpg`);
      await sharp(path.join(root, photos[i])).resize(1600, 900, { fit: 'cover' }).jpeg({ quality: 92 }).toFile(image);
      encode(['-i', image, '-vf', "zoompan=z='1.02+0.0006*on':x='iw/2-iw/zoom/2':y='ih/2-ih/zoom/2':d=72:s=1280x720:fps=24,fade=t=in:st=0:d=0.3,fade=t=out:st=2.7:d=0.3,format=yuv420p", '-t', '3', '-an', '-c:v', 'libx264', '-preset', 'medium', '-crf', '24', path.join(tmp, `scene-${i}.mp4`)]);
    }
    const list = path.join(tmp, 'scenes.txt');
    fs.writeFileSync(list, photos.map((_, i) => `file '${path.join(tmp, `scene-${i}.mp4`)}'`).join('\n'));
    encode(['-f', 'concat', '-safe', '0', '-i', list, '-c', 'copy', '-movflags', '+faststart', path.join(out, 'detroit-project-film.mp4')]);
    await sharp(path.join(root, photos[0])).resize(1280, 720, { fit: 'cover' }).webp({ quality: 85 }).toFile(path.join(out, 'detroit-project-poster.webp'));

    // An original schematic, intentionally not a technical drawing of a client property.
    const paths = [
      'M180 410H790',
      'M250 410V235L480 110L710 235V410',
      'M225 245L480 100L735 245',
      'M290 410V265H405V410',
      'M460 280H555V350H460Z',
      'M595 280H670V350H595Z',
      'M480 110V410',
      'M190 445H770M190 435V455M770 435V455',
    ];
    const frame = index => {
      const t = index / 24;
      const fade = Math.min(1, t / .6, (8 - t) / .7);
      const drawn = paths.map((d, i) => {
        const progress = Math.min(1, Math.max(0, (t - i * .47) / 1.2));
        return `<path d="${d}" pathLength="1000" stroke="${i === 2 || i === 7 ? '#f57cb1' : '#e0e5eb'}" stroke-width="${i === 2 ? 4 : 2}" stroke-dasharray="1000" stroke-dashoffset="${1000 * (1 - progress)}"/>`;
      }).join('');
      const glow = Math.max(0, Math.min(1, (t - 4) / 1.2)) * .16;
      return Buffer.from(`<svg xmlns="http://www.w3.org/2000/svg" width="960" height="540" viewBox="0 0 960 540"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M40 0H0V40" fill="none" stroke="#ffffff" stroke-opacity=".055"/></pattern><radialGradient id="halo"><stop stop-color="#d2196c" stop-opacity=".16"/><stop offset="1" stop-color="#151719" stop-opacity="0"/></radialGradient></defs><rect width="960" height="540" fill="#151719"/><rect width="960" height="540" fill="url(#grid)"/><ellipse cx="480" cy="300" rx="360" ry="240" fill="url(#halo)"/><g opacity="${Math.max(0, fade)}"><path d="M250 410V235L480 110L710 235V410Z" fill="#ef6daa" fill-opacity="${glow}"/><g fill="none" stroke-linecap="round" stroke-linejoin="round">${drawn}</g><circle cx="480" cy="110" r="6" fill="#f57cb1"/><g fill="#919aa5" font-family="sans-serif" font-size="12" letter-spacing="3"><text x="56" y="58">DCS / FROM VISION TO BUILD</text><text x="56" y="498">CONCEPT ILLUSTRATION</text><text x="740" y="498">DETROIT, MI</text></g></g></svg>`);
    };
    for (let i = 0; i < 192; i++) {
      await sharp(frame(i)).png().toFile(path.join(tmp, `blueprint-${String(i).padStart(4, '0')}.png`));
    }
    await sharp(frame(145)).webp({ quality: 85 }).toFile(path.join(out, 'blueprint-poster.webp'));
    encode(['-framerate', '24', '-i', path.join(tmp, 'blueprint-%04d.png'), '-an', '-c:v', 'libx264', '-pix_fmt', 'yuv420p', '-preset', 'medium', '-crf', '25', '-movflags', '+faststart', path.join(out, 'blueprint-build.mp4')]);
    console.log('Rendered project photo film (12s) and original blueprint animation (8s).');
  } finally {
    fs.rmSync(tmp, { recursive: true, force: true });
  }
})().catch(err => { console.error(err); process.exit(1); });
