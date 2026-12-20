# Contract drafts awaiting owner review, 19 December 2026

Two backend slices are drafted here for owner review. Neither is implemented.
Each draft states what the code actually does today, what the registry records,
the decisions that are still open, and a filled plan ready to code once the
owner answers the open questions.

Section 3 records the family-access contract the owner approved on
19 December 2026 for issue #42. That slice is implemented and verified; the
rest of this document is still a draft.

Nothing in this document is a decision. Where the answer is not visible in the
code, the code, the schema or the registry, the question is left open rather
than guessed.

## 1. Scheduling slots, SL-API-185

**Status:** `PENDING_CONTRACT_REVIEW`. Registered path kept: `GET /api/v1/schedules/{id}/slots`. Left pending.

### 1.1 What the code actually does

The registry records four tables for the Scheduling module: `schedules`,
`schedule_slots`, `schedule_rules` and `schedule_exceptions`. Only one of them
exists. Checked against a disposable PostgreSQL 16 database migrated from the
repository's own migrations, the public schema holds one scheduling table:

```
schedules
  id                uuid primary key
  workspace_id      uuid not null references workspaces
  professional_id   uuid not null references professionals
  version           integer not null default 1
  created_at        timestamp
  updated_at        timestamp
  starts_at         timestamp not null
  available         boolean not null default true
  unique (professional_id, starts_at)
  referenced by appointments.schedule_id
```

There is no `schedule_slots`, no `schedule_rules` and no `schedule_exceptions`
table anywhere in the schema. The `Schedule` model and the `TimeSlotController`
are `PLANNED:` stubs with no executable implementation.

So the premise behind the requested definition does not hold in the built
system. There is no parent schedule with weekly rules and exceptions that
produce slots. Each `schedules` row **is** one bookable slot, with its own
`starts_at` and its own `available` flag. A schedule is created one slot at a
time by `POST /api/v1/schedules`, which takes a single `startsAt` and requires
it to fall on a half hour with no seconds. The uniqueness rule
`(professional_id, starts_at)` stops the same professional having two slots at
the same instant.

The registry's `persistence_candidate` names four tables for SL-API-181 to
SL-API-185. That field is a candidate, not a built schema, and it disagrees
with what the migration created. It should be corrected to `schedules` before
the contract is agreed, so the registry stops implying a rule-and-exception
model that no migration implements.

### 1.2 The parent schedule, the rules and the exceptions

The owner asked for the parent schedule, for the way weekly rules and
exceptions produce slots, and for the way booking and rescheduling reference
them. Each of the three has a different answer depending on which model the
owner wants, and the choice is a business decision, not a technical one.

**Model A, keep what is built.** A schedule is a slot. The route
`GET /api/v1/schedules/{id}/slots` returns the slot named by `{id}`. There is
no parent, no rules and no exceptions, so nothing produces slots and booking
references a slot directly.

**Model B, add the parent.** A new `schedule_templates` table holds a
recurring pattern (weekly rule plus exceptions), and `schedules` rows become
materialised instances of it. The route returns the instances of one template.
This needs a new table, a rule format, an exception format, a materialisation
rule (how far ahead, when regenerated, who may override), and a decision on
whether a slot's `starts_at` is copied or derived.

**Model C, read the slots of a schedule.** A schedule becomes a container with
its own slots in a new `schedule_slots` table, keeping the rules and
exceptions as planned. This needs the same new tables as Model B, and a
migration for the rows already in `schedules`.

This draft assumes Model A is what the owner wants, because it is what the
schema, the service, the routes and the existing tests already do, and it
changes no behaviour that works today. The owner may decide otherwise, and the
cost of Model B or C is then a new pair of migrations, a materialisation job
and a rewrite of `ScheduleService`.

### 1.3 Who may read the slots

The served routes already carry the access rule, and the slots route must
carry the same one.

| Rule                                       | Detail                                                                                                                                                                                                                      |
| ------------------------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Authentication                             | `auth:web`, `account.active`, `throttle:api`, `transactional`, the same middleware group as `/api/v1/schedules`                                                                                                             |
| Scope                                      | The acting professional's own rows, inside the workspace named by `workspaceId`. `ProviderCare::owned()` filters on both `workspace_id` and `professional_id` and aborts with 403 when the actor has no professional record |
| Workspace check                            | `ProviderCare` aborts with 403 when the named workspace is not one the actor works in                                                                                                                                       |
| Another professional in the same workspace | 404. The read is scoped to the acting professional's own slots, so a colleague's slot is not found                                                                                                                          |
| Another workspace                          | 404. The route does not confirm that the record exists                                                                                                                                                                      |
| Signed out                                 | 401                                                                                                                                                                                                                         |
| Patient access                             | Not granted. A patient reads a provider's slots through the booking path, not by reading the provider's schedule                                                                                                            |

`workspaceId` is a query parameter on the reads, not a body field, because
`ProviderCare` reads it from the request before the controller runs. The
existing provider test shows the shape: `GET /api/v1/schedules/{id}?workspaceId=…`.

A patient who books an appointment is a patient of that workspace, and the
appointment is booked against a slot the patient never sees directly. No
change to that boundary is needed or proposed.

### 1.4 How booking and rescheduling reference the slots

This is already implemented and must not change.

| Operation  | How the slot is referenced                                                                                                                                                                                                                                                                    |
| ---------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Book       | `POST /api/v1/appointments` takes `patientId` and `scheduleId`. `ScheduleService::reserve()` locks the patient, locks the slot, refuses a slot that is unavailable or in the past, refuses a second appointment for the same patient at the same `starts_at`, then marks the slot unavailable |
| Reschedule | `POST /api/v1/appointments/{id}/reschedule` takes `scheduleId` for the new slot. The new slot is reserved first, the appointment moves to it, and the old slot is released and made available again                                                                                           |
| Cancel     | `POST /api/v1/appointments/{id}/cancel` releases the slot and makes it available again                                                                                                                                                                                                        |

The consequence for the slots route is that a slot is a **bookable
occurrence**, and `available` is its bookability flag. A slot that has been
booked has `available = false`, and a slot that the provider closed by hand
also has `available = false`. The two reasons are not distinguished in the
schema.

### 1.5 The `booked` field

The owner asked that `booked` stay out of the draft unless a workflow needs
it. No workflow needs it, so it stays out of the new contract.

One thing has to be said plainly, because it affects the choice. The existing
`GET /api/v1/schedules/{id}` route **already returns `booked`**. The existing
provider test asserts it: after an appointment is booked against a slot,
`GET /api/v1/schedules/{id}` answers with `booked` true. The field comes from
the same `ScheduleService::listing()` the list route uses, and
`ProviderCare::present()` turns it into a boolean, so it reads as "this slot
has an appointment against it".

So the choice is not "add a field" but "do not carry a field across to a new
route". The reasons to leave it out of the slots contract:

- It answers "how many appointments point at this slot", which for a single
  slot is always 0 or 1. A count that can only be 0 or 1 invites the reader
  to treat it as a capacity signal, which it is not. The slot's own
  `available` flag is the bookability signal.
- The workflow that would want it is a patient picking between slots where the
  provider offers capacity greater than one. That workflow does not exist: a
  slot is a single occurrence with a boolean, and the schema cannot express a
  capacity above one. If the owner later wants a capacity, that is a schema
  change to `schedules`, and the `booked` count becomes meaningful at the
  same time.

If the owner would rather the new route look exactly like the route it sits
beside, keeping `booked` is a one-line change, and it is recorded as an open
option in the questions below rather than a recommendation.

### 1.6 The route and the response

| Decision                 | Value                                                                                                        | Source                                                                                                  |
| ------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------- |
| Method and path          | `GET /api/v1/schedules/{id}/slots`                                                                           | The registered path, kept as the owner asked                                                            |
| `{id}` identifies        | One `schedules` row, that is one slot                                                                        | `schedules` is the only table; `appointments.schedule_id` points at it                                  |
| Body                     | None                                                                                                         | Read                                                                                                    |
| Query parameters         | None beyond the middleware's `workspaceId`                                                                   | A single record needs no filter. `ProviderCare` requires `workspaceId` on every call                    |
| Response                 | The slot, as the existing schedule resource shapes it                                                        | `ProviderCare::present()` already produces `id`, `version`, `status`, `startsAt`, `available`, `booked` |
| `booked` in the response | Not included, unless the owner prefers parity with the route beside it                                       | Section 1.5                                                                                             |
| Pagination               | None. One record                                                                                             | A single record is not a page                                                                           |
| Errors                   | 401 signed out, 403 no workspace access or no professional record, 404 schedule not found or not the actor's | `ProviderCare` and `owned()`                                                                            |

The response fields are `id`, `version`, `startsAt` and `available`. `status`
does not exist on a schedule row, and `booked` is excluded by section 1.5
unless the owner asks for parity.

### 1.7 The filled plan, to code once the owner answers

| Step | What to do                                                                                                                                                           | Where                                                                                                                            |
| ---- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| 1    | Correct the registry's `persistence_candidate` for SL-API-181 to 185 from four tables to `schedules`                                                                 | `docs/api/registry/business-operations.json`                                                                                     |
| 2    | Correct the same field in the contract table                                                                                                                         | `docs/api/API_CONTRACTS.md`                                                                                                      |
| 3    | Add `slots(string $id): JsonResponse` to the schedule controller, reading the one row through `ProviderCare::owned('schedules')` and returning the present fields    | `services/api/app/Modules/CareDelivery/Scheduling/Controllers/ScheduleController.php`                                            |
| 4    | Register the route with the same middleware as the other schedule routes                                                                                             | `services/api/routes/modules/care-delivery.php`                                                                                  |
| 5    | Add the row to the served operations table                                                                                                                           | `docs/api/API_CONTRACTS.md`                                                                                                      |
| 6    | Add the client call, and the route to the client parity test                                                                                                         | `packages/api-client/src/endpoints/care-delivery/scheduling.ts`, `services/api/tests/Feature/Platform/RouteClientParityTest.php` |
| 7    | Tests: the actor's own slot, a slot in another workspace refused with 404, a signed-out call refused with 401, an actor with no professional record refused with 403 | `services/api/tests/Feature/Scheduling/`                                                                                         |
| 8    | Update the tracker row 6.1 from 4/5 to 5/5                                                                                                                           | `docs/development/FEATURE_TRACKER.md`                                                                                            |

No migration, no new permission code, no new consent scope, no new capability,
and no page are needed for Model A. The `TimeSlotController` stub stays as it
is, because nothing in this slice needs it.

### 1.8 The questions for the owner

1. Is Model A right, that a schedule is a slot, or do you want a parent
   schedule with weekly rules and exceptions as in Model B or C? If B or C,
   the new tables and the materialisation rule need to be agreed before any
   code is written.
2. Should the route return only the slot named by `{id}`, or the slots of the
   schedule that `{id}` names? Under Model A these are the same thing, and the
   second reading only makes sense under Model B or C.
3. Should the route accept a `day` filter, as the list route does, so a
   provider's day view is one call? Under Model A a day filter has nothing to
   filter, because the route returns one record.
4. Should the response carry `booked`, for parity with
   `GET /api/v1/schedules/{id}`? The recommendation is no, because a count
   that can only be 0 or 1 reads as a capacity signal it is not.

---

## 2. The next backend slice with an approved contract

### 2.1 What is available

There are 93 registered operations that carry `OWNER_APPROVED` and are not
served. They sit in 49 module groups. The largest groups are
`MedicalResponse/ActiveResponses` with six, `ContentManagement/Pages` with
five, `MedicalResponse/MedicalTransfers` with five, then `SupplyChain/Distribution`
and `SupplyChain/Requisitions` with four each.

Most of those groups are scaffolds. Their controllers, models, policies and
queries are all `PLANNED:` stubs, and their tables do not exist. Building them
means designing the module first, which is the scheduling problem above again
under a different name.

Two Finance groups are different. They have a real controller, a real model, a
real resource and a real service, and their tables exist:

| Module             | Files | Stubs | Table                                 | Owner-approved operations not served                                                                               |
| ------------------ | ----- | ----- | ------------------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| `Finance/Payments` | 9     | 4     | `payments`, `payment_provider_events` | SL-API-960 `POST /api/v1/finance/payments/{id}/cancel`, SL-API-961 `POST /api/v1/finance/payments/provider-events` |
| `Finance/Billing`  | 8     | 4     | `billing_accounts`                    | SL-API-957 `POST /api/v1/finance/billing/{id}/close`                                                               |

`Finance/Payments` is the strongest candidate. The `payments` table has a
`status`, a `version` and an index on `(patient_id, status)`. The
`payment_provider_events` table has `payment_id`, `event_type`, `payload`,
`occurred_at` and `version`. The `Payment` and `PaymentProviderEvent` models
are real, the `PaymentResource` is real, and `PaymentsService` already scopes
every read to the signed-in patient's own record.

### 2.2 The recommended slice: SL-API-961, provider events

**Recommendation: `POST /api/v1/finance/payments/provider-events`.**

It is owner-approved, its table and both its models already exist, it needs no
new permission code and no new table, and the repository already carries a
skipped scaffold test named `PaymentWebhookReplayTest` that describes exactly
this behaviour. That test is skipped with `Planned scaffold; not implemented.`,
so the intended semantics are recorded but not yet settled.

SL-API-960 (`POST /api/v1/finance/payments/{id}/cancel`) is second, and it is
harder than it looks. Cancelling a payment has to undo what
`PaymentsService::createIntent()` did, because that method writes the payment
as `paid` in the same transaction that adds the amount to the invoice and moves
the invoice to `paid` or `partially_paid`. A cancel that changes the payment
status alone leaves the invoice balance wrong. The rules for reversing an
invoice balance are a finance decision and should be settled separately.

### 2.3 The contract draft for SL-API-961

| Decision        | Value                                                                                                                                                                  | Why                                                                                                                                                                                                                                          |
| --------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Method and path | `POST /api/v1/finance/payments/provider-events`                                                                                                                        | The registered path                                                                                                                                                                                                                          |
| Caller          | The payment provider's webhook, not a signed-in patient                                                                                                                | The existing payments routes are all scoped to the signed-in patient's own record. A provider event does not belong to a patient session                                                                                                     |
| Authentication  | A provider credential, checked against the provider that owns the payment                                                                                              | The alternative, letting any signed-in patient post an event against any payment, would let a patient write the payment history of a payment they do not own                                                                                 |
| Body            | `paymentId` (uuid, required), `eventType` (string, required), `payload` (object, optional), `occurredAt` (timestamp, required)                                         | These are the columns of `payment_provider_events`                                                                                                                                                                                           |
| Response        | 201 with the stored event                                                                                                                                              | The registry's response candidate is `201 the record`                                                                                                                                                                                        |
| Replay          | The same provider event delivered twice must not be applied twice                                                                                                      | The skipped `PaymentWebhookReplayTest` names this behaviour. It needs a rule, and the table has no unique key for it yet, so either a unique index on `(payment_id, event_type, occurred_at)` or a provider event reference column is needed |
| Ordering        | An event that arrives late must not undo a later one                                                                                                                   | The table has no sequence column, so `occurred_at` would have to carry the order. This is a rule that needs settling                                                                                                                         |
| Audit           | A provider event write is audited, with the provider reference                                                                                                         | The payments module already audits `payment_intent.create`                                                                                                                                                                                   |
| Errors          | 401 provider not authenticated, 403 provider not allowed for this payment, 404 payment not found, 409 replay or out-of-order event, 422 invalid body, 429 rate limited | The write route needs the `transactional` middleware the other finance writes use                                                                                                                                                            |

The two rules that block implementation are the replay rule and the ordering
rule. Both are finance decisions, and both need a column or a unique index
that the table does not have yet. That is why the owner, not the agent, should
settle this contract before any code is written.

### 2.4 The filled plan for SL-API-961, to code once the owner answers

| Step | What to do                                                                                                                                  | Where                                                                                             |
| ---- | ------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------- |
| 1    | Record the provider authentication rule, the replay rule and the ordering rule in the domain document                                       | `docs/backend/domains/Finance.md`                                                                 |
| 2    | Migration adding the column or the unique index the replay rule needs, and the sequence column the ordering rule needs                      | `services/api/database/migrations/`                                                               |
| 3    | Request rules for the body                                                                                                                  | `services/api/app/Modules/Finance/Payments/Requests/`                                             |
| 4    | Provider credential check, in the module's own place or a shared one                                                                        | `services/api/app/Modules/Finance/Payments/Policies/PaymentPolicy.php` or a shared check          |
| 5    | The service method, inside a transaction, with the replay and ordering rules applied                                                        | `services/api/app/Modules/Finance/Payments/Services/PaymentsService.php`                          |
| 6    | The response fields, chosen one by one                                                                                                      | `services/api/app/Modules/Finance/Payments/Resources/`                                            |
| 7    | The controller method                                                                                                                       | `services/api/app/Modules/Finance/Payments/Controllers/PaymentController.php`                     |
| 8    | The route, with the write middleware the other finance writes use                                                                           | `services/api/routes/modules/finance.php`                                                         |
| 9    | The row in the served operations table                                                                                                      | `docs/api/API_CONTRACTS.md`                                                                       |
| 10   | Tests: a new event stored, a replay refused, a late event refused, a provider not allowed for the payment refused, a malformed body refused | `services/api/tests/Feature/Finance/PaymentWebhookReplayTest.php`, replacing the skipped scaffold |
| 11   | The client call, if the application needs it                                                                                                | `packages/api-client/src/endpoints/finance/`                                                      |

### 2.5 The questions for the owner

1. How does the provider authenticate: a shared secret in the request header, a
   signature over the body, or an existing credential the platform already has?
2. What makes a provider event a replay: the same `(paymentId, eventType,
occurredAt)` triple, a provider event reference the provider sends, or a
   provider event id of its own?
3. What is the order between provider events: `occurredAt`, a provider sequence
   number, or the order the events arrive in?
4. Does a provider event ever change the payment's own status, or does it only
   record what the provider said?
5. Does cancelling a payment (SL-API-960) reverse the invoice balance, and
   what happens when the invoice has already been settled or partly spent?

---

## 3. Family access, issue #42, invite-only slice

**Status:** `OWNER_APPROVED` by the owner on 19 December 2026, limited to the
invite-only slice. Implemented and verified on this branch.

Operations: SL-API-843 `POST /api/v1/patient-relationships/{id}/accept` and
SL-API-844 `POST /api/v1/patient-relationships/{id}/decline`. Module
`HealthcareNetwork/PatientRelationships`, tracker 5.1, wave 1.

### 3.1 The scope the owner approved

The patient sends an invitation addressed to an **existing account**, and only
the signed-in invitee named on that invitation may accept or decline it.

Acceptance records the relationship and nothing else. It grants **no** family-list
access, no patient-view access, no clinical record access, no authority to act
for the patient, and no consent. A family relationship does not by itself grant
clinical record access or consent, and clinical authorization and consent remain
independent (MO-07).

Deliberately outside this slice: accountless invitations, staff approval,
guardianship, age transitions and legal exceptions, and representative
authority. Those remain open for issue #42 and are recorded in
[open gaps](OPEN_GAPS.md).

### 3.2 The decisions the owner took

| #   | Decision         | Answer                                                                                                                                                                                                                                                                                                                      |
| --- | ---------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | Credential       | The invitation id, with the signed-in account required to match the named invitee. No token                                                                                                                                                                                                                                 |
| 2   | Expiry           | Seven days from sending, as the product default for synthetic verification. The invitation deadline stays separate from the relationship's own validity dates                                                                                                                                                               |
| 3   | Retention        | Pending. Decision history is kept and no automated deletion is added                                                                                                                                                                                                                                                        |
| 4   | History          | The sending patient sees their own declined and expired invitations through an explicit status filter. The default list behaviour and the access scope are preserved. The filter agrees with the status the API reports, so an invitation past its deadline is found by `expired` and not by `pending`                      |
| 5   | Withdrawal       | The sending patient may revoke their own pending invitation. The withdrawal uses the same row-locking and version discipline as an answer: the row is locked, the version is checked when one is sent, the change is a conditional update, a repeat is idempotent, and a stale version or a declined invitation returns 409 |
| 6   | Resending        | A new invitation row. The original decision history is preserved                                                                                                                                                                                                                                                            |
| 7   | Expired response | 409, consistent with the other transition conflicts                                                                                                                                                                                                                                                                         |

### 3.3 How legacy rows stay out of the invitation flow

A row created before this slice was never sent to anyone and was never
accepted. Treating it as pending would let a named account "accept" a
relationship that was created silently, and would make the acceptance a false
historical record.

Two independent discriminators keep legacy rows out, and neither depends on
the other:

- `invitation_sent_at IS NULL` marks a row that was never sent.
- `status IS NULL` marks a row that predates the invitation lifecycle. The
  column is nullable and is written **only** by the invitation path, so a
  legacy row's status stays null for the life of the row.

Every query that can reach an accept or decline requires a non-null status and
a matching invitee, so a legacy row is not found. The database check constraint
refuses any non-null status on a row that has no invitation, so a bug in the
application cannot promote a legacy row either.

A legacy row is never re-issued, re-tokened or backfilled. If the patient wants
an invitation for that relationship, they create a new row. There is no
"convert legacy to pending" path.

Revoking a legacy row keeps its status null and sets `revoked_at`, exactly as
the existing revoke route does today. The existing patient-only list and detail
routes keep returning legacy rows unchanged. A legacy row is withdrawn without
a version, because it predates the version-checked invitation flow, and it
keeps its null status either way.

### 3.4 The two date ranges

`valid_from` and `valid_until` are the **relationship's validity**, are the
patient's own statement, and are already in the request contract. They are not
an invitation deadline.

`expires_at` is the **invitation deadline**: how long the invitee has to
answer. It is set by the server when the invitation is sent, seven days ahead.

They are independent. A relationship may be valid for two years while the
invitation expires in seven days. A stored `valid_until` in the past does not
expire the invitation, and an expired invitation does not shorten `valid_until`.
The accept and decline path reads `expires_at` only.

### 3.5 The transition table

Status is stored rather than derived, because a decline must be distinguishable
from an invitation that was never answered. A null status reads as `legacy`.

| From                             | Action                                                 | To         | Actor                                         |
| -------------------------------- | ------------------------------------------------------ | ---------- | --------------------------------------------- |
| —                                | `POST /patient-relationships` with an existing invitee | `pending`  | the patient                                   |
| `pending`                        | `POST /{id}/accept`                                    | `accepted` | the named invitee                             |
| `pending`                        | `POST /{id}/decline`                                   | `declined` | the named invitee                             |
| `pending`                        | `POST /{id}/revoke`                                    | `revoked`  | the patient, withdrawing their own invitation |
| `pending`                        | the clock passes `expires_at`                          | `expired`  | the system                                    |
| `accepted`                       | `POST /{id}/revoke`                                    | `revoked`  | the patient                                   |
| `declined`, `expired`, `revoked` | —                                                      | unchanged  | terminal                                      |
| `legacy` (null status)           | —                                                      | unchanged  | not an invitation                             |

`pending → accepted | declined | expired | revoked`, and `accepted → revoked`.
Every other transition is refused.

### 3.6 Retries and competing requests

The decision is applied inside a transaction with a row lock, and as a
conditional update rather than a read-then-write, so the row can only be
decided once even if two requests race.

| Situation                          | Result                                                    |
| ---------------------------------- | --------------------------------------------------------- |
| The same invitee accepts twice     | Idempotent. The second returns 200 with the same record   |
| The invitee accepts, then declines | 409. The acceptance stands                                |
| The invitee declines, then accepts | 409. The decline stands                                   |
| A stale `version`                  | 409                                                       |
| Two decisions at the same moment   | Exactly one applies. The other is refused                 |
| The audit event                    | Written once, inside the same transaction as the decision |

A third party is refused with 404, so the response does not confirm that the
invitation exists.

### 3.7 The history the patient sees

The sending patient sees the full history of every invitation they sent,
including the ones that did not succeed: the invitee, the relationship type,
the status, when it was sent, when it was decided, when it expired, and the
relationship's own validity dates.

The patient reads that history through an explicit `status` filter on the
existing relationship list. The **default list behaviour is preserved**: with
no filter, the list is unchanged from today.

The family-member list keeps its current behaviour exactly. A revoked family
member is withdrawn from that list, because it is a contact list and not a
history.

The invitee sees only their own invitation and its own state. They learn
nothing about the patient's other relationships, family members, records or
views.

Retention of the invitation and its decision history is **pending**. The rows
and their decision timestamps are kept, and no automated deletion is added, so
that nothing is destroyed before the owner sets a period.

### 3.8 How the invitee is expected to receive the invitation id

The accept and decline paths take the invitation id. The repository has **no
invitee discovery route**: there is no endpoint that lists the invitations
addressed to the signed-in account, and no notification is sent.

This is recorded as a **separate contract decision and an open journey**, not
as part of this slice. The backend contract is complete and verified without
it, because the id is what the credential is. But the in-app journey is not:
until a discovery route or a notification exists, a real invitee has no way to
learn the id, and the slice cannot be exercised end to end by a person.

The nearest precedent is `GET /api/v1/memberships/invitations/received`, which
lists the invitations addressed to the signed-in account for workspace
membership. A family equivalent would follow that shape. It is a new
registered operation, so it needs the registry changed first and the owner's
approval, and it is left open here.

The browser journey confirmed this from the running stack rather than from the
route table, and found a second half to the same gap. `delegateUserId` takes
the raw integer id of an existing account, and no route resolves an email
address to an account for a patient: `GET /api/v1/identity/people/{id}` needs
an id, and the account administration routes need the platform admin role. So
the patient cannot name an invitee by email either, and the journey had to
take the id from the registration response.

Both halves belong to the same open decision. A patient-facing way to name an
invitee, and a way for the invitee to learn that they have been invited, are
two sides of one discovery contract.

### 3.9 The migration and the legacy-data plan

`services/api/database/migrations/2026_12_19_000007_add_relationship_invitation_lifecycle_to_patient_delegates.php`

New columns on `patient_delegates`, all nullable so the table keeps accepting
a legacy row:

| Column               | Purpose                                                                                    |
| -------------------- | ------------------------------------------------------------------------------------------ |
| `status`             | `pending`, `accepted`, `declined`, `expired`, `revoked`. Null means legacy. Not backfilled |
| `invitation_sent_at` | Set when the patient sends the invitation                                                  |
| `expires_at`         | The invitation deadline. Separate from `valid_until`                                       |
| `accepted_at`        | When the invitee accepted                                                                  |
| `declined_at`        | When the invitee declined                                                                  |
| `decided_by_user_id` | The invitee who decided, for the audit trail                                               |

Indexes: `(delegate_user_id, status)` for the invitee's own view, and
`(patient_id, status)` for the patient's history list.

The PostgreSQL check constraints refuse a non-null status on a row that has no
invitation, and refuse an accepted row with no acceptance time or a declined
row with both times. The constraint permits `status IS NULL` unconditionally,
so a legacy row stays valid and stays legacy.

The rollback drops the constraints, the indexes and the new columns. The
pre-existing columns are untouched.

### 3.10 The reconciliation with the registry and the served-route table

The registry names `patient_relationships` as the persistence candidate for all
six PatientRelationships operations. The real table is `patient_delegates`,
created by `2026_12_18_000002_create_patient_family_tables.php`. No migration
creates a `patient_relationships` table. The registry rows are corrected to
`patient_delegates`. No table is renamed, so the served routes and the
migration history are unaffected.

`docs/api/API_CONTRACTS.md` contradicted itself. Line 308 said the family rows
"are planned route inventory, not approved contracts or served operations",
while the served operations table at lines 1565-1568 and 1858-1861 listed the
eight family and relationship routes with the access rule "Signed-in, active
patient". Both statements were in the same document.

The correction keeps the served table truthful and puts the open question
where it belongs. The eight routes are served and are patient-only, and that is
what the served table now says. The policy gate records that the **delegate**
access text is what awaits issue #42, instead of denying that the routes
exist.

---

## 4. What this document does not do

It does not implement anything, and it does not answer the open questions. No
route, table, model, policy, contract type or client call was changed for the
Scheduling or Finance slices. The only code changed on this branch is recorded
in [implementation status](IMPLEMENTATION_STATUS.md).

Scheduling stays pending until the owner answers section 1.8. The Finance
slice stays a draft until the owner answers section 2.5. The family-access
slice in section 3 is implemented; the invitee discovery journey in section 3.8
stays open.
