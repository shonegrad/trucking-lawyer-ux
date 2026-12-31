# Safety-First Migration Skill

## Purpose
Enforce safe migration patterns for all content operations on the VLAH Portfolio project.

## Core Principle
**Inspect first, modify second. Never perform a destructive operation without a review artifact.**

## Mandatory Pre-Work
Before any migration task:
1. Read `agents/guardrails.md` for safety rules
2. Check `docs/CANONICAL_CUTOFF_2025-12-30.md` for what's published vs drafted

## Operating Sequence
Every migration operation must follow this sequence:

```
BACKUP → DRY-RUN → REVIEW → APPROVE → EXECUTE → VERIFY
```

### 1. BACKUP
```bash
ssh balm "cd /home/u767290251/domains/nebojsa.design/public_html && wp db export backup-$(date +%Y%m%d-%H%M%S).sql --allow-root"
```

### 2. DRY-RUN
All migration scripts support `--dry-run` by default. Never run with `--execute` on the first pass.

### 3. REVIEW
After dry-run, inspect audit files before proceeding.

**Gate:** Do not proceed until a human reviews dry-run output.

### 4. APPROVE
Document approval in `docs/decision-log.md`.

### 5. EXECUTE
```bash
# Only after approval, add --execute flag
php script.php --execute
```

### 6. VERIFY
After execution, always verify:
```bash
ssh balm "cd /home/u767290251/domains/nebojsa.design/public_html && wp post list --post_type=post --format=count --allow-root"
npm run test:prod
```

## High-Risk Areas
- **Post 10** — known fragility, guardrail prevents <100 char content
- **Permalink/rewrite rules** — redirect loops observed (fixed in v1.0.1)
- **Canonical cutoff items** — 9 drafted posts, 1 drafted app; do NOT restore without owner approval
- **Featured images** — verify references after import

## Forbidden Actions
1. Never `wp post delete --force` (permanently deletes; always trash instead)
2. Never run `--execute` on first attempt (always dry-run first)
3. Never skip the backup step
4. Never publish via SSH/WP-CLI — use REST API only
5. Never rewrite dates without a source comparison
6. Never rename categories in production without mapping
7. Never assume media references are valid after import

## Reporting Rule
After every migration action, produce one of:
- A Markdown report in `reports/`
- A generated audit file in `migration-tools/reports/`
- A log file in `data/logs/`

## Handoff Rule
When finishing a workstream, update the relevant report with:
- What changed
- What is still risky
- What the next agent should do