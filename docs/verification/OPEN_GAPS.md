# Remaining gaps — no production claim

## AKIB and develop integration

Laravel registers 573 of 1058 active business operations, leaving 485. Of 213 modules with active operations, 111 still have unserved operations. This is a route registration count. End-to-end, PostgreSQL and hosted release checks remain open. The integration preserves develop migration history. AKIB-only databases require a disposable rebuild.

| Gap                               | Required completion                                                                                                                             |
| --------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------- |
| 465 page records                  | Exact field, validation, state transition, permission and approved API bindings; candidate matches are not bindings.                            |
| 1058 Laravel and 18 AI operations | Approve concrete request/response schemas, statuses, authorization and examples. Inventory OpenAPI deliberately has no release success schemas. |
| 277 registered tables               | Reconcile actual migrations, constraints, FK, indexes, state enums and precision; execute and test migrations in isolated DB.                   |
| 215 modules                       | Confirm domain ownership, actual code, integration and tests.                                                                                   |
| 12 products                       | Finalize commercial, workflow, clinical and partner policies.                                                                                   |
| Infrastructure                    | Approve vendor terms, architecture changes, budgets and actual hosting configuration.                                                           |
| Compliance                        | Qualified legal and clinical review; no verified compliance.                                                                                    |
| Historical structure              | Reconcile candidate paths against actual repository; no source code supplied.                                                                   |

Page records with nonempty literal read suggestions: 200/465. Explicit endpoint strings matched in integration prose: 2/465 (text matches only). All 465 require binding review, including pages that may be static. No fabricated field-level completion.

## Operations missing from the registry

Found on 2026-12-16 by comparing the operation registry with the data dictionary. The owner approved the missing operations on 2026-12-17 ([DO-03](../architecture/ARCHITECTURE_DECISIONS.md#delivery-order-decision)), and they are now in the registry as SL-API-838 to 1069. Most change a status; the others fill a table that nothing could fill.

They are planned, not built. Remove one, or add another, when the contract of its module shows it. These modules still only read their table, because another module or a job writes it: `Platform/Audit`, `Interoperability/DataTransformation` and `Intelligence/AIUsage`.

### Found while building the platform, network and privacy setup

- `Locations`, `MasterData` and `DataRetention` have a create operation in the registry, but it is not built, so their lists start empty.
- Only `catalog.manage` can read master data, so ordinary forms cannot list districts yet.
- A data request can be sent, but the operations that let staff answer it are not built. The 30-day limit needs legal approval.
- The account page `invitations` needs the operation that lists the invitations a person received; it is registered, not built.
- No one decided which workspace settings exist. `time_zone` and `week_starts_on` are the only two accepted.

## Patient portal verification still open

Hosted browser journeys, synthetic browser persistence, PostgreSQL parity, independent security review, deployed AI qualification and release rehearsal remain open. See [implementation status](IMPLEMENTATION_STATUS.md).
