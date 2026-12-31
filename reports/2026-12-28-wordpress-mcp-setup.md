# WordPress MCP Hybrid Setup (`tald-wp`) — 2026-12-28

## Objective
Connect `truckaccidentlawyersdir.com` to Antigravity via **Easy MCP AI** (`tald-wp`) using the same scoped hybrid workflow as `nebojsa-wp` and `alternativna-wp`.

## Changes Applied
1. **Plugin install:** Installed and activated `easy-mcp-ai` `2.8.0` via WP Admin (`auto_update` remains `off`).
2. **LiteSpeed Cache exclusions:** Added to `Do Not Cache URIs` (`litespeed.conf.cache-exc`) and ran **Purge All**:
   - `/wp-json/easy-mcp-ai/`
   - `/.well-known/oauth-`
   - `/.well-known/openid-configuration`
3. **Tool policy & token:** Enabled all active tool groups (`197` enabled in UI; `53` inactive integrations left disabled; Otter Blocks unchecked) and created API token `Antigravity` (user: Nebojsa Despotovic, full access, expires `2027-12-28`).
4. **Antigravity MCP config:** Added `"tald-wp"` (`https://truckaccidentlawyersdir.com/wp-json/easy-mcp-ai/v1/mcp`) with Bearer auth into `~/.gemini/config/mcp_config.json` (`0600` permissions, alongside `draganaca-wp`, `nebojsa-wp`, and `alternativna-wp`).

## Verification
- **Easy MCP AI Diagnostics:** `59/60` passed (`0` warnings, `0` skipped). Only the synthetic `python-` User-Agent WAF probe failed (`Reachability 4/5`); auth, LiteSpeed exclusions, OAuth/OIDC discovery, DB, and tools all passed.
- **Live MCP Handshake (`Antigravity/1.0`):**
  - `POST /wp-json/easy-mcp-ai/v1/mcp` (`initialize`): **HTTP 200**, `x-litespeed-cache-control: no-cache`, `Mcp-Session-Id` returned, `serverInfo: easy-mcp-ai 2.8.0`.
  - `tools/list`: **HTTP 200**, **195 tools live**.
