# SwasthoLink Professional

**Status:** specification v1 · 20 December 2026 · supersedes the 19-line stub.
**Evidence:** every claim below was read from source this session; see
[NETWORK_FINDINGS.md](NETWORK_FINDINGS.md) for the sibling audit.

The Professional product is the **credential and publication** layer. It answers two
questions, and keeps them apart:

1. **Am I allowed to practise?** — credentials, verification, scope.
2. **Am I allowed to be found?** — profile publication in the public directory.

> **Invariant:** publication is not clinical privilege. Being listed publicly means a
> reviewer accepted a credential; it does not authorise a procedure, a prescription or a
> record. Clinical authority comes from credential + scope + the workspace the work
> happens in. The spec, the screens and the copy must never conflate the two.

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Professional | maintain profile, add credentials, submit for review, set specialties, declare affiliations and scope | publish own profile; verify own credential; edit reviewed facts while published |
| Credential reviewer | approve or reject a submitted credential with a reason code | edit the professional's data |
| Platform admin | suspend and restore a profile; suspend a listing | read clinical records without consent |
| Organisation admin | see who practises at its facilities | publish a professional's profile |

## 2. Entities and what gates what

```
Professional (1) ──< ProfessionalCredential        (medical_license, specialty_board, …)
             │                └── expires_on          ← expiry hides the profile
             ├──< ProfessionalScope   (specialty + extent of practice)
             ├──< ProfessionalAffiliation (workspace + facility + department)
             └──< specialties (many-to-many)
```

`VerifiedProfessionalQuery::published()` is the single gate for the public directory. It
checks **today's date** against the credential's `expires_on`, so a lapsed licence hides
the profile on the next request without waiting for any job — verified in
`ProfessionalCredential::current()`.

## 3. State machines

**Credential**

```
unverified ──submit──▶ pending ──approve──▶ verified ──revoke──▶ revoked
    ▲                     └─reject──▶ rejected
    └────────── corrections, submit again (canBeSubmitted: unverified | rejected)
```

Refusals already enforced server-side:

| Attempt | Answer | Where |
|---|---|---|
| Submit when already pending or verified | 409 *"This credential has already been submitted."* | `SubmitCredential` |
| Submit an expired credential | 409 *"This credential has expired. Add the renewed one instead."* | `SubmitCredential` |
| Approve an expired credential | 409 *"This credential has expired and cannot be approved."* | `VerifyCredential` |
| Change reviewed facts while published or under review | 409 *"Reviewed details cannot be changed while the profile is published or under review."* | `UpdateProfessionalProfile` |

**Publication**

```
draft ──approve (reviewer)──▶ published ──suspend (admin)──▶ suspended
  ▲                                │ ▲                            │
  └──────── unpublish ─────────────┘ └──────── restore ───────────┘
```

`ProfessionalStatus` has exactly `draft · published · suspended`. The professional cannot
move it; `UpdateProfessionalStatus` is the reviewer/admin lever.

**Expiry is the fourth exit, and it is silent.** A profile does not change status when a
licence lapses — it simply stops appearing because the query filters on the date. That is
correct for patients, but it means the professional gets **no warning** that their
listing is about to vanish. See PR-04.

## 4. What exists today

| Layer | State |
|---|---|
| Routes | `/professionals` (GET/POST/PATCH), `/professional-credentials` (GET/POST + `/submit`), `/specialties`, `/healthcare-network/professions`, `/professional-scopes` (GET/POST/PATCH), `/professional-practice` (GET/POST/PATCH) — all served |
| Enforcement | expiry gate, submission guards, reviewed-facts lock — all present |
| Provider screens | `practice/{profile, schedule, specialties, credentials}` — **real API-backed forms** with hooks, Zod schemas and error states |
| Credential screens | list, create, submit, and (added 20 Dec) the rejection reason and verification history |
| Admin screens | `professionals/verification` history queue, credential review board |

So the foundation is sound. The gaps are about **who can see what, and whether the
professional knows where they stand**.

## 5. Open gaps

| # | Gap | Severity |
|---|---|---|
| PR-01 | **No screen for professional scope.** `/professional-scopes` has GET/POST/PATCH and a resource, but no provider or admin page reads or writes it. A professional cannot state what they are qualified to do. | S2 |
| PR-02 | **No screen for affiliations.** `/professional-practice` has four routes and a resource exposing workspace, facility and department, but nothing in either app calls it. | S2 |
| PR-03 | **No readiness view.** A professional cannot see *why* they are not public — profile complete? credential verified? not expired? specialty set? Everything needed is already exposed by served routes; nothing assembles it. | S2 |
| PR-04 | **No expiry warning.** A lapsed credential removes the listing silently. There is no pre-expiry notice and no scheduled check that a credential is about to lapse. | **S1 — a practice disappears with no warning** |
| PR-05 | Credentials carry `document_id` but no screen uploads or attaches the evidence document. | S2 |
| PR-06 | No professional suspend/restore route (`WEB_V1_PLAN` §6.4 lists it as New); an admin can only act through verification. | S2 |
| PR-07 | `ProfessionalScope` has a specialty and an extent, but nothing states whether a scope is required for *prescribing*, *ordering tests* or *performing procedures*. The link from scope to clinical privilege is implicit. | S1 for clinical safety — needs an owner rule |

## 6. Acceptance for this product

1. A professional adds a credential, submits it, and it appears in the reviewer queue.
2. Rejection shows the reason (built 20 December in the Network slice) and the professional can correct and resubmit.
3. An approved, unexpired credential plus a complete profile makes the profile public **only** through a reviewer decision.
4. A credential with `expires_on` in the past never yields a public profile, even if status is `verified`.
5. Editing reviewed facts while published returns 409 and the screen explains why instead of showing a raw error.
6. A professional can see, on one screen, exactly which condition is blocking publication.
7. Negative: a professional outside a workspace cannot write its affiliations; a stale `version` returns 409.

## 7. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | **Publication readiness panel** — what blocks going public, from served routes only | PR-03 |
| 2 | Expiry warning: highlight credentials lapsing within 60 days, and the consequence | PR-04 |
| 3 | Scope screen: list, add, amend a scope with its specialty | PR-01 |
| 4 | Affiliations screen: workspace, facility, department per affiliation | PR-02 |
| 5 | Evidence document on a credential | PR-05 |
| 6 | Admin suspend and restore for a professional (needs a route, so it is backend work) | PR-06 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| PR-D1 | Does an approved credential publish the profile automatically, or does a reviewer press publish separately? | step 1's wording, and what "approved" means to a professional |
| PR-D2 | Is a `ProfessionalScope` required before a professional may prescribe, order tests or record procedures? | PR-07, clinical safety |
| PR-D3 | How long before expiry should a professional be warned, and by what channel (email has no provider chosen — see D1) | PR-04 |
| PR-D4 | May a suspended professional's accepted appointments continue, or are they cancelled? | suspension behaviour |

Recommended defaults, so the build can proceed and the screens can say so plainly:

- **PR-D1:** approval publishes. A separate publish step with no reviewer adds a click and
  hides who decided.
- **PR-D2:** scope gates **prescribing and procedures**, not record reading. Reading stays
  consent-governed; writing a prescription needs both a verified credential and a scope
  that covers it.
- **PR-D3:** 60 days, in-product banner first (email provider is an open decision, D1).
- **PR-D4:** a suspension stops new bookings and hides the profile; existing appointments
  stand until the practice cancels them, so patients are never stranded by an
  administrative action they did not cause.
