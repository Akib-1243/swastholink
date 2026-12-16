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

| Operation ID | Method/path                               | Purpose                          |
| ------------ | ----------------------------------------- | -------------------------------- |
| SL-API-506   | `GET /api/v1/supply-chain/inventory`      | List scoped records              |
| SL-API-507   | `GET /api/v1/supply-chain/inventory/{id}` | Read scoped record               |
| SL-API-508   | `POST /api/v1/supply-chain/inventory`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Batches

Implementation boundary: `services/api/app/Modules/SupplyChain/Batches`.
Owned table definitions: product_batches (SL-DB-161)

| Operation ID | Method/path                             | Purpose                          |
| ------------ | --------------------------------------- | -------------------------------- |
| SL-API-509   | `GET /api/v1/supply-chain/batches`      | List scoped records              |
| SL-API-510   | `GET /api/v1/supply-chain/batches/{id}` | Read scoped record               |
| SL-API-511   | `POST /api/v1/supply-chain/batches`     | Create authorized record/request |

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

| Operation ID | Method/path                                 | Purpose                           |
| ------------ | ------------------------------------------- | --------------------------------- |
| SL-API-516   | `GET /api/v1/supply-chain/suppliers`        | List scoped records               |
| SL-API-517   | `GET /api/v1/supply-chain/suppliers/{id}`   | Read scoped record                |
| SL-API-518   | `POST /api/v1/supply-chain/suppliers`       | Create authorized record/request  |
| SL-API-519   | `PATCH /api/v1/supply-chain/suppliers/{id}` | Update allowlisted mutable fields |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Procurement

Implementation boundary: `services/api/app/Modules/SupplyChain/Procurement`.
Owned table definitions: procurement_cases (SL-DB-164)

| Operation ID | Method/path                                 | Purpose                          |
| ------------ | ------------------------------------------- | -------------------------------- |
| SL-API-520   | `GET /api/v1/supply-chain/procurement`      | List scoped records              |
| SL-API-521   | `GET /api/v1/supply-chain/procurement/{id}` | Read scoped record               |
| SL-API-522   | `POST /api/v1/supply-chain/procurement`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Requisitions

Implementation boundary: `services/api/app/Modules/SupplyChain/Requisitions`.
Owned table definitions: requisitions (SL-DB-165), requisition_items (SL-DB-166)

| Operation ID | Method/path                                  | Purpose                          |
| ------------ | -------------------------------------------- | -------------------------------- |
| SL-API-523   | `GET /api/v1/supply-chain/requisitions`      | List scoped records              |
| SL-API-524   | `GET /api/v1/supply-chain/requisitions/{id}` | Read scoped record               |
| SL-API-525   | `POST /api/v1/supply-chain/requisitions`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## PurchaseOrders

Implementation boundary: `services/api/app/Modules/SupplyChain/PurchaseOrders`.
Owned table definitions: purchase_orders (SL-DB-167), purchase_order_items (SL-DB-168)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-526   | `GET /api/v1/supply-chain/purchase-orders`      | List scoped records              |
| SL-API-527   | `GET /api/v1/supply-chain/purchase-orders/{id}` | Read scoped record               |
| SL-API-528   | `POST /api/v1/supply-chain/purchase-orders`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Receiving

Implementation boundary: `services/api/app/Modules/SupplyChain/Receiving`.
Owned table definitions: receipts (SL-DB-169), receipt_items (SL-DB-170)

| Operation ID | Method/path                               | Purpose                          |
| ------------ | ----------------------------------------- | -------------------------------- |
| SL-API-529   | `GET /api/v1/supply-chain/receiving`      | List scoped records              |
| SL-API-530   | `GET /api/v1/supply-chain/receiving/{id}` | Read scoped record               |
| SL-API-531   | `POST /api/v1/supply-chain/receiving`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## StockTransfers

Implementation boundary: `services/api/app/Modules/SupplyChain/StockTransfers`.
Owned table definitions: stock_transfers (SL-DB-171), stock_transfer_items (SL-DB-172)

| Operation ID | Method/path                                     | Purpose                          |
| ------------ | ----------------------------------------------- | -------------------------------- |
| SL-API-532   | `GET /api/v1/supply-chain/stock-transfers`      | List scoped records              |
| SL-API-533   | `GET /api/v1/supply-chain/stock-transfers/{id}` | Read scoped record               |
| SL-API-534   | `POST /api/v1/supply-chain/stock-transfers`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Distribution

Implementation boundary: `services/api/app/Modules/SupplyChain/Distribution`.
Owned table definitions: distribution_orders (SL-DB-173), distribution_items (SL-DB-174)

| Operation ID | Method/path                                  | Purpose                          |
| ------------ | -------------------------------------------- | -------------------------------- |
| SL-API-535   | `GET /api/v1/supply-chain/distribution`      | List scoped records              |
| SL-API-536   | `GET /api/v1/supply-chain/distribution/{id}` | Read scoped record               |
| SL-API-537   | `POST /api/v1/supply-chain/distribution`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Returns

Implementation boundary: `services/api/app/Modules/SupplyChain/Returns`.
Owned table definitions: stock_returns (SL-DB-175)

| Operation ID | Method/path                             | Purpose                          |
| ------------ | --------------------------------------- | -------------------------------- |
| SL-API-538   | `GET /api/v1/supply-chain/returns`      | List scoped records              |
| SL-API-539   | `GET /api/v1/supply-chain/returns/{id}` | Read scoped record               |
| SL-API-540   | `POST /api/v1/supply-chain/returns`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.

## Recalls

Implementation boundary: `services/api/app/Modules/SupplyChain/Recalls`.
Owned table definitions: product_recalls (SL-DB-176)

| Operation ID | Method/path                             | Purpose                          |
| ------------ | --------------------------------------- | -------------------------------- |
| SL-API-541   | `GET /api/v1/supply-chain/recalls`      | List scoped records              |
| SL-API-542   | `GET /api/v1/supply-chain/recalls/{id}` | Read scoped record               |
| SL-API-543   | `POST /api/v1/supply-chain/recalls`     | Create authorized record/request |

Review gate: confirm field-level DTO, object scope, allowed lifecycle transitions and failure recovery for every operation. No generic CRUD assumption.
