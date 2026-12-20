# Full product engineering handbook

> **Full-product specification v1.0:** Historical engineering constraints remain evidence of the approved baseline. Production changes are proposed in the decision register; do not infer new approvals or use historical synthetic scope as the product boundary.

Use [product requirements](../product/PRODUCT_REQUIREMENTS.md), [route registry](../api/ROUTE_REGISTRY.md), [API contracts](../api/API_CONTRACTS.md), [database](../database/DATABASE_SCHEMA.md) and [project structure](../architecture/PROJECT_STRUCTURE.md) as the target. Preserve the existing native architecture and approved decisions; verify real manifests and locks before changing dependencies.

## Frontend architecture

```text
apps/<app>/src/
├── app/                 # routes, layouts, loading/error/not-found
├── features/<feature>/
│   ├── api/             # requests through the API client; no React
│   ├── components/
│   ├── hooks/           # React Query and custom hooks
│   ├── schemas/         # Zod validation
│   ├── types/           # local view types only
│   ├── utils/           # pure helpers and fixed lists
│   └── index.ts         # selective public exports
├── components/          # app-wide shells
├── hooks/
├── lib/
├── config/
├── providers/
├── types/
├── styles/
└── proxy.ts             # only if compatible/needed for routing checks
```

### What each part is responsible for

| Part                                                                                 | Responsibility                                                                  | Must not contain                                       |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------- | ------------------------------------------------------ |
| `app/`                                                                               | Routes, layouts, pages, loading and error files; access check, then one feature | Business logic, large markup, `"use client"` in a page |
| `features/<feature>/`                                                                | One area of business work: its requests, components, hooks, checks and types    | Code another feature reaches into directly             |
| `components/`                                                                        | App shell, header, sidebar, navigation and components several features share    | API requests owned by one feature                      |
| `lib/`, `config/`, `providers/`, `hooks/`                                            | API client setup, session helpers, route paths, environment, app-wide hooks     | Feature rules                                          |
| `packages/ui`                                                                        | Generic Button, Input, Dialog, Container, Section, Table, theme                 | Health logic, API requests                             |
| `packages/contracts`, `packages/api-client`, `packages/auth`, `packages/permissions` | Shared types and schemas, API calls, sessions, permission codes                 | React screens, final access decisions                  |

### Feature template

Every feature in `web`, `account`, `portal`, `provider` and `admin` uses the same folders. The folder boundaries are fixed; the number of files is not.

```text
features/appointments/
├── components/
│   ├── appointment-card.tsx         # display only
│   ├── appointment-list.tsx         # loading, empty, error and data states
│   ├── appointment-form.tsx
│   └── appointment-filters.tsx
├── api/
│   ├── get-appointments.ts
│   ├── get-appointment.ts
│   ├── create-appointment.ts
│   └── cancel-appointment.ts
├── hooks/
│   ├── use-appointments.ts
│   ├── use-appointment.ts
│   ├── use-create-appointment.ts
│   └── use-cancel-appointment.ts
├── schemas/create-appointment.ts
├── types/appointment.ts
├── utils/appointment.ts
└── index.ts
```

| Folder        | Responsibility                                          | File name                            |
| ------------- | ------------------------------------------------------- | ------------------------------------ |
| `components/` | UI of this feature                                      | kebab-case: `appointment-card.tsx`   |
| `api/`        | Backend operations, without React                       | verb and noun: `get-appointments.ts` |
| `hooks/`      | React Query hooks and custom hooks                      | `use-appointments.ts`                |
| `schemas/`    | Zod checks of a form or a response                      | by action: `create-appointment.ts`   |
| `types/`      | View types that `packages/contracts` does not have      | by subject: `appointment.ts`         |
| `utils/`      | Pure helpers and fixed lists, such as options of a form | by subject: `appointment.ts`         |
| `index.ts`    | Only what pages and other features need                 | fixed                                |

Call order: page -> component -> hook -> `api/` -> `packages/api-client` -> Laravel.

```ts
// api/get-memberships.ts
import { apiClient } from "@/lib/api/client"

export async function getMemberships() {
  return (await apiClient.platform.memberships.list()).data
}
```

```ts
// hooks/use-memberships.ts
import { useQuery } from "@tanstack/react-query"
import { getMemberships } from "../api/get-memberships"

export function useMemberships() {
  return useQuery({ queryKey: ["memberships"], queryFn: getMemberships })
}
```

Rules:

1. A feature owns all code of its own business area.
2. `api/` holds requests only, never a hook.
3. Hooks call `api/`. Components call hooks and never `api/`.
4. A server component cannot use hooks, so it may call an `api/` file that starts with `import "server-only"`. `apps/portal/src/features/consultations` is the example.
5. Zod schemas stay in the feature. A shape that the API sends or receives comes from `packages/contracts` and is not written again.
6. Other code imports a feature only through its `index.ts`, and `index.ts` never exports `api/` or `schemas/`.
7. Generic UI goes to `packages/ui`.
8. No `services/`, `repositories/` or `constants/` in a feature. A fixed list goes to `utils/`.
9. Create a file only when there is real work for it, and no new empty folders beyond the [planned feature folders](#planned-feature-folders). In a small feature one `api/appointments.ts` and one `hooks/use-appointments.ts` can hold all related functions. Split them when they grow.
10. `page.tsx` stays a server component. Interaction starts in a feature component with `"use client"`.

React Query:

- An app that needs it has `@tanstack/react-query` from the catalog and `src/providers/query-provider.tsx` in its root layout. `account` and `provider` do. Add it to `web` or `portal` with their first client request.
- The provider keeps nothing after a screen closes and does not retry or reload on its own, because the cache holds personal data and some reads are written to the audit log. Do not raise these limits for health data.
- Put every value the request depends on in the `queryKey`, such as the workspace, patient and page.
- A form uses `hooks/use-submit.ts`, which adds the API's field errors to `useMutation`. Reload changed data with `invalidateQueries`.
- `admin` screens use `use-directory.ts` and `use-record.ts`, because they also handle the password step.

### Planned feature folders

These folders are empty scaffolds. No page uses them yet, so they do not count as progress. A folder starts with the first slice of its feature.

| App      | Folder                | Page sections                                                                                  |
| -------- | --------------------- | ---------------------------------------------------------------------------------------------- |
| Account  | `connected-apps`      | `connected-apps`                                                                               |
| Account  | `invitations`         | `invitations`                                                                                  |
| Account  | `notifications`       | `notifications`                                                                                |
| Account  | `preferences`         | `preferences`                                                                                  |
| Account  | `privacy`             | `privacy`                                                                                      |
| Portal   | `billing`             | `billing`, `payments`                                                                          |
| Portal   | `emergency`           | `emergency`                                                                                    |
| Portal   | `health-tracking`     | `health-tracking`                                                                              |
| Portal   | `marketplace`         | `bookings`, `orders`                                                                           |
| Portal   | `messaging`           | `messages`                                                                                     |
| Portal   | `notifications`       | `notifications`                                                                                |
| Portal   | `support`             | `support`                                                                                      |
| Provider | `care`                | `care`                                                                                         |
| Provider | `facility-operations` | `admissions`, `beds`, `wards` and the other pages in `(facility-operations)`, `blood-services` |
| Provider | `finance`             | `billing`, `finance`                                                                           |
| Provider | `governance`          | `governance`, `quality`, `safety`                                                              |
| Provider | `messaging`           | `messages`                                                                                     |
| Provider | `notifications`       | `notifications`                                                                                |
| Provider | `pharmacy`            | `pharmacy`                                                                                     |
| Provider | `response`            | `response`                                                                                     |
| Provider | `service-operations`  | `listings`, `offerings`, `orders` and the other pages in `(service-operations)`                |
| Provider | `supply`              | `supply`                                                                                       |
| Provider | `telemedicine`        | `telemedicine`                                                                                 |
| Admin    | `content-management`  | `content`                                                                                      |
| Admin    | `finance`             | `finance`                                                                                      |
| Admin    | `notifications`       | `notifications`                                                                                |
| Admin    | `platform-management` | `platform`                                                                                     |
| Admin    | `support`             | `support`                                                                                      |

### Page template

`page.tsx` reads the parameters, sets the title and places feature components. It holds no business logic, request or form.

```tsx
export const metadata: Metadata = { title: "Patient directory" }

export default async function PatientDirectoryPage({ params }: Props) {
  const { workspaceId } = await params
  return (
    <Container padding="none" className="space-y-6">
      <PageHeader title="Patient directory" actions={<RegisterLink />} />
      <PatientList workspaceId={workspaceId} />
    </Container>
  )
}
```

1. `<main>` belongs to the app shell (`SidebarInset` renders it), so a page, layout or feature never adds one.
2. `Container` is the outermost element: `md` for forms, `lg` for one record, `xl` for lists and dashboards. When the pages of a section share tabs, the section's `layout.tsx` holds the `Container` and the tabs, and each page starts with `PageHeader`. In `provider`, `WorkspaceSection` is that frame; `patients` is the example.
3. `PageHeader` is the only `h1`. Do not write a header component for each feature. Cards use an `h2` inside `CardTitle`.
4. `Section` is for public `web` pages, with the `Container` inside it.
5. `Suspense` goes around an async server component or a component that uses `useSearchParams`, not around a component that uses `useQuery`.
6. Add `error.tsx` only where the server reads data. For `loading.tsx`, see [Loading states](#loading-states).
7. Never put a patient's name in a page title, or a name or health data in a URL.
8. Links between the pages of one section use `RouteTabs` in `provider`. `Tabs` from `packages/ui` is for panels on one page.
9. Colours come from the theme tokens (`bg-card`, `text-muted-foreground`, `border-border`), and controls come from `packages/ui`. No `slate-200`, `bg-white` or hand-written `<button>`.
10. A value that was not loaded reads "Not available". Never show it as 0 or "none".

In `provider`, the workspace shell sets the padding of a page; sections and pages add none.

### Loading states

Pick the loader by what the person is waiting for, and show one loader per area.

| Waiting for                              | Use                                                                             |
| ---------------------------------------- | ------------------------------------------------------------------------------- |
| Another page                             | The top bar: `RouteProgress` in each app's root layout; nothing to add per page |
| Data a component loads with React Query  | That component's own skeleton while `isPending`                                 |
| One slow server part of a page           | `<Suspense>` with a small skeleton around that part                             |
| Your own action                          | `<Button loading={mutation.isPending}>` with a label such as "Saving..."        |
| A refresh, more rows, search as you type | A small `Spinner` next to the control, with the old results still shown         |
| An upload                                | `Progress` with a percentage                                                    |

1. **No `loading.tsx` by default.** The top bar covers the click. Add one only when the owner asks for it on a page that waits on the server, and put it below the shell layout, never at the app root, so the menu and header stay.
2. **Skeletons look like the real component**: `Card` surface (no border, `rounded-2xl`, soft shadow), `h-9` fields and buttons. Use `LoadingRegion`, `ListSkeleton`, `CardGridSkeleton` or `FormSkeleton` from `@swastholink/ui/components/skeleton-patterns`; do not write `<p>Loading...</p>`.
3. **Never a full-screen spinner**, and never a skeleton and a spinner on the same area.
4. **Page changes made in code** import `useRouter` from `nextjs-toploader/app`. Search and filter forms use `next/form` `Form`; sort and filter forms pass `scroll={false}`.
5. **On clinical screens, never show the previous patient's or filter's rows while new ones load.**
6. **Every wait ends in data, an `EmptyState` with a next step, or an error with "Try again".**

### Names

The file name is the export name in kebab-case.

| Kind                 | Form                                                                                                                                | Example                                    |
| -------------------- | ----------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------ |
| Component            | subject and `-list`, `-table`, `-card`, `-row`, `-details`, `-detail-header`, `-form`, `-fields`, `-filters`, `-dialog`, `-summary` | `patient-list.tsx`                         |
| Request              | `get`, `create`, `update`, `delete`, `cancel`, `approve`, `revoke` and the subject                                                  | `get-patients.ts`                          |
| Read and write hook  | `use-` and the subject; `use-`, verb and subject                                                                                    | `use-patients.ts`, `use-create-patient.ts` |
| Schema and form type | verb, subject and `Schema`; the type is `z.infer`                                                                                   | `createPatientSchema`                      |
| Helper               | subject and job                                                                                                                     | `patient-options.ts`                       |

Do not use `-parts`, `-subpages`, `-page`, `common`, `helpers` or `data` as a name. Rename an old file when you work on its feature.

`tests/integration/frontend-structure.test.mjs` checks feature rules 2 to 4, 6, 8 and 10, page rules 1 and 9, the names, and that a schema uses Zod.

### Where new frontend code goes

1. Used by one feature: that feature's folder.
2. Used by several features in one app: `components/`, `hooks/` or `lib/` in that app.
3. Used by several apps, with no health logic: `packages/ui`.
4. An API request or response shape: `packages/contracts`.

Folders that hold only `.gitkeep` are planned places. Keep the existing ones, add no new ones, and do not add placeholder code to fill them. Prefer server rendering for public profiles and authorized server reads; client components only for interaction. Avoid passing sensitive credentials to client props or public env. Keep sensitive pages and API responses out of shared caches; use explicit no-store behavior where needed. Route-level guards improve UX but never replace Laravel policies. Use route groups for layouts without changing URLs. Keep canonical route paths from the registries; no locale prefixes. Do not introduce Next.js API route handlers duplicating Laravel; use narrowly scoped server adapters/BFF only where needed for secure session handling.

| App      | Feature priorities                                                                                           | Ownership                                         |
| -------- | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------- |
| Web      | home, discovery, six catalogue categories, profiles                                                          | public-only data; login handoff                   |
| Account  | authentication, registration, identity, onboarding, participation, security                                  | single identity and session UI                    |
| Portal   | health profile/timeline/graph/passport, connections, consent, sharing, documents, intelligence               | patient and delegated access                      |
| Provider | workspace, patient connections, encounters, notes, observations, diagnostics, interoperability, intelligence | scoped clinical workflow                          |
| Admin    | verification, governance, users, organizations, audit, integration monitoring                                | platform authority; no default blanket PHI access |

Use the full application specifications and route registry; implement every required workflow. Page-specific components stay local; reusable UI primitives go to UI package. Keep approved homepage Premium B visual direction (deep forest #073C37, teal #087E70, mint #B7EBD2); other concepts remain pending approval. For each visual design provide inline preview plus editable SVG and high-resolution PNG; obtain approval before advancing. Ensure keyboard access, focus indication, readable contrast, labels, screen-reader status, responsive layout, touch targets, meaningful empty/error states. Aim for WCAG 2.2 AA; do not claim compliance without audit. No fake ratings, provider availability, verification or counts in live screens. Label synthetic content.

## Shared package architecture

| Package           | Owns                                                 | Must not own                                     |
| ----------------- | ---------------------------------------------------- | ------------------------------------------------ |
| ui                | primitives, tokens, styles, generic layouts          | app-specific clinical features, network requests |
| contracts         | wire schemas, types, OpenAPI                         | runtime transport, database models               |
| api-client        | transport, endpoint wrappers, errors, serialization  | React state, authorization decisions             |
| auth              | session helpers, redirects, server/client boundaries | independent identity authority                   |
| permissions       | capability checks and UI gates                       | record access enforcement                        |
| typescript-config | base, Next.js and library tsconfigs                  | runtime settings                                 |
| eslint-config     | shared flat lint configs                             | business code                                    |

Dependency direction: apps → functional packages; auth → api-client/contracts; api-client → contracts; permissions → contracts; contracts independent at runtime. UI may consume engineering config at development time. No cycles or app imports. Source-consumed packages need explicit exports, compatible TypeScript/Next transpilation and separate server-only entry points; verify builds. Export only stable public APIs, no wildcard private imports. Use `workspace:*` for local dependencies and workspace catalogue for shared external versions. Root workspace globs: `apps/*`, `packages/*`, `packages/config/*`.

```text
packages/api-client/src/
├── client.ts
├── config.ts
├── transport/{fetch,headers,response}.ts
├── endpoints/<domain>/<module>.ts
├── utils/query-params.ts
├── errors/api-error.ts
├── browser/index.ts
├── server/index.ts
└── index.ts
```

Add helpers for filters/sorting/pagination only when shared serialization needs them. Endpoint wrappers use validated contract types; feature API integrates query keys/cache invalidation and app-specific transformations. Do not duplicate HTTP calls in both. Validate base origin, request path and credentials; use request-scoped server credentials, abort/timeouts, safe content type and normalized errors. Never forward cookies/tokens to arbitrary origins. Retry only appropriate safe operations with bounded backoff; writes need explicit idempotency. Redact response bodies in errors. Avoid automatic refresh loops. Separate browser and server imports to prevent bundling secrets. Contracts should have one canonical wire schema per shape, generated types or inferred runtime types without redundant manual definitions. Validate untrusted input and responses at boundaries; schema mismatch is a typed failure, not a cast.

## 9. Laravel modular monolith

```text
services/api/app/Modules/<Domain>/<Module>/
├── Controllers/
├── Requests/
├── Resources/
├── Policies/
├── Services/
├── Models/       # only module-owned models
├── Queries/      # scoped retrieval, filters/sorts
├── Actions/      # one state change each
├── Enums/        # fixed values, such as statuses
└── Events/, Listeners/, Jobs/, Notifications/, Exceptions/, DTOs/, Contracts/, Providers/  # only when needed
```

### Module example

Copy the pattern of `Privacy/ConsentManagement`. Its main flow is implemented; skip its files that still contain only `PLANNED:`.

| File                                    | Job                                                      |
| --------------------------------------- | -------------------------------------------------------- |
| `Controllers/ConsentController.php`     | Connects request, action and response; no business rules |
| `Requests/GrantConsentRequest.php`      | Input rules                                              |
| `Policies/ConsentPolicy.php`            | Who may decide                                           |
| `Actions/RevokeConsent.php`             | One change, with its access check and history            |
| `Services/ConsentEvaluationService.php` | Rules that several actions or modules share              |
| `Queries/ConsentQuery.php`              | Lists limited to what the user may see                   |
| `Models/Consent.php`                    | Table and relations                                      |
| `Resources/ConsentResource.php`         | Response fields, chosen one by one                       |
| `Enums/ConsentStatus.php`               | Allowed status values                                    |

### Minimum module

Most modules need only these: `Controllers`, `Requests`, `Policies`, `Queries`, `Models`, `Resources`, and either `Actions` or `Services`. Add another folder when the slice has a real need for it. A read-only module may need no `Requests` or `Actions`.

Keep the planned files that already exist. Finish one when its slice needs it, and do not create more placeholders.

### Planned module folders

All 19 domains and 215 modules have a folder. Of the 168 added on 2026-12-16, 110 are still scaffolds: no route, table or test, and no working code, so they do not count as progress.

In 165 of them, 1,230 files contain only a `PLANNED:` comment with the operation or table they are for. The names come from the [route registry](../api/ROUTE_REGISTRY.md) and the [data dictionary](../database/data-dictionary.json):

| File                                                                | Created for                                                             |
| ------------------------------------------------------------------- | ----------------------------------------------------------------------- |
| `<Name>Controller`, `<Name>Policy`, `<Name>Resource`, `<Name>Query` | Every module; `<Name>` is its first table, or the module without one    |
| `Create<Name>` with `Store<Name>Request`                            | An operation that creates a record                                      |
| `Update<Name>` with `Update<Name>Request`                           | An operation that changes a record                                      |
| A verb, such as `ApproveRefund`                                     | An operation with its own action; a request only when it takes a reason |
| One model per table                                                 | Tables the module owns, unless another module already has the model     |

Three modules have only folders: `Platform/Invitations`, because `Platform/Memberships` serves it, and `Platform/Participation` and `Platform/Security`, because they have no operation.

The names are a starting point, not an agreed contract. When a slice starts, check them against the contract, rename or remove what does not fit, fill the rest, and update `module-plan.json`. Add a service, enum, event or other file only when a slice needs it, and remove the `.gitkeep` of each folder you fill.

### Write routes

| Middleware      | Use it for                                                                                                        |
| --------------- | ----------------------------------------------------------------------------------------------------------------- |
| `transactional` | Database writes. The change and its audit entry are saved together, or not at all                                 |
| `idempotent`    | Creating something that a retry must not create twice. It already includes `transactional`; do not add both       |
| `fresh`         | Sensitive changes. Needs a verified email and a recently confirmed password; combine it with one of the two above |

Record sensitive actions with `AuditService` from `Platform/Audit`, inside the same request. Never put clinical content or secrets in the audit entry.

### Module tests

Each module needs its own tests for: the allowed user, another user or workspace, a signed-out user, missing or revoked consent where patient data is involved, invalid input, and a status change that is not allowed.

### Module plan files

Every module has a `module-plan.json`. The inventory test checks its PHP file list and route coverage against the served operations in the API contracts. Check `php artisan route:list` and the module tests before claiming a feature works.

When a slice changes a module, update its file in the same pull request:

- `publicApiStatus`: `planned` when no route is served, `partial` when some are, `served` when every active operation of the module in the route registry is.
- `existingPhpFiles`: the files that really exist.
- `requiredBeforeActivation`: remove a line only when that work is finished and tested.

### Files outside the module

- Routes: `services/api/routes/modules/<domain>.php`
- Migrations: `services/api/database/migrations/`
- Factories: `services/api/database/factories/`
- Tests: `services/api/tests/Feature/<Area>/`
- Helpers used by many modules: `services/api/app/Shared/`

Call order: route -> request -> controller -> policy -> action or service -> model -> resource. Reads use a query in place of an action.

Every module that reads or writes patient records asks `ConsentEvaluationService`. Do not write a second consent check. Put the file in the module that owns the table; do not create `app/Features`, a new domain or a module outside the route registry without approval.

Controller: resolve authenticated context, authorize, call service/query, return resource. Request: validate allowlisted input; policy: authorize actor/tenant/object/purpose/consent. Service: transaction and domain invariants. Query: scope before filter/sort/paginate. Resource: explicit output allowlist, never serialize whole clinical models. Jobs: idempotent processing, recheck authorization when acting for a user, bounded retries and failed-job visibility. Events: after-commit side effects; do not dispatch before persistence. Cross-module operations use explicit service interfaces or narrow public methods where needed, not circular dependencies. Keep migrations in canonical Laravel database/migrations unless explicitly configured otherwise. No extra backend microservices for individual domains.

### Full module inventory

See the 19-domain, 215-module [route registry](../api/ROUTE_REGISTRY.md) and target module directories in [project structure](../architecture/PROJECT_STRUCTURE.md).

## 10. API design, routes and filtering

Use `/api/v1` for business APIs per route registry; existing health endpoints may differ. Confirm actual `php artisan route:list` output and classify source-declared vs registered vs tested. Use GET for read, POST for create or explicit transitions, PATCH for partial updates; PUT/DELETE only with approved semantics. Clinical records should have auditable amendments or archive lifecycle rather than unrestricted destructive deletion. Return 201 for created resources, 202 for accepted async work, 204 only without a body, 400 malformed request, 401 unauthenticated, 403 denied, 404 missing or concealed scoped object, 409 conflict, 422 validation, 429 rate limit, 503 unavailable dependency. Choose and document consistent error envelope with safe code/message, field errors and correlation ID; never echo stack traces or PHI. Keep framework error behavior consistent with contracts.

Illustrative proposed discovery request (not a claim of a registered endpoint): `GET /api/v1/discovery?category=professionals&specialty=cardiology&sort=name&page=1`. Validate allowed category, search length, filter keys, sort keys, direction and page size server-side; cap page size (proposed 50) and use stable tie-breaker ID. Use parameterized queries, not user-controlled SQL identifiers. Apply authorization and public visibility first, then filters/sort/pagination. For cursor pagination require stable ordering and opaque cursor; choose one model per endpoint. Return pagination metadata consistently. Local filters apply only to already authorized loaded data, not all database records. Keep query state in URL where appropriate for public discovery, never expose sensitive clinical query contents in shareable URLs or analytics. Debounce client search and cancel stale requests; avoid fetching all records for a single page. Feature services are optional orchestration, not required for filters/sorting. API-client uses endpoints and utils, Laravel uses Queries and optional Filters.

For mutations: validate lifecycle transition, lock or use optimistic version checks where concurrency matters, commit audit and state atomically as appropriate, use unique idempotency key scoped to caller and operation for retries. Replayed key with different payload must conflict. Webhooks require signature/service identity, replay protection, payload limits and durable event deduplication. Do not invent routes beyond approved registry changes.

## 11. Data model, database and migrations

Minimum entities: users/identities, patients, professionals, organizations, facilities, memberships, workspaces, role/capability grants, connections, consent grants, encounters, clinical notes, observations, diagnostic results, external systems, system connections, exchanges, source mappings, sharing tokens, documents, audit events. These are proposed logical entities, not verified table names. Use stable opaque identifiers, foreign keys, unique constraints, UTC timestamps and explicit lifecycle states. Preserve event time, recorded time, source and provenance separately. Store clinical units and codes explicitly; do not infer unit conversions without known semantics. Distinguish platform organization identity from healthcare profile via linked identifiers. Health projections derive from authorized source records, not competing copies of truth.

Migration order: identity → organization/workspace → membership/participants → catalogue → connections/consent → encounters/observations/results → exchange/provenance → sharing/audit → remaining full-product domains. Add indexes for scoped patient/workspace reads, foreign keys, chronology, unique source keys and search patterns. Review query plans with representative synthetic data; avoid N+1 by eager-loading explicit relationships. Use transactions and constraints for invariant enforcement. Do not rely on client uniqueness checks. Seed deterministic fictional IDs and demo accounts, explicit roles, consent states and external system fixtures. Protect seed/reset commands against production execution. Prefer forward-compatible migrations; test clean install and upgrade, backup/restore before destructive migrations. Never run migrate:fresh against real or shared data.

## 12. Identity, sessions, authorization and consent

ADR-011 selects centralized Laravel authority, Account login and host-only secure session on swastholink.vercel.app (native candidate; browser verification pending); reconcile actual session storage and preserve existing handoff behavior before implementation. If using redirect handoff, allowlist exact destination origins, use short-lived single-use state-bound exchange codes, never bearer tokens in URLs. Rotate session on login and privilege change, expire and revoke on logout, use HttpOnly/Secure production cookies, appropriate SameSite and CSRF protection for cookie-authenticated mutations. Explicit CORS allowlist; no wildcard credentialed origins. Rate-limit login and recovery; avoid account enumeration. Verify actual framework middleware/config and tests. Do not invent a working Supabase or Sanctum integration without configuring it and verifying package compatibility.

Access evaluation: authenticate → resolve active participation/workspace → check membership and capability → scope object → check applicable consent/purpose/resource/time → authorize → audit. Deny missing/expired/revoked grants and cross-workspace access. Admin is not blanket clinical access. Consent records carry grantor, subject, recipient, scope, purpose, status, validity, revocation and source. Family/delegated authority must be explicit. Connection acceptance does not create consent. Revocation denies subsequent access, including share links and queued reads; previously exported copies cannot be recalled automatically. Share tokens random, hashed at rest, expiring and scoped; avoid logging them, prevent leakage through referrers and caching. Recheck access when issuing and consuming links. Audit allowed and denied sensitive operations with actor, action, target ID, time, outcome and correlation ID, without clinical payloads or secrets.

## 13. Interoperability implementation

Initial FHIR R4 profiles are constrained, not a claim of full conformance. Test against isolated systems; live systems require verified partner onboarding and narrowly scoped credentials. No arbitrary user-supplied URL fetches. Accept bounded JSON Bundle; check resourceType, supported types, required fields and references for the selected profile; reject ambiguous patient mapping and unsupported semantics. Map Patient, Observation, DiagnosticReport and Bundle into canonical records using deterministic rules. Retain source system ID, resource identifier/version, exchange ID, mapping version, event time and import time. Define duplicate identity and conflict behavior; never overwrite clinician records silently. Use transaction for import, explicit failed state and sanitized error outcome. Test malformed input, unsupported resource, unknown patient, duplicate, conflicting data, revoked connection and unauthorized system. Show import outcome in Provider/Admin and new authorized result in Portal. Document supported field subset; no claim of certified interoperability, terminology validation, HL7 v2 or DICOM support. Future integrations use vetted adapters and isolated credentials with egress restrictions and tenant scoping.

## 14. FastAPI AI development

```text
services/ai/app/
├── api/
├── core/
├── features/{assistant,clinical_intelligence,documents,extraction,summarization,retrieval,safety,evaluation}/
├── integrations/
├── llm/
├── schemas/
├── shared/
└── main.py
```

Feature files: router.py, schemas.py, service.py, prompts.py and **init**.py where needed. Keep provider adapters separate from feature logic. Laravel selects authorized minimal context and calls private service using internal authentication. AI validates caller, schema, limits and correlation ID; never grants clinical access. Use timeouts, bounded concurrency, structured output validation, safe failure and explicit model/demo status. Before approved production activation, do not send real patient data to model services in hackathon. Treat retrieved documents and prompts as untrusted content; no instruction override, secret disclosure or tool execution based on record text. Source references must correspond to authorized input; missing evidence is uncertainty, not invention. Clinical review required; no autonomous diagnosis/prescribing. Use deterministic labelled synthetic response if model unavailable. Evaluate source grounding, omissions, misleading claims, injection resistance, unavailable provider and unauthorized request rejection. Keep evaluation fixtures fictional. No direct AI clinical writes. Full-project AI expands only after approved evaluation and privacy requirements; follow the 17-feature target registry, not a promise of deployment.

## 15. Local development and environment setup

Use the pinned toolchain: Node 24+, pnpm 10.12.1, PHP 8.5 with Composer, PostgreSQL extensions and GD with JPEG and PNG support, Python 3.14 with uv. Install dependencies from the root:

```bash
corepack enable
pnpm install --frozen-lockfile
composer --working-dir=services/api install
uv sync --project services/ai --extra dev --locked
```

Copy each frontend template to its app `.env.local` and each backend template to its service `.env`. Never copy real credentials into the repository. Configure local PostgreSQL or a separate synthetic-data Neon branch. For integration tests use local `swastholink_test` and local Mailpit if identity mail is tested. Create a stable APP_KEY for a new development environment and apply migrations using the proper migration owner, not an elevated HTTP runtime credential.

```bash
# terminal 1 (root)
pnpm dev
# terminal 2 (services/api)
php artisan key:generate # only for a new local environment
php artisan migrate
php artisan serve --host=localhost --port=8000
# terminal 3 (services/ai)
uv run --locked uvicorn app.main:app --env-file .env --host 127.0.0.1 --port 8001
```

Browser entry: `http://localhost:3000`. Web forwards Account/Portal/Provider/Admin to ports 3001–3004 and API to 8000. AI is disabled until verified. Local-only integration scripts must use a disposable database and explicitly enabled isolated tests. Never point local test rewrites at live infrastructure. Hosted direct-origin authorization and browser security tests remain required.

## 16. Testing strategy and acceptance matrix

| Layer            | Minimum tests                                                                           |
| ---------------- | --------------------------------------------------------------------------------------- |
| Contracts        | malformed payload, missing required fields, invalid enum, normalized errors             |
| API client       | URL/query encoding, timeout, abort, HTTP errors, invalid response, credential isolation |
| Auth/permissions | expired session, wrong workspace, missing capability, unsafe redirect                   |
| Laravel          | request validation, object access, consent, transactions, dedup, audit, scoped queries  |
| AI               | internal auth, schema, grounded output, failure, injection resistance                   |
| UI               | accessible form, filters, pending/error/empty, correct route and visibility             |
| E2E              | complete synthetic multi-role journey, denied then granted then revoked access          |
| Deployment       | clean migration, lockfile install, all apps build, health, restore/reset rehearsal      |

Use MSW for isolated frontend tests, not proof of integration. Integration tests use real Laravel/DB and synthetic fixtures; AI model calls mocked or deterministic for CI with separate explicitly labelled live integration test if enabled. Use Playwright or equivalent for real browser journey; record browser/version and avoid screenshots/logs containing credentials. Test concurrency on grants and duplicate imports. Verify filtering does not leak hidden counts or fields. Test unauthenticated, other patient, wrong tenant, expired consent, revoked link, invalid payload and service timeout. Include accessible keyboard and mobile layout checks.

```bash
# Root scripts observed in archive; verify task coverage per package
pnpm lint
pnpm typecheck
pnpm test
pnpm contracts:check
pnpm test:api
pnpm test:ai
pnpm build
# optional additional checks once configured
uv run --project services/ai --extra dev ruff check services/ai
composer --working-dir=services/api validate
```

Turbo may skip packages with missing scripts; explicitly check all five Next builds and each functional package. Run backend tests against isolated test DB; never use production credentials. Add CI coverage for actual route registration vs OpenAPI method/path, client/schema compatibility and cross-app imports. Record commands, environment, date, result and blocker. No test pass claims without logs.

## 17. Coding standards and developer workflow

TypeScript strict; avoid any, unsafe casts and non-null assertions at trust boundaries. Use kebab-case files, PascalCase React components, camelCase functions; PHP PSR-4/PascalCase class filenames and Pint; Python snake_case modules and Ruff. Keep functions focused, meaningful errors, explicit async cancellation. Prefer pure helpers; do not generalize before real duplication. No TODO-only code advertised as implemented. No dead exports, duplicate clients, mock credentials, hardcoded production URLs, hidden fallback auth or swallowed errors. Keep DTO/wire schemas separate from database entities and UI view types. Use comments for invariants and non-obvious decisions, not repeating code. Commit small coherent slices, use conventional commit style if team agrees, branch by feature/fix, review migration and security implications. Do not commit node_modules, vendor, .venv, build artifacts, secrets or actual health records.

PR template: scope/decision ID; changed routes and contracts; data/migration impact; access/consent impact; screenshots for UI; commands/results; known limitations; rollback; docs/status changes. Require peer review for security-sensitive changes. AI-assisted coding: read scope and owning files; plan minimally; preserve existing source; edit only requested slice; inspect diff; test; report exact limitations. Never overwrite entire repo to fix one module. Do not treat generated metadata as a working endpoint.

## 18. CI, release, observability and security

The supplied CI workflow has three jobs: frontend (frozen install, lint, typecheck, unit/routing/inventory and SDK tests, contracts and five-app build); Laravel (disposable PostgreSQL, session/R2 checks, Composer install, route listing, migration and tests); FastAPI (locked uv install and pytest). Running-stack, browser, hosted integration and release evidence are additional checks, not claimed CI stages. Cache by lockfile; keep secrets out of fork PRs. Pin reviewed CI actions and container images for release. Use separate env for local/test/demo/production. Deploy migrations in controlled job, verify backward compatibility and health, roll back application images if needed; database rollback requires tested restore/forward migration strategy. Public TLS and exact origin configuration required for external demo; keep AI and DB private. Restrict exposed ports; no real data on demo hosting. For production, add formal threat model, legal/privacy review, retention and incident procedures, independent security assessment and clinical safety validation. No compliance or certification claim in this handbook.

Use structured logs with request/correlation ID, service, latency, status and sanitized error code. Never log auth headers, cookies, share tokens, prompt text containing health data or clinical payloads. Metrics: availability, latency, error rate, queue depth, failed exchange count, AI timeout and denied-access aggregate. Health checks separate liveness from dependency readiness where implemented. Apply rate limits, request/body/file limits, file content inspection, private storage and signed authorized downloads. Store secrets in environment/secret manager, rotate and restrict access. Use least privilege database/service accounts, backups and restore drills. Review dependency vulnerabilities and container scanning. Protect outbound connectors against SSRF with allowed endpoints, DNS/IP checks and egress policy. No arbitrary remote URLs. Treat patient-generated documents as untrusted.

## Full implementation sequence

Follow [roadmap](DEVELOPMENT_ROADMAP.md) and [acceptance](PRODUCT_ACCEPTANCE.md). All target routes, modules and tables are required; older subset examples are implementation history only.
