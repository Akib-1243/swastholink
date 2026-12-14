# SwasthoLink — System Architecture

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Architecture decisions

SwasthoLink is a connected healthcare ecosystem, not a collection of microservices. Five Next.js apps consume five functional shared packages and two engineering configuration packages. Laravel owns persistence, identity, policy and workflows. FastAPI is private and receives only authorized context. PostgreSQL is authoritative; Database-backed shared state is preferred; Redis remains conditional where existing jobs/cache require it. Private object storage holds documents; database stores references. FHIR adapter belongs to Laravel. A connection is not permission or consent.

```mermaid
flowchart TD
 Web[Web] --> SDK[Shared API client]
 Account --> SDK
 Portal --> SDK
 Provider --> SDK
 Admin --> SDK
 SDK --> API[Laravel API]
 API --> DB[(PostgreSQL)]
 API --> Redis[(Conditional shared cache/queue)]
 API --> Storage[Private object storage]
 API --> AI[Private FastAPI]
 External[External health system] --> API
```

## Boundaries

| Surface  | Owns                                  | Must not own                         |
| -------- | ------------------------------------- | ------------------------------------ |
| Web      | Public six-category discovery         | Private clinical records             |
| Account  | Identity and participation UX         | Clinical authorization               |
| Portal   | Patient and family experience         | Authoritative clinical writes        |
| Provider | Workspace operations                  | Cross-tenant bypass                  |
| Admin    | Verification and governance           | Unrestricted patient access          |
| Laravel  | Policy, persistence, domain workflows | Unbounded model execution            |
| AI       | Assistive processing                  | Identity, consent or clinical writes |

## Deployment and data flow

Target browser origin is `https://swastholink.vercel.app`; native production cutover remains unverified. Prefer a centralized Laravel opaque session with host-only cookie; retain existing handoff behavior and contracts pending compatibility verification. Authenticate every protected API request. Service credentials are scoped and distinct from browser tokens. Cache public catalogue separately from private data. Use request IDs across services; log metadata only. Reject unknown external mappings. Full products remain modular extensions of the same deployment topology; Finance, Supply and Response deferred until dedicated controls approved.

## Nonfunctional requirements

Set latency and capacity budgets after measuring synthetic workload; no invented SLA. Enforce timeouts, bounded queues, upload limits, dependency health and explicit failure states. Backups and restore drills precede real data. No production compliance claim. See SECURITY_PRIVACY, INTEGRATION_MAP and DEPLOYMENT_GUIDE.

## D02/D07/D12/D14 — deployment and scaling

```mermaid
flowchart TD
 Browser --> Entry[Web native rewrites target]
 Entry --> Web[Web /]
 Entry --> Account[Account /account]
 Entry --> Portal[Portal /portal]
 Entry --> Provider[Provider /provider]
 Entry --> Admin[Admin /admin]
 Entry --> API[Laravel /api/*]
 API --> PG[(Single PostgreSQL primary)]
 API --> Storage[Private Cloudflare R2]
 API --> AI[Service-authenticated FastAPI]
 API --> State[Shared state; Redis conditional]
```

The five frontends are separate Vercel deployments; Laravel and AI are separate Render services. Native Web routing is transport only, not a policy authority. Existing Worker remains as a verified-migration prerequisite/rollback candidate; no live replacement has been verified. Shared packages are libraries, not network hops. See [Deployment](../development/DEPLOYMENT_GUIDE.md) for mount compatibility gates.

Shared PostgreSQL schema and logical organization/workspace isolation; canonical patient identity spans organizations with explicit relationships and consent. Scope before filters/counts/pagination. PostgreSQL RLS is optional defense in depth after role/pool compatibility tests, never a substitute for resource policies. Preserve UUIDs, existing constraints and table inventory. Use TLS verified connections, compatible direct or session pooler, separate migration authority and bounded connection budget across replicas. Optimize query plans, indexes and N+1 queries first. Vertical scale next; read replicas only for suitable stale-tolerant reads, partition large tables only after measurement, sharding only after a separate design approval. No initial replicas, partitioning, tenant databases or shard key. Current consent, revocation and critical writes use primary authority. No multi-region or Kubernetes initially.

Stateless Laravel and FastAPI; initially one instance each, provider-managed load balancing if needed. Shared session/cache/locks only where required; no sticky sessions or authoritative local files. Database-backed shared state preferred if compatible; retain existing Redis/jobs/scheduler dependencies until verified. Do not silently drop job execution. Short transactions, stable lock order, uniqueness constraints, recheck current consent/membership before critical commit, idempotency for designated retries, no external network calls inside critical transactions. Bound timeouts and retries; never blindly replay uncertain writes. AI failure must not prevent non-AI workflows. Separate cold-start measurements from warm performance.

## F04/F05 — database and shared state closure

Confirm PostgreSQL actual major and align local/test to hosted compatibility; preserve existing schema and keys. Use verified TLS and a compatible direct/session pooler connection. Inventory per-process connection pools, replica counts, jobs and migration/maintenance connections; reserve administrative headroom and keep the sum within the verified provider budget. Do not assign invented capacity limits. Verify transaction semantics, prepared statements and migration connectivity before choosing a pool mode. Current authorization/consent and writes use primary authority. No initial sharding, replicas, tenant DBs or partitioning.

Inventory actual session, cache, lock, rate limiter, queue, scheduler and failed-job consumers. Database-first is conditional on existing schema/driver support; Redis remains when required. Do not drop existing scheduled jobs or silently introduce tables to enable a driver. Only run workers for actual jobs; prove retry/idempotency, failure visibility and shared state across processes. Record unresolved driver dependencies in the README register.

Target database: external Neon PostgreSQL (business data and database sessions/cache); pgvector in a restricted intelligence schema. FastAPI never reads arbitrary business tables. See [deployment gates](../development/DEPLOYMENT_GUIDE.md).
