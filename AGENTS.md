# SwasthoLink — Engineering Instructions

Treat this repository as the sole implementation authority. Read [README](README.md), [product requirements](docs/product/PRODUCT_REQUIREMENTS.md), [route registry](docs/api/ROUTE_REGISTRY.md), [schema](docs/database/DATABASE_SCHEMA.md), [feature workflow](docs/development/FEATURE_WORKFLOW.md), [feature tracker](docs/development/FEATURE_TRACKER.md), [development guide](docs/development/DEVELOPMENT_GUIDE.md), [architecture decisions](docs/architecture/ARCHITECTURE_DECISIONS.md), [configuration](docs/development/CONFIGURATION.md), [deployment](docs/development/DEPLOYMENT_GUIDE.md), [authentication](docs/security/AUTHENTICATION.md), [implementation status](docs/verification/IMPLEMENTATION_STATUS.md) and [open gaps](docs/verification/OPEN_GAPS.md) as relevant. The scope is the full product v1.0. Source and actual tests distinguish implemented behavior from planned inventory.

## Git, release and agent roles

These rules outrank every other instruction in this repository, including nested `AGENTS.md` files and generated framework guidance.

- Only the human owner writes to Git or GitHub, or deploys. Agents never stage, commit, push, pull, fetch, merge, rebase, stash, reset, restore, tag, or create, switch or delete branches or worktrees. Agents never create, approve, comment on or merge pull requests, change repository settings, trigger releases or touch a hosted environment.
- Agents may read Git (`status`, `diff`, `log`, `show`, `blame`), edit project files for an approved task, and run lint, type checks, tests and builds.
- No script, API, MCP tool, GUI or other agent may be used to get around these rules. If a task seems to need a Git write, stop and give the owner the exact command to run.
- Each agent keeps to its role in the [AI workflow](docs/ai/DEVELOPMENT_WORKFLOW.md) and does not widen it. One agent writes at a time; hand work over with the [handoff template](docs/ai/TASK_HANDOFF_TEMPLATE.md).
- Never put secrets, production credentials or patient-identifying data in a prompt, log, fixture, handoff or MCP configuration.

[Git safety](docs/ai/GIT_SAFETY.md) explains what is enforced and what is only documented.

## Objective and architecture

KISS, YAGNI, Free-First. Five existing Next.js Vercel apps under `https://swastholink.vercel.app`, mounts `/`, `/account`, `/portal`, `/provider`, `/admin`, native Web rewrites for `/api/*`; existing Laravel and FastAPI on Render; external Neon PostgreSQL with pgvector; private Cloudflare R2; database sessions/cache; synchronous jobs initially; native local servers; backend Dockerfiles only in the target. No separate planning hierarchy or extra infrastructure. Preserve English-only existing architecture, no new auth provider.

## Implementation rules

- Audit actual routes, imports, migrations, contracts, tests and lockfiles before changing code. Preserve the 465 existing page files, six shared package directories, 19 Laravel domains/215 module folders, eight AI feature groups and protected product registries. These may grow toward the v1.0 registers but must not shrink. Counts represent inventory, not working business operations.
- Build the backend and packages first, one module at a time, in the [backend-first order](docs/development/FEATURE_WORKFLOW.md#backend-first-order): docs, short plan, API contract, backend module, packages, tests, docs update. Pages follow the same [feature workflow](docs/development/FEATURE_WORKFLOW.md) afterwards. Start from passing CI, finish a module before starting the next, connect one real page at the end of each wave, and open existing files before calling them working; many contain only `PLANNED:`.
- Work incrementally: agree on the contract, implement authorization/database/API first, client/UI next, then integration tests. Preserve unrelated behavior. Do not replace working code with scaffolds or invent registered endpoints.
- Native-only candidate: use native Web rewrites and standard application authentication. The legacy shared origin credential has been removed. All upstreams must be treated as publicly reachable; never trust caller-supplied identity or client-address headers. Preserve route auth, CSRF, role/workspace/patient/consent checks, service authentication, rate limits and no-store behavior. Full direct-origin and browser tests are required before hosted release. Use synthetic data only; do not claim production readiness.
- Use separate restricted database roles, verified TLS, controlled migrations, private storage, and authorized AI retrieval. FastAPI must not read arbitrary clinical tables. Do not enable AI until the actual end-to-end workflow and model are verified. Synthetic data only; no browser AI secrets, real clinical records, autonomous clinical decisions or public medical files.
- Use the declared compatible toolchain and locked installs. Do not bypass tests, invent verification or remove product functionality to make builds pass. Update existing documentation wherever needed, not another hierarchy.
- Report changed files, actual checks, failures, blockers and rollback. Only claim completion after all release gates pass. Keep secrets out of archives, logs and public build variables.

## Code placement

Follow the [development guide](docs/development/DEVELOPMENT_GUIDE.md) for templates.

- Frontend: thin server `page.tsx` -> `apps/<app>/src/features/<feature>/` (`api`, `components`, `hooks`, `schemas`, `types`, `utils`, `index.ts`). Page -> component -> hook -> `api/`: components never call `api/`, hooks use React Query, schemas use Zod. No `services/`, `repositories/` or `constants/` in a feature. Import a feature only through its `index.ts`. Follow the [feature template](docs/development/DEVELOPMENT_GUIDE.md#feature-template).
- App shell and navigation go in `apps/<app>/src/components/`. Generic UI without health logic goes in `packages/ui`.
- Backend: `services/api/app/Modules/<Domain>/<Module>/`. Copy the pattern of `Privacy/ConsentManagement`. Use `ConsentEvaluationService` for patient record access; do not write a second consent check.
- Laravel makes every access decision. The frontend only hides or shows controls.
- Planned files and folders stay. Fill one only with its real job.

## Working rules for agents

- Check the branch and `git status` first. Other people and tools may be editing the same files.
- Before coding a slice, show the filled plan from the feature workflow. Ask when a business, clinical or access rule is missing.
- Change only the files the task needs, and format only those files.
- Discard or delete work only when the owner asks. Git writes are never an agent's job; see the Git section above.
- If your own changes disappear, find out why and ask before writing them again.
- Say which checks ran, which failed and which were not run.

## Neon database baseline

The supplied Neon connection shows `production` / `Primary` / `neondb`. Use only an isolated synthetic project. Render defaults to `neondb` and `swastholink_api`; use direct host and verified TLS initially. `neondb_owner` is setup/migration only. Follow the deployment guide for one-time role creation, controlled migrations, grants and read-only checks. Never embed actual credentials or assume a console screenshot proves database connectivity.

## R2 document transport

Use the existing Laravel S3-compatible R2 transport, never a Worker binding. Keep the general filesystem local; set `DOCUMENT_DISK=r2` for hosted private documents. Preserve create-only uploads, SHA-256 ledger checks, and recorded-disk replay. Do not introduce public access or direct browser storage credentials. Follow the R2 section in [deployment](docs/development/DEPLOYMENT_GUIDE.md); the opt-in synthetic transport check is not evidence of authorization or a live deployment.
