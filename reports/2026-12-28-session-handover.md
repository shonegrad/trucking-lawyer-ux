# Session Handover — Truck Accident Lawyers Directory (TALD)

- **Date:** 2026-12-28
- **Live Site:** `https://truckaccidentlawyersdir.com/`
- **Co-Operators:** Nebojsa Despotovic (`me@nebojsa.design` / `he6ojwa@gmail.com`) & Marko Spasić (`maharaja030@gmail.com`)
- **Workspace:** `/Users/nebojsadespotovic/trucking-lawyer-ux`
- **WordPress MCP Server:** `tald-wp` (`https://truckaccidentlawyersdir.com/wp-json/easy-mcp-ai/v1/mcp`, Easy MCP AI `2.8.0`)
- **Linear Workspace:** **`vlah`** (`https://linear.app/vlahdigital`, Team `VLA`, Account `me@nebojsa.design`) — Project **`P-VLA-7` — Truck Accident Lawyers Directory (TALD)** (`id: 29578c54-f0c0-407e-8fbf-4adfbb31a999`)

> **CRITICAL SITE PINNING RULE:** Only target `tald-wp`. Never touch `nebojsa-wp`, `draganaca-wp`, or `alternativna-wp`. For Linear, always use **`vlahdigital`** (`me@nebojsa.design`), never the legacy CCAG workspace.

---

## 1. Current Production State (Verified Live)

- **Plugin Version:** `TALD Legal Directory` (`tald-directory`) **v1.0.5** — Active & verified (`HTTP 200`, `0` console errors, `0` failed 1st-party network requests).
- **Front Page:** WP Page `ID 1730` (`/` — `tald/homepage`). Legacy Elementor homepage `ID 1199` safely preserved as `draft`.
- **Total Live Verified Plaintiff Counsel:** **118 verified firms** across **19 cities** and **5 cornerstone regional hubs** (zero defense-side firms, zero deceased/retired attorneys, zero fabricated ratings or fake phone numbers).
- **Email Delivery (`VLA-17` — Done):** Disconnected `SendWP` deactivated; DNS SPF (`+a +mx +ip4:88.198.1.66 include:spf.myservers.email ~all`), MX, and DMARC verified; `IntakeController.php` sends with SPF-aligned `From: Truck Accident Lawyers Directory <intake@truckaccidentlawyersdir.com>`; live Inbox delivery confirmed (`Gmail ID 1a2be9b84bf3e1e1`, `0` spam). Every intake lead also persists privately in WP Admin → **TALD Leads** (`tald_lead` CPT).
- **Tracking & SEO (`VLA-18` — Site-side Done):**
  - MonsterInsights, Code Snippets, and all 13 legacy WPCode snippets disabled (no GA4 double-firing, no Forminator preload 404s).
  - Active tags: Site Kit GA4 (`GT-KVMC38N5`, property `484597603`) + GTM4WP (`GTM-WMKZK5Q6`).
  - `tald-directory.js` v1.0.5 fires **both** `window.dataLayer.push({ event: 'tald_case_review_submit', ... })` AND direct `window.gtag('event', 'generate_lead', ...)` + `window.gtag('event', 'tald_case_review_submit', ...)`.
  - Yoast XML sitemap cleaned (`noindex` set on `thank-you-form-page` `ID 577` and `thank-you-for-question` `ID 920`; `noindex_author_archive: true` removed `author-sitemap.xml`). All 19 city pages + 5 regional hubs verified in `https://truckaccidentlawyersdir.com/page-sitemap.xml`.
- **Prototype UX Parity Live (v1.0.3 → v1.0.5):**
  - Typo-tolerant corridor combobox + client-side browser geolocation (*"Use current location"* with Haversine matching).
  - Country filter pills (`All North America` / `United States` / `Canada`) + teal `Cross-border` badges & sorting (zero US California `CA` vs. Canada `CA` leakage).
  - Native `<dialog>` 3-field contextual intake modal + structured `<dl>` Credentials modal (`Bar admissions`, `Memberships`, `Specialties`, `Languages`, `Office`, personalized CTA).
  - Native `<details>` FAQ + `FAQPage` JSON-LD, empty-filter reset panel, `?city=` / `?country=` URL deep-linking, and `390×844` mobile polish (CookieYes revisit badge resized to `34×34px` bottom-right with `0` chip overlap).

---

## 2. Live Directory Coverage Map (118 Firms · 19 Cities · 5 Hubs)

| Region / Hub | Hub Page (WP ID) | Cities & Verified Firm Counts (WP Page ID) |
|---|---|---|
| **Tennessee (32)** | `/tennessee-truck-accident-lawyers/` (`1768`) | Nashville (11, `1471`), Memphis (9, `1742`), Knoxville (6, `1749`), Chattanooga (6, `1756`) |
| **Texas (26)** | `/texas-truck-accident-lawyers/` (`1801`) | Dallas–FW (9, `1766`), Houston (6, `1784`), Midland–Odessa / Permian Basin (5, `1790`), Laredo (6, `1797`) |
| **Florida (16)** | `/florida-truck-accident-lawyers/` (`1843`) | Miami (6, `1850`), Tampa (5, `1856`), Jacksonville (5, `1820`) |
| **Georgia (11)** | `/georgia-truck-accident-lawyers/` (`1842`) | Atlanta (6, `1808`), Savannah (5, `1814`) |
| **Canada & Cross-Border (16)** | `/canada-truck-accident-lawyers/` (`1821`) | Toronto / GTA (6, `1831`), Vancouver (5, `1837`), Montreal (5, `1882`) |
| **Major US Metro Corridors (17)** | *(standalone city directories)* | Chicago, IL (6, `1863`), Los Angeles & Inland Empire, CA (6, `1870`), Philadelphia & Eastern PA / I-81 (5, `1876`) |

---

## 3. Linear Project Status (`vlahdigital` → `P-VLA-7`)

### Done
- **`VLA-15`** — Live site cutover, WordPress hygiene & `tald-directory` v1.0.4 launch
- **`VLA-16`** — Multi-cluster attorney expansion (initial 85 firms)
- **`VLA-17`** — Transactional mail / SendWP fix & Gmail Inbox delivery verification
- **`VLA-21`** — Georgia/Florida hubs & next high-crash clusters (+33 firms → 118 total)
- **`VLA-22`** — Sent Marko live launch & expansion summary email (`Gmail Message ID 1a2beba287db6fe8`)

### Open / In Progress (Start Here Next Session)
1. **`VLA-18`** *(High — waiting on Marko)*: Once Marko enables **Site Kit → Settings → Admin Settings → Dashboard sharing** (or adds `me@nebojsa.design` to GA4 `484597603`, GTM `GTM-WMKZK5Q6`, and GSC):
   - Mark `generate_lead` (and/or `tald_case_review_submit`) as a **Key Event** in GA4.
   - Verify `https://truckaccidentlawyersdir.com/sitemap_index.xml` is submitted in Google Search Console and inspect indexing on the 5 regional hubs.
   - Run one live end-to-end test submission in GA4 DebugView (and clean up the test `tald_lead` post afterward).
2. **`VLA-19`** *(High — waiting on Marko)*: Review Marko's reply on the 3-tier bar-compliant pricing (`reports/2026-12-28-monetization-and-routing-plan.md`: Free Verified → \$495–\$750/mo Featured → \$1,500–\$2,500/mo Exclusive; \$395/mo Founding Partner intro) and decide whether to enable a dedicated CallRail/Twilio toll-free tracking number in WP Admin → **Settings → TALD Directory**.
3. **`VLA-20`** *(Medium — ready to launch once Marko approves pricing)*:
   - Import `wordpress/data/tald-attorney-outreach.csv` (118 verified firms split into Wave 1 Core Hubs & Wave 2 Regional/Cross-Border) into `crm.vlah.me`.
   - Enrich/verify direct firm intake or marketing emails for Wave 1 (~52 firms) and begin warm profile-verification outreach (10–15 personalized emails/day using `reports/2026-12-28-attorney-outreach-kit.md` — always get explicit approval before sending).

---

## 4. Key Workspace Files & Scripts

- **Custom Plugin Source:** `wordpress/tald-directory/` (main file `tald-directory.php` v1.0.5, built zip at `wordpress/dist/tald-directory.zip`)
- **Plugin Build & Syntax Check:** `bash wordpress/scripts/package-plugin.sh` (runs `node --check` + `php -l` across all files before zipping)
- **Idempotent City Importer:** `python3 wordpress/scripts/import-city.py wordpress/data/<city>-attorneys.json [--execute]` (dry-run by default; handles >100 CPT pagination; always passes `User-Agent: Antigravity/1.0` for WAF compatibility)
- **Attorney Datasets (18 JSON files + Nashville backup):** `wordpress/data/*-attorneys.json` & `backups/2026-12-28-phase0-audit/nashville-attorneys.json`
- **Outreach CSV (118 firms):** `wordpress/data/tald-attorney-outreach.csv`
- **Reports & Playbooks:**
  - `reports/2026-12-28-wordpress-mcp-setup.md`
  - `reports/2026-12-28-live-cutover.md`
  - `reports/2026-12-28-multi-cluster-expansion.md`
  - `reports/2026-12-28-monetization-and-routing-plan.md`
  - `reports/2026-12-28-attorney-outreach-kit.md`
- **Backups:** `backups/2026-12-28-phase0-audit/` & `backups/2026-12-28-step3-hygiene/` (+ user's full WP XML export downloaded locally)

---

## 5. Operational Gotchas to Remember

- **WAF / User-Agent:** Server firewall blocks default `python-urllib` User-Agents on `/wp-json/easy-mcp-ai/v1/mcp` — always pass `User-Agent: Antigravity/1.0` from scripts (already baked into `import-city.py`).
- **LiteSpeed Cache:** Whole-site `wp_clear_cache` via MCP has a 300s rate limit; WP Admin **LiteSpeed Cache → Toolbox → Purge All** (`?page=litespeed-toolbox`) works immediately. Always bump `TALD_DIR_VERSION` when changing CSS/JS.
- **Yoast MCP Params:** `wp_yoast_update_post_seo` uses `seo_title`, `meta_description`, `focus_keyword`, `og_title`, `og_description`, `is_cornerstone`, `noindex` (`"1"` = noindex).
- **California vs. Canada (`CA`):** `DirectoryRenderer::renderStateHub()` disambiguates by `$stateSlug === 'canada'` vs. `$loc['country'] === 'US'` — preserve that logic if adding a California State Hub later.
- **Email & Outreach Safety:** Never send emails to Marko or listed law firms without explicit user confirmation of recipient, subject, and body (use `gmail mutate create-draft` first).
