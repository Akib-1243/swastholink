# Feature workflow

How to build one SwasthoLink feature from documents to a tested page. Agree on the API contract before writing code. The APIs and packages of all modules are built first; the pages follow.

```text
Feature -> Slice -> Docs -> Plan -> Contract -> Backend module -> Packages -> Frontend -> Full-flow test -> Docs update -> Merge
```

A feature is done only when a real user can use it from the page to the database, and a user without access is refused.

The public Web app follows this workflow through its own [Web v1.0 plan](WEB_V1_PLAN.md), which lists its features, flows and test cases. The five apps together are planned in the [Ecosystem v1.0 plan](ECOSYSTEM_V1_PLAN.md).

## Before the first feature: make CI pass

Start from a branch where every CI job passes. If CI is already failing, nobody can tell whether new work broke something. Fix the cause; do not skip or delete the test. If `main` starts failing later, fix that before starting another slice.

## Backend-first order

Decided by the project owner on 2026-12-16 ([DO-01](../architecture/ARCHITECTURE_DECISIONS.md#delivery-order-decision)): build the API and packages of every module first, in this order, then the pages. The numbers are those of the [feature tracker](FEATURE_TRACKER.md#all-features-by-number), which has each module's name, status and needs.

| Wave | Scope                                              | API | Modules, in order, by tracker number                                                                                                                                             |
| ---- | -------------------------------------------------- | --- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1    | Identity, network, and privacy                     | 186 | 0.2, 0.1, 0.3, 0.4, 0.5, 0.6, 0.7, 0.8, 0.9, 10–15, 1.1, 21–31, 4.1, 5.1, 20, 4.2, 16–19                                                                                         |
| 2    | Clinical records and care                          | 322 | 39, 44, 8.1, 9.1, 113–116, 2.1, 2.2, 2.3, 7.1, 45–52, 2.4, 40, 57–63, 6.1, 6.2, 7.2, 70, 72–76, 71, 77–80, 82–84, 7.3, 81, 64–66, 157, 159–161, 67–69, 1.2, 3.1, 3.2, 5.2, 53–56 |
| 3    | Facility operations, content, and access           | 159 | 85–102, 32–38, 41–43, 148                                                                                                                                                        |
| 4    | Partner exchange and Laravel intelligence controls | 80  | 117, 103–112, 118–127                                                                                                                                                            |
| 5    | Finance, supply, and paid marketplace              | 183 | 128, 129, 131, 130, 132, 134, 133, 135–147, 158, 162–169, 149–156                                                                                                                |
| 6    | Response, governance, and analytics                | 125 | 170–175, 177, 176, 178–196                                                                                                                                                       |

A module that already serves every operation is only checked against the rules below, not built again.

For each module, follow steps 2 to 7 and 10 of this workflow. The module is finished when its backend tests, its types and client calls and its docs are finished; the tracker then says "API only". A feature is still Done only when its pages work too.

- **One module at a time, one pull request each.** Two small modules that need each other may share one.
- **Every wave ends with a real page.** Connect at least one page to the new API and check it in a browser before the next wave, so a wrong contract is found early.
- **The count grows.** Many modules have no operation to change a status. The owner decided to add them wave by wave. Settle that in the module's contract; see [open gaps](../verification/OPEN_GAPS.md#operations-missing-from-the-registry).
- **Work of other team members goes on.** Pages that are already assigned may be built. Document management (9.1) belongs to [#53](https://github.com/sihab-hasan/swastholink/issues/53); agree with its owner first.
- **Missing rules still stop the work.** Ask for the family, clinical, finance or access rule before writing that contract.

## 1. Choose the feature

For backend work, take the next module from the [backend-first order](#backend-first-order). For page work, take the next feature from this list whose API is served. The stages in the [roadmap](DEVELOPMENT_ROADMAP.md) still describe the complete product; this list is the order inside the patient and provider work.

Paths below are inside `apps/portal/src/app/(patient)/` and `services/api/app/Modules/`. "Served" was checked against `php artisan route:list` on 2026-12-16. Served means the route exists, not that the feature is complete.

| #   | Feature                                       | Backend modules                                                                                        | Operations (SL-API)                     | Served                                         | Main portal pages                                                                              |
| --- | --------------------------------------------- | ------------------------------------------------------------------------------------------------------ | --------------------------------------- | ---------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| 1   | Patient profile                               | `HealthcareNetwork/Patients`, `PersonalHealth/HealthProfiles`                                          | 055–058, 777, 111                       | Yes                                            | `settings/profile`, `health/overview`                                                          |
| 2   | Records, diagnoses, allergies and lab results | `Clinical/PatientRecords`, `Clinical/Diagnoses`, `Clinical/Allergies`, `Diagnostics/DiagnosticResults` | 126–129, 139–142, 147–150, 254–257      | Yes                                            | `health/records`, `health/diagnoses`, `health/allergies`, `health/lab-reports`                 |
| 3   | Timeline and health passport                  | `PersonalHealth/HealthTimeline`, `PersonalHealth/HealthPassport`                                       | 112, 114–115                            | Yes                                            | `health/timeline`, `health/passport`                                                           |
| 4   | Consent and sharing                           | `Privacy/ConsentManagement`, `Privacy/RecordSharing`                                                   | 602–606, 611–615                        | Yes                                            | `settings/consent`, `share/[token]` (in the `(sharing)` route group)                           |
| 5   | Family access                                 | `HealthcareNetwork/PatientRelationships`, `PersonalHealth/FamilyHealth`                                | 059–062, 122–125                        | No                                             | `family/members`, `family/add`, `family/access` (SL-PG-PORTAL-023 excluded from #46)           |
| 6   | Appointments                                  | `CareDelivery/Scheduling`, `CareDelivery/Appointments`                                                 | 175–185                                 | Yes, for providers only; `slots` is not served | `appointments/*`, plus provider `w/[workspaceId]/appointments/*`                               |
| 7   | Consultation and prescriptions                | `CareDelivery/Consultations`, `Clinical/Encounters`, `MedicationManagement/Prescriptions`              | 186–189, 130–134, 267–271               | Yes                                            | `consultations/*`, `health/prescriptions/*`, plus the provider clinical and prescription pages |
| 8   | Notifications                                 | `SharedServices/Notifications`                                                                         | 704–706                                 | Yes                                            | `notifications`, `settings/notifications`                                                      |
| 9   | AI extraction                                 | `SharedServices/DocumentManagement`, then `services/ai/app/features/extraction`                        | 710–714, then the intelligence registry | No                                             | `documents/*`                                                                                  |

The notification API is served. The notification pages exist but show only a heading.

Split the feature into slices. One slice is one user action that works from the page to the database, such as "view my profile", then "edit my profile". Aim for one to three days and one pull request per slice. While the backend comes first, a backend slice is one module without its pages.

Family access touches consent but is not itself consent. PatientRelationships owns relationship records and their lifecycle and mutations. `FamilyHealth` provides patient-facing family-member/access views and delegates relationship mutations to `PatientRelationships` ([MO-07](../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions)). A relationship does not by itself grant clinical record access; clinical authorization and consent remain independent.

The policy and API contract remain gated on owner approval: child guardian eligibility; adult delegation; age transition, including any applicable legal exceptions; identity and relationship evidence; approval; expiry and revocation; and disputes or conflicting guardians. Do not treat parenthood or family status as proof of legal authority, and do not assume guardian authority automatically ends at age 18. These items are unresolved, not defaults.

For Issue #46, SL-PG-PORTAL-023 (`/portal/family/access`) is excluded; it remains registered outside that issue's scope. Child guardian eligibility and age transition, adult delegation and representative authority, relationship rights and scopes, invitee account requirement, evidence and approval authority, invitation expiry, and accept/decline operation IDs and routes remain PENDING. The #39/#40 dependency disposition is PENDING owner clarification; both issues remain open and are not treated as approved, waived, or complete.

### Issue #47 revocation decision checklist

- **Confirmed architecture boundaries**
  - `PatientRelationships` owns relationship records and their lifecycle and mutations.
  - `FamilyHealth` provides patient-facing family-member/access views and delegates relationship mutations to `PatientRelationships`.
  - A family relationship alone does not grant clinical record access or consent. Clinical authorization and consent remain independently enforced.
- **Pending product/security owner decisions**
  - Who may revoke for an adult or child, and whether a family member may revoke their own access.
  - The exact scopes of family rights and what revoking a relationship ends, including how it relates to separately granted consent.
  - What “since when” means in the access view, and what ended-access history must show. Do not infer a retention period.
- **Legal review required**
  - Review child guardian eligibility, age transition and any applicable legal exceptions before approving policy. Do not assume guardian authority ends automatically at age 18.
  - Parenthood or family status is not proof of legal authority. Evidence requirements remain pending owner/legal approval.
- **API contract decisions awaiting approval**
  - SL-API-062 (`POST /api/v1/patient-relationships/{id}/revoke`) and SL-API-125 (`POST /api/v1/family-members/{id}/revoke`) are documented inventory, not approved or served operations. Decide which path is authoritative and whether a FamilyHealth path delegates to `PatientRelationships`.
  - Approve actor authorization, request/response fields, version and reason requirements, transition behavior, 409 cases, audit event details, and the representation of retained history. Do not treat candidate fields or paths as final.
- **Implementation blocked by dependencies**
  - Wait for the #42 family-access policy approval and #46 family-member implementation. #46 is itself gated on #42 and the unresolved #39/#40 consent dependencies; confirm their disposition with the owner. These issues are currently open.
  - `/portal/family/access` (SL-PG-PORTAL-023) is excluded from #46 and remains in #47 scope; #47 also includes `/portal/family/members/[memberId]` (SL-PG-PORTAL-027).
  - After the gates, finalize the API/schema and PatientRelationships backend first, then FamilyHealth delegation and portal pages, followed by authorization, audit, history, conflict, and full-flow/browser tests.

Two rules apply from feature 1:

- **Access and consent checks are part of every feature.** Feature 4 adds the screens that manage them.
- **AI stays off** until its workflow and model are verified.

## 2. Read the docs

Read only the parts that belong to the feature, in this order:

| Question                           | Document                                                                                                                                                                                        |
| ---------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| What must it do, and for whom?     | [Requirements](../product/PRODUCT_REQUIREMENTS.md), [workflows](../product/USER_WORKFLOWS.md), [business rules](../product/BUSINESS_RULES.md), and the product file in `docs/product/products/` |
| Which module and tables own it?    | `docs/backend/domains/<Domain>.md`, [database schema](../database/DATABASE_SCHEMA.md), `docs/database/data-dictionary.json`                                                                     |
| Which API operations does it need? | [Route registry](../api/ROUTE_REGISTRY.md), [API contracts](../api/API_CONTRACTS.md), [API conventions](../api/API_CONVENTIONS.md)                                                              |
| Which pages does it need?          | `docs/applications/<app>/PAGE_REGISTER.md`, [page contract](../design/PAGE_CONTRACT_STANDARD.md)                                                                                                |
| Who may see or change the data?    | [Authorization](../security/AUTHORIZATION.md), [privacy](../security/SECURITY_PRIVACY.md), and for clinical data [clinical safety](../clinical/CLINICAL_SAFETY.md)                              |
| How should it look and behave?     | [Design system](../design/DESIGN_SYSTEM.md), [UI and UX guidelines](../design/UI_UX_GUIDELINES.md)                                                                                              |

If two documents disagree, or a business or clinical rule is missing, ask before coding. Do not guess it.

## 3. Check what already exists

Many files are prepared but not built. Open the file before you count it as working.

```bash
# Routes that really exist (run in services/api)
php artisan route:list --path=api/v1/diagnoses

# Backend files that contain only a plan (run from the repository root)
git grep -l "PLANNED:" -- services/api/app/Modules/Clinical

# Pages that show nothing
git grep -l "return null" -- "apps/portal/src/app/**/page.tsx"
```

Finish the existing file instead of creating a second one. Keep planned files and give each one its real job.

## 4. Write a short plan

Write the plan in the task or pull request description, not in a new docs folder. Write one plan per slice and fill in every line before coding:

```text
Feature and slice:
Who uses it, and what they can do when it is finished:
Not included this time:

Docs read:
Requirement and business rule IDs:
Pages (SL-PG):
API operations (SL-API):
Tables (SL-DB) and migrations:

Access: who is allowed, who is refused, is consent needed:
States and changes allowed (for example requested -> confirmed -> cancelled):

Already working:
Files to finish or add:
  Backend:
  Packages:
  Frontend:
  Tests:
Open questions:
```

If the plan needs more than one pull request, the slice is too big. Split it again by user action.

## 5. Agree on the contract

Decide these before writing backend or frontend code:

- Method and path, from the [route registry](../api/ROUTE_REGISTRY.md). Do not invent an endpoint; change the registry first if one is missing.
- Request fields, with type, required or optional, and limits.
- Response fields. Leave out anything this page or user does not need.
- Every error the page must handle: 401, 403, 404, 409, 422 and 429.
- Permission code and consent rule.

If the operation is already served, its real response is the starting contract. Check it instead of designing a new one.

Put the types and request schemas in `packages/contracts` now, following the [API conventions](../api/API_CONVENTIONS.md). After that, two people can build the backend and the page at the same time. If the contract must change, change it in `packages/contracts` first and tell the other person.

## 6. Build the backend module

Work in `services/api/app/Modules/<Domain>/<Module>/`. Do not create `app/Features`. The [development guide](DEVELOPMENT_GUIDE.md#module-example) explains what each file does.

| Step | What to do                                                        | Where                                                            |
| ---- | ----------------------------------------------------------------- | ---------------------------------------------------------------- |
| 1    | Migration with foreign keys, constraints and indexes              | `services/api/database/migrations/`                              |
| 2    | Model                                                             | `Models/`                                                        |
| 3    | Permission code, if a new one is needed                           | `services/api/database/seeders/PermissionSeeder.php`             |
| 4    | Access rule, including workspace, patient and consent scope       | `Policies/`, or the shared check the module already uses         |
| 5    | Input rules                                                       | `Requests/`                                                      |
| 6    | Business rules in a transaction, with an audit entry              | `Services/` or `Actions/`; list and filter queries in `Queries/` |
| 7    | Response fields, chosen one by one                                | `Resources/`                                                     |
| 8    | Controller that only connects the steps above                     | `Controllers/`                                                   |
| 9    | Route with the existing middleware                                | `services/api/routes/modules/<domain>.php`                       |
| 10   | Tests: success, invalid input, signed out, wrong user, no consent | `services/api/tests/Feature/<Area>/`                             |

Look at a working neighbour first. Clinical entries share `Clinical/PatientRecords/Controllers/ClinicalEntryController.php`, so `Diagnoses` needs only a small controller.

Rules:

- Protect writes with the route middleware described in the [development guide](DEVELOPMENT_GUIDE.md#write-routes), and record an audit entry for sensitive actions.
- Create test data with a factory in `services/api/database/factories/`. Add the missing factory with the slice that needs it; patients, diagnoses and allergies have none yet.
- Take the user and workspace from the session. Never trust an ID or role sent by the browser without checking it.
- Clinical records are corrected with an amendment, never silently overwritten or deleted.
- Put a new route and its row in the "Served operations" table of [API contracts](../api/API_CONTRACTS.md) in the same change. A test compares them.

## 7. Connect the packages

| Order | Package                | What to add                                                                     |
| ----- | ---------------------- | ------------------------------------------------------------------------------- |
| 1     | `packages/contracts`   | Check that the agreed types and schemas from section 5 match the finished API   |
| 2     | `packages/api-client`  | The call in `src/endpoints/<domain>/<module>.ts`                                |
| 3     | `packages/permissions` | The same permission code as the backend, in `src/capabilities/<domain>.ts`      |
| 4     | `packages/ui`          | Only a component that more than one feature needs; no health logic or API calls |

`packages/auth` already handles sessions. Change it only when the feature changes sign-in or sessions.

Some client files call routes that Laravel does not serve yet. Check the route before using the call.

## 8. Build the frontend

Work in `apps/<app>/src/`. The [development guide](DEVELOPMENT_GUIDE.md#feature-template) has the folder template and the rules that tests enforce.

| Order | What to add                                                      | Where                                                 |
| ----- | ---------------------------------------------------------------- | ----------------------------------------------------- |
| 1     | Requests that call `packages/api-client`                         | `features/<feature>/api/`                             |
| 2     | Zod checks and view types, only if needed                        | `features/<feature>/schemas/`, `types/` (plain `.ts`) |
| 3     | React Query hooks that call those requests                       | `features/<feature>/hooks/`                           |
| 4     | Components that use the hooks, never `api/`                      | `features/<feature>/components/`                      |
| 5     | Public exports                                                   | `features/<feature>/index.ts`                         |
| 6     | The existing page: check access, then show the feature component | `app/**/page.tsx`                                     |
| 7     | Tests                                                            | `apps/<app>/tests/`                                   |

Copy `apps/account/src/features/memberships` for a screen with client requests. `apps/portal/src/features/consultations` shows a server component; its API route is not served yet, so copy the structure, not the claim that it works.

Every page needs these states: loading, data, empty, error with a way to retry, and no access. Forms also need field errors, a waiting state that stops a second submit, and a success message. Check the page on a phone-sized screen and with the keyboard.

Keep pages as server components. Never show invented data, such as a fake doctor, rating or free slot.

## 9. Test the full flow

Run the checks for what you changed:

```bash
pnpm lint
pnpm typecheck
pnpm test
pnpm contracts:check
pnpm test:api
pnpm build
```

Run Pint after changing PHP, from `services/api`:

```bash
vendor/bin/pint --dirty
```

Then open the app with synthetic data and check four things by hand:

1. The right user can finish the task, and the data is still there after a refresh.
2. Another patient, another workspace and a signed-out user are refused.
3. After consent is removed, the next request is refused.
4. A failed request shows a clear message and loses no typed data.

If a check already failed before your change, say so in the pull request. Do not hide it or skip the test.

## 10. Update the docs and merge

- Update the served operations table, the changed page or table document, and [implementation status](../verification/IMPLEMENTATION_STATUS.md) with real results only.
- Update the [feature tracker](FEATURE_TRACKER.md).
- Update the "Served" column in section 1 when it changes.
- Update `module-plan.json` in each backend module you changed. See [module plan files](DEVELOPMENT_GUIDE.md#module-plan-files).
- The project owner commits the work and opens one small pull request for the slice; agents only draft the text. Fill in the template: what changed, checks run, risks and how to undo it.
- Merge only when CI passes and another person has reviewed it. Sign-in, permission, consent and health-data changes need an especially careful review.

## Working as a team

- One person owns a slice from start to finish, even when someone helps with part of it.
- Each person has one open slice at a time.
- Use short-lived branches named after the slice, such as `feat/patient-profile-view`. A person creates them, never an agent.
- Do not push directly to `main`.

## Done checklist

- [ ] The plan lists its pages, operations, tables and access rules, and the contract was agreed before coding.
- [ ] Every file this slice needs is finished; none of them contains only `PLANNED:`.
- [ ] Backend tests cover both allowed and refused users.
- [ ] Contract, client and permission codes match the backend.
- [ ] Pages use real API data and have all their states.
- [ ] The full flow was tried in a browser with synthetic data.
- [ ] CI passes and another person has reviewed the pull request.
- [ ] `module-plan.json` shows the real status and files of each changed module.
- [ ] Docs match the code, and any failed or skipped check is written down.

The feature is done when all its slices are done. A backend module skips the page line and the browser line, and is marked "API only", not Done.
