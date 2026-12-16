# SwasthoLink Structure

## Preserved product requirements

Owning/participating domains: HealthcareNetwork, Platform, HealthcareOperations. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: HealthcareNetwork: HealthcareDirectory, HealthcareFacilities, HealthcareOrganizations, OrganizationTypes, PatientConnections, PatientRelationships, Patients, ProfessionalCredentials, ProfessionalPractice, ProfessionalScopes, Professionals, Professions, Providers, Specialties; Platform: AccessManagement, Audit, Authentication, Authorization, Configuration, Identity, Invitations, Locations, MasterData, Memberships, Organizations, Participation, Security, Verification, Workspaces; HealthcareOperations: AdmissionManagement, BedManagement, BloodServices, CriticalCare, DepartmentManagement, DischargeManagement, EmergencyManagement, EquipmentManagement, FacilityManagement, InpatientManagement, InstitutionalManagement, NursingManagement, OperatingRoomManagement, OutpatientManagement, QueueManagement, TransferManagement, WardManagement, WorkforceManagement.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Organization owner / institutional reviewer.

**Workflow:** Register legal entity; verify facility; create workspaces; invite staff; manage organization lifecycle.

**Acceptance:** Suspension disables dependent privileged access without deleting clinical history; prevent self-approval.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
