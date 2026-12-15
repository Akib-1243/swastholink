# Contract finalization

**Status:** Proposed full-product requirement; approval and executable evidence pending.

Preserve existing envelope and compatibility until approved migration. For each operation define operation ID, exact request and response JSON schemas, required fields, unknown-field rejection, auth scheme and CSRF, object and tenant scope, status-specific errors, sensitive-field suppression, pagination, idempotency and examples. Distinguish create 201, accepted 202, completed action 200/204; never guess asynchronous behavior. Use 409 for actual concurrency/state conflict and 422 for invalid fields, subject to existing contract reconciliation. Decide money units at boundary and convert exactly to persisted minor units; no binary floats. Inventory OpenAPI is not a release schema or SDK input.
