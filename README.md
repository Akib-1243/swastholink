<div align="center">

<img src="./apps/web/src/app/icon.svg" alt="SwasthoLink brand icon" width="72">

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

See the [verification report](docs/development/VERIFICATION_REPORT.md) for the current local verification scope and release blockers.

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

| Application     | Responsibility                                                             | Local URL               |
| --------------- | -------------------------------------------------------------------------- | ----------------------- |
| `apps/web`      | Public website, healthcare discovery and entry points                      | `http://localhost:3000` |
| `apps/account`  | Identity, authentication, onboarding and account security                  | `http://localhost:3000/account` |
| `apps/portal`   | Patient records, appointments, consultations, consent and care connections | `http://localhost:3000/portal` |
| `apps/provider` | Professional workspaces for patients, appointments and clinical operations | `http://localhost:3000/provider` |
| `apps/admin`    | Platform governance, operations, integrations and administration           | `http://localhost:3000/admin` |

The applications are independently deployable Next.js workspaces. An application
must not import source code from another application. Shared behavior belongs
in an approved shared package or the Laravel API.

## Architecture

**Target (not a verified release):** GitHub → five Vercel projects under `https://swastholink.vercel.app` using native Next.js base paths and Web rewrites → Laravel and FastAPI on Render → external Neon PostgreSQL + pgvector and private Cloudflare R2. Local development uses native servers. Sessions/cache use PostgreSQL, jobs are synchronous initially. No new gateway, dedicated vector database or mandatory Redis. See [deployment](docs/development/DEPLOYMENT_GUIDE.md), [configuration](docs/development/CONFIGURATION.md) and [actual status](docs/mvp/IMPLEMENTATION_STATUS.md).

**Migration state:** native routing configuration and a private R2 transport are implemented in source; pgvector SQL and a scoped adapter exist but are not connected to a live AI workflow. Legacy deploy/orchestration files are excluded from this native-only candidate; the original archive is the rollback source. Production origin enforcement remains fail-closed pending a verified replacement. Do not deploy this as an all-functional healthcare platform.


```text
swastholink/
├── apps/                 # 5 independently deployable Next.js applications
├── packages/             # Shared UI, API client, contracts, config, auth and permissions
├── services/
│   ├── api/              # Laravel business authority
│   └── ai/               # Private FastAPI supporting service
├── tests/                # E2E, integration, contract, security and fixture workspaces
├── docs/                 # Architecture and operational documentation
├── pnpm-workspace.yaml   # Approved workspace boundaries
├── package.json          # Root Turborepo and pnpm commands
└── turbo.json            # Task graph and caching policy
```

### Shared ownership

- `@swastholink/ui` — shared design system and reusable interface components.
- `@swastholink/api-client` — typed browser/server HTTP transport.
- `@swastholink/contracts` — shared schemas, types and generated API artifacts.
- `@swastholink/config` — TypeScript and ESLint presets.
- `@swastholink/auth` — authentication integration boundary.
- `@swastholink/permissions` — display-only permission types and helpers.

The auth and permissions packages are foundations, not authorization
boundaries. Authorization belongs in the Laravel API and must be enforced
server-side.

### Backend ownership

`services/api` is the Laravel business authority for identity, organization
scope, authorization, domain rules, persistence and API operations.

`services/ai` is a private supporting intelligence service. Frontend
applications must not call it directly. Laravel is the trusted integration
point, and AI business execution is disabled by default.

## Technology

- Next.js 16 and React 19
- TypeScript
- pnpm and Turborepo
- Tailwind CSS
- Laravel API with PostgreSQL sessions and cache, optional Redis
- FastAPI AI service
- Native development servers; backend Dockerfiles for Render
- Vitest, Playwright and repository-wide contract/security checks

## Local development

Use Node 24+, pnpm 10.12.1, PHP 8.5 with Composer and required PostgreSQL extensions, and Python 3.14 with uv. Do not bypass the repository locks. Copy each app `.env.example` to its own `.env.local` and the API/AI templates to their own `.env`; configure an isolated synthetic-data database and a stable Laravel key. Only native development servers are configured in this archive.

```bash
corepack enable
pnpm install --frozen-lockfile
composer --working-dir=services/api install
uv sync --project services/ai --locked --extra dev
pnpm dev
```

In separate terminals:

```bash
cd services/api
php artisan key:generate # new local environment only
php artisan migrate
php artisan serve --host=localhost --port=8000
```

```bash
cd services/ai
uv run --locked uvicorn app.main:app --env-file .env --host 127.0.0.1 --port 8001
```

Open `http://localhost:3000`; the Web rewrites use mounted Account, Portal, Provider and Admin origins on ports 3001–3004 and Laravel on 8000. AI remains disabled until integration is verified. Use a separate disposable database for tests. See the [native development guide](docs/development/DEVELOPMENT_GUIDE.md) for details and the [deployment guide](docs/development/DEPLOYMENT_GUIDE.md) for release blockers.

## Validation

```bash
pnpm test:native
pnpm check
pnpm build
pnpm test
pnpm test:api
pnpm test:ai
pnpm contracts:check
pnpm test:stack
pnpm test:browser
```

The identity and recovery scripts are adapted to native local tools and a disposable PostgreSQL database named `swastholink_test`; identity additionally requires local Mailpit. These adaptations have not been executed end to end. Run neither synthetic registration nor migration tests against production data. The [verification report](docs/development/VERIFICATION_REPORT.md) records the exact checks completed and blocked in this delivery.

## UN SDG alignment

SwasthoLink supports **UN SDG 3 — Good Health and Well-Being**, particularly:

- target 3.4 through better management of long-term and non-communicable conditions;
- target 3.8 through safer, more organized access to health information;
- continuity of care through structured records and patient-provider sharing;
- health literacy through clearly sourced, plain-language explanations;
- family health visibility through hereditary history and caregiver support.

Emergency information, lab context and medication history can help patients
prepare for urgent care, but they do not replace professional triage or
clinical decision-making.

## Product and market direction

The primary audience is people in Bangladesh managing chronic conditions,
caregivers coordinating care for family members and healthcare professionals
who need a clearer, consent-based view of a patient's relevant history.

Potential future monetization should remain secondary to trust and adoption:

- a free core for personal records and an emergency card;
- enhanced family, document, reminder and insight capabilities;
- provider plans for controlled record access and practice workflows;
- integrations for laboratories and telehealth providers.

These are product directions, not claims that the corresponding systems or
subscriptions are implemented in this repository.

## Documentation

- [Documentation index](./docs/README.md)

## Safety statement

SwasthoLink is an MVP platform foundation for healthcare
software. It is not a medical device and must not be used to diagnose,
prescribe or replace professional medical advice. AI responses must remain
informational, cite the source records used and clearly state their limitations.
The repository's synthetic fixtures must never contain real patient data.

## License

MIT — see [LICENSE](./LICENSE).

---

<div align="center">
Built for Aethermind 2026 · BRAC University Computer Club

_চিন্তা · সৃষ্টি · পরিবর্তন_
</div>

## Approved MVP refinement (2026-12-14)

The latest approved scope is exactly 190 frontend page files (179 original + 11 approved R01–R10 additions), original 13 Laravel domains / 47 modules, 8 FastAPI features, 62 business-table definitions and 190 Laravel + 9 FastAPI business-operation baseline. Backend supporting operations may be retained when necessary; see [MVP routes](docs/api/MVP_ROUTES.md). Dedicated demo endpoints, pages, Compose overlay and default demo accounts are excluded. Historical full-project inventories are reference only. This approved change supersedes conflicting earlier demo or blanket no-removal instructions for the explicitly reconciled files. Consult the [verification report](docs/development/VERIFICATION_REPORT.md) for actual evidence; planned or scaffolded functionality is not complete.

## Native CI/CD

The included `.github/workflows/ci.yml` runs frontend, Laravel and FastAPI checks with disposable test settings. Vercel and Render handle native Git deployments. No separate deploy/release workflow is required. Production auto-deploy must remain disabled until the [release gates](docs/development/VERIFICATION_REPORT.md) pass.

### R2 storage verification

Private document storage uses the existing S3-compatible Laravel adapter. No Worker binding or Wrangler is required. See [R2 deployment instructions](docs/development/DEPLOYMENT_GUIDE.md#2-private-r2). From `services/api`, after setting isolated bucket credentials, run `php artisan storage:r2-check --confirm-synthetic`. This is a transport-only smoke check; the full release remains gated by the verification report.

### Neon Database

**Neon setup:** supplied synthetic branch `production`, primary compute, database `neondb`. Use `neondb_owner` for controlled migrations only and `swastholink_api` for Laravel runtime. See the [deployment guide](docs/development/DEPLOYMENT_GUIDE.md) for direct TLS connection, role setup and read-only checks. Actual connection and credentials remain unverified.
