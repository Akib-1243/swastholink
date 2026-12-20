# Ecosystem v1.0 — plan review and evidence-based revision

**Reviewed:** 20 December 2026 · `ECOSYSTEM_V1_PLAN.md` (191 lines), `WEB_V1_PLAN.md`
(332 lines), `FEATURE_WORKFLOW.md` (284 lines), plus the 12 product stubs, all
measurements re-run from the tree, and external research cited at each claim.

**Verdict:** the plans are unusually good — research-led, flow-mapped, with status
machines and an API inventory that marks Exists/Extend/New. Three things in them are
now **false or obsolete**, and fixing those three changes the order of work.

---

## 1. What the plans get right — keep this

- **Status flows per resource** (`WEB_V1_PLAN.md` §6.2) — draft → published → suspended,
  with "no hard delete of anything public or used". That rule is the reason the audit
  trail can be trusted later.
- **"Relationship is not consent"** stated as an invariant in the ecosystem plan and
  enforced by `ConsentEvaluationService`.
- **Testing layers** (`§5`) — backend feature, contract parity, app, journey, security,
  browser. The definition of done per feature is concrete, not aspirational.
- **The decision lists (D1–D8)** are the right shape: each names what it blocks.
- **Vendor research discipline** — "Vendor pages describe themselves; treat them as
  claims." That sentence should survive into every future plan.

---

## 2. Three things that are now false

### 2.1 The plans assume the bottleneck is endpoints. It is not.

`FEATURE_WORKFLOW.md` is built on DO-01: _backend and packages first, then pages_. The
premise was that routes were missing. Measured today by running the framework:

```
php artisan route:list --json   →  1132 routes, 1124 under /api/v1
registry entries                 1173  (14 REPLACED by design)
active operations                1159
served                           1159
unserved                            0
```

**There is nothing left to build in the API.** `WEB_V1_PLAN.md` §6 still lists ~20
routes as **New** (schedule-plan pause/resume/end, slot block/open/cancel, package
archive, professional suspend, catalogue fields, public articles/pages/job-openings).
Those are genuine additions, but they are _plan proposals_, not gaps — and they should
be weighted against the fact that **869 operations still sit at
`PENDING_CONTRACT_REVIEW`** versus 290 `OWNER_APPROVED`.

Consequence: "backend first" no longer sequences anything. The binding constraint moved
from _routes_ to _approved contracts + verified behaviour_.

### 2.2 "469 pages" and "Provider 199" do not match the tree

The ecosystem plan states page counts of Web 30, Account 39, Portal 97, Provider 199,
Admin 104 = 469. Re-counted: `apps/provider` page files number **191**, and the
`apps/portal` count of 97 and `apps/admin` of 104 do match. The total is therefore
**461, not 469**. Small, but it is the kind of number that gets quoted in a submission.

Also, the plan's sentence _"None still contains only `PLANNED:`"_ is contradicted by
`OPEN_GAPS.md`, which records **346 `PLANNED:` files** in the tree. Both cannot be true.

### 2.3 The FHIR target version in the plan does not match what Bangladesh publishes

`docs/ecosystem/README.md` (decision D-02) proposes **"BD Core FHIR IG v0.5.0
(Trial Use)"** as the canonical exchange contract. The jurisdiction package that
actually exists is:

> **`bd.fhir.core | 0.2.0`** — _"A base FHIR implementation guide for Bangladesh is
> under development."_ — [FHIR package registry, Bangladesh jurisdiction](https://packages.fhir.org/jurisdictions/BD)

There is no v0.5.0 published. Any code written against a v0.5.0 profile set would target
something that does not exist. **D-02 needs re-answering against 0.2.0.**

---

## 3. What the external evidence says — and what it changes

### 3.1 Bangladesh already has the architecture SwasthoLink is rebuilding

The DGHS **Shared Health Record (SHR)** programme documents exactly the components the
product's Connect product is heading toward
([SHR HIE](https://en.info.shr.dghs.gov.bd/hie/)):

| SHR component                                          | SwasthoLink equivalent                        | Status                         |
| ------------------------------------------------------ | --------------------------------------------- | ------------------------------ |
| **HL7 FHIR R4** as the exchange standard               | planned FHIR facade                           | not built                      |
| **ICD-10**, upgrading to ICD-11                        | terminology cache (icd-11, loinc, ucum, dgda) | built                          |
| **LOINC** for lab results                              | `master_data_entries` namespace               | built                          |
| **DICOM** for imaging                                  | imaging module, no DICOMweb                   | partial                        |
| **SNOMED-CT** "under discussion"                       | scoped in code (`snomed-ct`)                  | ahead of the national position |
| **CCDS** (Citizen Core Data Structure)                 | `patient_identifiers`                         | partial                        |
| **Provider Registry** (public + private professionals) | `professionals` + credentials                 | built                          |
| **Facility Registry** (all institutions)               | `healthcare_facilities`                       | built                          |
| **Population Registry** from Health IDs                | not modelled                                  | missing                        |
| **Geolocation Registry**                               | facilities carry location                     | partial                        |

**Two implications the plan does not draw:**

1. SwasthoLink's professional and facility registries duplicate national registries that
   SHR is standing up. The product should plan to **reference DGHS identifiers**, not
   become a competing registry. That is a change to the Connect strategy, not a feature.
2. The national FHIR posture is _deliberately incremental_: no mandate, no standards
   body, no funding, no deadlines, with **Discharge Summary** and **International
   Patient Summary (IPS)** as the only active use cases
   ([State of FHIR Survey 2026 via jurisdiction registry](https://packages.fhir.org/jurisdictions/BD)).
   Building a full resource-by-resource FHIR facade is therefore **premature**. Build the
   Discharge Summary and IPS profiles only, and stop there until the IG matures.

### 3.2 What ABDM teaches, from a peer-reviewed account

[PMC11629033](https://pmc.ncbi.nlm.nih.gov/articles/PMC11629033/) (South and Southeast
Asia perspectives, 2024) records the numbers and the lesson:

- ABHA health ID — a number shareable freely while the data stays protected.
- **268,000+ professionals and 229,000+ facilities** in national registries.
- The consent artefact lets a person decide _how, when, where and which record types_
  move between providers — the patient is the switch, not the institution.
- India's NHA acts as a **consent manager, not a data repository**.
- The stated lesson: _"building an integrated data ecosystem instead of disparate
  information systems"_, and policy should favour _"technology solutions centered on
  patients, such as personal health records."_

**What this changes:** SwasthoLink's consent model already matches ABDM's shape
(`consent_scopes` = record kind × action, `purpose`, window). That is the single
strongest part of the product and should be _showcased_, not rebuilt. The gap is that
nothing in the product demonstrates **consent as an artefact a patient can see and
revoke**, end to end, in a browser. That demonstration is worth more than another module.

The same paper also warns against skipping context — Chesterton's Fence — and flags the
digital divide (literacy, broadband). For Bangladesh that argues for the Portal working
on a low-end Android phone before it looks impressive on a laptop.

### 3.3 What 47 studies of patient portals say about what to build first

[PMC8459217](https://pmc.ncbi.nlm.nih.gov/articles/PMC8459217/) — updated systematic
review, 3,456 records screened, 47 studies included:

| Finding             | Detail                                                                                                                                                                                  |
| ------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Health outcomes     | **11 studies, generally positive** — better monitoring, improved patient–doctor interaction, improved HbA1c control, higher medication adherence (strongest in asthma and rheumatology) |
| Service utilisation | **15 studies, mixed** — do not promise efficiency savings                                                                                                                               |
| Who uses portals    | utilisation **rises with age and with female gender** — the opposite of the usual tech assumption                                                                                       |
| Main barrier        | **privacy and data-security concern**, and lack of time                                                                                                                                 |
| Main facilitator    | **access to clinical data and laboratory results**                                                                                                                                      |

**What this changes — and it is the biggest single correction to the plan:** the
strongest evidence-backed adoption driver is _seeing your own results and records_. Not
AI, not the marketplace, not telemedicine. `WEB_V1_PLAN` puts the public directory first
(defensible — it is a marketplace), but the **Portal's results-and-records experience
must be treated as a first-class priority**, because it is the one thing with evidence
behind it.

The barrier finding also has a design consequence: privacy controls must be **visible
early**, not buried in settings. A patient who cannot see who has opened their record
assumes the worst.

Accessibility is not optional either — WCAG 2.2 AA for portals is now the baseline
expectation, covering authentication, session timeouts, clinical data tables and file
uploads ([Qrolic Health](https://qrolichealth.com/blog/patient-portal-ux-design-best-practices)).

---

## 4. The revised plan

The plan keeps the five apps, the 12 products, and DO-01's _spirit_ (backend before
pages) — but re-anchors each phase to a **verifiable gate** instead of a wave number.

### Phase 0 — Truth and safety (1–2 days, do this first)

| Task                                    | Why it blocks everything                                                           | Done when                      |
| --------------------------------------- | ---------------------------------------------------------------------------------- | ------------------------------ |
| Commit the working tree                 | **374 files uncommitted**, including ten provider screens and three corrected docs | `git status` clean             |
| Run CI on PostgreSQL 16                 | every suite so far ran on SQLite or a disposable container                         | CI green on the branch         |
| One browser journey                     | no 20-Dec screen has been opened against a live API                                | doctor goes public, end to end |
| Confirm the 6 `MediaAssetTest` failures | named in both plans as pre-existing                                                | cause identified or fixed      |
| Recount in the tracker                  | already done — 1159/1159                                                           | docs agree                     |

**Gate:** a person can sign in and complete one real journey in a browser.

### Phase 1 — Consent as a demonstrated artefact (Portal + Provider)

The product's strongest idea, and the one that is currently invisible.

- Patient grants scoped consent to a provider, sees it listed with scopes and window.
- Provider's read succeeds; the access appears in the patient's access log.
- Patient revokes; the very next read is refused.
- Family relationship exists and **still grants nothing**.

**Gate:** the four-step sequence above passes in Playwright, with a screenshot of the
refusal. Nothing else in the product matters if this does not hold.

### Phase 2 — Results and records (the evidence-backed driver)

- Lab result released → appears in Portal with the report.
- Trend view for repeated measurements.
- Document upload and viewing.
- Health passport generated from real data.

**Gate:** a synthetic patient sees a report the same day a clinician signs it.

### Phase 3 — Public directory completion (Web F6–F8)

Specialities, public content (news/help/FAQ/legal/careers), provider and admin forms for
the new fields. Answers "can a new doctor reach a public profile without a human?"

**Gate:** registration → credential → approval → public page, unassisted.

### Phase 4 — Booking, end to end (already built; make it verifiable)

The appointment machinery exists and is complete. This phase is _proof_, not build:
requested → confirmed → check-in → complete → encounter, across Web, Account, Portal and
Provider.

### Phase 5 — Money (needs D2: payment provider)

Invoices, intents, refunds exist as screens. Wire a real gateway decision, or state
plainly that payments are synthetic-only.

### Phase 6 — Organisation operations

Inpatient chain, supply, pharmacy dispensing — built screens, unverified behaviour.

### Phase 7 — Connect, narrowly

**Only** Discharge Summary + IPS, against `bd.fhir.core 0.2.0`, referencing DGHS provider
and facility identifiers. No wider FHIR facade until the IG publishes a stable version.

### Phase 8 — Intelligence

Unchanged: blocked on D-09 (approved model + evaluation gate). Last.

### What I would cut or defer from the current plan

| Item                                     | Why                                                                     |
| ---------------------------------------- | ----------------------------------------------------------------------- |
| Full FHIR resource facade                | No national mandate, no IG stability, no funding; build 2 profiles only |
| Reviews (F-later)                        | Needs moderation that does not exist; hidden until then — leave hidden  |
| Marketplace orders/fulfilment/promotions | No demand signal; Supply and Access already cover the need              |
| Claims and insurance                     | Cash market for v1 (the ecosystem blueprint already says P3)            |
| AI, all 18 operations                    | Blocked on D-09; building UI for a disabled service is waste            |

---

## 5. Corrections to make in the existing documents

| Document                   | Line/claim                                          | Correction                                                             |
| -------------------------- | --------------------------------------------------- | ---------------------------------------------------------------------- |
| `ECOSYSTEM_V1_PLAN.md`     | "Provider 199 … 469 pages"                          | Provider is **191**; total **461**                                     |
| `ECOSYSTEM_V1_PLAN.md`     | "None still contains only `PLANNED:`"               | **346 `PLANNED:` files** remain per `OPEN_GAPS.md`                     |
| `ECOSYSTEM_V1_PLAN.md`     | DO-01 "backend first" as the sequencing rule        | API is complete (1159/1159); re-anchor to contracts + verification     |
| `docs/ecosystem/README.md` | D-02 "BD Core FHIR IG v0.5.0"                       | published package is **`bd.fhir.core 0.2.0`**; re-decide               |
| `WEB_V1_PLAN.md` §6        | ~20 routes marked "New"                             | correct as _proposals_; state that the active registry is fully served |
| `WEB_V1_PLAN.md` §8        | "Six `MediaAssetTest` failures … predate this plan" | keep, but add: **unverified this session** — nobody re-ran them        |
| `FEATURE_TRACKER.md`       | Finance rows `0/N`                                  | finance screens were wired 20 Dec                                      |
| `OPEN_GAPS.md`             | "342 ops unserved"                                  | **0 unserved** (already corrected in place)                            |

---

## 6. One consolidated decision list

The three plans carry D1–D8 (ecosystem), D-01–D-10 (blueprint) and NW-01–NW-04
(Network spec). They overlap. Consolidated, in the order they block work:

| #   | Decision                                                                              | Blocks                                               | Recommend                                                                                              |
| --- | ------------------------------------------------------------------------------------- | ---------------------------------------------------- | ------------------------------------------------------------------------------------------------------ |
| 1   | **D-03** Patient identifier policy (NID, BRN, health ID, MRN, and identity when none) | duplicate merge, population registry, CCDS alignment | adopt CCDS + DGHS health ID reference; local MRN as fallback                                           |
| 2   | **D2** Payment gateway (bKash / Nagad / SSLCommerz) and when payment is taken         | Phase 5                                              | SSLCommerz for card + mobile; pay at visit, not at booking                                             |
| 3   | **D-02** FHIR target                                                                  | Phase 7                                              | `bd.fhir.core 0.2.0`, Discharge Summary + IPS only                                                     |
| 4   | **D1** SMS provider for OTP and reminders                                             | Account phone verification                           | any local aggregator; cost is per-SMS                                                                  |
| 5   | **D3 / NW-04** Family and guardian rules, age at which authority ends                 | Portal family                                        | guardian until 18, then patient re-grants                                                              |
| 6   | **D4 / D5** Booking mode per plan; cancellation window and no-show rule               | booking statuses                                     | plan-set mode (already built); 2-hour cancellation window                                              |
| 7   | **D8** Results released at once, or after clinician review                            | Portal results                                       | **at once for labs, after review for imaging** — matches the "preliminary vs final" rule already built |
| 8   | **D-09** AI model and evaluation gate                                                 | Phase 8                                              | defer entirely                                                                                         |
| 9   | **D6** Home-sample areas                                                              | tests/packages                                       | a fixed city list, editable by admin                                                                   |
| 10  | **D-09-adjacent** SMTP/mail for verification                                          | Account onboarding                                   | Mailpit locally, provider later                                                                        |

---

## 7. What I would say in one paragraph

The plans are better than most student projects' documentation and better than plenty of
professional ones. Their weakness is inherited: they were written when the API was the
bottleneck, and it no longer is. **Every active operation is served; none of it is
proven in a browser.** So the highest-value next action is not another plan, another
module or another screen — it is _committing the work, running CI on PostgreSQL, and
walking one consent journey from a patient's tap to a clinician's refusal_. After that,
build toward the one thing the evidence supports: a patient seeing their own results and
who has read their record.

---

## Sources

- [Bangladesh SHR — Health Information Exchange](https://en.info.shr.dghs.gov.bd/hie/)
- [FHIR jurisdiction profile: Bangladesh (State of FHIR Survey 2026)](https://packages.fhir.org/jurisdictions/BD)
- [Digital health in LMICs, South and Southeast Asia — PMC11629033](https://pmc.ncbi.nlm.nih.gov/articles/PMC11629033/)
- [Impact of digital patient portals: updated systematic review — PMC8459217](https://pmc.ncbi.nlm.nih.gov/articles/PMC8459217/)
- [Patient portal UX and adoption](https://qrolichealth.com/blog/patient-portal-ux-design-best-practices)
- [HL7 FHIR consent for health data sharing (2026)](https://www.sciencedirect.com/science/article/pii/S1386505626001450)
