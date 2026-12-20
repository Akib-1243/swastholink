# SwasthoLink Supply

**Status:** specification v1 · 20 December 2026 · supersedes the 17-line stub.
**Method:** 13 supply modules, the route table, all 19 supply and pharmacy screens and their action coverage read from source this session.

Supply is the product where a mistake becomes a **batch of medicine in a patient's hand**. Its
acceptance names the whole chain, and the fourth item is the one that matters most:

> **Acceptance, verbatim:** *"Approve purchase; receive lot and expiry; record stock movement;
> issue/return; reconcile physical counts."*

A supply system's real job is **traceability**: given a batch number, know where every unit
went. That is what a recall depends on, and a recall is a patient-safety event, not an
inventory event.

## 1. Actors

| Actor | May | May never |
|---|---|---|
| Procurement officer | raise and submit a requisition, approve a purchase order, send it | receive the goods it ordered |
| Inventory custodian | record a stock movement, run a count, submit it | approve its own count |
| Warehouse | accept or reject a delivery, quarantine or release a batch, transfer stock | dispense to a patient |
| Pharmacist | dispense against a prescription, approve or decline a refill | release a quarantined batch |
| Platform | suspend a supplier | rewrite stock history |

## 2. Entity map

```
Supplier  → approve → active → suspend → suspended
ProductCatalog → Warehouse
        └── ProductBatch   (lot + expiry)   → quarantine ⇄ release
                 └── StockMovement          (every change is a movement, never an edit)
Requisition → submit → approve | decline → cancel
PurchaseOrder → approve → send → cancel
Receipt / Receiving  → accept | reject
StockReturn          → accept | reject → complete
StockTransfer        → send → receive | cancel
DistributionOrder    → approve → dispatch → deliver | cancel
StockCount           → submit → approve | cancel
ProcurementCase      → complete | cancel
ProductRecall        → ?
```

## 3. What is served

`routes/modules/supply-chain.php` under the `supply-chain` prefix, with lifecycle verbs
rather than CRUD:

| Group | Verbs |
|---|---|
| Product catalog | index, show, store, update |
| Warehouses | index, show, store, update |
| Batches | index, show, store, **quarantine, release** |
| Inventory | index, show, store (movement) |
| Stock counts | index, store, **submit, approve, cancel** |
| Requisitions | **submit, approve, decline, cancel** |
| Purchase orders | **approve, send, cancel** |
| Suppliers | **approve, suspend** |
| Procurement | **complete, cancel** |
| Distribution | index, show, store, **approve, dispatch, deliver, cancel** |
| Receiving | index, show, store, **accept, reject** |
| Returns | index, show, store, **accept, reject, complete** |
| Stock transfers | index, show, store, **send, receive, cancel** |
| Recalls | index, show, store, … |

The design is right in one important respect: **stock is a movement log, not an editable
number**. `StockMovementController::store` records a change; nothing patches a balance. That
is how you keep an audit trail that survives a discrepancy.

## 4. Measured: ten boards cannot move anything

**19 screens** exist — 15 under `supply/*` and 4 under `pharmacy/*`. All provider; **no admin
screen at all**. Action coverage:

| Board | Served verbs | Declared |
|---|---|---|
| Batches | `quarantine`, `release` | **✓ both** |
| Purchase orders | `approve`, `send`, `cancel` | **✓ all three** |
| Requisitions | `submit`, `approve`, `decline` | **✓ three** |
| Suppliers | `approve`, `suspend` | **✓ both** |
| Procurement | `complete` | **✓** |
| **Distribution** | `approve`, `dispatch`, `deliver`, `cancel` | **none** |
| **Receiving** | `accept`, `reject` | **none** |
| **Returns** | `accept`, `reject`, `complete` | **none** |
| **Stock transfers** | `send`, `receive`, `cancel` | **none** |
| **Recalls** | *(see below)* | **none** |
| Inventory / Catalog / Warehouses | store only | none (correct) |
| **Dispensing** | — | **none** |

Five boards can act; **ten cannot**. Four of the ten have served lifecycle verbs and simply
have no control, which is the same defect measured in Care (C-01), Access (A-01) and Connect
(CO-01): *the verb exists, the screen doesn't.*

## 5. Open gaps

| # | Gap | Severity |
|---|---|---|
| **SU-01** | **A recall has no control.** A `ProductRecall` can be created and nothing else. If a batch is recalled, the product cannot mark it recalled, cannot quarantine the affected stock, and cannot show where the batch was distributed. For a patient-safety event this is the worst possible state: a recall exists as a row and the medicine keeps moving. | **S1 — patient safety** |
| **SU-02** | **Receiving cannot be completed.** `accept`/`reject` are served with no control, so goods physically received never formally enter stock. The chain breaks at the moment goods arrive. | **S1** |
| **SU-03** | **Distribution cannot move.** `approve`/`dispatch`/`deliver`/`cancel` served, no control — stock cannot leave a warehouse through the product. | **S2** |
| **SU-04** | **Transfers cannot move.** `send`/`receive`/`cancel` served, no control. | **S2** |
| **SU-05** | **Dispensing has no control and no route.** The pharmacy dispensing board has zero actions, and no `medication-management/medication-dispensing` lifecycle routes were found in the supply route table — so medication leaving a pharmacy may be unrecorded, which breaks traceability at the last step before the patient. | **S1 — needs verification of the dispensing route** |
| **SU-06** | Returns `accept`/`reject`/`complete` served, no control. | S2 |
| SU-07 | No admin supply surface: a supplier is suspended from a hospital screen, never from the platform. | S3 |
| SU-08 | Batch expiry is stored and nothing surfaces a near-expiry or expired batch. Stock can sit until it is dispensed. | S2 |

## 6. Acceptance for this product

1. A recall can be raised, and the affected batch is quarantined in the same flow, with the
   movement recorded as a movement rather than an edit.
2. Given a recall, the screen shows which warehouses and distributions held the batch.
3. A delivery can be accepted or rejected, and acceptance creates the stock movement.
4. A distribution and a transfer can each be advanced to completion from the screen.
5. An expired batch cannot be dispensed, and near-expiry stock is visible before it lapses.
6. Negative: a custodian cannot approve their own stock count; a suspended supplier cannot
   receive a new purchase order.

## 7. Build order

| Step | Work | Closes |
|---|---|---|
| 1 | **Recall control**: create, and the affected-batch consequence | SU-01 |
| 2 | Receiving `accept`/`reject` | SU-02 |
| 3 | Distribution and transfer lifecycle actions | SU-03, SU-04 |
| 4 | Verify the dispensing route, then wire it | SU-05 |
| 5 | Returns actions | SU-06 |
| 6 | Expiry surfacing on batch and inventory screens | SU-08 |

## 8. Decisions the owner must make

| ID | Decision | Blocks |
|---|---|---|
| **SU-D1** | Does raising a recall automatically quarantine every batch of that product, or only the batches the user selects? | step 1 — the core safety rule |
| SU-D2 | May an expired batch be dispensed with an override, and who holds that capability? | SU-08 |
| SU-D3 | Must the person who receives goods differ from the person who approved the purchase order? | SU-02 |
| SU-D4 | Does a rejected delivery create a return automatically, or must one be raised by hand? | SU-02 |

Recommended defaults: **SU-D1** quarantine **every** batch of the recalled product in every
warehouse, automatically, and let the user release specific ones after inspection — the
default must fail safe, because a recall that misses a batch is the failure mode that harms
patients. **SU-D2** no override; an expired batch is quarantined, not authorised.
**SU-D3** yes, separation of duties. **SU-D4** automatically, so the goods are accounted for.
