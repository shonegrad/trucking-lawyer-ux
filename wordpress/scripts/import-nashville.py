#!/usr/bin/env python3
"""
Import the 11 verified Nashville truck accident attorneys into `tald_attorney` CPT via `tald-wp` Easy MCP AI.

Safety rule: DRY-RUN by default. Pass `--execute` to create taxonomy terms and attorney posts.
Idempotent: skips attorneys whose slug already exists in `tald_attorney`.
"""

import argparse
import json
import os
import sys
import urllib.request

MCP_CONFIG = os.path.expanduser("~/.gemini/config/mcp_config.json")
SOURCE_JSON = os.path.join(
    os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__)))),
    "backups/2026-12-28-phase0-audit/nashville-attorneys.json",
)

# Structured enrichment derived ONLY from verified facts on the live Nashville page
# (plus clean factual summary replacing the copy-paste duplicate on Phillip Georges).
ENRICHMENT = {
    "matt-hardin": {
        "credentials": "J.D. · AV Preeminent",
        "years": 20,
        "bar": "Tennessee Supreme Court · Middle Tennessee Courts",
        "highlights": "Exclusively plaintiff personal injury & catastrophic I-40/I-24/I-65 tractor-trailer crashes|Former insurance defense background",
        "memberships": "Former President, Tennessee Trial Lawyers Association|Mid-South Super Lawyer|Martindale-Hubbell AV Preeminent",
        "specialties": ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations"],
        "hue": "#0F4C5C",
    },
    "randall-kinnard": {
        "credentials": "J.D. · Trial Counsel",
        "years": 45,
        "bar": "Tennessee Supreme Court · Federal Courts",
        "highlights": "Representing Tennessee injury victims since 1977 with 150+ years combined firm experience|Complex FMCSA regulatory litigation",
        "memberships": "U.S. News Best Law Firms (Personal Injury)|Tennessee Trial Counsel",
        "specialties": ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations", "Wrongful Death"],
        "hue": "#1E3A5F",
    },
    "jonathan-williams": {
        "credentials": "J.D. · Managing Partner",
        "years": 35,
        "bar": "Tennessee Supreme Court · Middle Tennessee",
        "highlights": "Selective high-focus commercial truck accident caseload with direct attorney communication|Millions recovered in verdicts & settlements",
        "memberships": "Super Lawyers (since 2013)|Avvo 10.0 Rating",
        "specialties": ["18-Wheeler & Highway Crashes", "Wrongful Death"],
        "hue": "#2B4C3F",
    },
    "stanley-davis": {
        "credentials": "J.D. · Board Certified Civil Trial Specialist",
        "years": 28,
        "bar": "Tennessee Supreme Court · Board Certified Civil Trial Specialist",
        "highlights": "$3.0M severe truck accident settlement & $1.5M failure-to-yield recovery*|Catastrophic injury & wrongful death litigation",
        "memberships": "Board Certified Civil Trial Specialist (since 1997)|Civil Pre-Trial Advocacy Certified",
        "specialties": ["18-Wheeler & Highway Crashes", "Wrongful Death"],
        "hue": "#334155",
    },
    "bart-durham": {
        "credentials": "J.D. · Founding Attorney",
        "years": 50,
        "bar": "Tennessee Supreme Court · Middle Tennessee",
        "highlights": "Serving injured Tennessee motorists since 1975 (75+ years combined firm experience)|Driver fatigue & shifting-load tractor-trailer crashes",
        "memberships": "Established Middle Tennessee Personal Injury Firm",
        "specialties": ["18-Wheeler & Highway Crashes", "Underride & Cargo Shift", "FMCSA / ELD Violations"],
        "hue": "#5C3A21",
    },
    "david-hagy": {
        "credentials": "J.D. · AV Rated",
        "years": 25,
        "bar": "Tennessee State & Federal Courts",
        "highlights": "25+ years trial & appellate experience in commercial vehicle and product liability cases|Retains reconstructionists for FMCSA disputes",
        "memberships": "Martindale-Hubbell AV Preeminent",
        "specialties": ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations"],
        "hue": "#264653",
    },
    "chad-meyers": {
        "credentials": "J.D. · AV Rated",
        "years": 15,
        "bar": "Tennessee Supreme Court · Middle Tennessee",
        "highlights": "Direct attorney communication for catastrophic tractor-trailer and delivery-truck injuries|Full medical, wage-loss & damages recovery",
        "memberships": "Martindale-Hubbell AV Rated|National Trial Lawyers Top 40 Under 40",
        "specialties": ["18-Wheeler & Highway Crashes"],
        "hue": "#1D4E4F",
    },
    "raybin-weissman": {
        "credentials": "J.D. · Trial Partnership",
        "years": 30,
        "bar": "Tennessee State & Federal Courts",
        "highlights": "Catastrophic injury & wrongful death trucking litigation|Combines commercial trucking focus with criminal-violation defense insight",
        "memberships": "Nashville Commercial Vehicle & Trial Litigation Practice",
        "specialties": ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations", "Wrongful Death"],
        "hue": "#3D405B",
    },
    "parker-trotz": {
        "credentials": "J.D. · Trucking Litigation",
        "years": 12,
        "bar": "Tennessee Supreme Court · Middle Tennessee",
        "highlights": "Focuses on severe I-40, I-24, and I-65 commercial rig collisions|Driver log, vehicle maintenance & carrier safety-policy audits",
        "memberships": "NST Law (Nahon, Saharovich & Trotz) Personal Injury Team",
        "specialties": ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations"],
        "hue": "#0F4C5C",
    },
    "phillip-georges": {
        "credentials": "J.D. · Managing Attorney",
        "years": 10,
        "bar": "Tennessee Supreme Court · Middle Tennessee",
        "highlights": "Represents Nashville and Middle Tennessee victims injured in commercial truck and highway crashes|Contingency-fee personal injury advocacy",
        "memberships": "The Wolf Pack Lawyers (Nashville, TN)",
        "specialties": ["18-Wheeler & Highway Crashes"],
        "hue": "#4A3F55",
        "bio_override": (
            "Phillip Georges leads The Wolf Pack Lawyers in Nashville, representing individuals and families "
            "injured in commercial semi-truck, tractor-trailer, and highway collisions across Middle Tennessee. "
            "The firm focuses on investigating carrier negligence, preserving crash evidence early, and guiding "
            "injured clients through medical recovery and insurer negotiations on a contingency-fee basis."
        ),
    },
    "freeman-fuson": {
        "credentials": "J.D. · Board Certified Civil Trial Specialist",
        "years": 30,
        "bar": "Tennessee State & Federal Courts",
        "highlights": "30+ years combined courtroom experience plus Chartered Property Casualty Underwriter (CPCU) insurance insight|Direct partner access",
        "memberships": "Board Certified Civil Trial Specialist|National Trial Lawyers Top 40 Under 40",
        "specialties": ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations", "Wrongful Death"],
        "hue": "#1E3A5F",
    },
}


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
                "clientInfo": {"name": "tald-import", "version": "1.0"},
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
    existing = client.call("wp_list_terms", {"taxonomy": taxonomy, "per_page": 100})
    terms = existing.get("terms", existing) if isinstance(existing, dict) else []
    if isinstance(terms, list):
        for t in terms:
            if isinstance(t, dict) and t.get("slug") == slug:
                return int(t["id"])
    args = {"taxonomy": taxonomy, "name": name, "slug": slug}
    if parent:
        args["parent"] = parent
    created = client.call("wp_create_term", args)
    if isinstance(created, dict) and created.get("id"):
        return int(created["id"])
    raise RuntimeError(f"Could not create term {taxonomy}/{slug}: {created}")


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--execute", action="store_true", help="Actually write to WordPress via tald-wp MCP")
    args = parser.parse_args()

    attorneys = json.load(open(SOURCE_JSON))
    print(f"Loaded {len(attorneys)} Nashville attorneys from {SOURCE_JSON}")

    if not args.execute:
        print("\n[DRY-RUN] Would ensure location taxonomy: United States -> Tennessee -> Nashville")
        print("[DRY-RUN] Would import the following tald_attorney items:")
        for idx, a in enumerate(attorneys, start=1):
            enr = ENRICHMENT[a["slug"]]
            bio = enr.get("bio_override", a["bio"])
            print(f"  {idx:2d}. {a['name']} — {a['firm']} (slug={a['slug']}, ★{a['google_rating']} / {a['google_review_count']}, bio={len(bio)} chars)")
        print("\nRe-run with --execute after tald-directory plugin is installed & activated.")
        return 0

    client = McpClient()

    us_id = ensure_term(client, "tald_location", "United States", "united-states")
    tn_id = ensure_term(client, "tald_location", "Tennessee", "tennessee", parent=us_id)
    nash_id = ensure_term(client, "tald_location", "Nashville", "nashville", parent=tn_id)
    print(f"Location terms ready: US={us_id}, TN={tn_id}, Nashville={nash_id}")

    spec_ids = {}
    for sp in ["18-Wheeler & Highway Crashes", "FMCSA / ELD Violations", "Underride & Cargo Shift", "Wrongful Death"]:
        sp_slug = sp.lower().replace("&", "").replace("/", "").replace("  ", " ").strip().replace(" ", "-")
        spec_ids[sp] = ensure_term(client, "tald_specialty", sp, sp_slug)
    print(f"Specialty terms ready: {spec_ids}")

    existing_res = client.call("wp_list_cpt_items", {"rest_base": "tald-attorneys", "per_page": 100, "status": "any"})
    existing_items = existing_res.get("items", existing_res) if isinstance(existing_res, dict) else []
    existing_slugs = {
        it.get("slug"): it.get("id")
        for it in (existing_items if isinstance(existing_items, list) else [])
        if isinstance(it, dict)
    }

    for idx, a in enumerate(attorneys, start=1):
        slug = a["slug"]
        enr = ENRICHMENT[slug]
        bio = enr.get("bio_override", a["bio"])
        meta = {
            "_tald_firm": a["firm"],
            "_tald_credentials": enr["credentials"],
            "_tald_city": "Nashville",
            "_tald_region": "TN",
            "_tald_country": "US",
            "_tald_corridor": "I-40 / I-65 / I-24 Freight Triangle",
            "_tald_bar_admissions": enr["bar"],
            "_tald_notable_highlights": enr["highlights"],
            "_tald_memberships": enr["memberships"],
            "_tald_years_experience": enr["years"],
            "_tald_languages": "English",
            "_tald_google_rating": str(a["google_rating"]),
            "_tald_google_review_count": int(a["google_review_count"]),
            "_tald_google_maps_url": a["google_maps_url"],
            "_tald_cross_border": False,
            "_tald_featured": False,
            "_tald_accent_hue": enr["hue"],
        }

        if slug in existing_slugs:
            print(f"  [SKIP] {a['name']} already exists (ID {existing_slugs[slug]})")
            continue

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
            "terms": [us_id, tn_id, nash_id],
        })
        client.call("wp_add_post_terms", {
            "post_id": item_id,
            "taxonomy": "tald_specialty",
            "terms": [spec_ids[s] for s in enr["specialties"]],
        })
        print(f"  [OK] Created {a['name']} (ID {item_id})")

    return 0


if __name__ == "__main__":
    sys.exit(main())
