# Wave 7 Expansion Report — Truck Accident Lawyers Directory (TALD)

- **Date:** 2026-12-31
- **Site:** `https://truckaccidentlawyersdir.com/` (`tald-wp`)
- **Plugin Version:** `tald-directory` **v1.2.2**
- **Total Live Verified Plaintiff Counsel:** **284 verified firms** (+25 from 259) across **52 live city directories** and **10 cornerstone regional hubs** (US & Canada)
- **VLAH CRM (`https://crm.vlah.me`):** Backed up (`tmp/backup-pre-wave7-20261231.sql`) and upserted all 25 Wave 7 firms (`259 → 284` TALD firms; `1,989 → 2,014` total contacts, 0 duplicates).

---

## 1. Newly Published Wave 7 Directories

| Corridor | WP ID | Firms | Live URL | SEO Title |
|---|---:|---:|---|---|
| **Baltimore, MD** *(I-95 / I-695 / Port of Baltimore)* | `2139` | 5 | `https://truckaccidentlawyersdir.com/baltimore-truck-accident-lawyers/` | Best Truck Accident Lawyers in Baltimore, MD (I-95 & Port) \| TALD |
| **Boston, MA** *(I-90 Mass Pike / I-93 / I-95)* | `2145` | 5 | `https://truckaccidentlawyersdir.com/boston-truck-accident-lawyers/` | Best Truck Accident Lawyers in Boston, MA (I-90 & I-93) \| TALD |
| **Las Vegas, NV** *(I-15 / US-95 / I-215)* | `2151` | 5 | `https://truckaccidentlawyersdir.com/las-vegas-truck-accident-lawyers/` | Best Truck Accident Lawyers in Las Vegas, NV (I-15 & US-95) \| TALD |
| **Minneapolis, MN** *(I-94 / I-35W / I-35E)* | `2157` | 5 | `https://truckaccidentlawyersdir.com/minneapolis-truck-accident-lawyers/` | Best Truck Accident Lawyers in Minneapolis, MN (I-94 & I-35) \| TALD |
| **Winnipeg, MB** *(Trans-Canada Hwy 1 / Hwy 75 / MPI)* | `2163` | 5 | `https://truckaccidentlawyersdir.com/winnipeg-truck-accident-lawyers/` | Best Truck Accident Lawyers in Winnipeg, MB (Hwy 1 & MPI) \| TALD |

- **Canada & Cross-Border Hub (`/canada-truck-accident-lawyers/`, `ID 1821`):** Expanded automatically from **31 → 36 firms** across 7 Canadian cities (Toronto, Vancouver, Montreal, Windsor, Calgary, Edmonton, Winnipeg).

---

## 2. Importer Hardening & Vetting Notes

- Hardened `wordpress/scripts/import-city.py` to paginate both `wp_list_terms` and `wp_list_pages` across pages 1–5 (>100-item safe for Wave 7 and all future expansions).
- Excluded defense-side, closed, and dual-side firms during Winnipeg vetting (Fillmore Riley LLP — insurance defense; Gange Collins — permanently closed; Pitblado Law — acts for insurers and plaintiffs).
- Included Past AAJ President **Leo V. Boyle** (Boston, MA), Inner Circle of Advocates trial lawyer **Robert T. Eglet** (Las Vegas, NV), MB/ON dual-licensed **Darryl Buxton** (Winnipeg, MB), and MPI/AICAC appeal specialist **Neil Kaplan** (Winnipeg, MB).
