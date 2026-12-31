# Reporting & Decision Logging Skill

## Purpose
Standardized reporting and decision logging for all VLAH Portfolio operations.

## Reporting Rule
Every migration action must produce one of these artifacts:
1. A Markdown report in `reports/`
2. A generated audit file in `migration-tools/reports/`
3. A log file in `data/logs/`

## Report Template

Use this template for all reports placed in `reports/`:

```markdown
# [Title]

**Date:** YYYY-MM-DD
**Author:** [Agent/Human]
**Type:** Audit | Execution | Review | Status

## Summary
[1-2 sentence description]

## Findings / Changes
- [Key findings or changes]

## Risks
- [Identified risks]

## Next Steps
- [What needs to happen next]

## Artifacts
- [Generated files, logs, etc.]
```

## Naming Convention
- `YYYY-MM-DD-brief-description.md` for date-specific reports
- `descriptive-name.md` for general/ongoing reports

## Decision Log
Append to `docs/decision-log.md` for every significant decision:

```markdown
## YYYY-MM-DD: [Decision Title]
- **Chosen:** [What was decided]
- **Rejected:** [What alternatives were considered]
- **Rationale:** [Why this choice was made]
- **Context:** [What triggered this decision]
```

## Handoff Protocol
When finishing a workstream, update the relevant report with:
1. **What changed** — specific modifications made
2. **What is still risky** — items requiring further attention
3. **What the next agent should do** — clear next steps

## Existing Reports
- `reports/2026-04-17-site-health-baseline.md` — Site health baseline
- `reports/2026-04-17-redirect-loop-bug.md` — Redirect loop bug (fixed)