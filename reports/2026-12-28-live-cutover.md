# Live Cutover Report — `truckaccidentlawyersdir.com` (2026-12-28)

## Summary
Cut over `https://truckaccidentlawyersdir.com/` from legacy Elementor (`ID 1199`) + hardcoded Nashville blocks to the custom OOP **`tald-directory` v1.0.2** plugin with **41 verified commercial trucking trial attorneys** across **5 freight corridors** + the **Tennessee State Hub**.

## Live Production URLs Verified (`HTTP 200`, `0` Console Errors, `0` Failed 1st-Party Requests)
- `/` (Page `1730`, Front Page; legacy `1199` preserved as `draft` for instant rollback) — `41` verified firms, multi-city combobox + dropdown filtering, `Directory Live` badges active for all 5 cities.
- `/tennessee-truck-accident-lawyers/` (`1768`) — Tennessee State Hub (`32` TN firms, live links to all 4 TN cities).
- `/nashville-truck-accident-lawyers/` (`1471`, exact URL & Yoast SEO preserved) — `11` verified firms (fixed Phillip Georges bio & Randall Kinnard rating label).
- `/memphis-truck-accident-lawyers/` (`1742`) — `9` verified firms.
- `/knoxville-truck-accident-lawyers/` (`1749`) — `6` verified firms.
- `/chattanooga-truck-accident-lawyers/` (`1756`) — `6` verified firms.
- `/dallas-truck-accident-lawyers/` (`1766`) — `9` verified firms (legacy incomplete draft `1622` trashed cleanly).
- Existing `/truck-accident-lawyers-reviews/` and all 7 blog posts preserved intact.

## Hygiene & Tracking
- All 14 plugins updated (`0` Site Health critical issues); **MonsterInsights** and **Code Snippets** deactivated; all 13 **WPCode** snippets deactivated (`0` active).
- Google tags verified live: `GT-KVMC38N5` (Site Kit) + `GTM-WMKZK5Q6` (GTM4WP), with `dataLayer` event `tald_case_review_submit` wired into `tald-directory.js`.
- **Follow-up item:** Replace disconnected `SendWP` with active SMTP (e.g., cPanel mailbox via FluentSMTP/WP Mail SMTP or Brevo/Postmark) so email notifications to `maharaja030@gmail.com` have high deliverability (all leads are already saved safely in WP Admin → **TALD Leads**).
