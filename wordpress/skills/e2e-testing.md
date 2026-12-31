# E2E Testing Skill

## Purpose
Playwright end-to-end testing for the VLAH Portfolio site.

## Test Structure
```
tests/
├── local-smoke.spec.ts    — Local Docker smoke tests
├── prod-smoke.spec.ts     — Production smoke tests (11 tests)
├── canonical-content.spec.ts — Canonical content verification (5 tests)
└── seo-meta.spec.ts        — SEO meta tag verification
```

## Commands
```bash
npm test              — Run all tests (default: prod)
npm run test:prod     — Run production smoke tests
npm run test:local    — Run local Docker tests
npm run test:seo      — Run SEO meta tests
npm run test:canonical — Run canonical content tests
npm run test:ui       — Run tests with Playwright UI
npm run backfill      — Pull content from WordPress to local markdown
```

## Test Projects
| Project | Target | Use case |
|---------|--------|----------|
| `local` | `http://localhost:8081` | Docker dev testing |
| `prod` | `https://nebojsa.design` | Production verification |
| `seo` | `https://nebojsa.design` | SEO meta checks |
| `canonical` | `https://nebojsa.design` | Canonical content URLs |

## Writing New Tests
1. Import Playwright: `import { test, expect } from '@playwright/test'`
2. Use `request` context for API tests (`request.get()`)
3. Use `page` context for browser tests (`page.goto()`, `page.locator()`)
4. Always handle redirects: use `{ maxRedirects: 5 }` for `request.get()`
5. Keep tests independent — no shared state between tests

## Canonical Content
The following content must always be publicly accessible:
- 6 project case studies (balkan-alliance, fixing-kosovo, gig-marketplace, home-depot, sciex, connecting-educators)
- 3 apps (chorde, posterama, fqde)
- About page
- Work page
- Drafted items should NOT be publicly accessible

## Before Deploying
Always run: `npm run test:prod`
All 11 production smoke tests must pass before a deployment is considered complete.
