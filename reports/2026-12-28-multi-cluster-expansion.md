# Multi-Cluster Expansion & `tald-directory` v1.0.3 Live Report

- **Date:** 2026-12-28
- **Site:** `https://truckaccidentlawyersdir.com/` (`tald-wp`)
- **Plugin Version:** `TALD Legal Directory` **v1.0.3** (Active)
- **Total Live Verified Firms:** **85** across **13 cities** and **3 regional hubs** (US & Canada)

---

## 1. Published Clusters & Verified Live URLs

### Cluster 1 — Texas Freight Hotspots + State Hub (26 TX firms)
| Page | WP ID | Firms | Live URL | HTTP |
|---|---:|---:|---|---:|
| **Texas State Hub** *(Cornerstone)* | `1801` | 26 | `https://truckaccidentlawyersdir.com/texas-truck-accident-lawyers/` | `200` |
| Dallas–Fort Worth, TX *(previously live)* | `1766` | 9 | `https://truckaccidentlawyersdir.com/dallas-truck-accident-lawyers/` | `200` |
| Houston, TX | `1784` | 6 | `https://truckaccidentlawyersdir.com/houston-truck-accident-lawyers/` | `200` |
| Midland–Odessa, TX (Permian Basin) | `1790` | 5 | `https://truckaccidentlawyersdir.com/midland-odessa-truck-accident-lawyers/` | `200` |
| Laredo, TX (I-35 / World Trade Bridge) | `1797` | 6 | `https://truckaccidentlawyersdir.com/laredo-truck-accident-lawyers/` | `200` |

### Cluster 2 — Southeast Port & Interstate Cluster (16 SE firms)
| Page | WP ID | Firms | Live URL | HTTP |
|---|---:|---:|---|---:|
| Atlanta, GA | `1808` | 6 | `https://truckaccidentlawyersdir.com/atlanta-truck-accident-lawyers/` | `200` |
| Savannah, GA (Port of Savannah) | `1814` | 5 | `https://truckaccidentlawyersdir.com/savannah-truck-accident-lawyers/` | `200` |
| Jacksonville, FL (JAXPORT) | `1820` | 5 | `https://truckaccidentlawyersdir.com/jacksonville-truck-accident-lawyers/` | `200` |

### Cluster 3 — Canada & Cross-Border Wedge (11 CA firms)
| Page | WP ID | Firms | Live URL | HTTP |
|---|---:|---:|---|---:|
| **Canada & Cross-Border Hub** *(Cornerstone)* | `1821` | 11 | `https://truckaccidentlawyersdir.com/canada-truck-accident-lawyers/` | `200` |
| Toronto / GTA, ON (Hwy 401 / QEW) | `1831` | 6 | `https://truckaccidentlawyersdir.com/toronto-truck-accident-lawyers/` | `200` |
| Vancouver, BC (Hwy 1 / Port of Vancouver / I-5) | `1837` | 5 | `https://truckaccidentlawyersdir.com/vancouver-truck-accident-lawyers/` | `200` |

### Existing Live Launch Market — Tennessee (32 TN firms)
- `/tennessee-truck-accident-lawyers/` (`1768`, 32 firms): Nashville (11), Memphis (9), Knoxville (6), Chattanooga (6).

---

## 2. `tald-directory` v1.0.3 & Prototype UX Parity Upgrades

1. **Country Filter Pills:** Added `All North America` / `United States` / `Canada` segmented filter chips on multi-country views (verified filtering to 11 Canadian cross-border firms).
2. **Real Browser "Use current location" Detection:** Added client-side geolocation + Haversine nearest-active-corridor matching using lat/lng coordinates in `Locations.php` (zero external API keys; graceful fallback if declined).
3. **Cross-Border Badges & Sorting:** Surfaced teal `Cross-border` badges on cards and credentials modals for cross-border counsel (Laredo, Toronto, Vancouver), plus `Sort: Cross-border licensed`.
4. **Upgraded Structured Credentials Modal:** Ported the prototype's structured `<dl>` layout (`Bar admissions`, `Memberships`, `Specialties`, `Languages`, `Office`), corridor & cross-border pills, and personalized `Request Case Review with <Name>` CTA.
5. **Empty-Filter Recovery State & URL Deep-Linking:** Added a "Reset all filters" empty-state panel and `?city=...&country=...` URL parameter hydration/sync on the homepage.
6. **Card Scannability Polish:** Added `MapPin` location indicators, languages alongside experience, and `ShieldCheck` icon on `View Credentials`.
7. **Scale & Hub Routing:** Bumped `AttorneyPostType::queryAttorneys()` `posts_per_page` from `100` to `250`, updated `DirectoryRenderer::renderStateHub()` to match country-level hubs (`CA`), registered Midland–Odessa, Laredo, Savannah, and Jacksonville in `Locations.php`, and updated header/footer navigation to link all live regional hubs (`Tennessee`, `Texas`, `Canada`, plus `Atlanta`, `Savannah`, `Jacksonville` in footer).

---

## 3. Quality & Verification Checks

- **Vetting Integrity:** Excluded defense-side firms, retired/deceased attorneys (e.g., William H. Harrell Jr. in Jacksonville), and non-PI specialists (e.g., Barbara B. Braziel in Savannah); zero fabricated Google star ratings or phone numbers.
- **Yoast SEO:** Configured `seo_title`, `meta_description`, `focus_keyword`, `og_title`, and `og_description` on all 10 newly published pages, with `is_cornerstone: true` on both Texas and Canada hubs.
- **Cache & Live QA:** Purged LiteSpeed Cache (`Purge All`); verified `HTTP 200`, `0` console errors, `0` failed first-party requests, single-line desktop header (`1440×900`), and `0` horizontal overflow on mobile (`390×844`).
