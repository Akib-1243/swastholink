# SwasthoLink — Business Rules

**Status:** Proposed implementation specification, not proof of implementation. Existing approved decisions take precedence; unresolved items require reconciliation before release.

## Invariants

One canonical identity; participation is not role; membership is not consent. Every clinical read checks patient, workspace, capability, active consent or explicitly approved lawful basis. No implicit access through connection or admin role. All changes derive actor and scope from authenticated context. No autonomous AI clinical write. Synthetic data only in MVP. State transitions are proposed, not approved clinical policy.

## Lifecycle rules

| Entity             | Proposed transition                                     | Guard                                                                                                     |
| ------------------ | ------------------------------------------------------- | --------------------------------------------------------------------------------------------------------- |
| Patient connection | requested → accepted/rejected; accepted → disconnected  | Only intended recipient accepts; no implicit clinical access; duplicate active pair prevented             |
| Consent            | active → revoked/expired; denied request remains denied | Grantor authority, explicit scopes, recipient, purpose and validity; revoke invalidates subsequent access |
| Encounter          | draft → completed → amended by linked version           | Authorized clinician; immutable signed original; amendment reason                                         |
| Appointment        | requested → confirmed → completed/cancelled             | Slot lock and overlap check; patient and provider scope                                                   |
| Exchange           | received → validated → mapped → committed or rejected   | Trusted system, mapped patient, idempotency, provenance, atomic write                                     |
| AI request         | queued → completed/failed/blocked                       | Authorized source selection; output validation; never writes clinical record                              |
| Verification       | draft → submitted → approved/rejected                   | Independent authorized reviewer; evidence access; audit reason                                            |

## Table-specific domain invariants

### Platform

| Table                 | Module           | Schema constraint to enforce                                                                                                                        |
| --------------------- | ---------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| users                 | Identity         | unique email; status active/suspended/closed; password nullable only for approved external identity.                                                |
| user_sessions         | Authentication   | unique token_hash; index user_id,expires_at.                                                                                                        |
| account_tokens        | Authentication   | unique token_hash; purpose verify_email/reset_password/handoff; consume atomically.                                                                 |
| roles                 | Authorization    | unique code; scope platform/workspace.                                                                                                              |
| capabilities          | Authorization    | unique code.                                                                                                                                        |
| role_capabilities     | Authorization    | unique role_id,capability_id.                                                                                                                       |
| user_roles            | Authorization    | unique user_id,role_id; platform roles only.                                                                                                        |
| organizations         | Organizations    | unique slug; canonical organization identity.                                                                                                       |
| workspaces            | Workspaces       | exactly one organization or individual owner.                                                                                                       |
| memberships           | Memberships      | unique workspace_id,user_id.                                                                                                                        |
| membership_roles      | Authorization    | unique membership_id,role_id; workspace roles only.                                                                                                 |
| verification_requests | Verification     | exactly one subject; reviewer required for decision.                                                                                                |
| audit_events          | Audit            | append only; index target_type,target_id,occurred_at and correlation_id; no PHI.                                                                    |
| access_reviews        | AccessManagement | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| participations        | Participation    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| invitations           | Invitations      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| locations             | Locations        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| workspace_settings    | Configuration    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| master_data_entries   | MasterData       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| security_events       | Security         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### HealthcareNetwork

| Table                     | Module                  | Schema constraint to enforce                                                                                                                        |
| ------------------------- | ----------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| patients                  | Patients                | unique user_id when present; unclaimed patient permitted; no automatic matching.                                                                    |
| patient_relationships     | PatientRelationships    | unique active pair where appropriate; relationship is not consent.                                                                                  |
| professionals             | Professionals           | unique user_id and slug; publish verified approved fields only.                                                                                     |
| professional_credentials  | ProfessionalCredentials | unique issuer,credential_type,identifier; restrict private evidence.                                                                                |
| healthcare_organizations  | HealthcareOrganizations | unique organization_id and public_slug.                                                                                                             |
| healthcare_facilities     | HealthcareFacilities    | unique healthcare_organization_id,slug; index district.                                                                                             |
| specialties               | Specialties             | unique code and slug.                                                                                                                               |
| professional_specialties  | Specialties             | unique pair.                                                                                                                                        |
| professional_affiliations | Professionals           | unique active professional/workspace/facility; validate ownership.                                                                                  |
| patient_connections       | PatientConnections      | exactly one recipient; partial unique active/requested recipient pair; no implied record permission.                                                |
| professional_practices    | ProfessionalPractice    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| professional_scopes       | ProfessionalScopes      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| professions               | Professions             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| provider_profiles         | Providers               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| organization_types        | OrganizationTypes       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### PersonalHealth

| Table                    | Module           | Schema constraint to enforce                                                                                                                        |
| ------------------------ | ---------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| health_monitoring_plans  | HealthMonitoring | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| preventive_health_plans  | PreventiveHealth | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| maternal_health_episodes | MaternalHealth   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Clinical

| Table                     | Module                  | Schema constraint to enforce                                                                                                                        |
| ------------------------- | ----------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| patient_records           | PatientRecords          | unique id,patient_id,workspace_id; canonical clinical record envelope; index patient_id,event_at,id.                                                |
| encounters                | Encounters              | unique record_id; end >= start.                                                                                                                     |
| clinical_notes            | ClinicalNotes           | unique record_id; immutable finalized content; same patient/workspace revision chain.                                                               |
| diagnoses                 | Diagnoses               | unique record_id; code/system together.                                                                                                             |
| allergies                 | Allergies               | unique record_id; no inference from absence.                                                                                                        |
| observations              | Observations            | unique record_id; exactly one supported value or explicit absent reason via status; validate units.                                                 |
| conditions                | Conditions              | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| procedures                | Procedures              | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| immunizations             | Immunizations           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_plans                | CarePlans               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| referrals                 | Referrals               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| clinical_decision_reviews | ClinicalDecisionSupport | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### CareDelivery

| Table                     | Module            | Schema constraint to enforce                                                                                                                        |
| ------------------------- | ----------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| schedules                 | Scheduling        | index workspace_id,professional_id.                                                                                                                 |
| schedule_slots            | Scheduling        | end > start; prevent overlapping active slots per schedule.                                                                                         |
| appointments              | Appointments      | partial unique active slot_id; scope slot to professional/workspace; prevent double booking.                                                        |
| consultations             | Consultations     | unique encounter_id; verify appointment patient/workspace consistency.                                                                              |
| telehealth_sessions       | Telehealth        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_coordination_cases   | CareCoordination  | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_programs             | CarePrograms      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_enrollments          | CareEnrollment    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_episodes             | CareEpisodes      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| caregiver_assignments     | Caregivers        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_visits               | CareVisits        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_tasks                | CareTasks         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| home_care_plans           | HomeCare          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| rehabilitation_sessions   | Rehabilitation    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medication_support_tasks  | MedicationSupport | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| patient_engagement_events | PatientEngagement | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| follow_ups                | FollowUps         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_escalations          | CareEscalations   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| care_transitions          | CareTransitions   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Diagnostics

| Table                        | Module               | Schema constraint to enforce                                                                                                                        |
| ---------------------------- | -------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| test_catalog                 | TestCatalog          | unique code and slug.                                                                                                                               |
| diagnostic_orders            | DiagnosticOrders     | unique record_id; patient scope through record.                                                                                                     |
| diagnostic_order_items       | DiagnosticOrders     | index order_id; repeat tests allowed with separate item IDs.                                                                                        |
| diagnostic_reports           | DiagnosticResults    | unique record_id; immutable final revisions via record lineage.                                                                                     |
| diagnostic_result_items      | DiagnosticResults    | unique report_id,observation_id; same patient/workspace across links.                                                                               |
| test_offerings               | TestCatalog          | same price constraints; scope facility.                                                                                                             |
| laboratory_work_items        | Laboratory           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| imaging_studies              | Imaging              | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| specimens                    | SpecimenManagement   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| diagnostic_processing_events | DiagnosticProcessing | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| diagnostic_quality_reviews   | DiagnosticQuality    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### MedicationManagement

| Table                      | Module                   | Schema constraint to enforce                                                                                                                        |
| -------------------------- | ------------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| prescriptions              | Prescriptions            | unique record_id; clinician approval only.                                                                                                          |
| prescription_items         | Prescriptions            | index prescription_id; no AI autonomous writes.                                                                                                     |
| medication_catalog         | MedicationCatalog        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medication_dispenses       | MedicationDispensing     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medication_administrations | MedicationAdministration | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medication_reconciliations | MedicationReconciliation | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medication_safety_reviews  | MedicationSafety         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| refill_requests            | Refills                  | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### HealthcareOperations

| Table                  | Module                  | Schema constraint to enforce                                                                                                                        |
| ---------------------- | ----------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| institutional_profiles | InstitutionalManagement | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| departments            | DepartmentManagement    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| outpatient_visits      | OutpatientManagement    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| inpatient_stays        | InpatientManagement     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| admission_requests     | AdmissionManagement     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| discharge_summaries    | DischargeManagement     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| patient_transfers      | TransferManagement      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| queue_tickets          | QueueManagement         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| wards                  | WardManagement          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| beds                   | BedManagement           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| bed_assignments        | BedManagement           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| nursing_notes          | NursingManagement       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| emergency_visits       | EmergencyManagement     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| critical_care_stays    | CriticalCare            | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| operating_rooms        | OperatingRoomManagement | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| operation_bookings     | OperatingRoomManagement | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| blood_units            | BloodServices           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| workforce_shifts       | WorkforceManagement     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| facility_maintenance   | FacilityManagement      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| equipment_assets       | EquipmentManagement     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### MedicalResponse

| Table                   | Module                | Schema constraint to enforce                                                                                                                        |
| ----------------------- | --------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| response_requests       | ResponseRequests      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| dispatch_events         | Dispatch              | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| active_responses        | ActiveResponses       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| responders              | Responders            | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| response_assignments    | ResponseAssignments   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| response_incidents      | ResponseIncidents     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| prehospital_records     | PrehospitalCare       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medical_transfers       | MedicalTransfers      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| fleet_vehicles          | FleetManagement       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medical_transport_trips | MedicalTransportation | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| medical_handovers       | MedicalHandovers      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| coverage_areas          | Coverage              | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| readiness_checks        | Readiness             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### HealthcareAccess

| Table                 | Module             | Schema constraint to enforce                                                                                                                        |
| --------------------- | ------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| service_catalog       | ServiceCatalog     | unique code and slug.                                                                                                                               |
| service_offerings     | ServiceCatalog     | price >=0; currency required with price.                                                                                                            |
| healthcare_packages   | HealthcarePackages | unique workspace_id,slug; price constraints.                                                                                                        |
| package_items         | HealthcarePackages | exactly one service/test; quantity >0.                                                                                                              |
| listings              | Listings           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| offering_availability | Availability       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| bookings              | Bookings           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| reservations          | Reservations       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| access_orders         | Orders             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| access_order_items    | Orders             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| fulfillment_events    | Fulfillment        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| promotions            | Promotions         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| reviews               | Reviews            | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Finance

| Table                     | Module                  | Schema constraint to enforce                                                                                                                        |
| ------------------------- | ----------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| service_prices            | ServicePricing          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| estimates                 | Estimates               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| estimate_items            | Estimates               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| charges                   | Charges                 | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| billing_accounts          | Billing                 | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| invoices                  | Invoicing               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| invoice_items             | Invoicing               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| payments                  | Payments                | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| refunds                   | Refunds                 | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| insurers                  | Insurance               | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| insurance_coverages       | Coverage                | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| claims                    | Claims                  | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| claim_items               | Claims                  | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| reimbursements            | Reimbursements          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| receivables               | Receivables             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| payables                  | Payables                | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| compensation_entries      | Compensation            | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| commissions               | Commissions             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| settlements               | Settlements             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ledger_accounts           | Accounting              | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| journal_entries           | Ledgers                 | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| journal_lines             | Ledgers                 | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| financial_reconciliations | FinancialReconciliation | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| financial_report_runs     | FinancialReporting      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### SupplyChain

| Table                | Module         | Schema constraint to enforce                                                                                                                        |
| -------------------- | -------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| products             | ProductCatalog | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| warehouses           | Warehouses     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| product_batches      | Batches        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| stock_movements      | Inventory      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| suppliers            | Suppliers      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| procurement_cases    | Procurement    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| requisitions         | Requisitions   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| requisition_items    | Requisitions   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| purchase_orders      | PurchaseOrders | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| purchase_order_items | PurchaseOrders | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| receipts             | Receiving      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| receipt_items        | Receiving      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| stock_transfers      | StockTransfers | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| stock_transfer_items | StockTransfers | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| distribution_orders  | Distribution   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| distribution_items   | Distribution   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| stock_returns        | Returns        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| product_recalls      | Recalls        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Interoperability

| Table                      | Module                | Schema constraint to enforce                                                                                                                        |
| -------------------------- | --------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| external_systems           | ExternalSystems       | unique workspace_id,system_key; vetted adapter only.                                                                                                |
| system_connections         | ConnectionManagement  | secret manager reference only; workspace ownership check.                                                                                           |
| external_patient_mappings  | DataExchange          | unique external_system_id,external_patient_key; verified mapping only.                                                                              |
| exchange_transactions      | DataExchange          | unique connection_id,direction,idempotency_key; same key different digest conflict.                                                                 |
| source_records             | DataExchange          | unique external_system_id,resource_type,external_id,external_version; no silent overwrite.                                                          |
| transformation_outcomes    | DataTransformation    | index exchange_id; sanitized errors only.                                                                                                           |
| sync_runs                  | Synchronization       | cursor advances only after committed success; no PHI cursor.                                                                                        |
| integration_ingress_events | IntegrationGateway    | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| external_organizations     | ExternalOrganizations | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| patient_match_reviews      | PatientMatching       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| exchange_reconciliations   | Reconciliation        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Intelligence

| Table              | Module            | Schema constraint to enforce                                                                                                                        |
| ------------------ | ----------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| ai_requests        | Assistance        | mode synthetic/live; no raw prompt by default; reauthorize before result read.                                                                      |
| ai_request_sources | Assistance        | unique pair; source authorization checked.                                                                                                          |
| ai_outputs         | Assistance        | one output per request for MVP; protected derived PHI; expiry policy.                                                                               |
| ai_conversations   | Conversations     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_messages        | Conversations     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_tasks           | AssistedTasks     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_workflows       | AssistedWorkflows | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| knowledge_sources  | KnowledgeAccess   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_settings        | AISettings        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_usage_events    | AIUsage           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_feedback        | AIFeedback        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_reviews         | AIReview          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Privacy

| Table                 | Module              | Schema constraint to enforce                                                                                                                        |
| --------------------- | ------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| consent_grants        | ConsentManagement   | exactly one recipient; validity ordered; revoked terminal; index patient_id,status.                                                                 |
| consent_scopes        | ConsentManagement   | at least one explicit scope; verify record belongs to consent patient; no wildcard default.                                                         |
| consent_events        | ConsentManagement   | append only; transactional with grant state.                                                                                                        |
| share_links           | RecordSharing       | unique token_hash; enforce consent on every use; no raw token.                                                                                      |
| share_link_records    | RecordSharing       | unique pair; subset of consent scope.                                                                                                               |
| access_grants         | AccessGrants        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| privacy_preferences   | PrivacyPreferences  | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| data_subject_requests | DataSubjectRequests | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| retention_rules       | DataRetention       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| legal_holds           | DataRetention       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Governance

| Table                  | Module             | Schema constraint to enforce                                                                                                                        |
| ---------------------- | ------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| governance_policies    | Policies           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| compliance_assessments | Compliance         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| assurance_reviews      | Assurance          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| quality_events         | QualityManagement  | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| risk_register          | RiskManagement     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| clinical_safety_cases  | ClinicalSafety     | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| incidents              | IncidentManagement | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| ai_governance_reviews  | AIGovernance       | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| complaints             | Complaints         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| disputes               | Disputes           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### Analytics

| Table                 | Module    | Schema constraint to enforce                                                                                                                        |
| --------------------- | --------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| analytics_report_runs | Reporting | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### ContentManagement

| Table            | Module          | Schema constraint to enforce                                                                                                                        |
| ---------------- | --------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| content_pages    | Pages           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| articles         | Articles        | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| announcements    | Announcements   | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| banners          | Banners         | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| featured_content | FeaturedContent | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| media_assets     | Media           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| seo_metadata     | SEO             | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |

### SharedServices

| Table                     | Module             | Schema constraint to enforce                                                                                                                        |
| ------------------------- | ------------------ | --------------------------------------------------------------------------------------------------------------------------------------------------- |
| documents                 | DocumentManagement | unique storage_key; size >0; private storage; owner context required.                                                                               |
| document_records          | DocumentManagement | unique pair; patient scope checked.                                                                                                                 |
| communication_preferences | Communication      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| notifications             | Notifications      | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| message_threads           | Messaging          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| message_participants      | Messaging          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| messages                  | Messaging          | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| workflow_instances        | Workflow           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| workflow_steps            | Workflow           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| webhook_subscriptions     | Webhooks           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| webhook_deliveries        | Webhooks           | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| support_tickets           | Support            | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
| support_messages          | Support            | Index parent FKs and scoped lifecycle queries; apply domain invariants above. Business uniqueness and exact transition codes require workflow ADR.. |
