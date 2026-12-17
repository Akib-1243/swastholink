# Finance — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## ServicePricing

Implementation boundary: `services/api/app/Modules/Finance/ServicePricing`.
Owned table definitions: service_prices (SL-DB-135)

| Operation ID | Method/path                                  | Purpose                           |
| ------------ | -------------------------------------------- | --------------------------------- |
| SL-API-440   | `GET /api/v1/finance/service-pricing`        | List scoped records               |
| SL-API-441   | `GET /api/v1/finance/service-pricing/{id}`   | Read scoped record                |
| SL-API-442   | `POST /api/v1/finance/service-pricing`       | Create authorized record/request  |
| SL-API-443   | `PATCH /api/v1/finance/service-pricing/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Estimates

Implementation boundary: `services/api/app/Modules/Finance/Estimates`.
Owned table definitions: estimates (SL-DB-136), estimate_items (SL-DB-137)

| Operation ID | Method/path                                   | Purpose                          |
| ------------ | --------------------------------------------- | -------------------------------- |
| SL-API-444   | `GET /api/v1/finance/estimates`               | List scoped records              |
| SL-API-445   | `GET /api/v1/finance/estimates/{id}`          | Read scoped record               |
| SL-API-446   | `POST /api/v1/finance/estimates`              | Create authorized record/request |
| SL-API-953   | `POST /api/v1/finance/estimates/{id}/send`    | Send: estimate                   |
| SL-API-954   | `POST /api/v1/finance/estimates/{id}/accept`  | Accept: estimate                 |
| SL-API-955   | `POST /api/v1/finance/estimates/{id}/decline` | Decline: estimate                |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Charges

Implementation boundary: `services/api/app/Modules/Finance/Charges`.
Owned table definitions: charges (SL-DB-138)

| Operation ID | Method/path                              | Purpose                          |
| ------------ | ---------------------------------------- | -------------------------------- |
| SL-API-447   | `GET /api/v1/finance/charges`            | List scoped records              |
| SL-API-448   | `GET /api/v1/finance/charges/{id}`       | Read scoped record               |
| SL-API-449   | `POST /api/v1/finance/charges`           | Create authorized record/request |
| SL-API-956   | `POST /api/v1/finance/charges/{id}/void` | Void: charge                     |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Billing

Implementation boundary: `services/api/app/Modules/Finance/Billing`.
Owned table definitions: billing_accounts (SL-DB-139)

| Operation ID | Method/path                               | Purpose                          |
| ------------ | ----------------------------------------- | -------------------------------- |
| SL-API-450   | `GET /api/v1/finance/billing`             | List scoped records              |
| SL-API-451   | `GET /api/v1/finance/billing/{id}`        | Read scoped record               |
| SL-API-452   | `POST /api/v1/finance/billing`            | Create authorized record/request |
| SL-API-957   | `POST /api/v1/finance/billing/{id}/close` | Close: billing account           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Invoicing

Implementation boundary: `services/api/app/Modules/Finance/Invoicing`.
Owned table definitions: invoices (SL-DB-140), invoice_items (SL-DB-141), tax_rates (SL-DB-269)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-453   | `GET /api/v1/finance/invoicing`             | List scoped records              |
| SL-API-454   | `GET /api/v1/finance/invoicing/{id}`        | Read scoped record               |
| SL-API-455   | `POST /api/v1/finance/invoicing`            | Create authorized record/request |
| SL-API-958   | `POST /api/v1/finance/invoicing/{id}/issue` | Issue: invoice                   |
| SL-API-959   | `POST /api/v1/finance/invoicing/{id}/void`  | Void: invoice                    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Payments

Implementation boundary: `services/api/app/Modules/Finance/Payments`.
Owned table definitions: payments (SL-DB-142), payment_provider_events (SL-DB-270)

| Operation ID | Method/path                                     | Purpose                |
| ------------ | ----------------------------------------------- | ---------------------- |
| SL-API-456   | `POST /api/v1/finance/payments/intents`         | intents                |
| SL-API-457   | `GET /api/v1/finance/payments/{id}`             | {id}                   |
| SL-API-458   | `GET /api/v1/finance/payments`                  | Read projection        |
| SL-API-960   | `POST /api/v1/finance/payments/{id}/cancel`     | Cancel: payment        |
| SL-API-961   | `POST /api/v1/finance/payments/provider-events` | Create provider events |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Refunds

Implementation boundary: `services/api/app/Modules/Finance/Refunds`.
Owned table definitions: refunds (SL-DB-143)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-459   | `GET /api/v1/finance/refunds`               | List scoped records              |
| SL-API-460   | `GET /api/v1/finance/refunds/{id}`          | Read scoped record               |
| SL-API-461   | `POST /api/v1/finance/refunds`              | Create authorized record/request |
| SL-API-462   | `POST /api/v1/finance/refunds/{id}/approve` | {id}/approve                     |
| SL-API-962   | `POST /api/v1/finance/refunds/{id}/decline` | Decline: refund                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Insurance

Implementation boundary: `services/api/app/Modules/Finance/Insurance`.
Owned table definitions: insurers (SL-DB-144)

| Operation ID | Method/path                            | Purpose                          |
| ------------ | -------------------------------------- | -------------------------------- |
| SL-API-463   | `GET /api/v1/finance/insurance`        | List scoped records              |
| SL-API-464   | `GET /api/v1/finance/insurance/{id}`   | Read scoped record               |
| SL-API-465   | `POST /api/v1/finance/insurance`       | Create authorized record/request |
| SL-API-963   | `PATCH /api/v1/finance/insurance/{id}` | Change an insurer                |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Coverage

Implementation boundary: `services/api/app/Modules/Finance/Coverage`.
Owned table definitions: insurance_coverages (SL-DB-145)

| Operation ID | Method/path                           | Purpose                           |
| ------------ | ------------------------------------- | --------------------------------- |
| SL-API-466   | `GET /api/v1/finance/coverage`        | List scoped records               |
| SL-API-467   | `GET /api/v1/finance/coverage/{id}`   | Read scoped record                |
| SL-API-468   | `POST /api/v1/finance/coverage`       | Create authorized record/request  |
| SL-API-469   | `PATCH /api/v1/finance/coverage/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Claims

Implementation boundary: `services/api/app/Modules/Finance/Claims`.
Owned table definitions: claims (SL-DB-146), claim_items (SL-DB-147)

| Operation ID | Method/path                               | Purpose                          |
| ------------ | ----------------------------------------- | -------------------------------- |
| SL-API-470   | `GET /api/v1/finance/claims`              | List scoped records              |
| SL-API-471   | `GET /api/v1/finance/claims/{id}`         | Read scoped record               |
| SL-API-472   | `POST /api/v1/finance/claims`             | Create authorized record/request |
| SL-API-473   | `POST /api/v1/finance/claims/{id}/submit` | {id}/submit                      |
| SL-API-474   | `POST /api/v1/finance/claims/{id}/review` | {id}/review                      |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Reimbursements

Implementation boundary: `services/api/app/Modules/Finance/Reimbursements`.
Owned table definitions: reimbursements (SL-DB-148)

| Operation ID | Method/path                                        | Purpose                          |
| ------------ | -------------------------------------------------- | -------------------------------- |
| SL-API-475   | `GET /api/v1/finance/reimbursements`               | List scoped records              |
| SL-API-476   | `GET /api/v1/finance/reimbursements/{id}`          | Read scoped record               |
| SL-API-477   | `POST /api/v1/finance/reimbursements`              | Create authorized record/request |
| SL-API-964   | `POST /api/v1/finance/reimbursements/{id}/receive` | Receive: reimbursement           |
| SL-API-965   | `POST /api/v1/finance/reimbursements/{id}/cancel`  | Cancel: reimbursement            |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Receivables

Implementation boundary: `services/api/app/Modules/Finance/Receivables`.
Owned table definitions: No own table. Read from invoices (SL-DB-140) and payments (SL-DB-142).

A read view. SL-API-480 is under review. See [MO-06](../../architecture/ARCHITECTURE_DECISIONS.md#module-ownership-decisions).

| Operation ID | Method/path                            | Purpose                          |
| ------------ | -------------------------------------- | -------------------------------- |
| SL-API-478   | `GET /api/v1/finance/receivables`      | List scoped records              |
| SL-API-479   | `GET /api/v1/finance/receivables/{id}` | Read scoped record               |
| SL-API-480   | `POST /api/v1/finance/receivables`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Payables

Implementation boundary: `services/api/app/Modules/Finance/Payables`.
Owned table definitions: payables (SL-DB-150)

| Operation ID | Method/path                                  | Purpose                          |
| ------------ | -------------------------------------------- | -------------------------------- |
| SL-API-481   | `GET /api/v1/finance/payables`               | List scoped records              |
| SL-API-482   | `GET /api/v1/finance/payables/{id}`          | Read scoped record               |
| SL-API-483   | `POST /api/v1/finance/payables`              | Create authorized record/request |
| SL-API-966   | `POST /api/v1/finance/payables/{id}/approve` | Approve: payable                 |
| SL-API-967   | `POST /api/v1/finance/payables/{id}/pay`     | Pay: payable                     |
| SL-API-968   | `POST /api/v1/finance/payables/{id}/cancel`  | Cancel: payable                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Compensation

Implementation boundary: `services/api/app/Modules/Finance/Compensation`.
Owned table definitions: compensation_entries (SL-DB-151)

| Operation ID | Method/path                                      | Purpose                          |
| ------------ | ------------------------------------------------ | -------------------------------- |
| SL-API-484   | `GET /api/v1/finance/compensation`               | List scoped records              |
| SL-API-485   | `GET /api/v1/finance/compensation/{id}`          | Read scoped record               |
| SL-API-486   | `POST /api/v1/finance/compensation`              | Create authorized record/request |
| SL-API-969   | `POST /api/v1/finance/compensation/{id}/approve` | Approve: compensation entry      |
| SL-API-970   | `POST /api/v1/finance/compensation/{id}/pay`     | Pay: compensation entry          |
| SL-API-971   | `POST /api/v1/finance/compensation/{id}/cancel`  | Cancel: compensation entry       |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Commissions

Implementation boundary: `services/api/app/Modules/Finance/Commissions`.
Owned table definitions: commissions (SL-DB-152)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-487   | `GET /api/v1/finance/commissions`               | List scoped records              |
| SL-API-488   | `GET /api/v1/finance/commissions/{id}`          | Read scoped record               |
| SL-API-489   | `POST /api/v1/finance/commissions`              | Create authorized record/request |
| SL-API-972   | `POST /api/v1/finance/commissions/{id}/settle`  | Settle: commission               |
| SL-API-973   | `POST /api/v1/finance/commissions/{id}/reverse` | Reverse: commission              |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Settlements

Implementation boundary: `services/api/app/Modules/Finance/Settlements`.
Owned table definitions: settlements (SL-DB-153), settlement_items (SL-DB-271)

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-490   | `GET /api/v1/finance/settlements`                 | List scoped records              |
| SL-API-491   | `GET /api/v1/finance/settlements/{id}`            | Read scoped record               |
| SL-API-492   | `POST /api/v1/finance/settlements`                | Create authorized record/request |
| SL-API-974   | `POST /api/v1/finance/settlements/{id}/receive`   | Receive: settlement              |
| SL-API-975   | `POST /api/v1/finance/settlements/{id}/reconcile` | Reconcile: settlement            |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Accounting

Implementation boundary: `services/api/app/Modules/Finance/Accounting`.
Owned table definitions: ledger_accounts (SL-DB-154)

| Operation ID | Method/path                                  | Purpose                          |
| ------------ | -------------------------------------------- | -------------------------------- |
| SL-API-493   | `GET /api/v1/finance/accounting`             | List scoped records              |
| SL-API-494   | `GET /api/v1/finance/accounting/{id}`        | Read scoped record               |
| SL-API-495   | `POST /api/v1/finance/accounting`            | Create authorized record/request |
| SL-API-976   | `POST /api/v1/finance/accounting/{id}/close` | Close: ledger account            |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Ledgers

Implementation boundary: `services/api/app/Modules/Finance/Ledgers`.
Owned table definitions: journal_entries (SL-DB-155), journal_lines (SL-DB-156)

| Operation ID | Method/path                              | Purpose                |
| ------------ | ---------------------------------------- | ---------------------- |
| SL-API-496   | `GET /api/v1/finance/ledgers`            | List scoped records    |
| SL-API-497   | `GET /api/v1/finance/ledgers/{id}`       | Read scoped record     |
| SL-API-977   | `POST /api/v1/finance/ledgers`           | Create a journal entry |
| SL-API-978   | `POST /api/v1/finance/ledgers/{id}/post` | Post: journal entry    |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FinancialReconciliation

Implementation boundary: `services/api/app/Modules/Finance/FinancialReconciliation`.
Owned table definitions: financial_reconciliations (SL-DB-157)

| Operation ID | Method/path                                                | Purpose                           |
| ------------ | ---------------------------------------------------------- | --------------------------------- |
| SL-API-498   | `GET /api/v1/finance/financial-reconciliation`             | List scoped records               |
| SL-API-499   | `GET /api/v1/finance/financial-reconciliation/{id}`        | Read scoped record                |
| SL-API-979   | `POST /api/v1/finance/financial-reconciliation`            | Create a financial reconciliation |
| SL-API-980   | `POST /api/v1/finance/financial-reconciliation/{id}/close` | Close: financial reconciliation   |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## FinancialReporting

Implementation boundary: `services/api/app/Modules/Finance/FinancialReporting`.
Owned table definitions: financial_report_runs (SL-DB-158)

| Operation ID | Method/path                                    | Purpose                   |
| ------------ | ---------------------------------------------- | ------------------------- |
| SL-API-500   | `GET /api/v1/finance/financial-reporting`      | List scoped records       |
| SL-API-501   | `GET /api/v1/finance/financial-reporting/{id}` | Read scoped record        |
| SL-API-981   | `POST /api/v1/finance/financial-reporting`     | Create a financial report |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
