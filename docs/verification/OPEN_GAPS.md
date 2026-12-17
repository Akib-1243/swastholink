# Remaining gaps — no production claim

| Gap                              | Required completion                                                                                                                             |
| -------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| 466 page records                 | Exact field, validation, state transition, permission and approved API bindings; candidate matches are not bindings.                            |
| 769 Laravel and 18 AI operations | Approve concrete request/response schemas, statuses, authorization and examples. Inventory OpenAPI deliberately has no release success schemas. |
| 277 registered tables            | Reconcile actual migrations, constraints, FK, indexes, state enums and precision; execute and test migrations in isolated DB.                   |
| 215 modules                      | Confirm domain ownership, actual code, integration and tests.                                                                                   |
| 12 products                      | Finalize commercial, workflow, clinical and partner policies.                                                                                   |
| Infrastructure                   | Approve vendor terms, architecture changes, budgets and actual hosting configuration.                                                           |
| Compliance                       | Qualified legal and clinical review; no verified compliance.                                                                                    |
| Historical structure             | Reconcile candidate paths against actual repository; no source code supplied.                                                                   |

Page records with nonempty literal read suggestions: 200/465. Explicit endpoint strings matched in integration prose: 2/465 (text matches only). All 465 require binding review, including pages that may be static. No fabricated field-level completion.

## Patient portal phases 1 to 11, 17 December 2026

The patient portal phases are built and verified on the local workspace. The gaps below are what the local evidence does not establish.

| Gap | Why it is still open |
| --- | -------------------- |
| Hosted browser journeys | The portal journeys for family members, emergency contacts, notifications, health tracking, messaging, billing and support ran against the local stack only. No hosted run is recorded. |
| Synthetic browser persistence | Persistence, authorization, consent removal and failure behaviour were checked with component and feature tests, not with a scripted browser session that reloaded the page after each write. |
| PostgreSQL parity | The Laravel suite ran on the in-memory SQLite configuration. The concurrent booking and idempotency paths have earlier PostgreSQL evidence but no run with the phase 9 modules included. |
| Independent security review | The suite includes the origin, authorization, audit and rate-limit checks the project defines. No third-party review is recorded. |
| Deployed AI | The AI path is local and synthetic. Deployed environments stay disabled, no external model is connected, and the OpenRouter qualification is outstanding. |
| Release deployment | No hosted deployment, staging migration or rollback rehearsal is recorded for these phases. |

The gap counts in the first table follow the registry as it stands. The 466 page records include the portal's new share index and support request pages, and the 769 Laravel operations include the phase 9 routes.
