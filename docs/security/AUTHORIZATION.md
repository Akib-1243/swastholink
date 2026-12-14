# SwasthoLink — Authorization

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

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

## v1.1 engineering alignment

Follow the [F01–F12 gate register](../../README.md) and approved D01–D20 baseline. Preserve the existing specification above, including all feature, route, schema and design boundaries. Reconcile actual consumers and contracts before changes; unresolved compatibility is a blocker, not authority to expand scope. No implementation evidence is asserted by this refinement.

## Deployment migration and AI scope

Same-origin routing is not authorization. Laravel remains authority for every business operation; UI guards and CORS are not access control. Do not retire the existing direct-origin protection until end-to-end security tests pass. The pgvector adapter requires explicit patient and document-version scope from an authorized Laravel caller, filters before ranking, and does not establish consent by itself. Recheck access before disclosing results; no browser route to FastAPI.
