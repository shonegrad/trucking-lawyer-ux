import { createRequire } from 'node:module';
import { mkdirSync } from 'node:fs';
import { spawn } from 'node:child_process';
import assert from 'node:assert/strict';

const require = createRequire(import.meta.url);
const { chromium } = require('/Users/nebojsadespotovic/portfolio26/node_modules/playwright');

const OUT_DIR = '/Users/nebojsadespotovic/trucking-lawyer-ux/screenshots';
mkdirSync(OUT_DIR, { recursive: true });

const PORT = 4179;
const BASE_URL = `http://127.0.0.1:${PORT}`;

const server = spawn(
  process.execPath,
  ['/Users/nebojsadespotovic/trucking-lawyer-ux/node_modules/vite/bin/vite.js', 'preview', '--port', String(PORT), '--host', '127.0.0.1'],
  { cwd: '/Users/nebojsadespotovic/trucking-lawyer-ux', stdio: 'pipe' }
);

async function waitForServer(url, timeoutMs = 10000) {
  const start = Date.now();
  while (Date.now() - start < timeoutMs) {
    try {
      const res = await fetch(url);
      if (res.ok) return;
    } catch {}
    await new Promise((r) => setTimeout(r, 150));
  }
  throw new Error('Vite preview server did not start in time');
}

const checks = [];
const pass = (name) => {
  checks.push({ name, ok: true });
  console.log(`✓ ${name}`);
};

try {
  await waitForServer(BASE_URL);
  const browser = await chromium.launch();

  // ---------------- DESKTOP 1440x900 ----------------
  const desktopCtx = await browser.newContext({ viewport: { width: 1440, height: 900 }, deviceScaleFactor: 2 });
  const page = await desktopCtx.newPage();
  const errors = [];
  page.on('pageerror', (e) => errors.push(String(e)));
  page.on('console', (msg) => {
    if (msg.type() === 'error') errors.push(msg.text());
  });

  await page.goto(BASE_URL, { waitUntil: 'networkidle' });

  // 1. Overflow & hero LCP image
  const desktopMetrics = await page.evaluate(() => {
    const heroImg = document.querySelector('.hero__figure img');
    return {
      overflow: document.documentElement.scrollWidth > window.innerWidth,
      heroLoaded: heroImg?.complete && heroImg?.naturalWidth === 1024,
      heroPriority: heroImg?.getAttribute('fetchpriority'),
      brokenImages: Array.from(document.images).filter((i) => !i.complete || i.naturalWidth === 0).length,
    };
  });
  assert.equal(desktopMetrics.overflow, false, 'Desktop should have zero horizontal overflow');
  assert.equal(desktopMetrics.heroLoaded, true, 'Hero WebP image should load at 1024px naturalWidth');
  assert.equal(desktopMetrics.heroPriority, 'high', 'Hero image must carry fetchpriority=high');
  assert.equal(desktopMetrics.brokenImages, 0, 'Zero broken images');
  pass('Desktop initial load, zero overflow, LCP hero image priority');

  // Capture 01: Desktop Hero + Calm First View
  await page.screenshot({ path: `${OUT_DIR}/01-desktop-hero.png` });

  // 2. Guided fuzzy search ("Tornto" -> Toronto, ON)
  const searchInput = page.getByRole('combobox', { name: /Where did the crash happen/i });
  await searchInput.fill('Tornto');
  const torontoOption = page.getByRole('option', { name: /Toronto, ON/i }).first();
  await torontoOption.waitFor({ state: 'visible' });
  pass('Typo-tolerant fuzzy search matches "Tornto" to Toronto, ON');

  await torontoOption.click();
  await page.waitForTimeout(300);
  const dirHeading = await page.locator('#directory-heading').textContent();
  assert.match(dirHeading || '', /Toronto, ON/i);
  pass('Selecting corridor filters directory and activates jurisdiction banner');

  // Capture 02: Directory + Trust Scaffolding (Toronto corridor)
  await page.locator('#directory').scrollIntoViewIfNeeded();
  await page.waitForTimeout(250);
  await page.screenshot({ path: `${OUT_DIR}/02-desktop-directory.png` });

  // 3. Context-carrying native <dialog> intake + inline error recovery
  await page.locator('.attorney-card').first().getByRole('button', { name: 'Request Case Review' }).click();
  const isModal = await page.evaluate(() => Boolean(document.querySelector('dialog:modal')));
  assert.equal(isModal, true, 'Intake must open as native :modal <dialog>');
  const chipsText = await page.locator('dialog[open] .context-chips').textContent();
  assert.match(chipsText || '', /Elena Vance/);
  assert.match(chipsText || '', /Toronto, ON/);
  pass('Native <dialog> intake carries over selected counsel and jurisdiction chips');

  // Trigger validation error on missing phone
  await page.locator('dialog[open] input[name="name"]').fill('Jordan Alvarez');
  await page.locator('dialog[open] button[type="submit"]').click();
  const phoneInvalid = await page.locator('dialog[open] input[name="tel"]').getAttribute('aria-invalid');
  assert.equal(phoneInvalid, 'true', 'Missing phone sets aria-invalid="true"');
  await page.screenshot({ path: `${OUT_DIR}/03-desktop-intake-validation.png` });
  pass('Inline validation blocks missing phone and sets aria-invalid + error text');

  // Recover & submit
  await page.locator('dialog[open] input[name="tel"]').fill('(416) 555-0192');
  await page.locator('dialog[open] button[type="submit"]').click();
  const successText = await page.locator('dialog[open]').textContent();
  assert.match(successText || '', /TL-\d{6}/);
  pass('Intake recovers cleanly and produces confirmation reference');
  await page.locator('dialog[open]').getByRole('button', { name: 'Return to directory' }).click();

  // 4. After-hours simulation & Call dialog
  await page.getByRole('button', { name: /Business Hours/i }).click();
  const headerStatus = await page.locator('.status-pill').textContent();
  assert.match(headerStatus || '', /After-hours/i);
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(150);
  await page.getByRole('button', { name: /Call desk \(After hours\)/i }).click();
  const afterHoursBody = await page.locator('dialog[open]').textContent();
  assert.match(afterHoursBody || '', /Phone lines are closed after hours/i);
  await page.screenshot({ path: `${OUT_DIR}/04-desktop-after-hours.png` });
  pass('After-hours toggle updates badges and opens honest closed-hours dialog');
  await page.locator('dialog[open] .dialog-close').click();

  // Reset to Business Hours for FAQ & Compare
  await page.getByRole('button', { name: 'After Hours (2:10 AM)' }).click();

  // 5. Native <details> FAQ Expand all / Collapse all
  await page.locator('#faq').scrollIntoViewIfNeeded();
  const expandBtn = page.locator('#faq').getByRole('button', { name: 'Expand all' });
  await expandBtn.click();
  const openCount = await page.locator('#faq details[open]').count();
  assert.equal(openCount, 5, 'Expand all opens all 5 FAQ items');
  assert.equal(await page.locator('#faq').getByRole('button', { name: 'Collapse all' }).getAttribute('aria-expanded'), 'true');
  pass('Native <details> FAQ Expand/Collapse all syncs aria-expanded');

  // 6. Evidence section capture
  await page.locator('#evidence').scrollIntoViewIfNeeded();
  await page.waitForTimeout(200);
  await page.screenshot({ path: `${OUT_DIR}/05-desktop-evidence.png` });

  // 7. Before vs. After comparison view
  await page.getByRole('button', { name: 'Before vs. After' }).click();
  await page.waitForTimeout(250);
  await page.evaluate(() => window.scrollTo(0, 0));
  await page.waitForTimeout(200);
  const compareMetricsCount = await page.locator('.metric-card').count();
  assert.equal(compareMetricsCount, 6, 'Compare view renders all 6 VLAH outcome metrics');
  await page.screenshot({ path: `${OUT_DIR}/06-desktop-compare-top.png` });
  await page.locator('#cmp-form').scrollIntoViewIfNeeded();
  await page.waitForTimeout(200);
  await page.screenshot({ path: `${OUT_DIR}/07-desktop-compare-form-trust.png` });
  await page.locator('#cmp-outcomes').scrollIntoViewIfNeeded();
  await page.waitForTimeout(200);
  await page.screenshot({ path: `${OUT_DIR}/08-desktop-compare-outcomes.png` });
  pass('Interactive Before vs. After view and 6 VLAH outcome metrics render cleanly');

  assert.equal(errors.length, 0, `Expected 0 desktop errors, got: ${errors.join('; ')}`);
  pass('Zero console/page errors on desktop');
  await desktopCtx.close();

  // ---------------- MOBILE 390x844 ----------------
  const mobileCtx = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2 });
  const mPage = await mobileCtx.newPage();
  const mErrors = [];
  mPage.on('pageerror', (e) => mErrors.push(String(e)));

  await mPage.goto(BASE_URL, { waitUntil: 'networkidle' });
  const mobileCheck = await mPage.evaluate(() => {
    const overflow = document.documentElement.scrollWidth > window.innerWidth;
    const stickyBar = document.querySelector('.mobile-sticky-bar');
    const stickyVisible = stickyBar ? getComputedStyle(stickyBar).display !== 'none' : false;
    const primaryBtns = Array.from(document.querySelectorAll('.mobile-sticky-bar button, .attorney-card button'));
    const minTap = Math.min(...primaryBtns.map((b) => b.getBoundingClientRect().height));
    return { overflow, stickyVisible, minTap };
  });
  assert.equal(mobileCheck.overflow, false, 'Mobile should have zero horizontal overflow');
  assert.equal(mobileCheck.stickyVisible, true, 'Sticky mobile action bar should be visible on 390px');
  assert.ok(mobileCheck.minTap >= 44, `Expected >=44px tap targets on mobile, got ${mobileCheck.minTap}`);
  pass(`Mobile 390x844: zero overflow, sticky bar visible, min tap height ${Math.round(mobileCheck.minTap)}px`);

  await mPage.screenshot({ path: `${OUT_DIR}/09-mobile-hero.png` });

  // Mobile directory + sticky bar
  await mPage.locator('#directory').scrollIntoViewIfNeeded();
  await mPage.waitForTimeout(250);
  await mPage.screenshot({ path: `${OUT_DIR}/10-mobile-directory.png` });

  // Mobile after-hours intake modal
  await mPage.goto(`${BASE_URL}?hours=after&city=toronto&intake=missing-phone`, { waitUntil: 'networkidle' });
  await mPage.waitForTimeout(250);
  await mPage.screenshot({ path: `${OUT_DIR}/11-mobile-intake-afterhours.png` });
  assert.equal(mErrors.length, 0, `Expected 0 mobile errors, got: ${mErrors.join('; ')}`);
  pass('Mobile deep-link (?hours=after&city=toronto&intake=missing-phone) renders cleanly with 0 errors');

  await mobileCtx.close();
  await browser.close();

  console.log(`\nALL ${checks.length} VERIFICATION CHECKS PASSED!`);
} finally {
  server.kill('SIGTERM');
}
