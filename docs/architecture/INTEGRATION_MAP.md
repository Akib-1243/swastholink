# SwasthoLink — Integration Map

**Status:** Specification; implementation and release evidence are tracked separately.

## Connection matrix

| From             | To                                | Protocol / boundary                                     | Failure behavior                                         |
| ---------------- | --------------------------------- | ------------------------------------------------------- | -------------------------------------------------------- |
| Web              | Laravel Discovery                 | Public GET via SDK                                      | Empty/error, no fabricated results                       |
| Account          | Laravel Platform                  | Secure auth and identity endpoints                      | Fail closed, generic errors                              |
| Portal           | Laravel PersonalHealth/Privacy    | Authenticated scoped requests                           | 401/403/404, no stale private data                       |
| Provider         | Laravel Clinical/Interoperability | Workspace and patient scoped requests                   | Reject wrong context; explicit retry                     |
| Admin            | Laravel Platform/Governance       | Explicit administrative capability                      | No patient access by default                             |
| Laravel          | PostgreSQL                        | Transactions, FK and unique constraints                 | Roll back partial writes                                 |
| Laravel          | PostgreSQL-backed state           | Database cache; durable workers proposed for production | Degrade only noncritical features                        |
| Laravel          | AI                                | Private HTTP service token                              | Timeout, explicit unavailable status; test-only fallback |
| External systems | Laravel exchange ingress          | Scoped service credential, FHIR Bundle                  | Reject/quarantine; idempotent receipt                    |
| Laravel          | Object storage                    | Private object reference                                | No public bucket; authorized download                    |

## Integration order

First health checks, then authentication and context, then public catalogue, connection/consent, clinical record, exchange, AI. Verify every producer/consumer contract and error path. Propagate correlation ID, not raw patient data in logs. CORS allows exact approved origins only. Browser does not call AI. Never pass user cookies to untrusted external URLs. Service-side connection endpoints use approved hosts and network egress restrictions. Distinguish local host ports from container DNS. See CONFIGURATION.

## Contract ownership

Backend route registry -> OpenAPI approved payload -> contracts -> endpoint SDK -> feature API/query -> components. Auth may depend on SDK but SDK must not depend on auth. UI is presentation only. Cross-app handoff is one-time and state-bound, not arbitrary redirect. Retrying exchange requires identical digest or an explicit new request. Full routes remain targets until their owning module passes acceptance.

## Native routing integration

Browser paths enter native Web rewrites at `https://swastholink.vercel.app`; `/api/*` retains the original Laravel path including `/api/v1`. SSR uses a fixed configured API origin and forwards only the required session cookie and correlation ID. All upstreams must independently enforce user authorization; FastAPI is never browser-routed and retains service authentication. Fixed destinations, no private caching and no trusted user-supplied identity/IP headers. Existing handoff remains supported.

## Retained navigation and consultation refinements

Eleven previously approved page additions are already included in the 465-page product registry; ten navigation hubs and a scoped consultation list. No new business API, domain, module, AI feature or business table. Existing API contract remains authoritative; consultation SDK aligned to `/api/v1/consultations` and documented complete action. Backend route registration, policy, DTO and integration tests remain open. No dedicated demonstration functionality in production.
