# Registry recount — 20 December 2026 (final)

Measured from the running framework, not from source line counts.

```bash
cd services/api && php artisan route:list --json > recount-routes.json
```

PHP 8.5.13 · exit 0 · **1168** routes registered, **1160** under `/api/v1`.

## Result

| Figure                                                     | Count    |
| ---------------------------------------------------------- | -------- |
| Routes registered                                          | **1168** |
| Routes under `/api/v1`                                     | **1160** |
| Registry entries                                           | 1173     |
| Entries marked `REPLACED` (superseded by design, not gaps) | **14**   |
| **Active operations**                                      | **1159** |
| Active operations served — exact path match                | **1159** |
| Active operations served after correcting a parameter name | **0**    |
| **Active operations with no live route**                   | **0**    |

**1159 of 1159 active operations have a live route.**

Every active operation is served.

## The parameter-name corrections

Two registry entries documented a path parameter as `{jobId}` while the route
registers `{id}` and the controller signature is `string $id`. The endpoints
existed; the registry was wrong. Corrected here:

- `SL-API-1050`: `/api/v1/content-management/pages/job-openings/{jobId}` → `/api/v1/content-management/pages/job-openings/{id}`
- `SL-API-1052`: `/api/v1/content-management/pages/job-openings/{jobId}` → `/api/v1/content-management/pages/job-openings/{id}`

## Approval state — the real remaining work

| Approval                  | Count   |
| ------------------------- | ------- |
| `OWNER_APPROVED`          | 290     |
| `PENDING_CONTRACT_REVIEW` | **869** |
| `REPLACED`                | 14      |

The API surface is complete. **869 operations still lack an approved
contract**, which is the actual blocker — not missing endpoints.

## Three wrong answers produced before this one

Recording them, because each came from trusting an assumed shape instead of
printing a real record:

1. **"0 of 1072 served."** The script read `status`; the registry field is
   `approval`. Every entry resolved to "unknown".
2. **"16 unserved."** The script diffed every entry, so the 14 deliberately
   superseded paths counted as gaps.
3. **"2 unserved."** The remaining two were a `{jobId}`/`{id}` parameter-name
   mismatch, not absent endpoints.

## What this settles

- `FEATURE_TRACKER.md`'s "1058 / 1058" was **correct at that recount** (1072 − 14 = 1058).
- `OPEN_GAPS.md`'s "342 active operations and 93 modules not fully served" is wrong
  by two orders of magnitude and has been corrected in place.
- A registered route is still not a verified feature: 869 contracts are unapproved,
  and no browser or PostgreSQL run backs any of the 20-Dec screens.

## Reproduce

```bash
cd services/api && php artisan route:list --json > recount-routes.json
node ../../final3.mjs
```

**Addendum (20 December 2026, verification pass):** 11 served operations that were
documented in ROUTE_REGISTRY.md but missing from the registry JSON (appointment
check-in / complete / decline / no-show, patient identifiers list / add / reveal /
verify / retire, professional suspend / restore) were registered as SL-API-1073 to
SL-API-1083. Active operations are now 1069 of 1069 served.

**Third addendum (20 December 2026, verification pass):** the remaining 90 served business routes were
registered as SL-API-1084 to SL-API-1173. Registry entries are now 1173, active operations 1159, and 1159 of 1159
have a live route. `GET /api/v1/health` stays a supporting framework probe (ROUTE_REGISTRY.md section 5),
not a business operation.
