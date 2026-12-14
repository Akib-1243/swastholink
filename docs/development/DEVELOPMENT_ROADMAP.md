# SwasthoLink — Development Roadmap

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

**Scope guard:** This guideline elaborates the supplied [master documentation](../../README.md). It does not authorize changes to existing routes, features, schemas or architecture. Unresolved choices require explicit reconciliation.

## Implementation sequence and gates

| Phase | Deliverable                                 | Exit gate                                                       |
| ----- | ------------------------------------------- | --------------------------------------------------------------- |
| 0     | Inventory, dependency locks, config, health | All five apps and two services build/start or blockers recorded |
| 1     | Identity, session, role/workspace           | Login/logout/expiry/denial tested                               |
| 2     | Discovery catalogue and profiles            | Six categories and stable filter/sort/page                      |
| 3     | Connections and consent                     | Accepted connection alone denied; grant/revoke verified         |
| 4     | Clinical records and projections            | Encounter + timeline/profile/graph/passport authorized          |
| 5     | Interoperability                            | Synthetic FHIR import, duplicate and rejection tests            |
| 6     | AI                                          | Grounded explanation or labelled demo, unsafe input handled     |
| 7     | Admin                                       | Verification and audit without blanket PHI                      |
| 8     | P1 support                                  | Booking/family/documents only after P0 stable                   |
| 9     | Release                                     | Clean demo deployment, security and E2E evidence                |

Each slice: acceptance -> routes/contracts -> migration -> policy/service -> tests -> SDK -> feature UI -> E2E -> status. No invented delivery dates. Prioritize working slice over 190 placeholder routes. Full expansion after MVP: deepen Health/Professional/Structure/Provider/Care/Access/Connect/Intelligence/Network, then Response, Finance and Supply with separate safety/governance validation. Scope change requires ADR and migration plan. Keep 19-domain full registry as planning reference.

## Application of this guideline

The phase labels here are the supplied roadmap labels; this revision does not replace them with another planning sequence or change P0/P1/P2 priorities.

## D16/D20 — engineering gates before hosted demo

Follow existing roadmap and scope. Audit source and lockfiles, run native local servers, establish Neon/Laravel and Account with Web rewrites, prove a second app's login/logout and mount compatibility, then remaining apps and AI; run existing vertical-slice acceptance, recovery and local demo fallback. Prioritization does not remove other MVP inventory.

## v1.1 engineering alignment

Follow the [F01–F12 gate register](../../README.md) and approved D01–D20 baseline. Preserve the existing specification above, including all feature, route, schema and design boundaries. Reconcile actual consumers and contracts before changes; unresolved compatibility is a blocker, not authority to expand scope. No implementation evidence is asserted by this refinement.
