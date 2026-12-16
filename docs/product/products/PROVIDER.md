# SwasthoLink Provider

## Preserved product requirements

Owning/participating domains: Clinical, Diagnostics, MedicationManagement, HealthcareOperations. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Clinical: Allergies, CarePlans, ClinicalDecisionSupport, ClinicalDocuments, ClinicalNotes, Conditions, Diagnoses, Encounters, Immunizations, Observations, PatientRecords, Procedures, Referrals; Diagnostics: DiagnosticOrders, DiagnosticProcessing, DiagnosticQuality, DiagnosticReports, DiagnosticResults, Imaging, Laboratory, SpecimenManagement, TestCatalog; MedicationManagement: MedicationAdministration, MedicationCatalog, MedicationDispensing, MedicationReconciliation, MedicationSafety, Prescriptions, Refills; HealthcareOperations: AdmissionManagement, BedManagement, BloodServices, CriticalCare, DepartmentManagement, DischargeManagement, EmergencyManagement, EquipmentManagement, FacilityManagement, InpatientManagement, InstitutionalManagement, NursingManagement, OperatingRoomManagement, OutpatientManagement, QueueManagement, TransferManagement, WardManagement, WorkforceManagement.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](../BUSINESS_RULES.md), [route registry](../../api/ROUTE_REGISTRY.md) and [schema](../../database/DATABASE_SCHEMA.md).

## Proposed operational specification

**Actors:** Authorized care team / facility operator.

**Workflow:** Register encounter; assign care team; document orders; sign and amend; coordinate discharge.

**Acceptance:** Deny outside care relationship or scope; preserve signed history; validate handovers.

**Open decisions:** exact state machine, actor/permission matrix, price or entitlement (where applicable), service-level commitments and clinical/legal partner approval. No unapproved transition or fee may be enabled. Link each approved workflow to page IDs, operation IDs, table IDs and tests.
