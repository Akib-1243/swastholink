# Ecosystem v1.0 — plan and app workflows

**Status:** Working plan, 2026-12-20, for the owner to approve. It joins the five apps into one product plan. The order of work stays the [backend-first order](FEATURE_WORKFLOW.md#backend-first-order) (DO-01); every feature still follows the [feature workflow](FEATURE_WORKFLOW.md). The public Web app has its own detailed [Web v1.0 plan](WEB_V1_PLAN.md).

Page counts, recounted 2026-12-20 from `git ls-files`: Web 30, Account 39, Portal 97, **Provider 191**, Admin 104 — **461 pages**. An earlier version of this file said Provider 199 and 469 pages; that was wrong.

**346 files still contain only `PLANNED:`** (measured with `grep -rl "PLANNED:"`). The earlier sentence "None still contains only `PLANNED:`" was false and is withdrawn.

**Sequencing note (20 December 2026):** DO-01 below was written when routes were missing. They are not: `php artisan route:list` shows **1159 active operations, all 1159 served, 0 unserved** (see [RECOUNT](../verification/RECOUNT.md)). Read "backend first" from here as **contract-and-verification first** — the binding constraint is the 869 operations still at `PENDING_CONTRACT_REVIEW` and the absence of any browser run. See [the plan review](ECOSYSTEM_V1_REVIEW.md).

## 1. What other healthcare platforms teach us

Research on 2026-12-20, plus the earlier Web research (Zocdoc, Practo, Apollo 24|7, DocTime). Vendor pages describe themselves; treat them as claims.

| Platform                                      | What they do well                                                                                                                                                                                          | What SwasthoLink takes                                                                                                                                                          |
| --------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Zocdoc (US marketplace)                       | Real-time free times; calendar sync both ways; reviews only from patients who booked; provider dashboard switches between bookings and open times, filters by doctor and place; intake forms and reminders | Show only real free times; reviews only after a completed visit (later, with moderation); provider dashboard of bookings and open times per place; pre-visit form and reminders |
| Practo + Practo Ray (India)                   | Patient marketplace and clinic software in one: calendar, reminders by SMS and email, records, e-prescription, billing, multi-branch                                                                       | One provider workspace for many places; prescription, billing and records from the same visit                                                                                   |
| Epic MyChart (patient portal)                 | Results with trends; questions about one result; proxy access for family with limits on sensitive items; proxy access ends at 18                                                                           | Portal results with trends; message tied to a result; family access with hidden sensitive items and an age rule (owner rule needed)                                             |
| ABDM / ABHA (India national)                  | One health ID; patient consent before any record moves; providers issue records, others request them with consent; federated systems                                                                       | Consent-first sharing already in the design (Privacy/ConsentManagement); records issued by providers into the patient's timeline                                                |
| DocTime, Praava, Arogga, AmarLab (Bangladesh) | Video visits; home sample collection in selected cities; reports in app and email; family records; medicine delivery                                                                                       | Home sample as a lab option with an area list; reports in Portal; family members under one account; pharmacy later (Supply, wave 5)                                             |

Common lessons:

1. **Trust first:** verified badge, registration number (BMDC), real fees, real free times.
2. **Few steps to book:** choose time, sign in, confirm. Sign-in comes at the last step, not the first.
3. **One account, many roles:** the same person can be a patient and a doctor.
4. **Patient controls sharing:** consent, family access with limits, an access log the patient can read.
5. **Provider tools save time:** one calendar, reminders, templates, quick prescription.
6. **Admin checks before going public:** verification queues, suspend, audit.

## 2. The ecosystem

### 2.1 Who uses what

```mermaid
flowchart TB
  V[Visitor] --> W[Web /<br/>find and compare]
  W -->|sign in or register| A[Account /account<br/>identity, security, roles]
  A -->|patient role| P[Portal /portal<br/>my health, bookings, family]
  A -->|doctor or organization role| PR[Provider /provider<br/>workspace per organization]
  A -->|platform staff| AD[Admin /admin<br/>verify, catalogues, oversight]
  PR -->|publishes profile, places, plans, offerings| L[(Laravel API + Neon)]
  AD -->|approves, suspends, edits catalogues and content| L
  P -->|books, consents, uploads| L
  L -->|published only| W
  L -->|consent-checked records| PR
  L --> AI[FastAPI intelligence<br/>off until verified]
```

### 2.2 Shared rules for all apps

- **One account per person.** Roles: patient, professional, organization member, platform staff. Account switches between them.
- **Laravel decides access** for every read and write; apps only show or hide.
- **Patient record access** goes through `ConsentEvaluationService`; a link between doctor and patient is not consent.
- **Every write** is audited, versioned (409 when stale), and sensitive writes need a fresh session.
- **No hard delete** of anything public or used; archive, cancel, suspend or deactivate instead.
- **Synthetic data only**, no AI on real records until the workflow and model are verified.
- **One look:** `@swastholink/ui` components and colours; same header, sidebar and sign-out pattern in every app.

### 2.3 The core journey across apps

```mermaid
sequenceDiagram
  participant Doc as Doctor (Provider)
  participant Adm as Admin
  participant Vis as Visitor (Web)
  participant Pat as Patient (Portal)
  Doc->>Doc: Register in Account, choose professional
  Doc->>Doc: Profile, credentials, places, schedule plan, fee
  Doc->>Adm: Verification request
  Adm->>Doc: Approve (profile becomes public)
  Vis->>Vis: Finds doctor, picks a free time
  Vis->>Pat: Signs in, confirms booking
  Doc->>Doc: Confirms, sees patient on the day, check in
  Doc->>Pat: Encounter, prescription, test order
  Pat->>Pat: Sees prescription and results, shares with consent
  Pat->>Doc: Follow-up booking
```

## 3. App workflows

Each app section lists: who uses it, its areas, the main flows with statuses, the APIs it needs, and what to build. "Served" means the route exists today.

### 3.1 Web (`/`) — find and compare

- **Users:** anyone, no sign-in.
- **Areas:** home; professionals, organizations, specialities, tests, services, packages; search; help, FAQ, news, careers, contact; legal.
- **Flows:** browse → filter → detail → "Book" or "Call" → Account sign-in → Portal booking.
- **APIs:** `/discovery/*` (served, extended F1–F5); public content (new, F7); contact form (served).
- **To build:** see [Web v1.0 plan](WEB_V1_PLAN.md) F6–F12.

### 3.2 Account (`/account`) — identity and security

- **Users:** every signed-in person.
- **Areas:** register, login, verify email/phone/OTP, forgot and reset password; onboarding (account type → patient, professional, organization); profile; security (password, MFA, authenticator, backup codes, devices, sessions, activity, recovery); memberships, invitations, organizations, participation; connected apps; notifications and preferences; privacy (data requests); verification status.
- **Flows:**
  1. Register → verify email → choose account type → onboarding form → welcome → go to Portal or Provider.
  2. Sign in → (MFA if on) → return to the page that asked.
  3. Invitation → accept → membership in an organization workspace.
  4. Data request: export or delete account → staff handles (statuses: submitted → in progress → done or refused).
- **APIs:** auth, MFA, sessions, onboarding, identity, privacy — served (wave 1).
- **To build:** connect remaining pages; return-to-page after sign-in; phone OTP provider (owner decision: which SMS service); one end-to-end test per flow.

### 3.3 Portal (`/portal`) — the patient's own space

- **Users:** patients and family members with access.
- **Areas:** dashboard; appointments and bookings; consultations and telemedicine; health (overview, timeline, passport, records, conditions, diagnoses, allergies, medications, prescriptions, immunizations, lab reports, imaging, vitals, procedures, visits, care plans); health tracking (maternal, monitoring, preventive); documents and upload; family (members, add, access, invitations); providers (connected, connect, requests); share links; billing, invoices, payments, orders; messages; notifications; emergency; support; intelligence (off until verified); settings (profile, consent, privacy, access, notifications); find care (healthcare/* mirrors Web while signed in).
- **Flows and statuses:**
  1. **Booking:** pick a free time → confirm → `requested` or `confirmed` (by booking mode) → `checked_in` → `completed`; or `cancelled` / `no_show`; reschedule creates a new time and keeps history.
  2. **Records:** provider writes → patient sees in timeline; patient uploads document → `uploaded` → (AI extraction later) → reviewed.
  3. **Consent:** grant to a provider (scope, period) → `active` → `revoked` or `expired`; every access shows in the access log.
  4. **Family:** invite → `pending` → `accepted` → access level; minors managed by guardian (owner rule needed: age at which access ends).
  5. **Share link:** create (scope, expiry) → `active` → `revoked` or `expired`.
  6. **Payments:** invoice `issued` → `paid` / `refunded` (payment provider is an owner decision; wave 5).
  7. **Emergency:** request → `open` → `assigned` → `closed`; always shows 999.
- **APIs:** waves 1–2 mostly served (patients, records, timeline, consent, appointments, notifications); slots and `/my/appointments` served; family access not yet served; documents served; finance wave 5.
- **To build:** connect booking end to end from Web; timeline and passport; results with trends; message about a result; family access API (wave 1 gap); payments later.

### 3.4 Provider (`/provider`) — work as a doctor or an organization

- **Users:** professionals and organization staff; everything happens inside a workspace (`/w/[workspaceId]`), and roles decide which areas show.
- **Areas:** dashboard; practice (profile, credentials, specialities, schedule); workspace (profile, locations, departments, members, roles, services, resources); appointments (calendar, requests, upcoming, completed, availability); queues; patients (directory, search, registration, connect, requests); clinical (encounters, notes, diagnoses, conditions, allergies, observations, procedures, care plans, referrals, collaboration); prescriptions; diagnostics (orders, specimens, processing, results, reports, laboratory, imaging); telemedicine; care programmes; inpatient (admissions, wards, beds, nursing, theatre, critical care, discharge, transfers); emergency and response (dispatch, fleet, responders); pharmacy; supply; billing and finance; listings, offerings, promotions, reviews; integrations; intelligence; quality, safety, governance, reports, analytics; messages, documents, settings.
- **Flows and statuses:**
  1. **Go public:** profile + credential → verification `submitted` → admin `approved` → profile `published`; places, schedule plan (`draft` → `active` ⇄ `paused` → `ended`), fees, offerings (`draft` → `published` ⇄ `suspended`), packages (`draft` ⇄ `published` → `archived`).
  2. **Day of care:** calendar → confirm requests → patient arrives → check in → queue → encounter `open` → notes, diagnosis, prescription, test order → encounter `closed` → follow-up.
  3. **Lab:** order `placed` → specimen `collected` (or home sample) → `processing` → result `entered` → `verified` → report released to Portal.
  4. **Team:** invite member → role → access only to that workspace.
  5. **Billing:** charge from visit → invoice → payment → refund (wave 5).
- **APIs:** profiles, facilities, departments, schedules, appointments, encounters, prescriptions, diagnostics served; schedule plan read/update/pause/end, slot block/cancel, package archive and profile fields are new ([Web plan section 6](WEB_V1_PLAN.md#6-api-inventory-create-update-publish-status-and-public-reads)).
- **To build, in order:** (1) practice profile and schedule pages so data appears on Web; (2) calendar and requests; (3) encounter → prescription → test order; (4) lab flow; (5) offerings, packages, listings; (6) team; then waves 3–6 areas (inpatient, supply, finance, response).

### 3.5 Admin (`/admin`) — run the platform

- **Users:** platform staff, with admin roles and permissions.
- **Areas:** dashboard; verification of professionals, organizations, providers (pending, verified, rejected); users (identities, participation, verification); catalogues under governance (specialities, professions, services, tests, packages, medications, organization types, countries, diagnostics); content (editorial, banners, featured providers, SEO); operations (appointments, care, diagnostics, telemedicine, marketplace, response, incidents); support (tickets, complaints, disputes, escalations); finance (payments, refunds, settlements, commissions, invoices, transactions); integrations (FHIR, HL7, DICOM, webhooks, failed jobs); security (admin users, roles, permissions, audit logs, data access, login activity); platform (configuration, features, maintenance, system health); analytics and reports; clinical safety; privacy.
- **Flows and statuses:**
  1. **Verification:** queue → open request → check documents and BMDC number → `approved` (profile goes public) or `rejected` with reason → can resubmit.
  2. **Suspend:** organization or professional `active` → `suspended` (reason, audit) → `restored`; listings can be suspended one by one.
  3. **Catalogue:** speciality, test, service `active` ⇄ `inactive`; never deleted once used.
  4. **Content:** article or page `draft` → `published` → `unpublished` / `archived`; job `draft` → `published` → `closed`.
  5. **Support:** ticket `open` → `escalated` → `resolved` → `closed`; contact messages handled.
  6. **Review report:** `reported` → `upheld` (hidden) or `dismissed`.
- **APIs:** verification, organizations, catalogues, content, support, webhooks, audit served; professional suspend, listing suspend, content archive, job publish and close, catalogue fields are new.
- **To build, in order:** verification queues first (nothing is public without them); catalogues; content (so Web news, help and careers have data); support; then finance, integrations, analytics with their waves.

## 4. Phases

| Phase                     | Goal                                         | Apps touched                                                                                 | Done when                                                                  |
| ------------------------- | -------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------- |
| 1 Public directory        | A visitor finds real, verified care          | Web, Provider (profile, places, plans, offerings), Admin (verification, catalogues, content) | Web F1–F12 done; a new doctor can go from registration to a public profile |
| 2 Booking                 | A patient books and the doctor sees it       | Web → Account → Portal, Provider calendar                                                    | Booking journey passes end to end in Playwright                            |
| 3 Visit and records       | The visit leaves records the patient can see | Provider clinical, prescriptions, diagnostics; Portal health                                 | Encounter → prescription → result appears in Portal timeline               |
| 4 Sharing and family      | The patient controls who sees what           | Portal consent, family, share; Provider patient access                                       | Access refused without consent; access log shows every read                |
| 5 Money and supply        | Pay, refund, stock                           | Portal billing, Provider finance, pharmacy, supply; Admin finance                            | Waves 5 modules done; payment provider chosen                              |
| 6 Response and operations | Emergency, inpatient, governance, analytics  | Provider response, inpatient; Admin operations, governance                                   | Wave 6 modules done                                                        |
| 7 Intelligence            | AI help with clinician review                | Portal and Provider intelligence                                                             | Workflow and model verified; owner turns it on                             |

Each phase still builds backend and packages first, then pages, as DO-01 requires.

## 5. Testing across the ecosystem

| Level    | What                                                                                          | Where                                  |
| -------- | --------------------------------------------------------------------------------------------- | -------------------------------------- |
| Backend  | Each module: allowed, refused (403), wrong state (409/422), hidden data, exact response shape | `services/api/tests/Feature`           |
| Contract | Route ↔ client parity; contract types compile                                                 | `RouteClientParityTest`, `tsc`         |
| App      | Units and components per feature                                                              | `apps/<app>/tests`                     |
| Journey  | One Playwright test per phase journey, across apps on one origin                              | `tests/e2e`                            |
| Security | Direct-origin calls without a session are refused; no caller identity headers trusted         | `tests/security`                       |
| Browser  | Desktop and mobile, light and dark, keyboard                                                  | Built-in browser, screenshots to owner |

Journey tests to add: doctor goes public (Provider + Admin + Web); patient books (Web + Account + Portal + Provider); visit to result (Provider + Portal); consent refusal (Provider refused, Portal grants, Provider allowed); family member access limits.

## 6. Decisions the owner still needs to make

| #   | Decision                                                                                                   | Needed for                                    |
| --- | ---------------------------------------------------------------------------------------------------------- | --------------------------------------------- |
| D1  | SMS service for phone OTP and reminders (and its cost)                                                     | Account phone verification, booking reminders |
| D2  | Payment provider (for example bKash, Nagad, SSLCommerz) and when payment is taken (at booking or at visit) | Phase 5, paid bookings                        |
| D3  | Family access rules: who counts as a guardian, age when guardian access ends, what is hidden from family   | Portal family                                 |
| D4  | Booking mode per plan: instant confirm or doctor approval                                                  | Booking statuses                              |
| D5  | Cancellation window and no-show rule                                                                       | Booking                                       |
| D6  | Home sample areas and who sets them (lab or admin)                                                         | Tests, packages                               |
| D7  | When reviews open and who moderates                                                                        | Reviews (later)                               |
| D8  | Whether results are released to the patient at once or after the doctor reviews                            | Lab flow, Portal results                      |

## 7. Next steps

1. Owner approves this plan, the [Web plan](WEB_V1_PLAN.md) and its API list.
2. Finish Web phase 1 backend: F6 specialities, F7 public content, F8 provider and admin fields and actions.
3. Build Admin verification and catalogue pages, and Provider practice and schedule pages, so real (synthetic) data reaches Web.
4. Redesign and connect the 30 Web pages.
5. Move to phase 2 (booking) with the owner's answers to D1, D4 and D5.

Sources: [Zocdoc for providers](https://www.zocdoc.com/business/), [Zocdoc appointments help](https://www.zocdoc.com/provider-help/en/articles/9236292-manage-appointments-on-zocdoc), [Practo Ray](https://www.practo.com/for-doctors/ray), [MyChart features](https://www.mychart.org/features), [UH MyChart FAQ](https://www.uhhospitals.org/myuhcare/faqs/viewing-my-health-information-faq), [ABDM building blocks](https://abdm.gov.in:8081/uploads/ABDM_Building_Blocks_v8_3_External_Version_eabbc5c0f3_4_a96f40c645.pdf), [ABDM HIP/HIU guidelines](https://abdm.gov.in:8081/uploads/HIP_HIU_Guidelines_f85df336ec.pdf), [TBS on DocTime](https://www.tbsnews.net/feature/panorama/mission-digitise-your-affordable-healthcare-journey-229975), [Praava on MIT Solve](https://solve.mit.edu/solutions/11245), [Financial Express on BD health startups](https://thefinancialexpress.com.bd/special-issues/bangladesh-startups-plug-healthcare-gaps-to-deliver).
