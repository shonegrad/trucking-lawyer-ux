# TALD Monetization & Bar-Compliance Guide

- **Site:** `https://truckaccidentlawyersdir.com/`
- **Project:** Truck Accident Lawyers Directory (TALD) — Linear `P-VLA-7` / `VLA-19`
- **Operators:** Nebojsa Despotovic (`me@nebojsa.design`) & Marko Spasić (`maharaja030@gmail.com`)
- **Last Updated:** 2026-12-28

---

## 1. Bar-Compliance Guardrails (US & Canada)

> [!IMPORTANT]
> **Never charge per signed client or take a percentage of legal fees/settlements.**
> Under **ABA Model Rule 5.4** (and US state bar equivalents) as well as **Canadian Law Society rules**, lawyers are prohibited from fee-splitting or paying referral fees to non-lawyers. Any billing model contingent on whether a visitor retains the firm or recovers compensation violates legal ethics rules.

### What Is Permitted (ABA Model Rule 7.2(b))
Lawyers **are** permitted to pay the reasonable, flat-rate cost of advertisements, directory listings, and qualified lead-generation services, provided the platform maintains these guardrails:

- **Flat-rate billing only:** Charge for advertising placement, sponsorship, or verified inquiry delivery—never contingent on case sign-up, case value, or recovery.
- **Clear directory disclosures:** Every page must state that TALD is an independent legal directory, not a law firm, and does not provide legal advice or create an attorney-client relationship. *(Already live via `DirectoryRenderer::renderDisclosureSection()`.)*
- **Transparent paid-placement labeling:** Sponsored listings must be clearly marked without hiding organic results. *(Already live via `_tald_featured` post meta rendering a `Featured` badge.)*
- **No endorsement or outcome guarantees:** Avoid language implying TALD guarantees legal results or endorses one firm as superior purely because they paid.

---

## 2. Revenue Model: 3-Tier Flat-Rate Directory Sponsorships

| Tier | Target Buyer | Pricing | What the Firm Gets |
|---|---|---:|---|
| **Tier 1: Verified Listing** | All vetted plaintiff trucking firms | **Free** | Organic directory profile, bar credentials drawer, Google Reviews link, and inbound requests when a visitor specifically selects them. *(Used as the warm outreach wedge.)* |
| **Tier 2: Featured Corridor Partner** | Mid-size & boutique PI trial firms *(2–3 slots per city)* | **\$495 – \$750 / mo** *(or \$4,800/yr)* | Top-of-city placement (`menu_order` + `Featured` badge), verified Google rating link + priority highlights, direct email/webhook routing for unmatched inquiries in that city, and a monthly lead summary. |
| **Tier 3: Exclusive Corridor / State Sponsor** | High-budget trial firms *(1 slot per major corridor: Dallas, Houston, Atlanta, Nashville, Chicago, LA, Toronto)* | **\$1,500 – \$2,500 / mo** | Exclusive #1 featured card on both the city and state/regional hub, primary routing for all unmatched / "Get Matched" inquiries in that corridor, dedicated call-tracking routing (when phone line is enabled), and a co-branded crash guide callout. |

### Launch Offer: Founding Featured Partner
To validate demand and sign the first **3–5 paying partners (\$1,050–\$1,750 MRR)** quickly:
- **Rate:** **\$350 – \$395 / mo** locked for 6 months (month-to-month, cancel anytime, zero fee-splitting).
- **Scarcity:** Capped at **2 Founding Partner slots per city**.

---

## 3. Phase 2 (At Scale): Compliant Pay-Per-Inquiry

Once organic SEO + PPC traffic exceeds **~30+ monthly inquiries** in a given corridor, introduce flat-fee qualified commercial-truck inquiry packages:

- **Mid-tier corridors:** **\$150 – \$300 / verified inquiry**
- **Top corridors (TX, FL, CA, GA):** **\$350 – \$600 / verified inquiry**
- **Compliance rule:** Billed strictly per verified commercial-vehicle inquiry delivered (exclusive or non-exclusive)—**never** contingent on whether the firm signs the client or wins the case.

---

## 4. Dedicated Intake Phone Line (US & Canada)

Currently the site operates in **intake-form-first mode** (no placeholder numbers, no personal Canadian numbers). When ready to capture phone callers alongside the 3-field modal:

- **Recommended stack:** **CallRail** (Essentials ~\$45/mo + usage) or **Twilio** toll-free `+1-888` / `+1-800` number (~\$2/mo + per-minute).
- **Why CallRail first:** Built-in dynamic number insertion (DNI), automatic GA4/Google Ads call conversion sync, call recording + whisper (*"New Truck Accident Lawyers Directory inquiry from Houston"*), and business-hours vs. after-hours forwarding rules.
- **Activation in WordPress:** No code deploy required—enter the tracking number and check **Enable Call CTA buttons** in **WP Admin → Settings → TALD Directory**.

---

## 5. 30-Day Revenue Validation Sprint

1. **Week 1 — Warm Profile Verification (No Hard Sell):** Contact 30 listed firms across Nashville, Dallas, Houston, Atlanta, and Toronto using the templates in `reports/2026-12-28-attorney-outreach-kit.md` (*"Your profile is live—confirm credentials, Google Reviews link, and intake email"*).
2. **Week 2 — Founding Partner Pitch:** Follow up with warm responders to offer 1 of 2 Founding Featured Partner slots (\$350–\$395/mo locked for 6 months).
3. **Weeks 3–4 — Phone Tracking & Paid Acquisition Test:** Enable CallRail + GA4 `generate_lead` tracking and run targeted Google Ads test campaigns in 1–2 sponsored corridors.

---

## Related Files
- [2026-12-28-monetization-and-routing-plan.md](../reports/2026-12-28-monetization-and-routing-plan.md)
- [2026-12-28-attorney-outreach-kit.md](../reports/2026-12-28-attorney-outreach-kit.md)
- [tald-attorney-outreach.csv](../wordpress/data/tald-attorney-outreach.csv)
