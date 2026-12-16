# SwasthoLink Network

## Preserved product requirements

Owning/participating domains: Platform, HealthcareNetwork, Governance, SharedServices. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Platform: AccessManagement, Audit, Authentication, Authorization, Configuration, Identity, Invitations, Locations, MasterData, Memberships, Organizations, Participation, Security, Verification, Workspaces; HealthcareNetwork: HealthcareDirectory, HealthcareFacilities, HealthcareOrganizations, OrganizationTypes, PatientConnections, PatientRelationships, Patients, ProfessionalCredentials, ProfessionalPractice, ProfessionalScopes, Professionals, Professions, Providers, Specialties; Governance: AIGovernance, Assurance, ClinicalSafety, Complaints, Compliance, Disputes, IncidentManagement, Policies, QualityManagement, RiskManagement; SharedServices: Communication, DocumentManagement, Messaging, Notifications, Search, Support, Webhooks, Workflow.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Participant / ecosystem operator.

**Workflow:** Discover verified entities; establish scoped participation; exchange authorized referral or coordination request; track handover.

**Acceptance:** Relationship is not consent; verify recipient membership; record acceptance, rejection and revocation.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
