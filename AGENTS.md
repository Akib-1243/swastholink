# SwasthoLink — Engineering Instructions

Treat this repository as the sole implementation authority. Read [README](README.md), [MVP scope](docs/product/MVP_SCOPE.md), [route registry](docs/api/MVP_ROUTES.md), [schema](docs/database/MVP_SCHEMA.md), [architecture decisions](docs/architecture/ARCHITECTURE_DECISIONS.md), [configuration](docs/development/CONFIGURATION.md), [deployment](docs/development/DEPLOYMENT_GUIDE.md), [authentication](docs/security/AUTHENTICATION.md), [implementation status](docs/mvp/IMPLEMENTATION_STATUS.md) and [verification report](docs/development/VERIFICATION_REPORT.md) as relevant. Source and actual tests distinguish implemented behavior from planned inventory.

## Objective and architecture

KISS, YAGNI, Free-First. Five existing Next.js Vercel apps under `https://swastholink.vercel.app`, mounts `/`, `/account`, `/portal`, `/provider`, `/admin`, native Web rewrites for `/api/*`; existing Laravel and FastAPI on Render; external Neon PostgreSQL with pgvector; private Cloudflare R2; database sessions/cache; synchronous jobs initially; native local servers; backend Dockerfiles only in the target. No separate planning hierarchy or extra infrastructure. Preserve English-only existing architecture, no new auth provider.

## Implementation rules

- Audit actual routes, imports, migrations, contracts, tests and lockfiles before changing code. Preserve the 190 existing page files, six shared package directories, 13 Laravel domains/47 modules, eight AI feature groups and protected product registries. Counts represent inventory, not working business operations.
- Work incrementally: implement authorization/database/API first, contracts/client/UI next, then integration tests. Preserve unrelated behavior. Do not replace working code with scaffolds or invent registered endpoints.
- Native-only candidate: use native Web rewrites and standard application authentication. The legacy shared origin credential has been removed. All upstreams must be treated as publicly reachable; never trust caller-supplied identity or client-address headers. Preserve route auth, CSRF, role/workspace/patient/consent checks, service authentication, rate limits and no-store behavior. Full direct-origin and browser tests are required before hosted release. Use synthetic data only; do not claim production readiness.
- Use separate restricted database roles, verified TLS, controlled migrations, private storage, and authorized AI retrieval. FastAPI must not read arbitrary clinical tables. Do not enable AI until the actual end-to-end workflow and model are verified. Synthetic data only; no browser AI secrets, real clinical records, autonomous clinical decisions or public medical files.
- Use the declared compatible toolchain and locked installs. Do not bypass tests, invent verification or remove product functionality to make builds pass. Update existing documentation wherever needed, not another hierarchy.
- Report changed files, actual checks, failures, blockers and rollback. Only claim completion after all release gates pass. Keep secrets out of archives, logs and public build variables.

## Neon database baseline

The supplied Neon connection shows `production` / `Primary` / `neondb`. Use only an isolated synthetic project. Render defaults to `neondb` and `swastholink_api`; use direct host and verified TLS initially. `neondb_owner` is setup/migration only. Follow the deployment guide for one-time role creation, controlled migrations, grants and read-only checks. Never embed actual credentials or assume a console screenshot proves database connectivity.

## R2 document transport

Use the existing Laravel S3-compatible R2 transport, never a Worker binding. Keep the general filesystem local; set `DOCUMENT_DISK=r2` for hosted private documents. Preserve create-only uploads, SHA-256 ledger checks, and recorded-disk replay. Do not introduce public access or direct browser storage credentials. Follow the R2 section in [deployment](docs/development/DEPLOYMENT_GUIDE.md); the opt-in synthetic transport check is not evidence of authorization or a live deployment.
