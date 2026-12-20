# SwasthoLink Care

**Status:** specification v1 · 20 December 2026 · supersedes the 19-line stub.
**Method:** route inventory, request rules, and all 18 provider care views read from source this session.

Care is the product that actually happens **after** someone is booked: episodes, visits,
tasks, follow-ups, escalation, transition between teams. Its acceptance names three things,
and the third is the one nobody remembers:

> **Acceptance, verbatim:** *"Prevent double booking; distinguish requested from confirmed;
> preserve cancellation and refund evidence."*

A care record is not a row with a status. It is **work that somebody must do**, and the
system's job is to make the next action obvious to the right person. That is the lens for
every gap below.

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Patient | see own appointments, cancel and reschedule | confirm their own appointment, complete their own visit |
| Scheduler / front desk | open slots, book, confirm, check in, no-show, reschedule | record clinical outcome |
| Care professional | start and complete a visit, complete a task, acknowledge and resolve an escalation | close an episode they do not own, edit a patient's record |
| Care coordinator | create episodes, enrol a patient in a programme, accept a transition | resolve a clinical escalation without acknowledgement |
| Workspace admin | end a programme, withdraw an enrolment with a reason | delete care history |

## 2. Entity map and the state machine that matters

```
CareProgram        draft ─activate─▶ active ─close─▶ closed
      │
      └── CareEnrollment   active ─complete─▶ completed
                            └──withdraw (requires endReasonCode) ─▶ withdrawn

CareEpisode        draft ─activate─▶ active ─hold─▶ held ─activate─▶ active
                            ├──complete─▶ completed
                            └──cancel─▶ cancelled         (all transitions need `version`)

      ├── CareVisit        scheduled ─start─▶ in_progress ─complete─▶ completed
      │                                        ├──miss─▶ missed
      │                                        └──cancel─▶ cancelled
      ├── CareTask         pending ─complete─▶ completed ─cancel─▶ cancelled
      ├── MedicationSupport pending ─take─▶ taken | miss | skip
      ├── FollowUp          ─book / complete / miss / cancel
      ├── CareEscalation    open ─acknowledge─▶ acknowledged ─resolve─▶ resolved
      └── CareTransition    requested ─accept─▶ accepted ─complete─▶ completed
                                       └─decline─▶ declined
```

## 3. What the API serves

**123 routes** in `routes/modules/care-delivery.php`, across eighteen subdomains. Every verb
above exists server-side, and the request rules are strict where it matters:

| Verb | Endpoint | Requires |
|---|---|---|
| Episode status change | `care-episodes/{id}/activate\|hold\|complete\|cancel` | **`version`** (`ChangeCareStatusRequest`) |
| Withdraw enrolment | `care-enrollment/{id}/withdraw` | **`endReasonCode`** from a fixed list |
| Await escalation | `care-escalations/{id}/acknowledge`, `/resolve` | — |
| Visit progress | `care-visits/{id}/start\|complete\|miss\|cancel` | `complete` accepts optional `encounterId` |
| Medication support | `medication-support/{id}/take\|miss\|skip` | — |
| Programme | `care-programs/{id}/activate\|close` | version |
| Transition | `care-transitions/{id}/accept\|decline\|complete\|cancel` | — |
| Follow-up | `follow-ups/{id}/book\|complete\|miss\|cancel` | — |

Booking itself is separate from care: `slots/{id}/book`, `appointments/{id}/confirm`,
`/check-in`, `/no-show`, and the patient's own `/my/appointments*` routes. The
requested-versus-confirmed distinction is therefore **built into the API as two different
states with two different verbs**, not a flag.

## 4. What the UI is — and the finding

The provider app has **18 care screens** (`/care` hub plus programs, enrolment, episodes,
episode detail, caregivers, visits, tasks, transitions, escalations, medication support,
monitoring, rehabilitation, plans, plan detail, patients, record panel). They are driven by
one generic `CareBoard` over a `CareBoardConfig`, which *does* support lifecycle actions:

```ts
interface CareAction {
  label: string
  verb: string                                  // appended to the record URL
  method?: "POST" | "PATCH" | "DELETE"
  confirm?: string
  tone?: "destructive"
  when?: readonly string[]
  body?: Readonly<Record<string, unknown>>
  versioned?: boolean
}
```

**Not one of the 18 views declares a single action.** Measured: every `CONFIG` has
`resource`, `title`, `fields` and `statusOptions`, and no `actions` array. The machinery is
present, wired and unused.

That produces a specific and dangerous illusion. `escalations-view.tsx` offers a status
filter of `open · acknowledged · resolved · closed` — so the screens *display* a lifecycle
whose verbs nothing calls. An escalation can be **created and never acknowledged**, and its
status can only ever read `open`. The same is true of visits, tasks, medication support,
programmes, episodes, enrolment and transitions: 123 routes, and the provider can create a
record but not advance it.

Portal side: appointments are real (5 pages, cancel/reschedule/edit via
`careDelivery.slots.cancelMine|updateMine|rescheduleMine`). There is **no patient screen for
care tasks, visits or escalations** — so the work assigned to a patient is invisible to them.

## 5. Measured gaps

| # | Gap | Severity |
|---|---|---|
| **C-01** | **No care record can be advanced from the UI.** 18 views, zero `actions`. Escalations cannot be acknowledged or resolved; visits cannot be started or completed; tasks cannot be completed; medication support cannot be marked taken; programmes cannot be activated or closed; episodes cannot be activated, held or completed; enrolments cannot be withdrawn; transitions cannot be accepted. 123 served routes are unreachable. | **S1 — care work stalls at creation, and a clinical escalation can never be closed** |
| **C-02** | The status filter advertises states no verb can produce (`acknowledged`, `resolved`, `closed`). A coordinator reads it as "nothing is happening" when in fact nothing *can* happen. | **S1 — actively misleading** |
| C-03 | `withdraw` requires an `endReasonCode` from a fixed list; no UI collects one, so withdrawing correctly is impossible. | S2 |
| C-04 | Double-booking prevention is unverified. The routes separate slot booking from confirmation, which is the right shape, but no test proves two callers cannot take one slot. | S2 |
| C-05 | Patients cannot see their own care tasks, visits or medication support. | S2 |
| C-06 | Cancellation evidence — who cancelled, when, with what reason — is captured server-side (`reasonCode` on cancel) but never shown back to the canceller. | S3 |

## 6. Acceptance for this product

1. A coordinator opens an episode, and can activate, hold, complete or cancel it from the
   screen, with a stale `version` refused rather than silently overwriting.
2. A coordinator acknowledges an escalation and later resolves it; both moves appear in the
   record's history.
3. A professional starts a visit and completes it, optionally attaching the encounter.
4. A status filter never lists a state that no available action can produce.
5. Two callers booking the same slot: one succeeds, the other is refused — never both.
6. A patient sees only their own appointments and appointments they can cancel.

## 7. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | `actions` on the safety-critical boards: escalations, visits, tasks, medication support | C-01, C-02 |
| 2 | `actions` on the coordination boards: programmes, episodes, enrolment, transitions | C-01 |
| 3 | Reason capture for withdrawal and cancellation | C-03, C-06 |
| 4 | Patient view of assigned care work | C-05 |
| 5 | A double-booking test at the slot layer | C-04 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| C-D1 | May a professional complete a visit without an encounter, or must a clinical record always be attached? | step 1 wording |
| C-D2 | Does resolving an escalation require a note, or only the verb? | step 1 |
| C-D3 | Who may cancel a booked appointment — patient only, organisation only, or both with different reasons? | step 3 |
| C-D4 | Should a patient see their care tasks, or is that internal care-team work by design? | C-05 |

Recommended defaults: **C-D1** a visit may complete without an encounter (a missed home visit
is a real outcome and must still be recorded), but the screen offers to attach one.
**C-D2** the verb alone is enough to resolve, because requiring a note makes people write
"done". **C-D3** both, with different reason codes, and the code preserved as evidence.
**C-D4** yes — a task assigned to a patient that the patient cannot see is a phone call
waiting to happen.
