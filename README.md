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

See the [Phase 00 evidence and open gates](tests/integration/PHASE-00.md) for the current local verification scope and release blockers.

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
| `apps/account`  | Identity, authentication, onboarding and account security                  | `http://localhost:3001` |
| `apps/portal`   | Patient records, appointments, consultations, consent and care connections | `http://localhost:3002` |
| `apps/provider` | Professional workspaces for patients, appointments and clinical operations | `http://localhost:3003` |
| `apps/admin`    | Platform governance, operations, integrations and administration           | `http://localhost:3004` |

The applications are independently deployable Next.js workspaces. An application
must not import source code from another application. Shared behavior belongs
in an approved shared package or the Laravel API.

## Architecture

```text
swastholink/
├── apps/                 # 5 independently deployable Next.js applications
├── packages/             # Shared UI, API client, contracts, config, auth and permissions
├── services/
│   ├── api/              # Laravel business authority
│   └── ai/               # Private FastAPI supporting service
├── gateway.ts            # Cloudflare Worker for the public origin
├── Caddyfile             # Local single-origin routing
├── tests/                # E2E, integration, contract, security and fixture workspaces
├── docs/                 # Architecture and operational documentation
├── .github/              # CI workflows and setup actions
├── compose.yaml          # Local multi-service runtime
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
- Docker Compose for the complete local stack
- Vitest, Playwright and repository-wide contract/security checks

## Local development

### Runtime requirements

- Node.js `>=24 <27` (`24` is the repository default)
- pnpm `10.12.1`
- Docker Compose
- PHP and Composer for API development outside Compose
- Python `>=3.14,<3.15` and `uv` for AI development outside Compose

### Install dependencies

```bash
corepack enable
corepack prepare pnpm@10.12.1 --activate
pnpm install --frozen-lockfile
composer --working-dir=services/api install
uv sync --project services/ai --locked --extra dev
```

### Configure secrets

Use `.env.example` as the template for the root `.env`. Preserve any existing
database password and Laravel key. Set different random values for
`POSTGRES_PASSWORD`, `DB_RUNTIME_PASSWORD` and `GATEWAY_SHARED_SECRET`.
Generate each new value separately with `openssl rand -hex 32`. For the
isolated AI evaluation, also generate separate `AI_SERVICE_TOKEN` and
`AI_HEALTH_PROBE_TOKEN` values. Never commit secrets or patient data.

Generate a Laravel key:

```bash
php -r "echo 'base64:'.base64_encode(random_bytes(32)), PHP_EOL;"
```

### Start the complete stack

```bash
docker compose config --quiet
docker compose build
docker compose up -d --no-build --wait
```

Open [localhost:8080](http://localhost:8080). Caddy preserves the application
paths. Two Laravel replicas share PostgreSQL sessions, cache and a private
volume. A single migration task precedes the runtime grants. Queues run
synchronously. Email delivery is disabled by default. Set `MAIL_MAILER=smtp`
and use the `mail` profile for local Mailpit.

For isolated integration tests use a separate disposable local database/Compose project, set `ALLOW_ISOLATED_TESTS=true` only in that environment, and never use patient data.

For direct port development use
`docker compose -f compose.yaml -f compose.dev.yaml up --build api ai`
with the default local environment and run the frontend workspaces separately.

To run frontend applications through the pnpm workspace:

```bash
pnpm dev
```

Or start one application:

```bash
pnpm --filter @swastholink/web dev
pnpm --filter @swastholink/account dev
pnpm --filter @swastholink/portal dev
pnpm --filter @swastholink/provider dev
pnpm --filter @swastholink/admin dev
```

## Validation

```bash
pnpm check
pnpm lint
pnpm typecheck
pnpm build
pnpm test
pnpm test:api
pnpm test:ai
docker compose config --quiet
```

Run database tests only against an isolated test database. With the
isolated test stack running, these commands create disposable test accounts
and one private fixture. Recovery uses a temporary database on the local
PostgreSQL service. The load test creates ten accounts, so allow a quiet
minute after other registration tests before running it.

```bash
docker compose exec -T api php artisan ai:evaluate
pnpm test:recovery
pnpm test:stack
pnpm exec playwright install chromium --only-shell
pnpm test:browser
pnpm test:warm
```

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

The latest approved scope is exactly 190 frontend page files (179 original + 11 approved R01–R10 additions), original 13 Laravel domains / 47 modules, 8 FastAPI features, 62 business-table definitions and 190 Laravel + 9 FastAPI business-operation baseline. Backend supporting operations may be retained when necessary; see root API_INVENTORY.md. Dedicated demo endpoints, pages, Compose overlay and default demo accounts are excluded. Historical full-project inventories are reference only. This approved change supersedes conflicting earlier demo or blanket no-removal instructions for the explicitly reconciled files. Consult FIXING_REPORT.md, ROUTE_INVENTORY.md and VERIFICATION_REPORT.md for actual evidence; planned or scaffolded functionality is not complete.
