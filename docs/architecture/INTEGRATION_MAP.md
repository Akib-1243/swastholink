# SwasthoLink — Integration Map

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Connection matrix

| From             | To                                         | Protocol / boundary                     | Failure behavior                        |
| ---------------- | ------------------------------------------ | --------------------------------------- | --------------------------------------- |
| Web              | Laravel Discovery                          | Public GET via SDK                      | Empty/error, no fabricated results      |
| Account          | Laravel Platform                           | Secure auth and identity endpoints      | Fail closed, generic errors             |
| Portal           | Laravel PersonalHealth/Privacy             | Authenticated scoped requests           | 401/403/404, no stale private data      |
| Provider         | Laravel Clinical/Interoperability          | Workspace and patient scoped requests   | Reject wrong context; explicit retry    |
| Admin            | Laravel Platform/Governance                | Explicit administrative capability      | No patient access by default            |
| Laravel          | PostgreSQL                                 | Transactions, FK and unique constraints | Roll back partial writes                |
| Laravel          | Database-backed state or conditional Redis | Cache/queue, scoped keys                | Degrade only noncritical features       |
| Laravel          | AI                                         | Private HTTP service token              | Timeout, labelled failure/demo fallback |
| External systems | Laravel exchange ingress                   | Scoped service credential, FHIR Bundle  | Reject/quarantine; idempotent receipt   |
| Laravel          | Object storage                             | Private object reference                | No public bucket; authorized download   |

## Integration order

First health checks, then authentication and context, then public catalogue, connection/consent, clinical record, exchange, AI. Verify every producer/consumer contract and error path. Propagate correlation ID, not raw patient data in logs. CORS allows exact approved origins only. Browser does not call AI. Never pass user cookies to untrusted external URLs. Service-side connection endpoints use approved hosts and network egress restrictions. Distinguish local host ports from container DNS. See CONFIGURATION.

## Contract ownership

Backend route registry -> OpenAPI approved payload -> contracts -> endpoint SDK -> feature API/query -> components. Auth may depend on SDK but SDK must not depend on auth. UI is presentation only. Cross-app handoff is one-time and state-bound, not arbitrary redirect. Retrying exchange requires identical digest or an explicit new request. Full routes remain targets until their owning module passes acceptance.

## Gateway integration

Target browser paths enter native Web rewrites at `https://swastholink.vercel.app` (legacy Worker remains until security tests pass); `/api/*` retains the original Laravel path including `/api/v1`. Next server requests use trusted configured upstream or canonical gateway; forward only needed credentials and context. FastAPI is never browser-routed. Fixed upstream allowlist, authenticated origin transport, normalized forwarded headers and no private caching. Existing handoff remains supported, not replaced by an invented endpoint.

## v1.1 engineering alignment

Follow the [F01–F12 gate register](../../README.md) and approved D01–D20 baseline. Preserve the existing specification above, including all feature, route, schema and design boundaries. Reconcile actual consumers and contracts before changes; unresolved compatibility is a blocker, not authority to expand scope. No implementation evidence is asserted by this refinement.

## Revised MVP scope v1.2 — R01–R10

190 frontend routes (179 original plus 11 approved entries); ten navigation hubs and a scoped consultation list. No new business API, domain, module, AI feature or business table. Existing API contract remains authoritative; consultation SDK aligned to `/api/v1/consultations` and documented complete action. Backend route registration, policy, DTO and integration tests remain open. No dedicated demo functionality.
