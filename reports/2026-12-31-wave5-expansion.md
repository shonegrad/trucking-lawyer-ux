# Wave 5 Expansion Report — Truck Accident Lawyers Directory (TALD)

- **Date:** 2026-12-31
- **Site:** `https://truckaccidentlawyersdir.com/` (`tald-wp`)
- **Total Live Verified Plaintiff Counsel:** **234 verified firms** (+31 from 203) across **42 cities** and **10 cornerstone regional hubs** (US & Canada)
- **CRM / Outreach CSV:** `wordpress/data/tald-crm-all-234-import.csv` (234 total firms · 167 with direct verified email)
- **Plugin Package Built:** `wordpress/dist/tald-directory.zip` (v1.1.7, `node --check` + `php -l` clean; includes all 6 Wave 5 corridors + Missouri hub in `Locations.php`)

---

## 1. Newly Published Wave 5 Directories & Hub

| Page / Corridor | WP ID | Firms | Live URL | SEO Title |
|---|---:|---:|---|---|
| **Seattle, WA** *(I-5 / I-90 / Port of Seattle–Tacoma)* | `2030` | 6 | `https://truckaccidentlawyersdir.com/seattle-truck-accident-lawyers/` | Best Truck Accident Lawyers in Seattle, WA (I-5 & Port Corridor) \| TALD |
| **New Orleans, LA** *(I-10 / I-12 / Port of New Orleans)* | `2036` | 5 | `https://truckaccidentlawyersdir.com/new-orleans-truck-accident-lawyers/` | Best Truck Accident Lawyers in New Orleans, LA (I-10 & Port) \| TALD |
| **Louisville, KY** *(I-65 / I-64 / I-71 / UPS Worldport)* | `2042` | 5 | `https://truckaccidentlawyersdir.com/louisville-truck-accident-lawyers/` | Best Truck Accident Lawyers in Louisville, KY (I-65 & I-64) \| TALD |
| **St. Louis, MO** *(I-70 / I-55 / I-44 / I-64 River Hub)* | `2048` | 5 | `https://truckaccidentlawyersdir.com/st-louis-truck-accident-lawyers/` | Best Truck Accident Lawyers in St. Louis, MO (I-70 & I-55) \| TALD |
| **Kansas City, MO** *(I-70 / I-35 / I-29 Crossroads Hub)* | `2054` | 5 | `https://truckaccidentlawyersdir.com/kansas-city-truck-accident-lawyers/` | Best Truck Accident Lawyers in Kansas City, MO (I-70 & I-35) \| TALD |
| **Missouri State Hub** *(Cornerstone — 10 MO firms)* | `2055` | 10 | `https://truckaccidentlawyersdir.com/missouri-truck-accident-lawyers/` | Missouri Truck Accident Lawyers Directory — St. Louis & Kansas City \| TALD |
| **Calgary, AB** *(Trans-Canada Hwy 1 / QEII / Coutts)* | `2062` | 5 | `https://truckaccidentlawyersdir.com/calgary-truck-accident-lawyers/` | Best Truck Accident Lawyers in Calgary, AB (Hwy 1 & QEII) \| TALD |

- **Canada & Cross-Border Hub (`/canada-truck-accident-lawyers/`, `ID 1821`):** Expanded automatically from **21 → 26 firms** across 5 Canadian cities (Toronto, Vancouver, Montreal, Windsor, Calgary).

---

## 2. Vetting & Integrity Notes

- Excluded retired, deceased, and defense-side attorneys during research (e.g., Robert M. Kraft — retired/Pro Bono in Seattle; Maurice B. Graham — deceased Sept 2025 in St. Louis; Thomas E. Jones — defense-side in St. Louis; James H. Brown — retired in Alberta).
- Zero fabricated Google star ratings or phone numbers.
- All 31 newly imported `tald_attorney` listings (`IDs 2024–2029, 2031–2035, 2037–2041, 2043–2047, 2049–2053, 2057–2061`) verified against state/provincial bar directories (WSBA, LSBA, KBA, The Missouri Bar, Law Society of Alberta).
- Local datasets stored in `wordpress/data/`: `seattle-attorneys.json`, `new-orleans-attorneys.json`, `louisville-attorneys.json`, `st-louis-attorneys.json`, `kansas-city-attorneys.json`, `calgary-attorneys.json`.

---

## 3. Next Action (Optional Plugin Deploy)

- All 7 new pages are already live, indexed in `/page-sitemap.xml`, and auto-discovered on `/locations/` and `/canada-truck-accident-lawyers/`.
- Upload `wordpress/dist/tald-directory.zip` (v1.1.7) in WP Admin when ready so the homepage corridor combobox autocomplete and browser geolocation include ZIP/postal prefixes and highway aliases for all 6 Wave 5 cities (plus your v1.1.7 hero search label polish).
