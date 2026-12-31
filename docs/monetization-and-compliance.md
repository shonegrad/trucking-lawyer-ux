# TALD Monetization & Bar-Compliance Guide

- **Site:** `https://truckaccidentlawyersdir.com/`
- **Project:** Truck Accident Lawyers Directory (TALD) — Linear `P-VLA-7` / `VLA-19`
- **Operators:** Nebojsa Despotovic (`me@nebojsa.design`) & Marko Spasić (`maharaja030@gmail.com`)
- **Last Updated:** 2026-12-30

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

## 2. Revenue Model: 3-Tier Flat-Rate Directory Sponsorships (US vs. Canada)

Calibrated against 2025–2026 legal marketing benchmarks (see [2026-12-30-us-canada-pricing-benchmark.md](../reports/2026-12-30-us-canada-pricing-benchmark.md)): US truck accident PPC clicks run **\$400–\$1,000+ USD** (CPL **\$1,500–\$4,500+**), while Ontario/Canada PI PPC runs **\$70–\$110+ CAD/click** (CPL **\$250–\$700 CAD**). Month-to-month billing with zero 12-month lock-in undercuts Martindale/FindLaw while staying credible.

| Tier | Target Buyer | US Tier-1 Metros | US Mid-Market Corridors | Canada Corridors (CAD) | What the Firm Gets |
|---|---|---:|---:|---:|---|
| **Tier 1: Firm-Verified Listing** | All vetted plaintiff trucking firms | **Free** | **Free** | **Free** | Organic profile, `✓ Firm-Verified` badge, Google Reviews link, and optional direct `_tald_intake_email` routing when a visitor selects their card. |
| **Launch: Founding Featured Partner** *(6-mo lock, max 2/city)* | Early-adopter trial firms | **\$395 USD / mo** | **\$350 USD / mo** | **\$295 CAD / mo** | Early-adopter rate for Tier 2 benefits; month-to-month, cancel anytime. |
| **Tier 2: Featured Corridor Partner** *(2–3 slots/city)* | Mid-size & boutique PI trial firms | **\$595 – \$750 USD / mo** | **\$495 USD / mo** | **\$395 – \$495 CAD / mo** | Top-of-city placement (`menu_order` + `Featured` badge), verified Google rating link, direct routing for unmatched corridor inquiries, monthly summary. |
| **Tier 3: Exclusive Corridor / Hub Sponsor** *(1 slot/city)* | High-budget trial firms | **\$1,800 – \$2,500 USD / mo** | **\$1,250 – \$1,500 USD / mo** | **\$950 – \$1,250 CAD / mo** | Exclusive #1 featured card on city + state/regional hub, primary routing for unmatched inquiries, optional sponsor-ringing tracking line, co-branded guide callout. |

---

## 3. Phase 2 (At Scale): Compliant Pay-Per-Inquiry

Once organic SEO + PPC traffic exceeds **~30+ monthly inquiries** in a given corridor, introduce flat-fee qualified commercial-truck inquiry packages:

- **Mid-tier corridors:** **\$150 – \$300 / verified inquiry**
- **Top corridors (TX, FL, CA, GA):** **\$350 – \$600 / verified inquiry**
- **Compliance rule:** Billed strictly per verified commercial-vehicle inquiry delivered (exclusive or non-exclusive)—**never** contingent on whether the firm signs the client or wins the case.

---

## 4. Intake Workflow Decision (Email-First — No TALD Phone Line in Phase 1)

Per co-operator agreement (`VLA-19`, Dec 30), TALD stays **form-first and email-first** — we are an independent directory, not a law firm, so we do not staff a phone line:

- **Live in `tald-directory` v1.1.1:** Every submission logs privately in WP Admin → `TALD Leads`, emails operators immediately, sends an **instant automated confirmation + 72-Hour Preservation Checklist** to the visitor (when email is entered) setting a `<24h` follow-up expectation, and supports direct `_tald_intake_email` routing for verified/sponsored firms.
- **Future Phase-2 Pass-Through (Optional):** Only enable a CallRail/Twilio tracking number (`WP Admin → Settings → TALD Directory`) if an **Exclusive Corridor Sponsor** specifically pays for a direct pass-through number ringing **their own** 24/7 intake desk.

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
