# REST API Publishing Skill

## Purpose
All content publishing to nebojsa.design MUST use the WordPress REST API with Application Passwords.

## Authoritative Rule
SSH / WP-CLI publishing is NOT supported for content operations. SSH keys may be missing or intentionally disabled.

## Required Environment Variables
The `.env` file at project root must contain:
```
WP_SITE=https://nebojsa.design
WP_USER=<wordpress username>
WP_APP_PASSWORD=<application password>
```

Credentials are loaded from `.env`, but they must be verified at the start of each publishing session. As of 2026-04-24, the local `.env` check returned HTTP 401 and must be refreshed with `scripts/setup_auth.sh` before publishing.

## Preflight Authentication Check
Before publishing, verify authentication:
```bash
curl -s -o /dev/null -w "%{http_code}" \
  -u "$WP_USER:$WP_APP_PASSWORD" \
  "$WP_SITE/wp-json/wp/v2/users/me"
```
Expected: HTTP 200. If not 200, STOP and report the error code only.

## Publishing Posts
```bash
curl -X POST "$WP_SITE/wp-json/wp/v2/posts" \
  -u "$WP_USER:$WP_APP_PASSWORD" \
  -H "Content-Type: application/json" \
  -d '{"title": "Post Title", "content": "Post content", "status": "draft"}'
```
Use `"status": "publish"` only when explicitly instructed.

## Publishing Projects (Custom Post Type)
```bash
curl -X POST "$WP_SITE/wp-json/wp/v2/project" \
  -u "$WP_USER:$WP_APP_PASSWORD" \
  -H "Content-Type: application/json" \
  -d '{"title": "Project Name", "content": "Project content", "status": "draft"}'
```

## Publishing Apps (Custom Post Type)
```bash
curl -X POST "$WP_SITE/wp-json/wp/v2/app" \
  -u "$WP_USER:$WP_APP_PASSWORD" \
  -H "Content-Type: application/json" \
  -d '{"title": "App Name", "content": "App content", "status": "draft"}'
```

## Media Uploads
```bash
curl -X POST "$WP_SITE/wp-json/wp/v2/media" \
  -u "$WP_USER:$WP_APP_PASSWORD" \
  -F "file=@/path/to/image.jpg"
```

## Backfill Script
Use the built-in backfill script to pull published content to local markdown. If Application Password auth is stale, the script falls back to anonymous public REST reads for published content only:
```bash
python3 scripts/backfill-content.py
```

## Failure Rules
- If authentication fails, DO NOT retry with SSH
- DO NOT request passwords via chat
- DO NOT invent alternative auth methods
- Report the HTTP status code and stop
