# SwasthoLink — Authorization

**Status:** Specification; implementation and release evidence are tracked separately.

## Decision algorithm

1. Authenticate current session and active identity.
2. Resolve participation and requested workspace from trusted server context.
3. Validate active membership and explicit action capability.
4. Load resource through scoped query; match patient and tenant.
5. For patient data, enforce active consent or explicitly approved policy basis, recipient, purpose, scope, time and action.
6. Deny by default; record safe audit event. Recheck on writes, downloads, share resolution and AI dispatch/output access.

## Proposed access matrix

| Actor                 | Allowed candidate                                    | Not implied                      |
| --------------------- | ---------------------------------------------------- | -------------------------------- |
| Guest                 | Published discovery                                  | Record access                    |
| Patient               | Own records, connection requests, own consent        | Edit clinician-signed records    |
| Delegate              | Explicit delegated scopes                            | All family data                  |
| Professional          | Assigned workspace and authorized patient operations | Other patients or own privileges |
| Workspace manager     | Membership/configuration within capability           | Clinical access by title         |
| Verification reviewer | Review submitted evidence                            | Clinical records                 |
| Platform admin        | Governance and scoped audit                          | Blanket clinical read            |
| Integration service   | Approved connection and exchange scope               | Arbitrary patient lookup         |
| AI service            | Minimal supplied authorized context                  | Persistent patient query/write   |

Capabilities use explicit action names, e.g. proposed `clinical.encounter.create`, `privacy.consent.revoke`, `interoperability.exchange.retry`. Register approved capability IDs in contracts and backend; do not infer access from string prefix. Roles are bundles, not universal bypass. Frontend can() only controls presentation. Laravel policies enforce object and field access; no client-supplied grant. RLS optional defense-in-depth after tests. Negative test matrix: missing role, wrong patient, wrong workspace, expired/revoked consent, unauthorized delegate, forged ID, admin without clinical grant, stale session. Each must deny without exposing existence or sensitive data.

## D09 — policy enforcement

RBAC capabilities plus ABAC current attributes and ReBAC relationships; consent remains independent. Scope before filtering/pagination/counts, current primary authority for revocation, no universal administrator bypass. Workspace selection is request context, not a grant. Current resource and field authorization on every protected disclosure; UI permissions are hints only. No new roles or capabilities inferred from this guideline.

### Family relationships

A family relationship is not a clinical capability, consent grant, or proof of legal authority. A relationship may inform relationship-based authorization only under an owner-approved policy; clinical authorization and consent remain independently enforced for every protected action. Adult delegation, child guardian eligibility, age transition and any applicable legal exceptions, identity/relationship evidence, approval, expiry, revocation authority and dispute handling remain unresolved. Do not infer access from parenthood or family status, and do not assume guardian authority automatically ends at age 18.

## Deployment migration and AI scope

Same-origin routing is not authorization. Laravel remains authority for every business operation; UI guards and CORS are not access control. Do not retire the existing direct-origin protection until end-to-end security tests pass. The pgvector adapter requires explicit patient and document-version scope from an authorized Laravel caller, filters before ranking, and does not establish consent by itself. Recheck access before disclosing results; no browser route to FastAPI.
