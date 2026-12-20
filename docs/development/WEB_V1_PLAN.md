# Web v1.0 — implementation and testing plan

**Status:** Working plan, 2026-12-20. Approved by the owner: [content and listing plan](../applications/WEB_SPECIFICATION.md#approved-content-and-listing-plan-2026-12-20), backend plan with four decisions (reviews later, first-visit fee on cards, location only on "near me", doctor languages).
**Applies:** the public Web app (`apps/web`) and the Laravel, contracts and api-client work it needs. It follows the [feature workflow](FEATURE_WORKFLOW.md) and [testing strategy](TESTING_STRATEGY.md); where they differ, those documents win.

## 1. Workflow

Every feature goes through the same loop. One feature at a time; the next one starts only when the current one is checked.

```mermaid
flowchart LR
  A[1 Plan<br/>fields, rules, pages] --> B[2 Contract<br/>request + response]
  B --> C[3 Backend<br/>Laravel module]
  C --> D[4 Backend tests<br/>feature + parity]
  D --> E[5 Packages<br/>contracts + api-client]
  E --> F[6 Web feature<br/>api → hook → component → page]
  F --> G[7 Web tests<br/>unit + component]
  G --> H[8 Browser check<br/>localhost:3000]
  H --> I[9 Docs<br/>API_CONTRACTS, ROUTE_REGISTRY, tracker]
  I --> J[10 Owner review<br/>owner commits]
```

| Step            | What is done                                                           | Who decides                       | Output                            |
| --------------- | ---------------------------------------------------------------------- | --------------------------------- | --------------------------------- |
| 1 Plan          | List the fields, filters and rules; mark what the database already has | Owner approves                    | A row in [section 4](#4-features) |
| 2 Contract      | Query parameters, response fields, errors (422, 404, 409)              | Owner approves when a rule is new | `docs/api/API_CONTRACTS.md` row   |
| 3 Backend       | Request, policy, query, service, resource, route, audit action         | Agent                             | `services/api/app/Modules/...`    |
| 4 Backend tests | Happy path, filters, hidden data, wrong role, bad input                | Agent                             | `services/api/tests/Feature/...`  |
| 5 Packages      | Types in `@swastholink/contracts`, calls in `@swastholink/api-client`  | Agent                             | Type check passes                 |
| 6 Web           | Thin `page.tsx` → feature component → hook/`api/` → client             | Agent                             | `apps/web/src/features/...`       |
| 7 Web tests     | Query parsing, card rendering, empty and error states                  | Agent                             | `apps/web/tests/...`              |
| 8 Browser check | Desktop and mobile, light and dark, keyboard                           | Agent, screenshot to owner        | Proof in the chat                 |
| 9 Docs          | Contracts, route registry, feature tracker, open gaps                  | Agent                             | Docs match the code               |
| 10 Review       | Owner reads the diff and runs Git                                      | Owner                             | Commit and pull request           |

Rules that hold at every step:

- Laravel decides access; the web only shows or hides.
- Public data only: published, verified, active. Never invent fees, ratings or availability.
- Synthetic data only. No secrets in code, tests, logs or prompts.
- Search boxes appear only on `/search`.
- Look comes only from `@swastholink/ui` components and colours.
- Agents do not run Git writes; the owner does.

## 2. Structure

### 2.1 Where code lives

```text
services/api/                                  Laravel (Render)
  app/Modules/HealthcareAccess/Discovery/      public reads: controllers, request, service, resources
  app/Modules/HealthcareAccess/Offerings/      service offerings (provider writes, public query)
  app/Modules/HealthcareAccess/HealthcarePackages/
  app/Modules/Diagnostics/TestCatalog/         test catalog + test offerings
  app/Modules/HealthcareNetwork/...            professionals, facilities, organizations, specialties
  app/Modules/CareDelivery/Scheduling/         plans: place, visit mode, fee; slots
  app/Modules/ContentManagement/...            articles, pages, job openings
  routes/modules/*.php                         one file per domain; discovery.php is public
  tests/Feature/Access/HealthcareDiscoveryTest.php
  tests/Feature/Platform/RouteClientParityTest.php

packages/contracts/src/types/discovery.ts      public response types
packages/api-client/src/endpoints/...          one function per route

apps/web/src/
  app/(marketing|discovery|legal)/**/page.tsx  thin server pages
  features/<feature>/{api,components,hooks,schemas,types,utils,index.ts}
  features/public-directory/                   shared list shell, filters, cards
  components/                                  shell, navigation, common blocks
apps/web/tests/{unit,components,integration}
tests/e2e/                                     Playwright journeys across apps
```

### 2.2 Web feature template

```text
features/professionals/
  api/get-professionals.ts      server-only call through the api-client
  components/                   cards, lists, details, browsers
  hooks/                        React Query hooks (client components only)
  schemas/                      Zod parsing of search params
  types/  utils/                plain .ts files
  index.ts                      the only import path for other code
```

## 3. Flow

### 3.1 One public request

```mermaid
sequenceDiagram
  participant B as Browser
  participant P as Next page (server)
  participant F as Feature component
  participant C as api-client
  participant L as Laravel /api/v1/discovery
  B->>P: GET /professionals?available=today
  P->>F: searchParams
  F->>F: Zod parses filters (bad values fall back)
  F->>C: discovery.professionals({available, sort})
  C->>L: GET /api/v1/discovery/professionals?...
  L->>L: DiscoveryRequest validates (422 on bad input)
  L->>L: published + verified only, filters, sort, paginate
  L-->>C: page of PublicProfessional
  C-->>F: typed data
  F-->>B: HTML with cards, chips, pagination
```

### 3.2 How data becomes public

```mermaid
flowchart LR
  P[Provider app<br/>doctor or organization] -->|creates profile, places,<br/>plans, offerings, prices| L[(Laravel + Neon)]
  A[Admin app] -->|approves verification| L
  L -->|only published, verified,<br/>active rows| D[Discovery API]
  D --> W[Web app pages]
  W -->|Book / Sign in| AC[Account app]
  AC --> PO[Portal app<br/>appointments, records]
```

### 3.3 Main visitor journeys

1. **Find a doctor:** Home → Professionals → filter (today, video, fee, gender, area) → doctor page → pick a time → sign in → booking in Portal.
2. **Find a hospital:** Organizations → emergency or open now, or "near me" (asks for location) → hospital page → call or directions.
3. **Book a lab test:** Tests → blood or imaging, home sample → test page → compare labs and prices → sign in to book.
4. **Choose a package:** Packages → for women, age, home sample → package page → included tests → book.
5. **Read and ask:** Help, FAQ, News, Careers, Contact (contact form posts to Laravel).

## 4. Features

Status: Done = backend, tests, packages and docs finished; Web = page work still to do.

| #   | Feature                                                                                                     | Backend                                     | Packages                               | Web pages                                                                             | Status                                                                                                                                                                                     |
| --- | ----------------------------------------------------------------------------------------------------------- | ------------------------------------------- | -------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| F1  | Doctors: fee, visit mode, places, languages; filters available, visit mode, gender, fee, area; soonest sort | Discovery service, request, resource        | `PublicProfessional`, client params    | `/professionals`, `/professionals/[profession]`, `/professionals/[profession]/[slug]` | Backend done                                                                                                                                                                               |
| F2  | Hospitals: phone, opening hours, open now, emergency, departments, near me                                  | Facility writes, discovery                  | `PublicOrganization`, `PublicFacility` | `/organizations`, `[organizationType]`, `[slug]`                                      | Backend done                                                                                                                                                                               |
| F3  | Lab tests: offerings with price, turnaround, preparation, home sample; kind filter                          | New `/test-offerings` routes, discovery     | `TestOffering`, `PublicTest`           | `/tests`, `/tests/[slug]`                                                             | Backend done                                                                                                                                                                               |
| F4  | Services: offerings, delivery, duration, price; delivery filter                                             | `OfferingQuery::published`, discovery       | `PublicService`                        | `/services`, `/services/[slug]`                                                       | Backend done                                                                                                                                                                               |
| F5  | Packages: summary, compare-at price, gender, age, validity, home sample; filters                            | Package writes, discovery                   | `HealthcarePackage`                    | `/packages`, `/packages/[slug]`                                                       | Backend done                                                                                                                                                                               |
| F6  | Specialities: description, common problems, order                                                           | Specialty resource, sort by position        | `PublicSpecialty`                      | `/specialties`, `/specialties/[slug]`                                                 | Backend done                                                                                                                                                                               |
| F7  | Public content: published news and health articles, help, FAQ, legal pages, open jobs                       | New public read routes in ContentManagement | New public types                       | `/news`, `/help`, `/faq`, `/careers`, legal pages                                     | Backend done                                                                                                                                                                               |
| F8  | Provider and admin forms for the new fields                                                                 | Already served by F1–F5 routes              | Client calls exist                     | Provider: profile, places, plans, offerings, packages                                 | Backend done; provider and admin screens built (not browser-checked)                                                                                                                       |
| F9  | Search page: grouped results by category                                                                    | Existing `/discovery`                       | Existing                               | `/search`                                                                             | Built: "All" groups results by category with counts (not browser-checked)                                                                                                                  |
| F10 | Home and marketing pages                                                                                    | None                                        | None                                   | `/`, `/about`, `/how-it-works`, `/partners`, `/contact`                               | Home reads live doctors, tests, packages, hospitals and news (not browser-checked); featured-content picks not yet used                                                                    |
| F11 | Research of other healthcare sites                                                                          | None                                        | None                                   | Feeds F12                                                                             | Done (ECOSYSTEM_V1_PLAN research table)                                                                                                                                                    |
| F12 | Redesign of all 30 web pages with UI package only                                                           | None                                        | None                                   | All                                                                                   | In progress: list and detail pages for doctors, organizations, tests, services, packages and specialities, plus news, careers, help and FAQ, now use the F1–F8 fields; not browser-checked |

Order: F6 → F7 → F8 → F11 → F12 (page by page, F9 and F10 inside it).

## 5. Testing plan

### 5.1 Layers

| Layer                  | Tool                               | Where                                                   | Runs                      |
| ---------------------- | ---------------------------------- | ------------------------------------------------------- | ------------------------- |
| Backend feature tests  | PHPUnit                            | `services/api/tests/Feature`                            | Every backend change      |
| Route and client match | `RouteClientParityTest`            | `services/api/tests/Feature/Platform`                   | Every new route           |
| Types                  | `tsc --noEmit`                     | `packages/contracts`, `packages/api-client`, `apps/web` | Every contract change     |
| Web unit and component | Vitest + Testing Library           | `apps/web/tests/unit`, `components`                     | Every web feature         |
| Journeys               | Playwright                         | `tests/e2e`                                             | End of each feature group |
| Browser check          | Built-in browser on localhost:3000 | Manual by agent                                         | Every page                |

### 5.2 What every backend feature test covers

- **Visible:** a published, verified, active record appears with the right fields.
- **Hidden:** draft, suspended, unverified, inactive place, other provider's data never appear.
- **Filters:** each filter keeps the right rows and drops the others.
- **Bad input:** unknown values return 422; missing records return 404.
- **Access:** an outsider cannot write (403); stale version returns 409.
- **Shape:** response keys are asserted exactly, so no private field leaks.

### 5.3 Cases by feature

| #   | Backend cases (done ones are in `HealthcareDiscoveryTest`)                                                                                                             | Web cases                                                                                                    |
| --- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| F1  | fee from cheapest active plan; paused plan hidden; inactive place hidden; visitMode, gender, feeMax, district filters; 422 on bad gender or fee                        | card shows "from ৳", video badge, next times; filter chips build the right URL; empty state                  |
| F2  | hours saved and validated (closes after opens); open now at a set Dhaka time; emergency from institutional profile; distance and nearest order; lat without lng is 422 | open now badge; emergency card; "near me" asks for location only on click; distance shown only with location |
| F3  | outsider 403; other organization's place 422; duplicate 422; draft hidden; price history kept; kind and homeCollection filters                                         | price from; home sample badge; lab list sorted by price                                                      |
| F4  | unpublished hidden; delivery filter; price from cheapest                                                                                                               | delivery chips; offering list                                                                                |
| F5  | compareAt saved; age range 422 when max < min; gender, age, homeCollection filters                                                                                     | struck-through price; "for women 30+" line                                                                   |
| F6  | order by position; description and problems returned; inactive hidden                                                                                                  | problems in plain words on cards                                                                             |
| F7  | only published rows public; draft and archived 404; staff-only writes unchanged                                                                                        | empty state when nothing is published                                                                        |
| F12 | —                                                                                                                                                                      | every page: one h1, breadcrumb, loading, empty, error; mobile layout; keyboard focus                         |

### 5.4 Playwright journeys (added in F12)

1. Visitor filters doctors by today and video, opens a profile, sees times, is sent to sign in.
2. Visitor filters hospitals by emergency and sees the 999 notice.
3. Visitor opens a test, compares two labs, and the cheaper one is first.
4. Visitor submits the contact form and sees the success message.

## 6. API inventory: create, update, publish, status and public reads

Checked against `php artisan route:list` on 2026-12-20. **Exists** = served now. **Extend** = route exists but needs the listed fields. **New** = route to add. Paths are under `/api/v1`.

### 6.1 Rules for every resource

- **No hard delete of anything that was ever public or used in a booking, order or record.** It is archived, closed, suspended or made inactive instead, so history and audits stay whole. This matches the owner's booking rule "cancel, never delete".
- **A draft that was never published may be deleted** only where a row below says `DELETE`; nothing else gets a delete route.
- **Status changes are their own actions** (`POST .../{id}/publish`) when they need a check, a reason or an audit entry; a simple flag stays in `PATCH`.
- **Every write** needs a signed-in, active account, the right capability, a fresh session for sensitive writes, and `version` for optimistic locking (409 when stale).
- **Every public read** is under `/discovery`, needs no sign-in, is rate-limited, and returns only published, verified, active rows.

### 6.2 Status flows

| Resource                         | Statuses                                 | Moves                                                                   |
| -------------------------------- | ---------------------------------------- | ----------------------------------------------------------------------- |
| Professional profile             | draft → published → suspended            | Published when admin approves verification; admin suspends and restores |
| Healthcare organization          | draft → published → suspended            | Same: verification approve, platform suspend and restore                |
| Facility, department             | active ⇄ inactive                        | Owner changes by `PATCH status`                                         |
| Schedule plan                    | draft → active ⇄ paused → ended          | Owner activates, pauses, resumes, ends; ended keeps booked slots        |
| Slot                             | open ⇄ blocked → cancelled               | Owner blocks or cancels; patients book through `/slots/{id}/book`       |
| Test offering, service offering  | draft → published ⇄ suspended            | Owner publishes; owner or admin suspends                                |
| Package                          | draft ⇄ published → archived             | Owner publishes and unpublishes; archive hides it for good              |
| Price (service_prices)           | in force → ended                         | A new price ends the old one; never edited in place                     |
| Specialty, test, service catalog | active ⇄ inactive                        | Admin only                                                              |
| Article, content page            | draft → in_review → published → archived | Staff; publish and unpublish exist, archive is new                      |
| Job opening                      | draft → published → closed               | Staff; publish and close are new                                        |
| Media asset                      | uploaded → published → archived          | Owner or staff                                                          |
| Review                           | hidden until moderation exists           | Owner decision 2026-12-20                                               |

### 6.3 Provider side (Provider app)

| Resource             | Action                                                            | Method and path                                                                             | State                                                                              |
| -------------------- | ----------------------------------------------------------------- | ------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| Professional profile | Read own, create                                                  | `GET/POST /professionals`, `GET /professionals/{id}`                                        | Exists                                                                             |
|                      | Update                                                            | `PATCH /professionals/{id}`                                                                 | **Extend:** bio, qualificationsSummary, practiceSinceYear, publicGender, languages |
|                      | Photo                                                             | `POST /media-assets/uploads`, `POST /media-assets`, `/{id}/publish`, `/{id}/attach`         | Exists                                                                             |
|                      | Credentials                                                       | `GET/POST /professional-credentials`, `POST /{id}/submit`                                   | Exists                                                                             |
| Organization profile | Create, update                                                    | `POST/PATCH /healthcare-organizations`                                                      | **Extend:** summary, phone, email, website                                         |
|                      | Logo, cover                                                       | media routes above                                                                          | Exists                                                                             |
| Facility             | List, read, create, update, deactivate                            | `GET/POST /healthcare-facilities`, `PATCH /{id}` (status inactive)                          | Exists, hours and location added in F2                                             |
| Department           | List, create, update, deactivate                                  | `/platform/organizations/{id}/departments`, `PATCH .../{departmentId}`                      | Exists                                                                             |
| Emergency and beds   | Create, update                                                    | `/healthcare-operations/institutional-management`                                           | Exists                                                                             |
| Schedule plan        | List, create, add rule, add exception, generate slots             | `/schedule-plans`, `/{id}/rules`, `/{id}/exceptions`, `/{id}/generate`                      | Exists                                                                             |
|                      | Read one                                                          | `GET /schedule-plans/{id}`                                                                  | **New**                                                                            |
|                      | Change place, mode, fee, booking mode                             | `PATCH /schedule-plans/{id}`                                                                | **New**                                                                            |
|                      | Pause, resume, end                                                | `POST /schedule-plans/{id}/pause`, `/resume`, `/end`                                        | **New**                                                                            |
|                      | Remove a weekly rule                                              | `DELETE /schedule-plans/{id}/rules/{ruleId}` (rule never used) or `PATCH` with `validUntil` | **New**                                                                            |
|                      | Follow-up fee                                                     | `POST /schedule-plans/{id}/fees` (visit type, amount, from)                                 | **New** (table `consultation_fees`)                                                |
| Slot                 | Block, reopen, cancel                                             | `POST /slots/{id}/block`, `/open`, `/cancel`                                                | **New**                                                                            |
| Test offering        | List, read, create, update, publish, suspend, price               | `GET/POST /test-offerings`, `PATCH /{id}` (publicationStatus, price)                        | Exists (F3)                                                                        |
| Service offering     | List, read, create, update, publish, price                        | `/healthcare-access/offerings`, `PATCH /{id}`                                               | Exists                                                                             |
| Package              | List, read, create, update, publish                               | `/healthcare-packages`, `PATCH /{id}`                                                       | Exists, fields added in F5                                                         |
|                      | Archive                                                           | `POST /healthcare-packages/{id}/archive`                                                    | **New**                                                                            |
|                      | Delete never-published draft                                      | `DELETE /healthcare-packages/{id}`                                                          | **New**                                                                            |
| Appointment          | Confirm, decline, check in, complete, no-show, reschedule, cancel | `/appointments/{id}/...`                                                                    | Exists                                                                             |

### 6.4 Admin side (Admin app)

| Resource                                 | Action                                   | Method and path                                                                                                       | State                                                                               |
| ---------------------------------------- | ---------------------------------------- | --------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------- |
| Verification                             | List, read, approve, reject              | `/verification-requests`, `/{id}/approve`, `/{id}/reject`                                                             | Exists                                                                              |
| Organization                             | Suspend, restore, transfer               | `/platform/organizations/{id}/suspend`, `/restore`, `/transfer`                                                       | Exists                                                                              |
| Professional                             | Suspend, restore                         | `POST /professionals/{id}/suspend`, `/restore`                                                                        | **New**                                                                             |
| Specialty                                | List, create, update, deactivate         | `/specialties`, `PATCH /{id}`                                                                                         | **Extend:** description, searchTerms (common problems), iconKey, position, parentId |
| Test catalog                             | List, create, update, deactivate         | `/test-catalog`, `PATCH /{id}`                                                                                        | **Extend:** preparation, isImaging, loincCode                                       |
| Service catalog                          | List, create, update, deactivate         | `/service-catalog`, `PATCH /{id}`                                                                                     | **Extend:** iconKey                                                                 |
| Offering, package                        | Suspend a provider's listing             | `POST /test-offerings/{id}/suspend`, `/healthcare-access/offerings/{id}/suspend`, `/healthcare-packages/{id}/suspend` | **New** (admin only; owner uses `PATCH`)                                            |
| Article                                  | List, create, update, publish, unpublish | `/content-management/articles`, `/{id}/publish`, `/{id}/unpublish`                                                    | Exists                                                                              |
|                                          | Archive                                  | `POST /content-management/articles/{id}/archive`                                                                      | **New**                                                                             |
| Content page (help, FAQ, legal, partner) | List, create, update, publish, unpublish | `/content-management/pages`, `/{id}/publish`, `/{id}/unpublish`                                                       | Exists                                                                              |
|                                          | Archive                                  | `POST /content-management/pages/{id}/archive`                                                                         | **New**                                                                             |
| Job opening                              | List, create, update                     | `/content-management/pages/job-openings`                                                                              | Exists                                                                              |
|                                          | Publish, close                           | `POST .../job-openings/{id}/publish`, `/close`                                                                        | **New**                                                                             |
| Contact message                          | List, handle                             | `/shared-services/support/contact-messages`, `/{messageId}/handle`                                                    | Exists                                                                              |
| Review report                            | Uphold, dismiss                          | `/healthcare-access/reviews/reports/{reportId}/uphold`, `/dismiss`                                                    | Exists                                                                              |

### 6.5 Public reads (Web app, no sign-in)

| Page                            | Method and path                                                 | State                                             |
| ------------------------------- | --------------------------------------------------------------- | ------------------------------------------------- |
| Search                          | `GET /discovery?q&category`                                     | Exists                                            |
| Professionals                   | `GET /discovery/professionals`, `/{profession}/{slug}`          | Exists, extended in F1                            |
| Free times                      | `GET /discovery/slots?professionalId&date`                      | Exists                                            |
| Organizations                   | `GET /discovery/organizations`, `/{organizationType}/{slug}`    | Exists, extended in F2                            |
| Tests                           | `GET /discovery/tests`, `/{slug}`                               | Exists, extended in F3                            |
| Services                        | `GET /discovery/services`, `/{slug}`                            | Exists, extended in F4                            |
| Packages                        | `GET /discovery/packages`, `/{slug}`                            | Exists, extended in F5                            |
| Specialties                     | `GET /discovery/specialties`, `/{slug}`                         | **Extend** in F6: description, problems, order    |
| News and health articles        | `GET /discovery/articles?category=news                          | health`, `/discovery/articles/{slug}`             | **New** in F7 |
| Help, FAQ, legal, partner pages | `GET /discovery/pages?pageType=help                             | faq                                               | legal         | partner`, `/discovery/pages/{slug}` | **New** in F7 |
| Careers                         | `GET /discovery/job-openings`, `/discovery/job-openings/{slug}` | **New** in F7 (published and not past `closesOn`) |
| Contact form                    | `POST /shared-services/support/contact-messages`                | Exists                                            |
| Media file                      | `GET /media/{id}` (published only)                              | Exists                                            |

### 6.6 Where each new route lands in the features

| Feature | New or extended routes                                                                                                                                                                                                        |
| ------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| F6      | Specialty fields (admin) and public specialty fields                                                                                                                                                                          |
| F7      | Public articles, pages and job openings; article and page archive; job publish and close                                                                                                                                      |
| F8      | Professional and organization profile fields; schedule plan read, update, pause, resume, end, rule removal, follow-up fees; slot block, open, cancel; package archive and draft delete; admin suspend actions; catalog fields |

Each new route also needs: an `api-client` call, a contract type, a `RouteClientParityTest` entry, an audit action, a feature test (allowed, refused, wrong state, stale version) and rows in `API_CONTRACTS.md` and `ROUTE_REGISTRY.md`.

### 6.7 Also needed (added 2026-12-20)

| Need                               | Why                                                                                | Where                                                                     |
| ---------------------------------- | ---------------------------------------------------------------------------------- | ------------------------------------------------------------------------- |
| Sitemap and robots from real slugs | Search engines find doctor, hospital, test and package pages                       | `apps/web/src/app/sitemap.ts` reads `/discovery` lists (published only)   |
| Page metadata and structured data  | Title, description, share image; schema.org `Physician`, `Hospital`, `MedicalTest` | `generateMetadata` in each detail page                                    |
| Featured content on home           | Admin chooses featured specialities and providers                                  | Public read of `featured-content` and `banners` (**New**, published only) |
| Return to page after sign-in       | "Book" sends the visitor back to the same doctor and time                          | Account login `returnTo` (same-origin paths only)                         |
| Not found and gone                 | Unpublished or suspended record shows 404, not an error                            | Detail pages use `notFound()`                                             |
| Loading and error states           | Every list and detail page                                                         | `loading.tsx` / `error.tsx` per route group                               |
| Rate-limit message                 | Public reads are throttled                                                         | Friendly "try again" state on 429                                         |
| Images                             | Doctor photo, logo, cover from published media only                                | `GET /media/{id}`; placeholder when missing                               |
| Accessibility                      | WCAG 2.1 AA: contrast, focus, labels, one h1                                       | Checked in F12                                                            |
| Contact form protection            | Spam and abuse                                                                     | Server-side throttle (exists); honeypot field (**New**)                   |
| Analytics without personal data    | Count page views and searches only                                                 | Owner decision; off by default                                            |

The whole ecosystem (Account, Portal, Provider, Admin) is planned in the [Ecosystem v1.0 plan](ECOSYSTEM_V1_PLAN.md).

## 7. Done checklist for one feature

- [ ] Plan row and contract approved
- [ ] Backend tests pass; `vendor/bin/pint --dirty` run
- [ ] Parity test passes when routes changed
- [ ] Contracts and api-client type check passes
- [ ] Web page uses only UI package components; no search box outside `/search`
- [ ] Web tests pass
- [ ] Checked in the browser on desktop and mobile
- [ ] API_CONTRACTS, ROUTE_REGISTRY and feature tracker updated
- [ ] Owner reviewed; owner commits

## 8. Known risks and open items

- The open-now query has a Postgres branch that SQLite tests do not run; check it once against the synthetic Neon project.
- Six `MediaAssetTest` failures come from the 2026-12-20 migration's rollback on SQLite; they predate this plan.
- Patient reviews stay hidden until moderation exists (owner decision).
- Prices come from providers; the web says "from" and never promises a final amount.
