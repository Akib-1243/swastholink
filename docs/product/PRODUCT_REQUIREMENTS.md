# Full product requirements (PRD/SRS)

This is the full-product requirements baseline v1.0. It defines intended scope and is not a claim that the product is implemented, deployed, or production-ready. The `/api/v1` route namespace is an API version, not a product release version.

All 12 products, 5 apps, 19 Laravel domains, 215 modules, 17 AI features, 276 business tables and 783 business API operations form one product scope. No hackathon-only acceptance or intentionally fake production workflow. Requirements are normative targets; integration details and regulated policies require review.

## Product coverage and acceptance

### SwasthoLink Health

Owning/participating domains: PersonalHealth, Clinical, Privacy. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: PersonalHealth: FamilyHealth, HealthGraph, HealthMonitoring, HealthPassport, HealthProfiles, HealthTimeline, MaternalHealth, PreventiveHealth; Clinical: Allergies, CarePlans, ClinicalDecisionSupport, ClinicalDocuments, ClinicalNotes, Conditions, Diagnoses, Encounters, Immunizations, Observations, PatientRecords, Procedures, Referrals; Privacy: AccessGrants, ConsentManagement, DataRetention, DataSubjectRequests, PrivacyPreferences, RecordSharing.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

Family access must keep relationship records separate from clinical authorization and consent; neither is implied by family status. Child guardian eligibility, adult delegation, age transition (including any applicable legal exceptions), evidence, approval, expiry, revocation and dispute handling require owner approval before a contract or implementation is finalized.

### SwasthoLink Professional

Owning/participating domains: HealthcareNetwork, Platform. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: HealthcareNetwork: HealthcareDirectory, HealthcareFacilities, HealthcareOrganizations, OrganizationTypes, PatientConnections, PatientRelationships, Patients, ProfessionalCredentials, ProfessionalPractice, ProfessionalScopes, Professionals, Professions, Providers, Specialties; Platform: AccessManagement, Audit, Authentication, Authorization, Configuration, Identity, Invitations, Locations, MasterData, Memberships, Organizations, Participation, Security, Verification, Workspaces.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Structure

Owning/participating domains: HealthcareNetwork, Platform, HealthcareOperations. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: HealthcareNetwork: HealthcareDirectory, HealthcareFacilities, HealthcareOrganizations, OrganizationTypes, PatientConnections, PatientRelationships, Patients, ProfessionalCredentials, ProfessionalPractice, ProfessionalScopes, Professionals, Professions, Providers, Specialties; Platform: AccessManagement, Audit, Authentication, Authorization, Configuration, Identity, Invitations, Locations, MasterData, Memberships, Organizations, Participation, Security, Verification, Workspaces; HealthcareOperations: AdmissionManagement, BedManagement, BloodServices, CriticalCare, DepartmentManagement, DischargeManagement, EmergencyManagement, EquipmentManagement, FacilityManagement, InpatientManagement, InstitutionalManagement, NursingManagement, OperatingRoomManagement, OutpatientManagement, QueueManagement, TransferManagement, WardManagement, WorkforceManagement.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Provider

Owning/participating domains: Clinical, Diagnostics, MedicationManagement, HealthcareOperations. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Clinical: Allergies, CarePlans, ClinicalDecisionSupport, ClinicalDocuments, ClinicalNotes, Conditions, Diagnoses, Encounters, Immunizations, Observations, PatientRecords, Procedures, Referrals; Diagnostics: DiagnosticOrders, DiagnosticProcessing, DiagnosticQuality, DiagnosticReports, DiagnosticResults, Imaging, Laboratory, SpecimenManagement, TestCatalog; MedicationManagement: MedicationAdministration, MedicationCatalog, MedicationDispensing, MedicationReconciliation, MedicationSafety, Prescriptions, Refills; HealthcareOperations: AdmissionManagement, BedManagement, BloodServices, CriticalCare, DepartmentManagement, DischargeManagement, EmergencyManagement, EquipmentManagement, FacilityManagement, InpatientManagement, InstitutionalManagement, NursingManagement, OperatingRoomManagement, OutpatientManagement, QueueManagement, TransferManagement, WardManagement, WorkforceManagement.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Care

Owning/participating domains: CareDelivery, Clinical. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: CareDelivery: Appointments, CareCoordination, CareEnrollment, CareEpisodes, CareEscalations, CarePrograms, CareTasks, CareTransitions, CareVisits, Caregivers, Consultations, FollowUps, HomeCare, MedicationSupport, PatientEngagement, Rehabilitation, Scheduling, Telehealth; Clinical: Allergies, CarePlans, ClinicalDecisionSupport, ClinicalDocuments, ClinicalNotes, Conditions, Diagnoses, Encounters, Immunizations, Observations, PatientRecords, Procedures, Referrals.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Response

Owning/participating domains: MedicalResponse. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: MedicalResponse: ActiveResponses, Coverage, Dispatch, FleetManagement, MedicalHandovers, MedicalTransfers, MedicalTransportation, PrehospitalCare, Readiness, Responders, ResponseAssignments, ResponseIncidents, ResponseRequests.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Access

Owning/participating domains: HealthcareAccess, ContentManagement. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: HealthcareAccess: Availability, Bookings, Discovery, Fulfillment, HealthcarePackages, Listings, Offerings, Orders, Promotions, Reservations, Reviews, ServiceCatalog; ContentManagement: Announcements, Articles, Banners, FeaturedContent, Media, Pages, SEO.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Finance

Owning/participating domains: Finance. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Finance: Accounting, Billing, Charges, Claims, Commissions, Compensation, Coverage, Estimates, FinancialReconciliation, FinancialReporting, Insurance, Invoicing, Ledgers, Payables, Payments, Receivables, Refunds, Reimbursements, ServicePricing, Settlements.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Supply

Owning/participating domains: SupplyChain. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: SupplyChain: Batches, Distribution, Inventory, Procurement, ProductCatalog, PurchaseOrders, Recalls, Receiving, Requisitions, Returns, StockTransfers, Suppliers, Warehouses.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Connect

Owning/participating domains: Interoperability. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Interoperability: ConnectionManagement, DataExchange, DataTransformation, ExternalOrganizations, ExternalSystems, IntegrationGateway, PatientMatching, Reconciliation, Synchronization.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Intelligence

Owning/participating domains: Intelligence, Analytics. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Intelligence: AIFeedback, AIReview, AISettings, AIUsage, Assistance, AssistedTasks, AssistedWorkflows, Conversations, KnowledgeAccess; Analytics: BusinessAnalytics, ClinicalAnalytics, Dashboards, OperationalAnalytics, PopulationHealth, Reporting.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

### SwasthoLink Network

Owning/participating domains: Platform, HealthcareNetwork, Governance, SharedServices. Cross-domain ownership is a proposed mapping, not a new module registry.

Required module coverage: Platform: AccessManagement, Audit, Authentication, Authorization, Configuration, Identity, Invitations, Locations, MasterData, Memberships, Organizations, Participation, Security, Verification, Workspaces; HealthcareNetwork: HealthcareDirectory, HealthcareFacilities, HealthcareOrganizations, OrganizationTypes, PatientConnections, PatientRelationships, Patients, ProfessionalCredentials, ProfessionalPractice, ProfessionalScopes, Professionals, Professions, Providers, Specialties; Governance: AIGovernance, Assurance, ClinicalSafety, Complaints, Compliance, Disputes, IncidentManagement, Policies, QualityManagement, RiskManagement; SharedServices: Communication, DocumentManagement, Messaging, Notifications, Search, Support, Webhooks, Workflow.

Acceptance: each applicable page and operation supports the real authorized workflow, durable state, lifecycle transitions, negative access tests and audit; verify the owning tables and cross-product integration. See [business rules](BUSINESS_RULES.md), [route registry](../api/ROUTE_REGISTRY.md) and [schema](../database/DATABASE_SCHEMA.md).

## Core non-functional requirements

All public/private surfaces must have responsive accessible interaction, real loading/empty/error states and no fabricated success. Enforce least privilege, tenant boundaries, clinical consent and provenance, secure storage, encrypted transport, lifecycle retention, operational monitoring, recovery and audit. Production workload targets, availability, RPO/RTO and data retention must be approved and tested before release; do not invent numeric commitments.

## Production activation

Development and testing use synthetic fixtures. Live users, clinical records, partner exchange, payment, prescription, emergency dispatch and AI processing are activated only after the corresponding product, privacy, legal, clinical and partner gates pass. Never present disconnected providers, test transactions or unavailable services as real.
