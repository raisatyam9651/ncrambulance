// Renders tools/routes/build/maps/*.svg to WebP in assets/img/routes/ (hero and share image of each district page).
//   node tools/routes/render-maps.mjs [page-slug ...]
// Uses puppeteer-core from tools/blog-images and the locally installed Chrome (set CHROME_PATH to override).
import { createRequire } from 'node:module';
import { readdirSync, readFileSync, statSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const root = join(here, '..', '..');
const require = createRequire(join(root, 'tools', 'blog-images', 'package.json'));
const puppeteer = require('puppeteer-core');

const only = process.argv.slice(2);
const dir = join(here, 'build', 'maps');
const files = readdirSync(dir).filter(f => f.endsWith('.svg') && (!only.length || only.includes(f.slice(0, -4))));
const browser = await puppeteer.launch({ executablePath: process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
const page = await browser.newPage();
await page.setViewport({ width: 1000, height: 825, deviceScaleFactor: 1 });
for (const f of files) {
  const slug = f.slice(0, -4);                                   // ambulance-service-delhi-to-siwan
  const name = slug.replace(/^ambulance-service-/, '');            // delhi-to-siwan
  const out = join(root, 'assets', 'img', 'routes', `${name}-route-map.webp`);
  const svg = readFileSync(join(dir, f), 'utf8');
  await page.setContent(`<!doctype html><html><body style="margin:0">${svg}</body></html>`, { waitUntil: 'load' });
  await page.screenshot({ path: out, type: 'webp', quality: 88, clip: { x: 0, y: 0, width: 1000, height: 825 } });
  console.log(`${out.replace(root, '').replace(/\\/g, '/')}  ${(statSync(out).size / 1024).toFixed(1)} KB`);
}
await browser.close();
