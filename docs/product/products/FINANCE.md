# SwasthoLink Finance

## Preserved product requirements

Owning/participating domains: Finance. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Finance: Accounting, Billing, Charges, Claims, Commissions, Compensation, Coverage, Estimates, FinancialReconciliation, FinancialReporting, Insurance, Invoicing, Ledgers, Payables, Payments, Receivables, Refunds, Reimbursements, ServicePricing, Settlements.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Payer / billing officer / finance reviewer.

**Workflow:** Create invoice; authorize payment through approved provider; reconcile signed callback; issue refund or dispute; close ledger period.

**Acceptance:** Idempotent posting; balanced journal; no raw card data; prevent double refunds and unauthorized adjustments.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
