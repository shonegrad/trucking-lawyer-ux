# WordPress Theme & Plugin Development Skill

## Purpose
Conventions for working on the VLAH Portfolio plugin and Twenty Twenty-Five theme.

## Architecture
- **Plugin:** `vlah-portfolio-plugin/` (PSR-4, namespace `Vlah\Portfolio\`, PHP 8.0+, v1.5.0)
- **Theme:** Twenty Twenty-Five — NO child theme
- **Content model:** native posts only, sectioned by the `work`, `play` and `think` categories. No custom post types, no custom taxonomies.
- **Presentation:** dynamic blocks (`vlah-portfolio/work-grid`, `vlah-portfolio/featured-work`, `vlah-portfolio/home-grid`, `vlah-portfolio/navigation`). Shortcodes were removed in v1.5.0.

## Key Conventions
- VLAH Portfolio plugin handles blocks, templates, admin settings, SEO and redirects
- Plugin source is fully OOP under `src/`; `autoload.php` provides PSR-4 loading without Composer at runtime
- Block attributes/defaults/controls are declared once in `BlockRegistry::getDefinitions()` and localized into `assets/js/blocks.js` — never duplicate them in JS
- Section slugs, labels and URLs come from `src/Content/Sections.php`; site name, email and social links from `src/Core/SiteIdentity.php`. Never hardcode them in templates
- Navigation items come from `NavigationManager` (option `vlah_portfolio_nav_items`), rendered by `NavigationRenderer`
- `style.css` version must be bumped on each deployment
- Never add admin menu pages or plugin-level functionality in theme files
- Enqueue plugin styles/scripts through `src/Assets/Manager.php`

## Plugin Structure
```
vlah-portfolio-plugin/
├── vlah-portfolio.php      — Plugin entry point
├── autoload.php             — PSR-4 autoloader (no Composer needed at runtime)
├── VERSION                   — Version file
├── assets/
│   ├── css/vlah-portfolio.css
│   ├── css/ (vlah-portfolio.css, vlah-admin.css, vlah-editor.css)
│   └── js/ (blocks.js, vlah-global.js, vlah-admin.js)
└── src/
    ├── Core/      (Plugin, Activator, Deactivator, SiteIdentity)
    ├── Content/   (Sections, CardMetadata)
    ├── Blocks/    (BlockRegistry)
    ├── Render/    (WorkGrid, FeaturedWork, HomeGrid, Navigation renderers)
    ├── Navigation/(GlobalChrome)
    ├── Templates/ (Loader, Renderer, Components/Hero, Related, TOC, ...)
    ├── Assets/    (Manager)
    ├── Admin/     (Admin, MetaBoxes, Columns, SettingsPage, NavigationManager)
    ├── PostTypes/ (Registry: post meta + REST fields)
    ├── SEO/       (SEOManager, MetaBox)
    └── Redirects/ (RedirectHandler)
```

## Before Deploying Plugin
```bash
# PHP syntax check
ssh balm "cd $WP_ROOT && php -l wp-content/plugins/vlah-portfolio/vlah-portfolio.php"
# Check all src files
ssh balm "cd $WP_ROOT && find wp-content/plugins/vlah-portfolio/src -name '*.php' -exec php -l {} \;"
# Run E2E tests
npm run test:prod
```

## Version Bumping
When making changes, bump version in:
1. `vlah-portfolio-plugin/vlah-portfolio.php` — `Version:` header and `VLAH_PORTFOLIO_VERSION` constant
2. `vlah-portfolio-plugin/VERSION` — version string
3. Root `VERSION` — version string
4. `vlah-portfolio-plugin/composer.json` — `version`
5. `CHANGELOG.md` — new section at the top

Content changes (posts, pages) go through the REST API only. SSH/WP-CLI is for
management: counts, audits and backups.