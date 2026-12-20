# SwasthoLink Structure

**Status:** specification v1 · 20 December 2026 · supersedes the 19-line stub.
**Method:** every claim read from source this session.

Structure is the layer that makes a legal entity exist and gives it a place to work:
**organization → facilities → departments → workspaces → memberships**. Everything else in
the product hangs off it — a professional needs a workspace to act in, a booking needs a
facility, a department receives queues, and Access publishes what Structure verified.

> **Invariant from the product doc, and the one this spec is built around:**
> *"Suspension disables dependent privileged access without deleting clinical history;
> prevent self-approval."* Two halves, both testable. A suspension must be felt
> immediately by every dependent (sessions, bookings, publishing) and must destroy
> nothing. And a person must not be able to approve their own organization.

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Organization owner | register the legal entity, edit its profile, create workspaces, invite staff, suspend or reactivate a member | verify their own organization; suspend an organization |
| Organization admin | manage facilities, departments, members and roles inside its organization | act on another organization |
| Platform reviewer | approve or reject an organization's verification request | edit the organization's data |
| Platform admin | suspend, restore or transfer an organization, with a reason | delete clinical history |
| Member | leave the organization | rejoin without an invitation |

## 2. Entity map

```
Organization (legal entity, typed: hospital | clinic | diagnostic_center | laboratory |
  │           pharmacy | care_provider | telehealth)
  ├──< HealthcareFacility   (a physical place; address, hours, emergency flag)
  │          └──< Department  (owned by the organization, hosted at a facility)
  ├──< Workspace            (the working context a professional acts in)
  │          └──< Membership  (person ↔ workspace, with a role and a lifecycle)
  │                     └──< Invitation  (an offer, before the membership exists)
  └──  Verified via VerificationRequest (organization subject type)
```

`OrganizationType::hostsFacilities()` already restricts which types may host appointments
— hospital, clinic, diagnostic centre and laboratory. A pharmacy or a telehealth entity
cannot silently gain bookable capacity.

## 3. State machines

**Organization**

```
draft ──verification approved──▶ published ──suspend──▶ suspended
  ▲                                   │                      │
  └──────────── rejected ─────────────┘◀────── restore ──────┘
```

| Move | Route | Who | Needs |
|---|---|---|---|
| Verify | `POST /verification-requests/{id}/approve` | reviewer | not the owner (see S-01) |
| Reject | `POST /verification-requests/{id}/reject` | reviewer | `reasonCode` in the fixed list |
| Suspend | `POST /platform/organizations/{id}/suspend` | platform admin | **`reasonCode` from `AuditService::GOVERNANCE`** |
| Restore | `POST /platform/organizations/{id}/restore` | platform admin | same reason |
| Transfer | `POST /platform/organizations/{id}/transfer` | platform admin | fresh session |

**Membership**

```
invited ──accept──▶ active ──suspend──▶ suspended ──reactivate──▶ active
                      │                      │
                      ├──leave──▶ left       └──revoke──▶ revoked
                      └──revoke──▶ revoked
```

Five verbs are already served: `revoke`, `suspend`, `reactivate`, `leave`, and the
membership create path. `suspend` is the lever that must be felt at the next request —
`ProviderAccess` reads memberships live, so a suspended membership loses workspace
capability immediately.

**Invitation**

```
issued ──accept──▶ membership (active)
   └──revoke──▶ revoked      └──expire──▶ expired
```

Acceptance is throttled (`5 per 15 min`), so an invitation cannot be brute-forced.

## 4. What exists today

| Layer | State |
|---|---|
| Routes | organizations (read/create/update/suspend/restore/transfer), departments (read/create/update), workspaces (read/update/create under an organization), memberships (read/create + 4 transitions), invitations (issue/accept/revoke/received) — all served |
| Enforcement | org suspend/restore requires `reasonCode`; membership transitions are named routes; invitation acceptance is throttled; `hostsFacilities()` gates bookable capacity |
| Admin screens | `organizations/*` (8 pages) including a **real** verification queue (`VerificationReviewQueue subjectType="organization"`) |
| Provider screens | `workspace/*` (11 pages): profile, locations, departments, members, roles, services, resources — real list/detail views |
| Account screens | `memberships`, `organizations`, and the onboarding chain including `onboarding/organization` |

So Structure is, like Network and Professional, **built further than the docs say**. The
gaps are about control and visibility, not construction.

## 5. Open gaps

| # | Gap | Severity |
|---|---|---|
| **S-01** | **Self-approval is not demonstrably blocked.** The structure doc's acceptance says *"prevent self-approval"*, but nothing in the UI or the read paths shows whether a reviewer can approve an organization they belong to. Needs a check in the decide path, not just a screen. | **S1** |
| **S-02** | **No suspension control.** `POST /organizations/{id}/suspend` and `/restore` exist and demand a reason; no page in admin calls either. An organization cannot be suspended from the product. | **S1** |
| S-03 | No view of what a suspension will affect — open workspaces, active memberships, upcoming appointments — before pressing it. | S2 |
| S-04 | No organization lifecycle view: draft / published / suspended, with the reason and the date, on one screen. | S2 |
| S-05 | No workspace-create screen in the provider app; a workspace appears only through the organization path. | S2 |
| S-06 | Membership `suspend` / `reactivate` are served but the member screens do not expose them. | S2 |
| S-07 | No department ownership view: a department belongs to the organization but is hosted at a facility, and nothing shows that pairing. | S3 |

## 6. Acceptance for this product

1. An organization registers, submits for verification, and is approved by a **different**
   person; the profile becomes public only then.
2. An owner attempting to approve their own organization is refused, and the UI says why.
3. Platform admin suspends an organization with a reason; its workspaces stop serving and
   its public presence disappears **on the next request**, and no clinical record is
   deleted or altered.
4. Restore returns the same state it had, with the suspension reason kept in the history.
5. A suspended member loses workspace capability immediately and keeps their account.
6. Negative: a member of another organization cannot read this organization's members; a
   stale `version` returns 409; a missing `reasonCode` returns 422.

## 7. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | **Organization lifecycle control**: status, suspend and restore with a reason, on the organization detail page | S-02, S-04 |
| 2 | Self-approval check in the decide path, plus the refusal message on the review screen | S-01 |
| 3 | Pre-suspension impact summary (workspaces, memberships, upcoming appointments) | S-03 |
| 4 | Membership suspend and reactivate on the member screens | S-06 |
| 5 | Workspace create from the provider app | S-05 |
| 6 | Department ↔ facility pairing view | S-07 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| S-D1 | Does suspending an organization also suspend its memberships, or leave them active so staff can still sign in and read their own account? | step 1 wording, S-03 |
| S-D2 | What happens to appointments already booked with a suspended organization? | S-03 |
| S-D3 | May a platform admin approve an organization at all, or only a reviewer role with that capability? | S-01 |
| S-D4 | Is a workspace required per facility, or may one workspace span several facilities? | S-05 |

Recommended defaults, so the build proceeds and the screens state them:

- **S-D1:** the suspension stops privileged access (workspace capability, publishing,
  bookings) but **not** the person's own account — staff can still sign in and see their
  own profile. Access ends at the workspace, not at the human.
- **S-D2:** booked appointments stand until the organization cancels them, and the patient
  is notified of the cancellation. A suspension is not a reason to strand a patient.
- **S-D3:** any holder of the verification capability may decide, **except** a person
  belonging to the organization under review.
- **S-D4:** one workspace per organization is enough for v1; facilities are places,
  workspaces are working contexts.
