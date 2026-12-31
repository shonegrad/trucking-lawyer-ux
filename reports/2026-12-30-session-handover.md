# Session Handover — Truck Accident Lawyers Directory (TALD)

- **Date:** 2026-12-30
- **Live Site:** `https://truckaccidentlawyersdir.com/`
- **Co-Operators:** Nebojsa Despotovic (`me@nebojsa.design` / `he6ojwa@gmail.com`) & Marko Spasić (`maharaja030@gmail.com`)
- **Workspace:** `/Users/nebojsadespotovic/trucking-lawyer-ux`
- **WordPress MCP Server:** `tald-wp` (`https://truckaccidentlawyersdir.com/wp-json/easy-mcp-ai/v1/mcp`, Easy MCP AI `2.8.0`)
- **Linear Workspace:** **`vlah`** (`https://linear.app/vlahdigital`, Team `VLA`) — Project **`P-VLA-7`** (`29578c54-f0c0-407e-8fbf-4adfbb31a999`)

> **CRITICAL SITE PINNING RULE:** Only target `tald-wp`. Never touch `nebojsa-wp`, `draganaca-wp`, or `vlahmarketing-wp`.

---

## 1. Current Production State (Verified Live)

- **Plugin Version:** `TALD Legal Directory` (`tald-directory`) **v1.1.1** — Active & verified (`HTTP 200`).
- **SEO Engine:** Native TALD SEO Engine (`SeoManager.php` + `SchemaManager.php`) fully replaced Yoast SEO (`wordpress-seo` deactivated). Yoast-compatible `/sitemap_index.xml`, `/page-sitemap.xml`, `/post-sitemap.xml`, connected JSON-LD `@graph`, and 301 redirect `/elementor-597/` → `/cookie-policy/` all verified live.
- **Total Live Verified Plaintiff Counsel:** **203 verified firms** across **36 cities** and **9 cornerstone regional hubs** (US & Canada; zero defense-side firms, zero retired/deceased/bench-appointed attorneys, zero fabricated ratings or phone numbers).
- **New Hub & B2B Pages Live (v1.1.1):**
  - `/locations/` (`ID 1989`) — All-Locations North America Corridor Index (eliminates all orphan cities).
  - `/truck-accident-guides/` (`ID 1990`) — Full 12-guide Editorial Hub (linked from header & guides strip).
  - `/for-law-firms/` (`ID 1991`) — B2B Law Firm Verification & Sponsorship page (free `✓ Firm-Verified` badge + direct `_tald_intake_email` routing inquiry form).
  - `/cookie-policy/` (`ID 597`, clean slug + 301 from `/elementor-597/`).
- **Email-First Intake Pivot (`VLA-19` — Live in v1.1.1):**
  - Per Marko's Dec 30 call, **no TALD-staffed phone line in Phase 1**.
  - `IntakeController.php` now logs privately to `tald_lead`, emails operators (`maharaja030@gmail.com`), optionally routes directly to verified firms via `_tald_intake_email`, and immediately sends visitors an automated confirmation email with their `TALD-XXXXXX` reference + **First 72 Hours Evidence Preservation Checklist**.
- **Bug Fix Shipped (v1.1.1):** Resolved `cleveland-tn` vs. `cleveland-oh` slug collision in `Locations.php`.

---

## 2. Live Directory Coverage Map (203 Firms · 36 Cities · 9 Hubs · 12 Guides)

| Region / Hub | Hub Page (WP ID) | Cities & Verified Firm Counts |
|---|---|---|
| **Tennessee (32)** | `/tennessee-truck-accident-lawyers/` (`1768`) | Nashville (11, `1471`), Memphis (9, `1742`), Knoxville (6, `1749`), Chattanooga (6, `1756`) |
| **Texas (26)** | `/texas-truck-accident-lawyers/` (`1801`) | Dallas–FW (9, `1766`), Houston (6, `1784`), Midland–Odessa (5, `1790`), Laredo (6, `1797`) |
| **California (21)** | `/california-truck-accident-lawyers/` (`1911`) | Los Angeles (6, `1870`), San Francisco (5, `1895`), San Diego (5, `1901`), Fresno (5, `1907`) |
| **Florida (21)** | `/florida-truck-accident-lawyers/` (`1843`) | Miami (6, `1850`), Tampa (5, `1856`), Jacksonville (5, `1820`), **Orlando (5, `2004`)** |
| **Canada & Cross-Border (21)** | `/canada-truck-accident-lawyers/` (`1821`) | Toronto (6, `1831`), Vancouver (5, `1837`), Montreal (5, `1882`), **Windsor (5, `2016`)** |
| **Pennsylvania (15)** | `/pennsylvania-truck-accident-lawyers/` (`1929`) | Philadelphia (5, `1876`), Pittsburgh (5, `1935`), Harrisburg / I-81 (5, `1941`) |
| **Ohio (15)** | `/ohio-truck-accident-lawyers/` (`1960`) | Columbus (5, `1972`), Cleveland (5, `1978`), **Cincinnati (5, `1997`)** |
| **Georgia (11)** | `/georgia-truck-accident-lawyers/` (`1842`) | Atlanta (6, `1808`), Savannah (5, `1814`) |
| **New York State (10)** | `/new-york-state-truck-accident-lawyers/` (`1998`) | New York City (5, `1920`), **Buffalo / Peace Bridge (5, `2010`)** |
| **Standalone US Corridors (31)** | *(linked via `/locations/`)* | Chicago, IL (6, `1863`), Newark, NJ (5, `1926`), Phoenix, AZ (5, `1947`), Charlotte, NC (5, `1953`), Indianapolis, IN (5, `1966`), Detroit, MI (5, `1984`) |

---

## 3. Open Linear Issues (`P-VLA-7`) & Next Actions

1. **`VLA-18` (Waiting on Marko — 3-click Site Kit unlock posted Dec 30):**
   - Enable **WP Admin → Site Kit → Settings → Admin Settings → Dashboard sharing** for GA4 & Search Console, mark `generate_lead` as a Key Event, and verify `/sitemap_index.xml` in GSC.
2. **`VLA-19` (Waiting on Marko sign-off — US/CA benchmark posted Dec 30):**
   - Review calibrated tiers in `reports/2026-12-30-us-canada-pricing-benchmark.md`:
     - US Tier-1 Metros: **\$395/mo Founding** → \$595–\$750 Featured → \$1,800–\$2,500 Exclusive (USD)
     - US Mid-Market: **\$350/mo Founding** → \$495 Featured → \$1,250–\$1,500 Exclusive (USD)
     - Canada: **\$295 CAD/mo Founding** → \$395–\$495 CAD Featured → \$950–\$1,250 CAD Exclusive
3. **`VLA-20` (Outreach — 20 sent, 29 drafts staged, 0 sent without approval):**
   - **Batch 3 (14 drafts):** Miami (5), Chicago (4), Toronto (5) — ready in Gmail Drafts.
   - **Bounce Retry (1 draft):** Vuk Vujasinovic (`VB Attorneys`, Houston) updated from bounced `help@vbattorneys.com` → `vuk@vbattorneys.com` (`r-5208309655955968525`).
   - **Batch 4 (14 drafts):** Los Angeles (4), San Francisco (5), San Diego (3), Newark (2) — staged in Gmail Drafts; recommended send window **Jan 5–6, 2027** (alongside Batch 1–2 follow-ups).
   - **CRM CSV Ready:** `wordpress/data/tald-crm-all-203-import.csv` (203 firms · 146 with email; Wave 4's 20 new firms ready for `crm.vlah.me` upsert).

---

## 4. Recommended Next Priorities (After Holiday Window)

1. **Send Batch 3 + VB Attorneys retry**, then send **Batch 4** on Jan 5–6 and follow up on Batches 1–2.
2. **Legacy Plugin De-Bloat:** Audit `/truck-accident-lawyers-reviews/` (`1544`) and legal pages so Elementor, Spectra Legacy, Forminator, Easy Accordion, a3 Lazy Load, and WPCode Lite (0 active snippets) can be retired.
3. **Interactive SEO Link Magnets:** Add an interactive State/Province Statute of Limitations selector on `/truck-accident-statute-of-limitations-by-state/` and an FMCSA/USDOT Carrier Safety Lookup guide.
4. **Pause broad city expansion** until GSC indexing & outreach replies validate demand (next optional Wave 5 if needed: Seattle, New Orleans, Louisville, St. Louis/Kansas City, Calgary/Edmonton).
