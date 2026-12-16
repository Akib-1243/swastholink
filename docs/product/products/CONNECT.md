# SwasthoLink Connect

## Preserved product requirements

Owning/participating domains: Interoperability. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Interoperability: ConnectionManagement, DataExchange, DataTransformation, ExternalOrganizations, ExternalSystems, IntegrationGateway, PatientMatching, Reconciliation, Synchronization.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Partner system operator / integration reviewer.

**Workflow:** Register connection; validate credentials and profile; map identifiers; receive exchange; quarantine invalid payload; reconcile delivery.

**Acceptance:** No automatic patient merge; replay-safe processing; preserve original source and mapping evidence.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
