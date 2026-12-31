# WordPress SEO & Permalinks Skill

## Purpose
Permalink structure, redirect mapping, and SEO considerations for VLAH Portfolio.

## Current Permalink Structure
```
/%postname%/    # Simple slug-based
```

## CPT Rewrite Slugs (registered by plugin)
```
app        → /portfolio/app/
project    → /portfolio/case-study/  (via RedirectHandler maps to /projects/)
prototype  → /portfolio/prototype/
```

**IMPORTANT:** The `project` CPT has rewrite slug `projects` but RedirectHandler maps `/portfolio/case-study/` → `/projects/`. Posts under `/projects/slug` that are actually `post` type now redirect correctly to `/{slug}/` (fixed in v1.0.1).

## Redirect Mapping Format
Create redirect maps in `data/processed/redirects.csv`:
```csv
old_url,new_url,status_code,notes
/portfolio/case-study/fixingkosovo/,/fixingkosovo/,301,post-type redirect
/projects/connecting-educators/,/connecting-educators/,301,post-type redirect
```

## Before Any Slug Change
1. Export current slugs: `ssh balm "cd $WP_ROOT && wp post list --post_type=post --fields=ID,post_name --format=csv --allow-root"`
2. Document old→new mapping
3. Set up 301 redirects before changing slugs
4. Verify redirects after changes

## SEO Checklist
- [ ] Permalink structure set and flushed: `ssh balm "cd $WP_ROOT && wp rewrite flush --allow-root"`
- [ ] All old URLs have 301 redirects where slugs changed
- [ ] No duplicate content (duplicate titles resolved)
- [ ] Featured images validated on all canonical items
- [ ] Sitemap generated
- [ ] OG meta tags verified: `og:title`, `og:description`, `og:image`, `og:url`

## Testing Redirects
```bash
# Test a specific redirect
curl -sI "https://nebojsa.design/projects/fixingkosovo/" | grep -E "HTTP|location"

# Test canonical URLs resolve to 200
curl -sL -o /dev/null -w "%{http_code} %{url_effective}\n" "https://nebojsa.design/fixingkosovo/"
```