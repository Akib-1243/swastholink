# SupplyChain — module specifications

Source-derived ownership and route inventory; candidate persistence, DTOs and access must be approved. Every mutation requires an authorized transition, transaction/concurrency decision, audit and negative tests. Read operations require scoped projection and disclosure tests.

## ProductCatalog

Implementation boundary: `services/api/app/Modules/SupplyChain/ProductCatalog`.
Owned table definitions: products (SL-DB-159)

| Operation ID | Method/path                                       | Purpose                           |
| ------------ | ------------------------------------------------- | --------------------------------- |
| SL-API-502   | `GET /api/v1/supply-chain/product-catalog`        | List scoped records               |
| SL-API-503   | `GET /api/v1/supply-chain/product-catalog/{id}`   | Read scoped record                |
| SL-API-504   | `POST /api/v1/supply-chain/product-catalog`       | Create authorized record/request  |
| SL-API-505   | `PATCH /api/v1/supply-chain/product-catalog/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Inventory

Implementation boundary: `services/api/app/Modules/SupplyChain/Inventory`.
Owned table definitions: stock_movements (SL-DB-162), stock_balances (SL-DB-272), stock_counts (SL-DB-273), stock_count_items (SL-DB-274)

| Operation ID | Method/path                                                    | Purpose                          |
| ------------ | -------------------------------------------------------------- | -------------------------------- |
| SL-API-506   | `GET /api/v1/supply-chain/inventory`                           | List scoped records              |
| SL-API-507   | `GET /api/v1/supply-chain/inventory/{id}`                      | Read scoped record               |
| SL-API-508   | `POST /api/v1/supply-chain/inventory`                          | Create authorized record/request |
| SL-API-982   | `GET /api/v1/supply-chain/inventory/counts`                    | List or read counts              |
| SL-API-983   | `POST /api/v1/supply-chain/inventory/counts`                   | Create counts                    |
| SL-API-984   | `POST /api/v1/supply-chain/inventory/counts/{countId}/submit`  | Submit: counts                   |
| SL-API-985   | `POST /api/v1/supply-chain/inventory/counts/{countId}/approve` | Approve: counts                  |
| SL-API-986   | `POST /api/v1/supply-chain/inventory/counts/{countId}/cancel`  | Cancel: counts                   |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Batches

Implementation boundary: `services/api/app/Modules/SupplyChain/Batches`.
Owned table definitions: product_batches (SL-DB-161)

| Operation ID | Method/path                                         | Purpose                          |
| ------------ | --------------------------------------------------- | -------------------------------- |
| SL-API-509   | `GET /api/v1/supply-chain/batches`                  | List scoped records              |
| SL-API-510   | `GET /api/v1/supply-chain/batches/{id}`             | Read scoped record               |
| SL-API-511   | `POST /api/v1/supply-chain/batches`                 | Create authorized record/request |
| SL-API-987   | `POST /api/v1/supply-chain/batches/{id}/quarantine` | Quarantine: batch                |
| SL-API-988   | `POST /api/v1/supply-chain/batches/{id}/release`    | Release: batch                   |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Warehouses

Implementation boundary: `services/api/app/Modules/SupplyChain/Warehouses`.
Owned table definitions: warehouses (SL-DB-160)

| Operation ID | Method/path                                  | Purpose                           |
| ------------ | -------------------------------------------- | --------------------------------- |
| SL-API-512   | `GET /api/v1/supply-chain/warehouses`        | List scoped records               |
| SL-API-513   | `GET /api/v1/supply-chain/warehouses/{id}`   | Read scoped record                |
| SL-API-514   | `POST /api/v1/supply-chain/warehouses`       | Create authorized record/request  |
| SL-API-515   | `PATCH /api/v1/supply-chain/warehouses/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Suppliers

Implementation boundary: `services/api/app/Modules/SupplyChain/Suppliers`.
Owned table definitions: suppliers (SL-DB-163)

| Operation ID | Method/path                                        | Purpose                           |
| ------------ | -------------------------------------------------- | --------------------------------- |
| SL-API-516   | `GET /api/v1/supply-chain/suppliers`               | List scoped records               |
| SL-API-517   | `GET /api/v1/supply-chain/suppliers/{id}`          | Read scoped record                |
| SL-API-518   | `POST /api/v1/supply-chain/suppliers`              | Create authorized record/request  |
| SL-API-519   | `PATCH /api/v1/supply-chain/suppliers/{id}`        | Update allowlisted mutable fields |
| SL-API-989   | `POST /api/v1/supply-chain/suppliers/{id}/approve` | Approve: supplier                 |
| SL-API-990   | `POST /api/v1/supply-chain/suppliers/{id}/suspend` | Suspend: supplier                 |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Procurement

Implementation boundary: `services/api/app/Modules/SupplyChain/Procurement`.
Owned table definitions: procurement_cases (SL-DB-164)

| Operation ID | Method/path                                           | Purpose                          |
| ------------ | ----------------------------------------------------- | -------------------------------- |
| SL-API-520   | `GET /api/v1/supply-chain/procurement`                | List scoped records              |
| SL-API-521   | `GET /api/v1/supply-chain/procurement/{id}`           | Read scoped record               |
| SL-API-522   | `POST /api/v1/supply-chain/procurement`               | Create authorized record/request |
| SL-API-991   | `POST /api/v1/supply-chain/procurement/{id}/complete` | Complete: procurement case       |
| SL-API-992   | `POST /api/v1/supply-chain/procurement/{id}/cancel`   | Cancel: procurement case         |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Requisitions

Implementation boundary: `services/api/app/Modules/SupplyChain/Requisitions`.
Owned table definitions: requisitions (SL-DB-165), requisition_items (SL-DB-166)

| Operation ID | Method/path                                           | Purpose                          |
| ------------ | ----------------------------------------------------- | -------------------------------- |
| SL-API-523   | `GET /api/v1/supply-chain/requisitions`               | List scoped records              |
| SL-API-524   | `GET /api/v1/supply-chain/requisitions/{id}`          | Read scoped record               |
| SL-API-525   | `POST /api/v1/supply-chain/requisitions`              | Create authorized record/request |
| SL-API-993   | `POST /api/v1/supply-chain/requisitions/{id}/submit`  | Submit: requisition              |
| SL-API-994   | `POST /api/v1/supply-chain/requisitions/{id}/approve` | Approve: requisition             |
| SL-API-995   | `POST /api/v1/supply-chain/requisitions/{id}/decline` | Decline: requisition             |
| SL-API-996   | `POST /api/v1/supply-chain/requisitions/{id}/cancel`  | Cancel: requisition              |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PurchaseOrders

Implementation boundary: `services/api/app/Modules/SupplyChain/PurchaseOrders`.
Owned table definitions: purchase_orders (SL-DB-167), purchase_order_items (SL-DB-168)

| Operation ID | Method/path                                              | Purpose                          |
| ------------ | -------------------------------------------------------- | -------------------------------- |
| SL-API-526   | `GET /api/v1/supply-chain/purchase-orders`               | List scoped records              |
| SL-API-527   | `GET /api/v1/supply-chain/purchase-orders/{id}`          | Read scoped record               |
| SL-API-528   | `POST /api/v1/supply-chain/purchase-orders`              | Create authorized record/request |
| SL-API-997   | `POST /api/v1/supply-chain/purchase-orders/{id}/approve` | Approve: purchase order          |
| SL-API-998   | `POST /api/v1/supply-chain/purchase-orders/{id}/send`    | Send: purchase order             |
| SL-API-999   | `POST /api/v1/supply-chain/purchase-orders/{id}/cancel`  | Cancel: purchase order           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Receiving

Implementation boundary: `services/api/app/Modules/SupplyChain/Receiving`.
Owned table definitions: receipts (SL-DB-169), receipt_items (SL-DB-170)

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-529   | `GET /api/v1/supply-chain/receiving`              | List scoped records              |
| SL-API-530   | `GET /api/v1/supply-chain/receiving/{id}`         | Read scoped record               |
| SL-API-531   | `POST /api/v1/supply-chain/receiving`             | Create authorized record/request |
| SL-API-1000  | `POST /api/v1/supply-chain/receiving/{id}/accept` | Accept: receipt                  |
| SL-API-1001  | `POST /api/v1/supply-chain/receiving/{id}/reject` | Reject: receipt                  |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## StockTransfers

Implementation boundary: `services/api/app/Modules/SupplyChain/StockTransfers`.
Owned table definitions: stock_transfers (SL-DB-171), stock_transfer_items (SL-DB-172)

| Operation ID | Method/path                                              | Purpose                          |
| ------------ | -------------------------------------------------------- | -------------------------------- |
| SL-API-532   | `GET /api/v1/supply-chain/stock-transfers`               | List scoped records              |
| SL-API-533   | `GET /api/v1/supply-chain/stock-transfers/{id}`          | Read scoped record               |
| SL-API-534   | `POST /api/v1/supply-chain/stock-transfers`              | Create authorized record/request |
| SL-API-1002  | `POST /api/v1/supply-chain/stock-transfers/{id}/send`    | Send: stock transfer             |
| SL-API-1003  | `POST /api/v1/supply-chain/stock-transfers/{id}/receive` | Receive: stock transfer          |
| SL-API-1004  | `POST /api/v1/supply-chain/stock-transfers/{id}/cancel`  | Cancel: stock transfer           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Distribution

Implementation boundary: `services/api/app/Modules/SupplyChain/Distribution`.
Owned table definitions: distribution_orders (SL-DB-173), distribution_items (SL-DB-174)

| Operation ID | Method/path                                            | Purpose                          |
| ------------ | ------------------------------------------------------ | -------------------------------- |
| SL-API-535   | `GET /api/v1/supply-chain/distribution`                | List scoped records              |
| SL-API-536   | `GET /api/v1/supply-chain/distribution/{id}`           | Read scoped record               |
| SL-API-537   | `POST /api/v1/supply-chain/distribution`               | Create authorized record/request |
| SL-API-1005  | `POST /api/v1/supply-chain/distribution/{id}/approve`  | Approve: distribution order      |
| SL-API-1006  | `POST /api/v1/supply-chain/distribution/{id}/dispatch` | Dispatch: distribution order     |
| SL-API-1007  | `POST /api/v1/supply-chain/distribution/{id}/deliver`  | Deliver: distribution order      |
| SL-API-1008  | `POST /api/v1/supply-chain/distribution/{id}/cancel`   | Cancel: distribution order       |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Returns

Implementation boundary: `services/api/app/Modules/SupplyChain/Returns`.
Owned table definitions: stock_returns (SL-DB-175)

| Operation ID | Method/path                                       | Purpose                          |
| ------------ | ------------------------------------------------- | -------------------------------- |
| SL-API-538   | `GET /api/v1/supply-chain/returns`                | List scoped records              |
| SL-API-539   | `GET /api/v1/supply-chain/returns/{id}`           | Read scoped record               |
| SL-API-540   | `POST /api/v1/supply-chain/returns`               | Create authorized record/request |
| SL-API-1009  | `POST /api/v1/supply-chain/returns/{id}/accept`   | Accept: stock return             |
| SL-API-1010  | `POST /api/v1/supply-chain/returns/{id}/reject`   | Reject: stock return             |
| SL-API-1011  | `POST /api/v1/supply-chain/returns/{id}/complete` | Complete: stock return           |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Recalls

Implementation boundary: `services/api/app/Modules/SupplyChain/Recalls`.
Owned table definitions: product_recalls (SL-DB-176)

| Operation ID | Method/path                                    | Purpose                          |
| ------------ | ---------------------------------------------- | -------------------------------- |
| SL-API-541   | `GET /api/v1/supply-chain/recalls`             | List scoped records              |
| SL-API-542   | `GET /api/v1/supply-chain/recalls/{id}`        | Read scoped record               |
| SL-API-543   | `POST /api/v1/supply-chain/recalls`            | Create authorized record/request |
| SL-API-1012  | `POST /api/v1/supply-chain/recalls/{id}/close` | Close: product recall            |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
