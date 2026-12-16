# SwasthoLink Intelligence

## Preserved product requirements

Owning/participating domains: Intelligence, Analytics. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Intelligence: AIFeedback, AIReview, AISettings, AIUsage, Assistance, AssistedTasks, AssistedWorkflows, Conversations, KnowledgeAccess; Analytics: BusinessAnalytics, ClinicalAnalytics, Dashboards, OperationalAnalytics, PopulationHealth, Reporting.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Authorized requester / clinical reviewer.

**Workflow:** Submit purpose-bound task; retrieve permitted sources; generate draft; validate evidence; review and disclose if allowed.

**Acceptance:** No autonomous clinical action; reject unsupported sources; handle outage without fabricating result.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
