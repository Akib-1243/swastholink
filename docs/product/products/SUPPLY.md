# SwasthoLink Supply

## Preserved product requirements

Owning/participating domains: SupplyChain. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: SupplyChain: Batches, Distribution, Inventory, Procurement, ProductCatalog, PurchaseOrders, Recalls, Receiving, Requisitions, Returns, StockTransfers, Suppliers, Warehouses.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Procurement officer / supplier / inventory custodian.

**Workflow:** Approve purchase; receive lot and expiry; record stock movement; issue/return; reconcile physical counts.

**Acceptance:** Prevent negative stock unless specifically authorized; quarantine expired stock; trace lot recalls.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
