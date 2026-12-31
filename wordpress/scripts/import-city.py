#!/usr/bin/env python3
"""
Generic, idempotent city directory importer for `tald-directory` via `tald-wp` Easy MCP AI.

Safety rule: DRY-RUN by default. Pass `--execute` to write terms, attorneys, and draft city page.
Usage:
  python3 wordpress/scripts/import-city.py wordpress/data/memphis-attorneys.json
  python3 wordpress/scripts/import-city.py wordpress/data/memphis-attorneys.json --execute
"""

import argparse
import json
import os
import sys
import urllib.request

MCP_CONFIG = os.path.expanduser("~/.gemini/config/mcp_config.json")


class McpClient:
    def __init__(self) -> None:
        cfg = json.load(open(MCP_CONFIG))
        srv = cfg["mcpServers"]["tald-wp"]
        self.url = srv["serverUrl"]
        self.auth = srv["headers"]["Authorization"]
        self.sid = None
        self.req_id = 0
        _, self.sid = self._raw({
            "jsonrpc": "2.0",
            "id": self._next_id(),
            "method": "initialize",
            "params": {
                "protocolVersion": "2025-03-26",
                "capabilities": {},
                "clientInfo": {"name": "tald-city-import", "version": "1.0"},
            },
        })

    def _next_id(self) -> int:
        self.req_id += 1
        return self.req_id

    def _raw(self, payload: dict):
        headers = {
            "Content-Type": "application/json",
            "Accept": "application/json, text/event-stream",
            "Authorization": self.auth,
            "User-Agent": "Antigravity/1.0",
        }
        if self.sid:
            headers["Mcp-Session-Id"] = self.sid
        req = urllib.request.Request(
            self.url, data=json.dumps(payload).encode(), headers=headers, method="POST"
        )
        with urllib.request.urlopen(req, timeout=30) as resp:
            return json.loads(resp.read().decode("utf-8", errors="replace")), resp.headers.get("Mcp-Session-Id")

    def call(self, name: str, args: dict):
        res, _ = self._raw({
            "jsonrpc": "2.0",
            "id": self._next_id(),
            "method": "tools/call",
            "params": {"name": name, "arguments": args},
        })
        txt = "".join(c.get("text", "") for c in res.get("result", {}).get("content", []) if c.get("type") == "text")
        try:
            return json.loads(txt)
        except Exception:
            return txt


def ensure_term(client: McpClient, taxonomy: str, name: str, slug: str, parent: int = 0) -> int:
    for pg in range(1, 6):
        existing = client.call("wp_list_terms", {"taxonomy": taxonomy, "per_page": 100, "page": pg})
        terms = existing.get("terms", existing) if isinstance(existing, dict) else []
        if not isinstance(terms, list) or not terms:
            break
        for t in terms:
            if isinstance(t, dict) and t.get("slug") == slug:
                return int(t["id"])
        if len(terms) < 100:
            break
    args = {"taxonomy": taxonomy, "name": name, "slug": slug}
    if parent:
        args["parent"] = parent
    created = client.call("wp_create_term", args)
    if isinstance(created, dict) and created.get("id"):
        return int(created["id"])
    raise RuntimeError(f"Could not create term {taxonomy}/{slug}: {created}")


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("dataset", help="Path to city JSON dataset")
    parser.add_argument("--execute", action="store_true", help="Actually write to WordPress via tald-wp MCP")
    args = parser.parse_args()

    data = json.load(open(args.dataset))
    country = data["country"]
    region = data["region"]
    city = data["city"]
    attorneys = data["attorneys"]

    print(f"Dataset: {city['label']} ({len(attorneys)} verified attorneys)")
    print(f"Taxonomy path: {country['name']} -> {region['name']} -> {city['name']}")
    print(f"Target draft page slug: /{city['page_slug']}/")

    if not args.execute:
        for idx, a in enumerate(attorneys, start=1):
            print(f"  {idx:2d}. {a['name']} — {a['firm']} ({a['years']} yrs, bar={a['bar'].split('|')[0]})")
        print("\n[DRY-RUN] Re-run with --execute to import into WordPress as draft city page + tald_attorney CPTs.")
        return 0

    client = McpClient()

    c_id = ensure_term(client, "tald_location", country["name"], country["slug"])
    r_id = ensure_term(client, "tald_location", region["name"], region["slug"], parent=c_id)
    city_id = ensure_term(client, "tald_location", city["name"], city["slug"], parent=r_id)
    print(f"Location terms ready: country={c_id}, region={r_id}, city={city_id}")

    spec_ids = {}
    for sp in ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations", "Underride & Cargo Shift", "Wrongful Death", "Cross-Border Freight"]:
        sp_slug = sp.lower().replace("&", "").replace("/", "").replace("  ", " ").strip().replace(" ", "-")
        spec_ids[sp] = ensure_term(client, "tald_specialty", sp, sp_slug)

    existing_slugs = {}
    for pg in range(1, 6):
        existing_res = client.call("wp_list_cpt_items", {"rest_base": "tald-attorneys", "per_page": 100, "page": pg, "status": "any"})
        existing_items = existing_res.get("items", existing_res) if isinstance(existing_res, dict) else []
        if not isinstance(existing_items, list) or not existing_items:
            break
        for it in existing_items:
            if isinstance(it, dict) and it.get("slug"):
                existing_slugs[it.get("slug")] = it.get("id")
        if len(existing_items) < 100:
            break

    for idx, a in enumerate(attorneys, start=1):
        slug = a["slug"]
        if slug in existing_slugs:
            print(f"  [SKIP] {a['name']} already exists (ID {existing_slugs[slug]})")
            continue

        bio = a["bio"]
        meta = {
            "_tald_firm": a["firm"],
            "_tald_credentials": a.get("credentials", "J.D."),
            "_tald_city": city["name"],
            "_tald_region": region["code"],
            "_tald_country": country["code"],
            "_tald_corridor": city["corridor"],
            "_tald_bar_admissions": a.get("bar", ""),
            "_tald_notable_highlights": a.get("highlights", ""),
            "_tald_memberships": a.get("memberships", ""),
            "_tald_years_experience": int(a.get("years", 10)),
            "_tald_languages": a.get("languages", "English"),
            "_tald_google_rating": str(a.get("google_rating", "")),
            "_tald_google_review_count": int(a.get("google_review_count", 0)),
            "_tald_google_maps_url": a.get("google_maps_url", ""),
            "_tald_office_address": a.get("office_address", ""),
            "_tald_cross_border": bool(a.get("cross_border", False)),
            "_tald_featured": False,
            "_tald_accent_hue": a.get("hue", "#0F4C5C"),
        }

        created = client.call("wp_create_cpt_item", {
            "rest_base": "tald-attorneys",
            "title": a["name"],
            "slug": slug,
            "content": f"<p>{bio}</p>",
            "excerpt": bio[:220].rsplit(" ", 1)[0] + "…",
            "status": "publish",
            "menu_order": idx,
            "meta": meta,
        })
        item_id = created.get("id") if isinstance(created, dict) else None
        if not item_id:
            print(f"  [ERROR] Failed to create {slug}: {created}")
            continue

        client.call("wp_add_post_terms", {
            "post_id": item_id,
            "taxonomy": "tald_location",
            "terms": [c_id, r_id, city_id],
        })
        client.call("wp_add_post_terms", {
            "post_id": item_id,
            "taxonomy": "tald_specialty",
            "terms": [spec_ids[s] for s in a.get("specialties", []) if s in spec_ids],
        })
        print(f"  [OK] Created {a['name']} (ID {item_id})")

    # Create draft city directory page (never publishes automatically without review)
    block_attrs = json.dumps({
        "city": city["slug"],
        "city_label": city["label"],
        "corridor": city["corridor"],
        "deadline_note": city["deadline_note"],
        "title": city["page_title"],
    }, ensure_ascii=False)
    block_content = f"<!-- wp:tald/city-directory {block_attrs} /-->"

    by_slug = {}
    for pg in range(1, 6):
        pages = client.call("wp_list_pages", {"per_page": 100, "page": pg, "status": "any"})
        page_list = pages.get("pages", pages) if isinstance(pages, dict) else []
        if not isinstance(page_list, list) or not page_list:
            break
        for p in page_list:
            if isinstance(p, dict) and p.get("slug"):
                by_slug[p.get("slug")] = p.get("id")
        if len(page_list) < 100:
            break

    if city["page_slug"] in by_slug:
        pid = by_slug[city["page_slug"]]
        print(f"Page /{city['page_slug']}/ already exists (ID {pid}) — not overwritten.")
    else:
        res = client.call("wp_create_page", {
            "title": city["page_title"],
            "slug": city["page_slug"],
            "content": block_content,
            "status": "draft",
            "template": "tald-directory-canvas.php",
        })
        pid = res.get("id") if isinstance(res, dict) else None
        print(f"Created DRAFT city page /{city['page_slug']}/ (ID {pid})")
        if pid:
            pl = client.call("wp_create_preview_link", {"post_id": pid, "expires_in_minutes": 1440})
            print(f"24h preview URL: {pl.get('url') if isinstance(pl, dict) else pl}")

    return 0


if __name__ == "__main__":
    sys.exit(main())
