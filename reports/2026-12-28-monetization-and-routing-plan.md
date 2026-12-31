# TALD Monetization, Compliance & Intake Routing Plan (`VLA-19`)

- **Site:** `https://truckaccidentlawyersdir.com/`
- **Operators:** Nebojsa Despotovic (`me@nebojsa.design`) & Marko Spasić (`maharaja030@gmail.com`)
- **Date:** 2026-12-28

---

## 1. Bar-Compliance Guardrails (US & Canada)

To scale revenue cleanly across US states (TN, TX, GA, FL, IL, CA, PA) and Canadian provinces (ON, BC, QC) without risking bar-advertising violations:

- **Never charge a percentage of legal fees or settlements** (fee-splitting with non-lawyers is prohibited under ABA Model Rule 5.4 / state equivalents and Canadian Law Society rules).
- **Use compliant flat-rate directory advertising & sponsorship:** ABA Model Rule 7.2(b) permits lawyers to pay the reasonable cost of advertisements, directory listings, and qualified lead-generation services that clearly disclose they are directories and do not claim to endorse or guarantee results.
- **Keep clear directory disclosures visible:** Already live in `DirectoryRenderer::renderDisclosureSection()` on every page ("TALD is an independent legal directory… not a law firm… no attorney-client relationship").
- **Label paid placements transparently:** The `_tald_featured` post meta already renders a clean `Featured` badge on sponsored cards without hiding organic listings.

---

## 2. Recommended 3-Tier Pricing Structure

| Tier | Target Buyer | Recommended Pricing | What the Firm Gets |
|---|---|---:|---|
| **Tier 1: Verified Listing** | All vetted plaintiff trucking firms | **Free** | Organic directory profile, bar credentials modal, Google Reviews link, and inbound requests when a user specifically picks them. *(Used as the warm outreach wedge.)* |
| **Tier 2: Featured Corridor Partner** | Mid-size & boutique PI trial firms (2–3 slots per city) | **\$495 – \$750 / mo** *(or \$4,800/yr)* | Top-of-city placement (`menu_order` + `Featured` badge), verified Google rating link + priority highlights, direct email/webhook routing for unmatched corridor inquiries in that city, and monthly lead summary. |
| **Tier 3: Exclusive Corridor / State Sponsor** | High-budget trial firms (1 slot per major corridor: Dallas, Houston, Atlanta, Nashville, Chicago, LA, Toronto) | **\$1,500 – \$2,500 / mo** | Exclusive #1 featured card on city + state hub, primary routing for all "Get Matched" / unmatched inquiries in that corridor, dedicated call-tracking routing (when phone line is enabled), and co-branded crash guide callout. |

### Optional Phase-2 Model: Compliant Pay-Per-Inquiry (Once Traffic Scales)
Once organic + PPC traffic exceeds ~30+ monthly inquiries in a corridor, offer **non-exclusive or exclusive qualified commercial-truck inquiry packages** (flat fee per verified commercial-vehicle inquiry, e.g., **\$150–\$300/inquiry** in mid-tier corridors and **\$350–\$600/inquiry** in top TX/FL/CA/GA corridors, billed strictly per inquiry delivered—never contingent on case sign-up or recovery).

---

## 3. Dedicated US/Canada Intake Phone Line Decision

Currently the site runs in **intake-form-first mode** (zero fake phone numbers, zero personal Canadian numbers). Once Marko is ready to capture phone callers alongside the 3-field modal:

- **Recommended stack:** **CallRail** (Essentials ~\$45/mo + usage) or **Twilio** toll-free `+1-888` / `+1-800` number (~$2/mo + per-minute).
- **Why CallRail wins initially:** Built-in dynamic number insertion (DNI), automatic GA4/Google Ads call conversion sync, call recording + whisper ("New Truck Accident Lawyers Directory inquiry from Houston"), and dead-simple forwarding rules by business hours vs. after-hours.
- **Activation inside TALD:** Zero code deploy required—just enter the tracking number and check **Enable Call CTA buttons** in WP Admin → **Settings → TALD Directory**.

---

## 4. 30-Day Revenue Validation Sprint

1. **Week 1:** Warm-verify 30 top listed firms across Nashville, Dallas, Houston, Atlanta, and Toronto ("Your profile is live—confirm credentials & Google Reviews link").
2. **Week 2:** Pitch **Founding Featured Partner** launch rate (**\$350/mo locked for 6 months**, max 2 slots/city) to the warmest replies to sign the first 3–5 paying partners (\$1,050–\$1,750 MRR) and prove demand.
3. **Week 3–4:** Turn on targeted Google Ads test campaigns in 1–2 sponsored corridors using the confirmed GA4 `generate_lead` conversion event + CallRail tracking line.
