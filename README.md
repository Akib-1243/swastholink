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
├── infrastructure/       # Cross-service Redis, proxy, monitoring and storage configuration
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
- Laravel API with PostgreSQL and Redis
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

Copy `.env.example` to `.env`. Set `POSTGRES_PASSWORD` and a Laravel-compatible
`APP_KEY`; leave AI disabled until both independent AI tokens are configured.
Never commit real secrets or patient data.

Generate a Laravel key:

```bash
php -r "echo 'base64:'.base64_encode(random_bytes(32)), PHP_EOL;"
```

### Start the complete stack

```bash
docker compose config
docker compose up --build
```

Compose starts PostgreSQL, Redis, migration and worker processes, the Laravel
API, private AI service and all five frontend applications.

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
docker compose config
```

The repository includes cross-application tests and repository tooling under
`tests/`. The testing and validation documentation records what is currently
implemented and what remains incomplete; see
[Testing](./docs/testing/TESTING.md) for the exact status.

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

- [Architecture](./docs/architecture/ARCHITECTURE.md)
- [Deployment setup](./docs/deployment/SETUP.md)
- [API contract](./docs/api/api-contract.md)
- [Database schema](./docs/database/SCHEMA.md)
- [Security](./docs/security/SECURITY.md)
- [Testing](./docs/testing/TESTING.md)
- [Architecture decisions](./docs/decisions/DECISIONS.md)

## Safety statement

SwasthoLink is a demonstration and platform foundation for healthcare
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
