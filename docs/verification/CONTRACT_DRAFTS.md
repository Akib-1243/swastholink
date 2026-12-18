# Contract drafts awaiting owner review, 19 December 2026

Two backend slices are drafted here for owner review. Neither is implemented.
Each draft states what the code actually does today, what the registry records,
the decisions that are still open, and a filled plan ready to code once the
owner answers the open questions.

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

| Rule | Detail |
| ---- | ------ |
| Authentication | `auth:web`, `account.active`, `throttle:api`, `transactional`, the same middleware group as `/api/v1/schedules` |
| Scope | The acting professional's own rows, inside the workspace named by `workspaceId`. `ProviderCare::owned()` filters on both `workspace_id` and `professional_id` and aborts with 403 when the actor has no professional record |
| Workspace check | `ProviderCare` aborts with 403 when the named workspace is not one the actor works in |
| Another professional in the same workspace | 404. The read is scoped to the acting professional's own slots, so a colleague's slot is not found |
| Another workspace | 404. The route does not confirm that the record exists |
| Signed out | 401 |
| Patient access | Not granted. A patient reads a provider's slots through the booking path, not by reading the provider's schedule |

`workspaceId` is a query parameter on the reads, not a body field, because
`ProviderCare` reads it from the request before the controller runs. The
existing provider test shows the shape: `GET /api/v1/schedules/{id}?workspaceId=…`.

A patient who books an appointment is a patient of that workspace, and the
appointment is booked against a slot the patient never sees directly. No
change to that boundary is needed or proposed.

### 1.4 How booking and rescheduling reference the slots

This is already implemented and must not change.

| Operation | How the slot is referenced |
| --------- | -------------------------- |
| Book | `POST /api/v1/appointments` takes `patientId` and `scheduleId`. `ScheduleService::reserve()` locks the patient, locks the slot, refuses a slot that is unavailable or in the past, refuses a second appointment for the same patient at the same `starts_at`, then marks the slot unavailable |
| Reschedule | `POST /api/v1/appointments/{id}/reschedule` takes `scheduleId` for the new slot. The new slot is reserved first, the appointment moves to it, and the old slot is released and made available again |
| Cancel | `POST /api/v1/appointments/{id}/cancel` releases the slot and makes it available again |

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

| Decision | Value | Source |
| -------- | ----- | ------ |
| Method and path | `GET /api/v1/schedules/{id}/slots` | The registered path, kept as the owner asked |
| `{id}` identifies | One `schedules` row, that is one slot | `schedules` is the only table; `appointments.schedule_id` points at it |
| Body | None | Read |
| Query parameters | None beyond the middleware's `workspaceId` | A single record needs no filter. `ProviderCare` requires `workspaceId` on every call |
| Response | The slot, as the existing schedule resource shapes it | `ProviderCare::present()` already produces `id`, `version`, `status`, `startsAt`, `available`, `booked` |
| `booked` in the response | Not included, unless the owner prefers parity with the route beside it | Section 1.5 |
| Pagination | None. One record | A single record is not a page |
| Errors | 401 signed out, 403 no workspace access or no professional record, 404 schedule not found or not the actor's | `ProviderCare` and `owned()` |

The response fields are `id`, `version`, `startsAt` and `available`. `status`
does not exist on a schedule row, and `booked` is excluded by section 1.5
unless the owner asks for parity.

### 1.7 The filled plan, to code once the owner answers

| Step | What to do | Where |
| ---- | ---------- | ----- |
| 1 | Correct the registry's `persistence_candidate` for SL-API-181 to 185 from four tables to `schedules` | `docs/api/registry/business-operations.json` |
| 2 | Correct the same field in the contract table | `docs/api/API_CONTRACTS.md` |
| 3 | Add `slots(string $id): JsonResponse` to the schedule controller, reading the one row through `ProviderCare::owned('schedules')` and returning the present fields | `services/api/app/Modules/CareDelivery/Scheduling/Controllers/ScheduleController.php` |
| 4 | Register the route with the same middleware as the other schedule routes | `services/api/routes/modules/care-delivery.php` |
| 5 | Add the row to the served operations table | `docs/api/API_CONTRACTS.md` |
| 6 | Add the client call, and the route to the client parity test | `packages/api-client/src/endpoints/care-delivery/scheduling.ts`, `services/api/tests/Feature/Platform/RouteClientParityTest.php` |
| 7 | Tests: the actor's own slot, a slot in another workspace refused with 404, a signed-out call refused with 401, an actor with no professional record refused with 403 | `services/api/tests/Feature/Scheduling/` |
| 8 | Update the tracker row 6.1 from 4/5 to 5/5 | `docs/development/FEATURE_TRACKER.md` |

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

| Module | Files | Stubs | Table | Owner-approved operations not served |
| ------ | ----- | ----- | ----- | --------------------------------------- |
| `Finance/Payments` | 9 | 4 | `payments`, `payment_provider_events` | SL-API-960 `POST /api/v1/finance/payments/{id}/cancel`, SL-API-961 `POST /api/v1/finance/payments/provider-events` |
| `Finance/Billing` | 8 | 4 | `billing_accounts` | SL-API-957 `POST /api/v1/finance/billing/{id}/close` |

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

| Decision | Value | Why |
| -------- | ----- | --- |
| Method and path | `POST /api/v1/finance/payments/provider-events` | The registered path |
| Caller | The payment provider's webhook, not a signed-in patient | The existing payments routes are all scoped to the signed-in patient's own record. A provider event does not belong to a patient session |
| Authentication | A provider credential, checked against the provider that owns the payment | The alternative, letting any signed-in patient post an event against any payment, would let a patient write the payment history of a payment they do not own |
| Body | `paymentId` (uuid, required), `eventType` (string, required), `payload` (object, optional), `occurredAt` (timestamp, required) | These are the columns of `payment_provider_events` |
| Response | 201 with the stored event | The registry's response candidate is `201 the record` |
| Replay | The same provider event delivered twice must not be applied twice | The skipped `PaymentWebhookReplayTest` names this behaviour. It needs a rule, and the table has no unique key for it yet, so either a unique index on `(payment_id, event_type, occurred_at)` or a provider event reference column is needed |
| Ordering | An event that arrives late must not undo a later one | The table has no sequence column, so `occurred_at` would have to carry the order. This is a rule that needs settling |
| Audit | A provider event write is audited, with the provider reference | The payments module already audits `payment_intent.create` |
| Errors | 401 provider not authenticated, 403 provider not allowed for this payment, 404 payment not found, 409 replay or out-of-order event, 422 invalid body, 429 rate limited | The write route needs the `transactional` middleware the other finance writes use |

The two rules that block implementation are the replay rule and the ordering
rule. Both are finance decisions, and both need a column or a unique index
that the table does not have yet. That is why the owner, not the agent, should
settle this contract before any code is written.

### 2.4 The filled plan for SL-API-961, to code once the owner answers

| Step | What to do | Where |
| ---- | ---------- | ----- |
| 1 | Record the provider authentication rule, the replay rule and the ordering rule in the domain document | `docs/backend/domains/Finance.md` |
| 2 | Migration adding the column or the unique index the replay rule needs, and the sequence column the ordering rule needs | `services/api/database/migrations/` |
| 3 | Request rules for the body | `services/api/app/Modules/Finance/Payments/Requests/` |
| 4 | Provider credential check, in the module's own place or a shared one | `services/api/app/Modules/Finance/Payments/Policies/PaymentPolicy.php` or a shared check |
| 5 | The service method, inside a transaction, with the replay and ordering rules applied | `services/api/app/Modules/Finance/Payments/Services/PaymentsService.php` |
| 6 | The response fields, chosen one by one | `services/api/app/Modules/Finance/Payments/Resources/` |
| 7 | The controller method | `services/api/app/Modules/Finance/Payments/Controllers/PaymentController.php` |
| 8 | The route, with the write middleware the other finance writes use | `services/api/routes/modules/finance.php` |
| 9 | The row in the served operations table | `docs/api/API_CONTRACTS.md` |
| 10 | Tests: a new event stored, a replay refused, a late event refused, a provider not allowed for the payment refused, a malformed body refused | `services/api/tests/Feature/Finance/PaymentWebhookReplayTest.php`, replacing the skipped scaffold |
| 11 | The client call, if the application needs it | `packages/api-client/src/endpoints/finance/` |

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

## 3. What this document does not do

It does not implement anything, and it does not answer the open questions. No
route, table, model, policy, contract type or client call was changed for
either slice. The only code changed on this branch is recorded in
[implementation status](IMPLEMENTATION_STATUS.md).

Scheduling stays pending until the owner answers section 1.8. The Finance
slice stays a draft until the owner answers section 2.5.
