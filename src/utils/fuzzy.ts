import { CorridorLocation, CORRIDOR_LOCATIONS } from '../data/directory';

function levenshtein(a: string, b: string): number {
  const m = a.length;
  const n = b.length;
  if (m === 0) return n;
  if (n === 0) return m;
  const dp: number[] = Array.from({ length: n + 1 }, (_, i) => i);
  for (let i = 1; i <= m; i++) {
    let prev = dp[0];
    dp[0] = i;
    for (let j = 1; j <= n; j++) {
      const temp = dp[j];
      const cost = a[i - 1] === b[j - 1] ? 0 : 1;
      dp[j] = Math.min(dp[j] + 1, dp[j - 1] + 1, prev + cost);
      prev = temp;
    }
  }
  return dp[n];
}

export interface LocationMatch {
  location: CorridorLocation;
  reason: string;
  score: number;
}

export function matchLocations(rawQuery: string): LocationMatch[] {
  const q = rawQuery.trim().toLowerCase();
  if (!q) return [];

  const compact = q.replace(/\s+/g, '');
  const results: LocationMatch[] = [];

  for (const loc of CORRIDOR_LOCATIONS) {
    const label = loc.label.toLowerCase();
    const city = loc.city.toLowerCase();
    const region = loc.region.toLowerCase();
    const corridor = loc.corridor.toLowerCase();

    if (city.startsWith(q) || label.startsWith(q)) {
      results.push({ location: loc, reason: loc.corridor, score: 100 });
      continue;
    }

    const postalHit = loc.postalPrefixes.find((p) =>
      compact.startsWith(p.toLowerCase()) || p.toLowerCase().startsWith(compact)
    );
    if (postalHit && compact.length >= 2) {
      results.push({
        location: loc,
        reason: `Postal/ZIP match (${postalHit}*) · ${loc.corridor}`,
        score: 95,
      });
      continue;
    }

    if (
      label.includes(q) ||
      region === q ||
      corridor.includes(q) ||
      loc.aliases.some((a) => a.includes(q) || q.includes(a))
    ) {
      results.push({ location: loc, reason: loc.corridor, score: 85 });
      continue;
    }

    // Typo tolerance on city name (e.g., "Tornto", "Ausitn", "Chicgo")
    if (q.length >= 3) {
      const dist = levenshtein(q, city.slice(0, Math.min(city.length, q.length + 1)));
      const fullDist = levenshtein(q, city);
      const best = Math.min(dist, fullDist);
      if (best <= 2) {
        results.push({
          location: loc,
          reason: `Did you mean ${loc.label}? · ${loc.corridor}`,
          score: 70 - best * 10,
        });
      }
    }
  }

  return results.sort((a, b) => b.score - a.score).slice(0, 6);
}
