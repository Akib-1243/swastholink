<div align="center">
  <img src="apps/web/src/app/icon.svg" alt="SwasthoLink" width="72">

# SwasthoLink

**Your Health, Connected. Your Care, Simplified.**

A connected healthcare platform for personal health records, appointments,
care relationships and private AI-assisted understanding.

`Aethermind 2026` · UN SDG 3 — Good Health & Well-Being

</div>

---

## The problem

A patient's health information is often split across paper prescriptions,
lab reports, discharge summaries, camera rolls, inboxes and memory.
Important details can disappear between providers, missed medications can
become hidden adherence problems, and emergency responders may have no quick
way to find blood group, allergies or current conditions.

The result is repeated tests, incomplete clinical context, fragmented
care coordination and avoidable stress for patients and caregivers.

## The vision

SwasthoLink aims to bring the patient journey into one organised,
consent-oriented experience:

- maintain health profiles and family health information;
- connect medical records, prescriptions, lab reports and medications;
- view appointments, consultations and chronological health activity;
- share relevant information with healthcare professionals;
- surface emergency information quickly;
- provide AI explanations that remain private, sourced and clearly
  distinct from professional medical advice.

The product is designed around the patient, with separate account,
provider and administrative experiences for the people and organizations
around that patient.

## Repository status

See the [implementation status](docs/verification/IMPLEMENTATION_STATUS.md) and [open gaps](docs/verification/OPEN_GAPS.md) for what is verified and what still blocks a release.

This repository is a structural monorepo for a multi-application healthcare
platform. It includes the public web experience, account and patient portals,
provider workspace, administration workspace, Laravel business API and private
FastAPI AI service.

The implementation is an ongoing foundation rather than a complete clinical
system. Use only fictional and synthetic data. Authentication, authorization,
clinical workflows and AI business capabilities must not be treated as
production-ready until they are implemented and verified through the repository's
security and integration gates.

## Applications

| Application | Responsibility                         | Public path | Local port |
| ----------- | -------------------------------------- | ----------- | ---------- |
| Web         | Public discovery and entry points      | `/`         | 3000       |
| Account     | Identity, sign-in and account security | `/account`  | 3001       |
| Portal      | Patient health and care                | `/portal`   | 3002       |
| Provider    | Professional and clinical workspaces   | `/provider` | 3003       |
| Admin       | Platform governance and operations     | `/admin`    | 3004       |

All public paths use the canonical origin `https://swastholink.vercel.app` when hosted, or `http://localhost:3000` locally.

## Architecture

```mermaid
graph TD
  B[Browser] --> W[Web / Vercel]
  W --> A[Account]
  W --> P[Portal]
  W --> R[Provider]
  W --> D[Admin]
  W --> L[Laravel API / Render]
  A & P & R & D --> L
  L --> N[(Neon PostgreSQL)]
  L --> S[Private Cloudflare R2]
  L --> AI[FastAPI / Render]
  AI -. planned scoped retrieval .-> N
```

Five Next.js applications use native `basePath` and Web rewrites. Laravel owns business logic, authorization, database-backed sessions and persistence; FastAPI is a supporting service, not browser-routed. AI is disabled by default. A scoped pgvector adapter exists, but live RAG is not implemented or verified.

| Layer        | Stack                                                  |
| ------------ | ------------------------------------------------------ |
| Frontend     | Next.js 16, React 19, TypeScript, Tailwind CSS         |
| Workspace    | pnpm, Turborepo                                        |
| Backend      | Laravel, PHP 8.5                                       |
| Intelligence | FastAPI, Python 3.14, uv                               |
| Data         | PostgreSQL, pgvector, private R2                       |
| Delivery     | GitHub Actions CI, Vercel and Render native deployment |

## Repository

```text
apps/          web, account, portal, provider, admin
packages/      ui, api-client, contracts, auth, permissions, config
services/      api (Laravel), ai (FastAPI)
docs/          product, architecture, engineering and reference specifications
system-design/ detailed system design
tests/         integration, contracts, security and E2E
.github/       CI and repository templates
render.yaml    backend deployment blueprint
```

## Getting started

Requirements: Node.js 24 (see `.node-version`), pnpm 10.12.1, PHP 8.5 and Composer 2, PostgreSQL, Python 3.14 and uv. Use the committed lockfiles.

1. Copy each `apps/*/.env.example` to the corresponding `.env.local`; copy each backend `.env.example` to `.env`. Configure an isolated local PostgreSQL database and credentials in `services/api/.env`.
2. Install dependencies from the repository root:

```bash
pnpm install --frozen-lockfile
composer --working-dir=services/api install
uv sync --project services/ai --locked --extra dev
```

3. In a separate terminal, initialize the new local API environment and start Laravel:

```bash
cd services/api
php artisan key:generate
php artisan migrate
php artisan serve --host=localhost --port=8000
```

Generate the key only for a new environment; never rotate an existing key casually.

Email verification needs a running mail server. Install [Mailpit](https://mailpit.axllent.org/) (on Windows, `winget install axllent.mailpit`), run `mailpit`, and read messages at [localhost:8025](http://localhost:8025). Register and verify an account, then make it the first platform administrator from `services/api`:

```bash
php artisan admin:bootstrap you@example.test
```

The command refuses to run once an administrator exists; grant further roles in the admin console.

4. From the root, run `pnpm dev` and open [localhost:3000](http://localhost:3000). For the optional disabled-mode AI service, run from `services/ai`:

```bash
uv run --locked uvicorn app.main:app --env-file .env --host 127.0.0.1 --port 8001
```

See the [development guide](docs/development/DEVELOPMENT_GUIDE.md) and [configuration](docs/development/CONFIGURATION.md) for testing and environment setup.

The native Laravel server serves [Swagger UI](http://localhost:8000/docs) and its [OpenAPI inventory](http://localhost:8000/openapi.json) with `APP_ENV=local`. The UI browses the existing inventory with request execution disabled. It loads version-pinned Swagger UI assets from jsDelivr.

FastAPI serves [Swagger UI](http://127.0.0.1:8001/docs) and its [OpenAPI schema](http://127.0.0.1:8001/openapi.json) with `AI_ENV=local`. The AI schema reflects the routes registered in the current mode. The local `/docs` and `/openapi.json` paths return `404` on both hosted services.

The hosted Laravel API serves public Swagger UI at `/api/docs` and its [public OpenAPI specification](services/api/resources/public.openapi.json) at `/api/openapi.json`. This specification covers the four public health routes. It is shipped with Laravel and the Web app forwards it through the existing `/api/*` rewrite.

### Optional: run backend services in Docker

If teammates want identical PHP 8.5, Python 3.14, PostgreSQL (`pgvector`), and Mailpit versions without installing them locally, run the backend services with Docker while keeping the frontend apps (`pnpm dev`) native:

1. Copy each `apps/*/.env.example` to `.env.local` and `services/api/.env.example` to `services/api/.env`.
2. Start PostgreSQL, Mailpit, and the Laravel API (`127.0.0.1:5432`, `127.0.0.1:8025`, `127.0.0.1:8000`):

```bash
docker compose up -d --build
```

Add `--profile ai` to also start the disabled-mode FastAPI service on `127.0.0.1:8001`.

3. On first setup, generate an `APP_KEY` and paste it into `services/api/.env`, then restart `api` and run migrations:

```bash
docker compose run --rm api php artisan key:generate --show
docker compose up -d api
docker compose exec api php artisan migrate
docker compose exec api php artisan admin:bootstrap you@example.test
```

For a synthetic local account with platform administrator, patient, and physician access, set `LOCAL_DEMO_ACCOUNT_EMAIL` and `LOCAL_DEMO_ACCOUNT_PASSWORD` in the ignored `services/api/.env` file. The VS Code **Docker Seed** task opts into this account for that run. To seed manually, also set `LOCAL_DEMO_ACCOUNT_SEED_ENABLED=true` and run:

```bash
docker compose exec api php artisan db:seed
```

The demo account seeder runs only with `APP_ENV=local`; it leaves passwords in the local environment and does not change an existing account's password. Never enable it in a hosted environment.

4. From the repository root, run `pnpm dev` and open [localhost:3000](http://localhost:3000) (Mailpit inbox at [localhost:8025](http://localhost:8025)).

## Quality checks

```bash
pnpm check
pnpm test
pnpm contracts:check
pnpm build
pnpm test:api
pnpm test:ai
```

For running-stack and browser tests, use `pnpm test:stack` and `pnpm test:browser` with isolated fixtures. See the [testing strategy](docs/development/TESTING_STRATEGY.md) for prerequisites and release gates. Passing a build is not proof of authorization or clinical workflow correctness.

## Deployment

Use the [deployment guide](docs/development/DEPLOYMENT_GUIDE.md) for Neon, R2, Render and Vercel setup. Web supports staged deployment; configure actual HTTPS upstream origins and rebuild as services become available. CI uses disposable settings; no production credentials are required in GitHub Secrets for the supplied workflow. Keep credentials in server-side environment settings and keep production promotion gated by verified integration and security tests.

## Documentation

| Topic         | Guide                                                                                                                                                                                                                               |
| ------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Product       | [Product requirements](docs/product/PRODUCT_REQUIREMENTS.md)                                                                                                                                                                        |
| Architecture  | [System architecture](docs/architecture/SYSTEM_ARCHITECTURE.md)                                                                                                                                                                     |
| Development   | [Feature tracker](docs/development/FEATURE_TRACKER.md) · [Feature workflow](docs/development/FEATURE_WORKFLOW.md) · [Local development](docs/development/DEVELOPMENT_GUIDE.md) · [Configuration](docs/development/CONFIGURATION.md) |
| Deployment    | [Hosting and setup](docs/development/DEPLOYMENT_GUIDE.md)                                                                                                                                                                           |
| Security      | [Authentication](docs/security/AUTHENTICATION.md) · [Security and privacy](docs/security/SECURITY_PRIVACY.md)                                                                                                                       |
| Release       | [Status](docs/verification/IMPLEMENTATION_STATUS.md) · [Acceptance](docs/development/PRODUCT_ACCEPTANCE.md)                                                                                                                         |
| All documents | [Documentation index](docs/README.md)                                                                                                                                                                                               |

## Safety and license

Synthetic data only. SwasthoLink is not a substitute for medical advice, diagnosis or treatment. Do not use real patient records or enable unverified AI or private healthcare workflows for public use. Licensed under [MIT](LICENSE).

---

Built for Aethermind 2026 · BRAC University Computer Club
