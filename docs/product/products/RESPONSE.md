# SwasthoLink Response

## Preserved product requirements

Owning/participating domains: MedicalResponse. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: MedicalResponse: ActiveResponses, Coverage, Dispatch, FleetManagement, MedicalHandovers, MedicalTransfers, MedicalTransportation, PrehospitalCare, Readiness, Responders, ResponseAssignments, ResponseIncidents, ResponseRequests.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Requester / dispatcher / response partner.

**Workflow:** Submit request; verify location and availability; triage by qualified staff; dispatch; acknowledge; hand over.

**Acceptance:** Never imply dispatch without acknowledgement; show verified emergency alternatives; escalate unavailable providers.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
