# Remaining gaps — no production claim

## AKIB and develop integration

Laravel registers 718 of 1058 active business operations, leaving 340. Of 213 modules with active operations, 92 still have unserved operations. This is a route registration count, recounted on the reconciled Phase 0 branch. End-to-end, PostgreSQL and hosted release checks remain open. The integration preserves develop migration history. AKIB-only databases require a disposable rebuild.

| Gap                               | Required completion                                                                                                                             |
| --------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| 465 page records                  | Exact field, validation, state transition, permission and approved API bindings; candidate matches are not bindings.                            |
| 1058 Laravel and 18 AI operations | Approve concrete request/response schemas, statuses, authorization and examples. Inventory OpenAPI deliberately has no release success schemas. |
| 277 registered tables               | Reconcile actual migrations, constraints, FK, indexes, state enums and precision; execute and test migrations in isolated DB.                   |
| 215 modules                       | Confirm domain ownership, actual code, integration and tests.                                                                                   |
| 12 products                       | Finalize commercial, workflow, clinical and partner policies.                                                                                   |
| Infrastructure                    | Approve vendor terms, architecture changes, budgets and actual hosting configuration.                                                           |
| Compliance                        | Qualified legal and clinical review; no verified compliance.                                                                                    |
| Historical structure              | Reconcile candidate paths against actual repository; no source code supplied.                                                                   |

Page records with nonempty literal read suggestions: 200/465. Explicit endpoint strings matched in integration prose: 2/465 (text matches only). All 465 require binding review, including pages that may be static. No fabricated field-level completion.

## Operations missing from the registry

Found on 2026-12-16 by comparing the operation registry with the data dictionary. The owner approved the missing operations on 2026-12-17 ([DO-03](../architecture/ARCHITECTURE_DECISIONS.md#delivery-order-decision)), and they are now in the registry as SL-API-838 to 1069. Most change a status; the others fill a table that nothing could fill.

They are planned, not built. Remove one, or add another, when the contract of its module shows it. These modules still only read their table, because another module or a job writes it: `Platform/Audit`, `Interoperability/DataTransformation` and `Intelligence/AIUsage`.

### Found while building the platform, network and privacy setup

- `Locations`, `MasterData` and `DataRetention` have a create operation in the registry, but it is not built, so their lists start empty.
- Only `catalog.manage` can read master data, so ordinary forms cannot list districts yet.
- A data request can be sent, but the operations that let staff answer it are not built. The 30-day limit needs legal approval.
- The account page `invitations` needs the operation that lists the invitations a person received; it is registered, not built.
- No one decided which workspace settings exist. `time_zone` and `week_starts_on` are the only two accepted.

## Patient portal verification still open

Hosted browser journeys, synthetic browser persistence, PostgreSQL parity, independent security review, deployed AI qualification and release rehearsal remain open. See [implementation status](IMPLEMENTATION_STATUS.md).

## Family relationship invitations, invite-only slice

The invite-only slice of issue #42 is implemented and served: SL-API-843
(`POST /api/v1/patient-relationships/{id}/accept`) and SL-API-844
(`POST /api/v1/patient-relationships/{id}/decline`). The contract, the owner's
decisions and the migration plan are in
[contract drafts](CONTRACT_DRAFTS.md#3-family-access-issue-42-invite-only-slice),
and the implementation is in
[implementation status](IMPLEMENTATION_STATUS.md#family-relationship-invitations-19-december-2026).

What remains open on this slice:

| Gap | Required completion |
| --- | ------------------- |
| Invitee discovery | There is no route that lists the invitations addressed to the signed-in account, and no notification is sent. Until one exists, a real invitee cannot learn the invitation id, so the journey cannot be exercised end to end by a person. It is a new registered operation, so the registry changes first and the owner approves it. The nearest precedent is `GET /api/v1/memberships/invitations/received` |
| Naming an invitee | `delegateUserId` takes the raw integer id of an existing account. No route resolves an email address to an account for a patient: `GET /api/v1/identity/people/{id}` needs an id and the account administration routes need the platform admin role. So the patient cannot name an invitee by email either. This was confirmed by running the browser journey, which had to obtain the id from the registration response. A way to name an invitee belongs with the discovery decision |
| Expiry approval | Seven days is the proposed product default for synthetic verification. Production use needs the owner's approval |
| Retention | The retention period for invitations and their decision history is pending the owner. No automated deletion was added, so nothing is destroyed before a period is set |
| Browser verification | The slice is verified by feature tests only. No hosted browser journey has been run for it |
| PostgreSQL parity | The suite passed on a disposable PostgreSQL 16 container. Parity against the hosted database is still open |

Out of scope for this slice and still open on issue #42: accountless
invitations, staff approval, guardianship, age transitions, legal exceptions and
representative authority. The family member as caregiver question also stays
open.

## Upstream baseline failures now fixed

The two upstream baseline failures are fixed and the workspace suite is green. The Account privacy page test asserted an older privacy contract family that the server never served: `counts` on an access grant, `expectedVersion` on a preference change, `note` on a data-subject request, and the older retention shape. The server serves `meta.total`, `version`, `details`, and `RetentionRule` with `recordKind` and `jurisdiction`. The test now asserts the contract the server actually serves. The Admin governance test failed at import because the governance barrel exports a server-only catalog list next to the client governance component; the test now mocks `server-only`, the pattern the Portal and Provider suites already use.

Neither change relaxes a privacy or access check. The Laravel side is unchanged: a patient still reads only their own access grants, preferences and requests, and a patient is still refused the staff retention rules.

The Admin and Account suites carry pre-existing `todo` placeholders for workflows that are not implemented yet. They are placeholders rather than failures, and they are not counted as coverage.

## PostgreSQL-only failures now fixed

CI run `50227470895` failed the Laravel job with 41 failures that the local SQLite run could not show, and failed the Frontend job on the extension SDK regression test. Both were reproduced and fixed against a disposable `postgres:16-alpine` container matching the CI service image.

Seven constraint violations sat behind the 41 failures. Five were fixture defects: a test that wrote a row directly left out a column the controller always writes, and the direct write then broke the rule the controller upholds. Two were production defects, where a served endpoint always failed on PostgreSQL and never on SQLite: the discharge type vocabulary in the database did not match the one the discharge endpoint writes, and the admit transition never recorded the stay that the admission rule requires. A third production defect sat behind the cancellation failure: a cancelled stay recorded a discharge time for a patient who never left.

The Frontend failure was an allowlist drift. The patient client exposes three photo methods for three registered photo operations, and the approved-cases list had not been extended with them.

The full Laravel suite now passes on PostgreSQL 16 and on SQLite with the same 2,158 tests, 11,767 assertions and 39 skips, and the workspace test, lint, typecheck and build all pass. The full evidence is in [implementation status](IMPLEMENTATION_STATUS.md#postgresql-parity-19-december-2026).

What this does not establish: parity against the hosted PostgreSQL database rather than a disposable container, hosted browser behaviour, deployment, rollback rehearsal, and independent security review. The CI result on the pushed branch is the next gate.

## Contract drafts awaiting owner review

Two backend slices are drafted and waiting for the owner, in
[contract drafts](CONTRACT_DRAFTS.md).

Scheduling, `GET /api/v1/schedules/{id}/slots` (SL-API-185), stays pending.
The registered nested path is kept and the contract is drafted, but the draft
first records a disagreement between the registry and the schema. The registry
names four tables for the Scheduling module, `schedules`, `schedule_slots`,
`schedule_rules` and `schedule_exceptions`. Only `schedules` exists. Checked
against a disposable PostgreSQL 16 database migrated from the repository's own
migrations, there is no `schedule_slots`, no `schedule_rules` and no
`schedule_exceptions` table, and the `Schedule` model and the
`TimeSlotController` are `PLANNED:` stubs. Each `schedules` row is itself one
bookable slot. The draft therefore sets out three models and asks the owner to
choose, because the parent schedule, the weekly rules and the exceptions the
owner asked to have defined are a business decision and not a description of
what is built.

The next backend slice with an approved contract is
`POST /api/v1/finance/payments/provider-events` (SL-API-961). It is
`OWNER_APPROVED`, its table and both its models already exist, it needs no new
permission code and no new table, and the repository already carries a skipped
scaffold test named `PaymentWebhookReplayTest` that names the behaviour. The
provider authentication rule, the replay rule and the ordering rule are
finance decisions that need the owner, and the replay rule needs a column or a
unique index the table does not have yet.

## Registry coverage

342 active operations and 93 modules are not fully served. If full registry parity stays a requirement, this is the remaining build scope. The temporary counting helper `services/api/tools/count-served-operations.php` reports the figure and is a candidate for either promotion to a maintained operational tool or removal.
