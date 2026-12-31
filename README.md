# TruckLawyers North America — Interactive UX Prototype

An interactive React + TypeScript + Vite prototype combining VLAH's redesigned North American truck-accident legal directory with a live **Before vs. After ("UX Under Pressure")** showcase.

## What It Demonstrates

1. **Calm first view** — Replaces noisy carousels and generic portal links with a single focused task, verifiable proof chips, and a priority-loaded LCP hero (`fetchpriority="high"`, explicit dimensions, zero CLS).
2. **Guided North American corridor search** — Combobox with typo tolerance (`Tornto` → `Toronto, ON`), US ZIP & Canadian postal prefix matching (`78701`, `M5V`), keyboard navigation, and quick freight-corridor shortcuts.
3. **Trust scaffolding** — Replaces dense marketing paragraphs with scannable Bar Admissions, representative outcomes, professional associations, and real response expectations across US and Canadian jurisdictions.
4. **Context-carrying 3-field intake** — Selected attorney and jurisdiction carry into a native `<dialog>` modal as removable chips, collapsing an 8-field intake wall down to 3 fields with after-interaction validation (`:user-invalid`, synced `aria-invalid`, polite live-region announcements) and inline recovery.
5. **After-hours resilience & accessibility** — Live Business Hours vs. After-Hours (2:10 AM) toggle, sticky mobile action bar, WCAG AA contrast, 44px+ touch targets, native `<details>` FAQ accordion, and a toggleable A11y Audit overlay.

## Deep-Link Query Parameters

- `?view=compare` — Opens the interactive 5-pillar Before vs. After comparison & measured VLAH outcomes.
- `?hours=after` — Simulates overnight after-hours routing (2:10 AM).
- `?city=toronto` — Pre-filters directory and pre-fills intake jurisdiction.
- `?intake=missing-phone` — Opens the contextual intake modal directly in the missing-phone error recovery state.
- `?a11y=1` — Enables the live 44px tap-target & heading-hierarchy overlay.

## Commands

```bash
npm install
npm run dev      # Start local Vite dev server
npm run build    # Type-check and build production bundle to dist/
npm run preview  # Preview production build on http://localhost:4173
```

## Documentation

- [Monetization & Bar-Compliance Guide](docs/monetization-and-compliance.md) — US/Canada bar-compliance rules (ABA Model Rules 5.4 & 7.2(b)), 3-tier sponsorship pricing, Phase 2 pay-per-inquiry, phone-line setup, and 30-day launch sprint.
