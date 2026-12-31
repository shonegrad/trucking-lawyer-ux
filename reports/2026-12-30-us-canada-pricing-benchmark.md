# TALD US vs. Canada Legal Directory Pricing Benchmark (`VLA-19`)

- **Date:** 2026-12-30
- **Prepared for:** Marko Spasić & Nebojsa Despotovic (TALD Co-Operators)
- **Purpose:** Ground TALD's 3-tier flat-rate sponsorship pricing in real 2025–2026 US & Canadian personal-injury directory and Google Ads benchmarks, and document the agreed **email-first / no-phone-line** Phase 1 intake pivot.

---

## 1. Market Benchmarks: What Personal Injury Firms Already Pay

### United States (Commercial Trucking & Personal Injury)
| Channel / Competitor | Model | Typical Market Pricing (USD) | Contract / Lock-In |
|---|---|---:|---|
| **Google Ads (Truck Accident Keywords)** | PPC auction | **\$400 – \$1,000+ / click** · **\$1,500 – \$4,500+ / qualified lead** · \$18k–\$45k+ / signed truck case | Pay-as-you-go |
| **Google Ads (General PI / Auto)** | PPC auction | \$50 – \$400+ / click · \$400 – \$450+ / lead | Pay-as-you-go |
| **Justia** *(Connect Pro / Gold / Platinum)* | Directory profile upgrades | **\$100 – \$500+ / mo** (varies by geo & practice area) | Flexible / annual options |
| **Avvo** *(Starter → Elite)* | Tiered profile + local ad slots | **\$125 / mo** Starter → custom **\$500 – \$1,500+ / mo** in top PI metros | Monthly / term |
| **Martindale-Hubbell / Lawyers.com** | Enhanced / Platinum directory | **\$299 – \$1,500+ / mo** (major PI metros at top end) | **12-month lock-in** |
| **FindLaw** *(bundled agency + directory)* | Website + SEO + directory bundle | **\$2,500 – \$3,500+ / mo** | **12-month lock-in** (vendor-owned site) |
| **Nolo (For Lawyers)** | Pay-per-lead (general PI) | **\$100 – \$300+ / lead** | Monthly minimums |

### Canada (Ontario / Toronto, BC / Vancouver, Quebec)
| Channel / Metric | Model | Typical Market Pricing (CAD) | Market Reality |
|---|---|---:|---|
| **Google Ads (Toronto / GTA PI)** | PPC auction | **\$70 – \$110+ CAD / click** (peaks **\$150+ CAD** downtown) | ~35–50% lower CPCs than top US trucking metros |
| **Google Ads CPL (Ontario PI)** | Tracked call / form lead | **\$250 – \$700+ CAD / lead** (optimized ~\$250–\$350 CAD) | Non-pecuniary damages cap (~CA\$450k) keeps ad spend lower than US nuclear-verdict markets |
| **LSO / LSBC / Barreau Rules** | Bar advertising rules | Strictly prohibits fee-splitting, superlatives, or guaranteed outcomes | Flat-rate directory sponsorship with transparent `Featured` label is cleanly compliant |

---

## 2. Recommended Market-Calibrated TALD Pricing (US vs. Canada)

Because **one single Google Ads click** for *"truck accident lawyer Dallas"* costs \$400–\$1,000 USD, TALD's month-to-month, zero-lock-in Founding Partner rate sits well below Martindale/FindLaw while remaining credible to serious trial firms. Canada is priced ~35–40% lower in **CAD** to match local CPC/CPL economics.

| Market Segment | Founding Partner *(6-mo lock, max 2/city)* | Tier 2: Featured Corridor Partner *(2–3 slots/city)* | Tier 3: Exclusive Corridor / Hub Sponsor *(1 slot/city)* |
|---|---:|---:|---:|
| **US Tier-1 Metros** *(Dallas, Houston, Atlanta, LA, SF, NYC, Newark, Miami, Chicago, Philadelphia)* | **\$395 USD / mo** | **\$595 – \$750 USD / mo** *(or \$6,000/yr)* | **\$1,800 – \$2,500 USD / mo** |
| **US Mid-Market Corridors** *(Nashville, Memphis, Knoxville, Chattanooga, Columbus, Cleveland, Cincinnati, Pittsburgh, Harrisburg, Charlotte, Phoenix, Indianapolis, Detroit, Orlando, Tampa, Jacksonville, Savannah, Laredo, Midland–Odessa, San Diego, Fresno, Buffalo)* | **\$350 USD / mo** | **\$495 USD / mo** *(or \$4,800/yr)* | **\$1,250 – \$1,500 USD / mo** |
| **Canada & Cross-Border** *(Toronto, Vancouver, Montreal, Windsor)* | **\$295 CAD / mo** | **\$395 – \$495 CAD / mo** *(or \$4,200 CAD/yr)* | **\$950 – \$1,250 CAD / mo** |

### Why This Anchoring Wins Against Martindale / Avvo / FindLaw
1. **No 12-month lock-in:** Month-to-month billing removes the #1 objection PI firms have with FindLaw/Martindale.
2. **Plaintiff-only specialization:** Firms aren't listed next to defense counsel or general divorce/DUI lawyers.
3. **Free `Firm-Verified` wedge:** Firms can claim a free `✓ Firm-Verified` badge + direct `_tald_intake_email` routing first (`https://truckaccidentlawyersdir.com/for-law-firms/`), proving lead quality before upgrading.

---

## 3. Agreed Intake Workflow Pivot (No TALD Phone Line in Phase 1)

Per Marko's Dec 30 feedback on `VLA-19`, **TALD will NOT run a self-staffed intake phone line** (we are an independent directory, not a law firm). Instead, as of **`tald-directory` v1.1.1**:

1. **Form-First 3-Field Intake:** Keeps conversion friction low and logs every lead privately in WP Admin → `TALD Leads`.
2. **Instant Automated Visitor Email:** Whenever the visitor enters an email, `IntakeController.php` immediately sends a branded confirmation with their `TALD-XXXXXX` reference code, `<24-hour` follow-up expectation, and the **First 72 Hours Evidence Preservation Checklist**.
3. **Direct Firm Routing (`_tald_intake_email`):** Verified/Featured attorneys can have direct card inquiries routed immediately to their firm's intake inbox (while operators still receive a copy + WP DB record).
4. **Optional Phase-2 Pass-Through Only:** CallRail/Twilio is deferred until an **Exclusive Sponsor (\$1,250–\$2,500/mo)** specifically requests a dedicated tracking number that forwards **directly to their own 24/7 firm intake desk**.
