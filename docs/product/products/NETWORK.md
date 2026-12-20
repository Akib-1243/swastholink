# SwasthoLink Network

**Status:** specification v1 · 20 December 2026 · supersedes the 19-line product stub.
**Owner decisions required:** see §8. Nothing in §8 may be enabled before the owner answers.

The Network product is the trust layer. It answers four questions, in this order:

1. Who is this patient, professional or organization?
2. Is this professional or organization verified enough to be shown or trusted?
3. Is there a *relationship* between them, and what does it allow?
4. Is there *consent* to see records — which is a separate question from 3, always.

> **Invariant the whole product rests on:** a relationship is not consent. Being
> connected to a doctor, being in the same family, or having an accepted referral
> grants no access to a record. Consent decides access; a relationship only decides
> who may be *asked*.

## 1. Actors

| Actor | Acts on | May | May never |
|---|---|---|---|
| Patient | own profile, connections, family, consent | connect to a professional or organization; accept or reject a connection; invite family; grant and revoke consent | see another patient's record, or act for another patient without a represented relationship |
| Professional | own profile, credentials, practice | request a patient connection; publish a profile once verified | appear publicly while unverified; read records without consent |
| Organization staff | one organization | maintain organization and facility records; invite members | act outside its own organization |
| Verification officer | platform | approve, reject or request more evidence on credentials and organizations | edit the clinical or billing content of what it verifies |
| Patient's delegate | one patient, time-bounded | everything the patient allows *by consent* | act after the relationship expires or is revoked |

## 2. Entity map

```
User ──1:1── Patient          (a person's health identity)
  │
  ├──1:n── Professional       (a clinician identity, holds credentials)
  │           └── ProfessionalCredential   (BMDC registration, degrees)
  │           └── ProfessionalScope        (what the professional may practise)
  │           └── ProfessionalPractice     (where they practise)
  │
  └──1:n── Membership ── Organization
                          └── HealthcareFacility ── Department
                          └── Workspace  (the working context a professional acts in)
```

Reference data the whole network reads: `Profession`, `Specialty`,
`OrganizationType`, `HealthcareDirectory` (the published projection).

Relationship edges, all separate from consent:

| Edge | Between | Lifecycle |
|---|---|---|
| `PatientConnection` | patient ↔ professional or organization | requested → accepted \| rejected → disconnected |
| `PatientRelationship` | patient ↔ patient (family, delegate) | pending → accepted \| declined \| expired → revoked |
| `Consent` | patient → professional or workspace, **with scopes** | requested → active \| denied → revoked \| expired |

## 3. State machines

**PatientConnection**

```
requested ──accept──▶ accepted ──disconnect──▶ disconnected
    └────reject──────▶ rejected
```

Rules: only the patient accepts or rejects a request addressed to them; either side
may disconnect an accepted connection; a rejected request may be asked again, a
disconnected one may be re-requested; every transition is audited.

**PatientRelationship (family / delegate)**

```
pending ──accept──▶ accepted ──revoke──▶ revoked
   ├──decline──▶ declined
   └──expire───▶ expired
```

Rules: acceptance records the relationship and **grants nothing**; a delegate acts
only inside `valid_from … valid_until`; revocation is immediate on the next request.

**Consent** — already implemented, do not rebuild

`requested → active → revoked | expired | denied`, carrying `consent_scopes`
(record kind × action) and `purpose` (`treatment`, `care_review`, `second_opinion`)
within a window of at most one year. Evidence and the enforcement points are recorded
in `docs/verification/GAP_CORRECTIONS.md`; `ConsentEvaluationService` is the only
place that decides access.

**Credential (verification)**

```
draft → submitted → under_review → approved | rejected → revoked
```

Rules: a professional is published in the directory only with an `approved`
credential; a rejected credential leaves the profile unpublished but does not
delete it; a revoked credential unpublishes on the next request.

## 4. What exists today

Measured 20 December 2026.

| Layer | Present | Notes |
|---|---|---|
| Routes | 13 resource groups under `/api/v1` (patients, patient-connections, specialties, professionals, professional-credentials, healthcare-organizations, healthcare-facilities, professions, organization-types, professional-scopes, professional-practice, providers, healthcare-directory) | All served; 1,159/1,159 active operations have a route |
| Tables | patient + organisation + credential + connection tables | Migrations present; identifiers and photo endpoints live |
| Enforcement | `ConsentEvaluationService` | The single access decision point; scope-aware |
| Provider screens | `patients` (16 pages), `practice` (5 pages) | Present, but several render a shared generic board |
| Portal screens | `providers/*` (5), `family/*` (6), `settings/consent` | Connection and family journeys exist |
| Admin screens | `organizations/*` (9), `professionals/verification`, `providers/verification`, `users/*` (7) | Verification consoles exist |

## 5. Open gaps inside this product

These are the ones this product still owes, independent of other products.

| # | Gap | Severity |
|---|---|---|
| N-01 | **Fixed 20 Dec.** The reviewer's reason is recorded and exposed, but the professional never saw it. `VerificationStatus` now shows the reason and the remedy on the credentials page. | closed |
| N-02 | **Already enforced — not a gap.** `UpdateProfessionalProfile` refuses a change to `public_name` or `profession_code` while published or under review (409). | closed |
| N-03 | Patient connection requests have no notification path proven end to end | S2 |
| N-04 | A delegate's rights are described in prose but no screen shows the delegate what they may do | S2 |
| N-05 | No duplicate-patient detection or merge (tracker 108, 0/4) | S1 — two records for one person is a clinical safety issue |
| N-06 | Directory listing shows verified professionals only, but nothing proves an organization's profiles are equally gated | S2 |

## 6. Acceptance for this product

A build of this product is done when all of these hold:

1. A professional registers, submits a BMDC credential, is approved, and appears in
   the public directory — and does **not** appear before approval.
2. Editing an approved professional's public facts returns the profile to review
   (closes N-02).
3. A patient requests a connection, the professional accepts, and both sides see the
   accepted connection — with no record visible to the professional.
4. The patient grants scoped consent, the professional can then read exactly those
   record kinds, and revoking it refuses the next request.
5. A family invitation is accepted; the invitee still sees nothing until consent is
   granted separately.
6. A verification officer rejects a credential with a reason, and the professional
   sees that reason (closes N-01).
7. Negative tests: a professional outside the workspace, a revoked consent, an
   expired relationship and an unverified profile are each refused, not merely hidden.

## 7. Build order inside this product

| Step | Work | Closes |
|---|---|---|
| 1 | ~~Credential rejection reason~~ — done with no schema change: the reason is read from `verification-requests`, which already carries it | N-01 |
| 2 | ~~Re-review on edit~~ — already enforced server-side; nothing to build | N-02 |
| 3 | Connection request notifications proven end to end | N-03 |
| 4 | Delegate capability view (what a delegate may and may not do) | N-04 |
| 5 | Duplicate detection + merge proposal (needs owner decision D-03) | N-05 |
| 6 | Organization profile gating proof | N-06 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| D-03 | Patient identifier policy: NID, BRN, health ID, passport, local MRN — and what identity a patient gets when none exists | N-05, duplicate merge |
| NW-01 | Who may reject a credential, and must a rejection reason be shown to the professional verbatim or as a category? | N-01 |
| NW-02 | Does editing any approved public fact force re-review, or only the credential-bearing facts (registration number, specialty, qualifications)? | N-02 |
| NW-03 | May a patient connect to an organization directly, or only to a named professional? | connection model |
| NW-04 | Family/delegate: who may invite, what evidence is required, and when does delegate authority end | N-04 |

Until NW-01 and NW-02 are answered, steps 1 and 2 are built against the
recommended defaults below, and the screens say so:

- **NW-01 recommended default:** a rejection carries a structured reason code plus
  optional free text; the professional sees both.
- **NW-02 recommended default:** re-review is forced only for credential-bearing
  facts; cosmetic changes (photo, bio) publish immediately.
