# Remaining gaps — no production claim

| Gap                              | Required completion                                                                                                                             |
| -------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| 467 page records                 | Exact field, validation, state transition, permission and approved API bindings; candidate matches are not bindings.                            |
| 768 active registry operations | Approve concrete request/response schemas, statuses, authorization and examples. Inventory OpenAPI deliberately has no release success schemas. |
| 277 registered tables            | Reconcile actual migrations, constraints, FK, indexes, state enums and precision; execute and test migrations in isolated DB.                   |
| 213 modules with active operations | Confirm domain ownership, actual code, integration and tests.                      |
| 12 products                      | Finalize commercial, workflow, clinical and partner policies.                                                                                   |
| Infrastructure                   | Approve vendor terms, architecture changes, budgets and actual hosting configuration.                                                           |
| Compliance                       | Qualified legal and clinical review; no verified compliance.                                                                                    |
| Historical structure             | Reconcile candidate paths against actual repository; no source code supplied.                                                                   |

Page records with nonempty literal read suggestions: 200/466. Explicit endpoint strings matched in integration prose: 2/466 (text matches only). All 466 require binding review, including pages that may be static. No fabricated field-level completion.

Of the 768 active registry operations, 327 are served by a live route and 441 remain. Of the 213 modules that still have active operations, 72 serve every operation they define and 141 remain. The registry also lists 14 operations as replaced: they were never built, do the same job as another operation, and must not be built again, so they are counted as retired rather than as work left.

### Why the remaining 441 operations are blocked

The remaining operations were classified by the state of the code that would back them, not by their request fields alone.

| Blocker | Operations | What it means |
| --- | --- | --- |
| No module directory exists | 411 | The module has never been started. There is no model, policy, service or route to build on, and no table. Writing one now would mean inventing the domain. |
| The registry names a projection, not a table | 22 | The persistence candidate reads "projection / service; confirm mapping", so the registry itself does not say what data the operation reads. The mapping has to be decided before there is anything to implement. |
| The module has real code but its table is not migrated | 1 | The code is written and the table is designed, but no migration exists, so the operation cannot run. |
| The module has real code and its table is migrated | 6 | Only four of these six are buildable now. The other two need a request contract that the registry has not settled. |

Of the six in the last row, four are Privacy write operations whose request fields the registry lists but has not approved, and one is the receivables create, which the database design resolves by issuing an invoice instead. The sixth is the consultations create and complete pair, which is the next slice that can be built on settled ground.

Across the 441, 272 take no request body and so have no request contract to settle. Their blocker is the table and the module, not the contract. The data dictionary lists 222 tables as designed but not yet migrated, and those migrations are the first work, because a migration has to be reviewed against the design before an operation can read it.

## Patient portal phases 1 to 11, 17 December 2026

The patient portal phases are built and verified on the local workspace. The gaps below are what the local evidence does not establish.

| Gap | Why it is still open |
| --- | -------------------- |
| Hosted browser journeys | The portal journeys for family members, emergency contacts, notifications, health tracking, messaging, billing and support ran against the local stack only. The clinical entry, care plan, booking and order journeys have component and Laravel tests but no browser run at all, hosted or local. No hosted run is recorded. |
| Synthetic browser persistence | Persistence, authorization, consent removal and failure behaviour were checked with component and feature tests, not with a scripted browser session that reloaded the page after each write. |
| PostgreSQL parity | The Laravel suite ran on the in-memory SQLite configuration. The concurrent booking and idempotency paths have earlier PostgreSQL evidence but no run with the phase 9 modules included. The Clinical entry kinds, care plans, bookings, orders, service offerings, privacy preferences, data-subject requests and retention rules were exercised only through SQLite; their migrations and PostgreSQL check constraints are unverified. |
| Independent security review | The suite includes the origin, authorization, audit and rate-limit checks the project defines. No third-party review is recorded. |
| Deployed AI | The AI path is local and synthetic. Deployed environments stay disabled, no external model is connected, and the OpenRouter qualification is outstanding. |
| Release deployment | No hosted deployment, staging migration or rollback rehearsal is recorded for these phases. |

The gap counts in the first table follow the registry as it stands. The 467 page records include the portal's new share index and support request pages, and the 331 Laravel operations include the phase 9 routes, the privacy account routes, the invitation and department read-one routes, and the receivables reads.
