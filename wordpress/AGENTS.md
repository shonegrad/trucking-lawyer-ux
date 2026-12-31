# AGENTS.md — Truck Accident Lawyers Directory (`truckaccidentlawyersdir.com`)

## Project Overview
Production WordPress architecture for **Truck Accident Lawyers Directory (TALD)** (`https://truckaccidentlawyersdir.com/`), powered by the custom **`tald-directory`** OOP plugin (PSR-4, PHP 8.0+) and **Twenty Twenty-Five** (FSE block theme).

## WordPress MCP (Hybrid Workflow)
This site connects to Antigravity via **Easy MCP AI** (`tald-wp`, endpoint `https://truckaccidentlawyersdir.com/wp-json/easy-mcp-ai/v1/mcp`).
- **Site pinning (critical):** ALWAYS target **`tald-wp`** in this workspace. NEVER call `nebojsa-wp`, `draganaca-wp`, or `alternativna-wp`.
- **Use `tald-wp` MCP for:** pages, posts, `tald_attorney` listings & meta, media uploads, draft preview links, LiteSpeed Cache purges, Site Health checks, and change-history diff/undo.
- **Keep git + local build + WP Admin/cPanel deploy + Playwright for:** `wordpress/tald-directory/` PHP/CSS/JS changes, full DB/XML backups, and E2E verification.
- **LiteSpeed Cache exclusions (must remain present):**
  - `/wp-json/easy-mcp-ai/`
  - `/.well-known/oauth-`
  - `/.well-known/openid-configuration`

## Safety Rules
1. `BACKUP → DRY-RUN → REVIEW → APPROVE → EXECUTE → VERIFY` (always).
2. Never force-delete posts or pages — always trash or draft so rollback is instant.
3. Never publish fictional/placeholder attorneys or fake phone numbers to production.
4. Preserve all live SEO URLs (`/nashville-truck-accident-lawyers/`, `/truck-accident-lawyers-reviews/`, all 7 blog posts, `/privacy-policy-2/`, `/terms-of-service/`, `/thank-you-form-page/`, `/thank-you-for-question/`).
5. Preserve lead delivery to `maharaja030@gmail.com`, private WP lead logging (`tald_lead`), and `dataLayer` / Google Ads (`277-354-6590`) conversion tracking.

## Reusable Skills (`wordpress/skills/`)
- `safety-first-migration.md`
- `wp-theme-development.md`
- `wp-seo-permalinks.md`
- `e2e-testing.md`
- `rest-api-publishing.md`
- `reporting-decision-logging.md`
