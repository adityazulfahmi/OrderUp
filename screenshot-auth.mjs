import { mkdirSync, readdirSync } from 'node:fs';
import { join } from 'node:path';
import puppeteer from 'puppeteer';

const OUT_DIR = 'temporary screenshots';

// Usage:
//   node screenshot-auth.mjs meja <kode> <url> <label>   — log in as table with kode, then screenshot URL
//   node screenshot-auth.mjs staff <email> <password> <url> <label>

const [, , role, ...rest] = process.argv;
if (!role || (role !== 'meja' && role !== 'staff')) {
  console.error('usage:');
  console.error('  node screenshot-auth.mjs meja <kode> <url> <label>');
  console.error('  node screenshot-auth.mjs staff <email> <password> <url> <label>');
  process.exit(1);
}

const BASE = 'http://127.0.0.1:8000';
mkdirSync(OUT_DIR, { recursive: true });

let credentials, targetUrl, label;
if (role === 'meja') {
  const [kode, url, lbl] = rest;
  credentials = { kode };
  targetUrl = url;
  label = lbl;
} else {
  const [email, password, url, lbl] = rest;
  credentials = { email, password };
  targetUrl = url;
  label = lbl;
}

const existing = readdirSync(OUT_DIR).filter((f) => /^screenshot-\d+(-.*)?\.png$/.test(f));
const nextN = existing.reduce((max, f) => Math.max(max, parseInt(f.match(/^screenshot-(\d+)/)[1], 10)), 0) + 1;
const filename = label ? `screenshot-${nextN}-${label}.png` : `screenshot-${nextN}.png`;
const outPath = join(OUT_DIR, filename);

const browser = await puppeteer.launch({ headless: 'new' });
try {
  const page = await browser.newPage();
  await page.setViewport({ width: 1280, height: 900, deviceScaleFactor: 2 });

  if (role === 'meja') {
    await page.goto(`${BASE}/`, { waitUntil: 'networkidle0' });
    await page.type('input[name="kode"]', credentials.kode);
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle0' }),
      page.click('button[type="submit"]'),
    ]);
  } else {
    await page.goto(`${BASE}/auth/login`, { waitUntil: 'networkidle0' });
    await page.type('input[name="email"]', credentials.email);
    await page.type('input[name="password"]', credentials.password);
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle0' }),
      page.click('button[type="submit"]'),
    ]);
  }

  await page.goto(targetUrl, { waitUntil: 'networkidle0', timeout: 30_000 });
  await page.screenshot({ path: outPath, fullPage: true });
  console.log(outPath);
} finally {
  await browser.close();
}
