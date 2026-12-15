# System Architecture

## Deployment topology

```mermaid
graph TD
  Browser --> Web[Vercel Web /]
  Web --> Account[Vercel /account]
  Web --> Portal[Vercel /portal]
  Web --> Provider[Vercel /provider]
  Web --> Admin[Vercel /admin]
  Web --> API[Render Laravel /api/*]
  Account & Portal & Provider & Admin --> API
  API --> DB[(Neon PostgreSQL)]
  API --> R2[Private R2]
  API --> AI[Render FastAPI]
  AI -. scoped adapter; wiring pending .-> DB
```

The canonical public origin is `https://swastholink.vercel.app`. Web uses fixed, build-time native rewrites; mounted apps use fixed Next.js base paths. The browser never calls FastAPI directly. SSR uses a configured server API origin. Every upstream is treated as reachable and independently secured. Native local ports are 3000–3004, 8000 and 8001. See [deployment](../development/DEPLOYMENT_GUIDE.md).

## Responsibilities

| Boundary        | Ownership                                                                                                                |
| --------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Next.js         | Presentation, route rendering, server-side session/context checks                                                        |
| Shared packages | UI, contracts, HTTP SDK, auth helpers and presentation permissions                                                       |
| Laravel         | Modular business authority, policy enforcement, identity, consent, transactions, migrations, audit and storage mediation |
| PostgreSQL      | Authoritative relational data, sessions and cache                                                                        |
| R2              | Private documents, accessed through authorized Laravel operations                                                        |
| FastAPI         | Bounded supporting intelligence; disabled by default                                                                     |

## Production operating model

- One PostgreSQL database, separate migration and restricted runtime roles; verified TLS. No additional vector database. No initial sharding, replicas or dedicated Redis deployment.
- Database sessions/cache remain the baseline. Production target: durable asynchronous processing for long-running or retriable tasks, supervised workers and scheduler, subject to ADR approval. Synchronous jobs describe historical testing only. See [production topology](../infrastructure/PRODUCTION_TOPOLOGY.md).
- Stateless HTTP services; do not rely on ephemeral disks for hosted clinical documents. Use private R2 for document storage; preserve existing legacy read compatibility.
- Laravel native web-session guard, CSRF, role/workspace/patient and consent checks. No custom origin credential. Standard forwarding headers are trusted only from explicitly verified peers. See [authentication](../security/AUTHENTICATION.md).
- Fixed destinations, bounded timeouts, redacted correlation IDs and no private shared cache. AI failures must not bypass policy or prevent independent core workflows.

## Evidence and scope

Current source has routing, session and storage foundations; complete business flows, live provider integration and hosted security remain unverified. AI's pgvector adapter is not a connected RAG system. See [status](../verification/IMPLEMENTATION_STATUS.md), [decisions](ARCHITECTURE_DECISIONS.md) and [release gates](../development/TESTING_STRATEGY.md#release-gate-register). Do not process real health data until production authorization, safety, privacy and operational gates pass.
