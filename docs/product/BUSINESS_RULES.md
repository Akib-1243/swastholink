# SwasthoLink — Business Rules

**Status:** Specification; implementation and release evidence are tracked separately.

## Invariants

One canonical identity; participation is not role; membership is not consent. Every clinical read checks patient, workspace, capability, active consent or explicitly approved lawful basis. No implicit access through connection or admin role. All changes derive actor and scope from authenticated context. No autonomous AI clinical write. Synthetic data only in development and test; live data requires the production gates. State transitions are proposed, not approved clinical policy.

## Lifecycle rules

| Entity             | Proposed transition                                                                            | Guard                                                                                                                                                                                                                                                                                 |
| ------------------ | ---------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Patient connection | requested → accepted/rejected; accepted → disconnected                                         | Only intended recipient accepts; no implicit clinical access; duplicate active pair prevented                                                                                                                                                                                         |
| Consent            | active → revoked/expired; denied request remains denied                                        | Grantor authority, explicit scopes, recipient, purpose and validity; revoke invalidates subsequent access                                                                                                                                                                             |
| Encounter          | draft → completed → amended by linked version                                                  | Authorized clinician; immutable signed original; amendment reason                                                                                                                                                                                                                     |
| Appointment        | requested → confirmed → checked_in → completed/no_show; requested → declined; open → cancelled | Slot lock and overlap check; patient and provider scope. Never deleted; a move cancels the old row (`rescheduled`) and links the new one. Patient edits reason/visit type and moves to a slot of the same professional before the start; provider closes a visit only after it starts |
| Exchange           | received → validated → mapped → committed or rejected                                          | Trusted system, mapped patient, idempotency, provenance, atomic write                                                                                                                                                                                                                 |
| AI request         | queued → completed/failed/blocked                                                              | Authorized source selection; output validation; never writes clinical record                                                                                                                                                                                                          |
| Verification       | draft → submitted → approved/rejected                                                          | Independent authorized reviewer; evidence access; audit reason                                                                                                                                                                                                                        |

### Family access policy status

**Confirmed boundary:** A family relationship alone never grants clinical record access or consent. Clinical authorization and consent remain independently enforced.

**PENDING legal review:** Child guardian eligibility and age transition, including any applicable legal exceptions.

**PENDING owner approval:** Adult delegation and representative authority; the meaning and exact scopes of `can_view_records`, `can_book_care`, and `can_manage_consent`; whether invitees must have an account; identity/relationship evidence and approval authority; family invitation expiry; and accept/decline operation IDs and routes.

**PENDING owner clarification:** The dependency disposition for Issues #39 and #40. Both remain open; neither is treated as approved, waived, or complete.
**Confirmed documented rules:** A family relationship is not consent and does not by itself grant clinical record access. `PatientRelationships` owns relationship records and changes; `FamilyHealth` is a view. Clinical authorization and consent remain independently enforced. The designed relationship schema says a guardian cannot approve themselves and guardianship has an end date; this is schema design, not evidence of an approved eligibility or approval policy.

**Proposed design only:** The relationship schema and API inventory contain candidate authority types, scopes, validity fields and lifecycle operations. They are not an approved policy or API contract.

**Pending product/security owner and legal review:** Who may act for a child; the applicable age transition and any legal exceptions; who may authorize delegation for an adult; what identity or relationship evidence is required; who approves, grants or revokes access; when access expires or otherwise ends; what happens at adulthood; and how disputes or conflicting guardians are handled. Do not treat parenthood or a family relationship as proof of legal authority. Do not assume guardian authority automatically ends at age 18. Do not invent evidence rules, approval workflows, retention periods or dispute outcomes.

## Table-specific domain invariants

### Platform

| Table                   | Module           | Schema constraint to enforce                                                                                                       |
| ----------------------- | ---------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| users                   | Identity         | unique email; status active/suspended/closed; password nullable only for approved external identity.                               |
| account_tokens          | Authentication   | Short one-time codes. A new code ends the older ones. Password reset keeps Laravel's own table.                                    |
| roles                   | Authorization    | unique code; scope platform/workspace.                                                                                             |
| capabilities            | Authorization    | unique code.                                                                                                                       |
| role_capabilities       | Authorization    | unique role_id,capability_id.                                                                                                      |
| user_roles              | Authorization    | unique user_id,role_id; platform roles only.                                                                                       |
| organizations           | Organizations    | unique slug; canonical organization identity.                                                                                      |
| workspaces              | Workspaces       | exactly one organization or individual owner.                                                                                      |
| memberships             | Memberships      | unique workspace_id,user_id.                                                                                                       |
| membership_roles        | Authorization    | unique membership_id,role_id; workspace roles only.                                                                                |
| verification_requests   | Verification     | exactly one subject; reviewer required for decision.                                                                               |
| audit_events            | Audit            | append only; index target_type,target_id,occurred_at and correlation_id; no PHI.                                                   |
| access_reviews          | AccessManagement | Common rules only; see the database schema.                                                                                        |
| locations               | Locations        | (latitude is null) = (longitude is null).                                                                                          |
| workspace_settings      | Configuration    | Only keys known to the application. Never a password or an access key.                                                             |
| master_data_entries     | MasterData       | Countries, marital status, blood groups and other short lists. Large coded lists have their own tables.                            |
| mfa_methods             | Authentication   | The secret is never returned after setup. `last_used_step` stops one code being used twice.                                        |
| mfa_recovery_codes      | Authentication   | Each code works once.                                                                                                              |
| legacy_user_ids         | Identity         | Lookup from old numeric user IDs to UUIDs, so audit history recorded before the change can still be checked. Not a business table. |
| audit_checkpoints       | Audit            | A daily seal over the audit list, to detect changes. `format` tells how the seal was calculated.                                   |
| break_glass_accesses    | Authorization    | Records an emergency claim. It opens nothing until a clinical policy is approved.                                                  |
| temporary_access_grants | Authorization    | A short, recorded permission for one staff member.                                                                                 |
| devices                 | Security         | Signed-in devices the person can review and remove.                                                                                |
| idempotency_keys        | Configuration    | Stops a repeated request from doing its work twice.                                                                                |
| feature_flags           | Configuration    | Unique (flag_key, workspace_id), empty values count as equal.                                                                      |
| maintenance_windows     | Configuration    | ends_at > starts_at.                                                                                                               |
| membership_invitations  | Memberships      | Only a digest of the invitation code and the recipient is stored.                                                                  |
| administrative_areas    | MasterData       | Divisions, districts and upazilas from the national code list. Used by patients, facilities, coverage and emergency requests.      |
| departments             | Organizations    | Belongs to an organization and, when known, one facility.                                                                          |

### HealthcareNetwork

| Table                     | Module                  | Schema constraint to enforce                                                                                                                   |
| ------------------------- | ----------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| patients                  | Patients                | unique user_id when present; unclaimed patient permitted; no automatic matching.                                                               |
| patient_relationships     | PatientRelationships    | unique active pair where appropriate; relationship is not consent.                                                                             |
| professionals             | Professionals           | unique user_id and slug; publish verified approved fields only.                                                                                |
| professional_credentials  | ProfessionalCredentials | unique issuer,credential_type,identifier; restrict private evidence.                                                                           |
| healthcare_organizations  | HealthcareOrganizations | The public health profile of an organization.                                                                                                  |
| healthcare_facilities     | HealthcareFacilities    | unique healthcare_organization_id,slug; index district.                                                                                        |
| specialties               | Specialties             | unique code and slug.                                                                                                                          |
| professional_specialties  | Specialties             | unique pair.                                                                                                                                   |
| professional_affiliations | ProfessionalPractice    | unique active professional/workspace/facility; validate ownership.                                                                             |
| patient_connections       | PatientConnections      | exactly one recipient; partial unique active/requested recipient pair; no implied record permission.                                           |
| professional_scopes       | ProfessionalScopes      | Prescribing, reporting and operating each need an approved scope.                                                                              |
| professions               | Professions             | `regulator_code` names the body that licenses the profession, for example BMDC.                                                                |
| provider_profiles         | Providers               | Unique (slug); Unique (workspace_id).                                                                                                          |
| organization_types        | OrganizationTypes       | Unique (code); Unique (slug).                                                                                                                  |
| patient_identifiers       | Patients                | The number is encrypted; the digest is for exact search and only the last four characters are shown. A verified number belongs to one patient. |
| patient_addresses         | Patients                | One present and one permanent address. Bangladesh addresses need an upazila.                                                                   |
| patient_contacts          | Patients                | Parents and emergency contacts. They need no account and get no access.                                                                        |
| patient_registrations     | Patients                | Which workspace registered the patient, with its own local number. It never opens health records.                                              |

### PersonalHealth

| Table                    | Module           | Schema constraint to enforce                                                                                                                                                        |
| ------------------------ | ---------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| health_monitoring_plans  | HealthMonitoring | Unique (patient_id, workspace_id, metric_code) when status = 'active'; target_high >= target_low.                                                                                   |
| preventive_health_plans  | PreventiveHealth | Common rules only; see the database schema.                                                                                                                                         |
| maternal_health_episodes | MaternalHealth   | Unique (patient_id) when status = 'active'; (status = 'active') = (ended_on is null).                                                                                               |
| health_passports         | HealthPassport   | A snapshot the patient made.                                                                                                                                                        |
| health_passport_records  | HealthPassport   | The records inside a passport, with their version at that moment.                                                                                                                   |
| health_measurements      | HealthMonitoring | Readings the patient takes at home, for example blood pressure (`value_second` is the lower number). Kept apart from clinical observations and labelled as reported by the patient. |

### Clinical

| Table                     | Module                  | Schema constraint to enforce                                                                                                                              |
| ------------------------- | ----------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- |
| patient_records           | PatientRecords          | unique id,patient_id,workspace_id; canonical clinical record envelope; index patient_id,event_at,id.                                                      |
| encounters                | Encounters              | unique record_id; end >= start.                                                                                                                           |
| clinical_notes            | ClinicalNotes           | Final text does not change; corrections keep the earlier content.                                                                                         |
| diagnoses                 | Diagnoses               | unique record_id; code/system together.                                                                                                                   |
| allergies                 | Allergies               | unique record_id; no inference from absence.                                                                                                              |
| observations              | Observations            | unique record_id; exactly one supported value or explicit absent reason via status; validate units.                                                       |
| conditions                | Conditions              | The patient's long-term problem list. `diagnoses` belong to one visit.                                                                                    |
| procedures                | Procedures              | Unique (record_id); (code is null) = (code_system is null).                                                                                               |
| immunizations             | Immunizations           | Unique (record_id); dose_number > 0.                                                                                                                      |
| care_plans                | CarePlans               | Unique (record_id); ends_on >= starts_on.                                                                                                                 |
| referrals                 | Referrals               | A referral gives no access to records. The patient must consent to the recipient.                                                                         |
| clinical_decision_reviews | ClinicalDecisionSupport | Unique (record_id); num_nonnulls(ai_request_id,rule_key) = 1; (status = 'open') = (reviewed_at is null) and (status = 'open' or reviewer_id is not null). |
| patient_record_amendments | PatientRecords          | Keeps the earlier content when a record is corrected.                                                                                                     |

### CareDelivery

| Table                     | Module            | Schema constraint to enforce                                                                        |
| ------------------------- | ----------------- | --------------------------------------------------------------------------------------------------- |
| schedules                 | Scheduling        | index workspace_id,professional_id.                                                                 |
| schedule_slots            | Scheduling        | end > start; prevent overlapping active slots per schedule.                                         |
| appointments              | Appointments      | `reason` is encrypted. Visits only; buying a service or package uses `bookings`.                    |
| consultations             | Consultations     | unique encounter_id; verify appointment patient/workspace consistency.                              |
| telehealth_sessions       | Telehealth        | No recording in v1.0. Joining needs a short token made for one person.                              |
| care_coordination_cases   | CareCoordination  | (status = 'closed') = (closed_at is not null).                                                      |
| care_programs             | CarePrograms      | Unique (workspace_id, name).                                                                        |
| care_enrollments          | CareEnrollment    | Unique (program_id, patient_id) when status = 'active'; (status = 'active') = (ended_at is null).   |
| care_episodes             | CareEpisodes      | ends_at >= starts_at.                                                                               |
| caregiver_assignments     | Caregivers        | Unique (episode_id, caregiver_user_id) when status = 'active'.                                      |
| care_visits               | CareVisits        | Unique (encounter_id) when encounter_id IS NOT NULL; finished_at >= arrived_at.                     |
| care_tasks                | CareTasks         | (status = 'done') = (completed_at is not null).                                                     |
| home_care_plans           | HomeCare          | Unique (episode_id) when status <> 'ended'.                                                         |
| rehabilitation_sessions   | Rehabilitation    | Unique (episode_id, session_number).                                                                |
| medication_support_tasks  | MedicationSupport | Unique (prescription_item_id, due_at); (status = 'taken') = (confirmed_at is not null).             |
| patient_engagement_events | PatientEngagement | Append only: the database refuses changes and deletion.                                             |
| follow_ups                | FollowUps         | The visit that asked for it is linked, so every doctor can use follow-ups without a care programme. |
| care_escalations          | CareEscalations   | (status = 'resolved') = (resolved_at is not null).                                                  |
| care_transitions          | CareTransitions   | from_workspace_id <> to_workspace_id.                                                               |
| schedule_rules            | Scheduling        | The doctor's normal week. Slots are made from these rows for the coming weeks.                      |
| schedule_exceptions       | Scheduling        | ends_at > starts_at.                                                                                |

### Diagnostics

| Table                        | Module               | Schema constraint to enforce                                                                                       |
| ---------------------------- | -------------------- | ------------------------------------------------------------------------------------------------------------------ |
| test_catalog                 | TestCatalog          | unique code and slug.                                                                                              |
| diagnostic_orders            | DiagnosticOrders     | unique record_id; patient scope through record.                                                                    |
| diagnostic_order_items       | DiagnosticOrders     | Unique (order_id, position); repeat tests allowed with separate item IDs; never changed after the order is placed. |
| diagnostic_reports           | DiagnosticResults    | A final report does not change; a correction adds a revision.                                                      |
| diagnostic_result_items      | DiagnosticResults    | unique report_id,observation_id; same patient/workspace across links.                                              |
| test_offerings               | TestCatalog          | Unique (workspace_id, test_id, facility_id), empty values count as equal.                                          |
| laboratory_work_items        | Laboratory           | One open item for each ordered test; a test does not start before its sample is received.                          |
| imaging_studies              | Imaging              | Stores a link to the study and its files. It is not a DICOM server.                                                |
| specimens                    | SpecimenManagement   | Unique (workspace_id, accession_number); received_at >= collected_at.                                              |
| diagnostic_processing_events | DiagnosticProcessing | Append only: the database refuses changes and deletion.                                                            |
| diagnostic_quality_reviews   | DiagnosticQuality    | The reviewer is not the author of the report.                                                                      |
| result_acknowledgements      | DiagnosticResults    | A critical result stays open until a clinician confirms it. The limits need clinical approval.                     |

### MedicationManagement

| Table                           | Module                   | Schema constraint to enforce                                                                                                                                                          |
| ------------------------------- | ------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| prescriptions                   | Prescriptions            | unique record_id; clinician approval only.                                                                                                                                            |
| prescription_items              | Prescriptions            | index prescription_id; no AI autonomous writes.                                                                                                                                       |
| medication_catalog              | MedicationCatalog        | Imported from the DGDA list. `release` shows which import it came from.                                                                                                               |
| medication_dispenses            | MedicationDispensing     | The item is empty only for medicine sold without a prescription, which the service refuses for antibiotics and controlled medicine. The total given may not pass what was prescribed. |
| medication_administrations      | MedicationAdministration | (status = 'given') = (administered_at is not null) or status = 'entered_in_error'.                                                                                                    |
| medication_reconciliations      | MedicationReconciliation | Unique (record_id); (status = 'completed') = (reconciled_at is not null).                                                                                                             |
| medication_safety_reviews       | MedicationSafety         | status <> 'overridden' or override_reason is not null; (status = 'open') = (reviewed_at is null).                                                                                     |
| refill_requests                 | Refills                  | Unique (prescription_item_id) when status = 'requested'.                                                                                                                              |
| medication_reconciliation_items | MedicationReconciliation | Common rules only; see the database schema.                                                                                                                                           |

### HealthcareOperations

| Table                  | Module                  | Schema constraint to enforce                                                                                                                                                              |
| ---------------------- | ----------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| institutional_profiles | InstitutionalManagement | Unique (institution_code); Unique (organization_id); licensed_beds >= 0.                                                                                                                  |
| outpatient_visits      | OutpatientManagement    | Unique (encounter_id).                                                                                                                                                                    |
| inpatient_stays        | InpatientManagement     | Unique (workspace_id, admission_number); Unique (patient_id, workspace_id) when status = 'admitted'; discharged_at >= admitted_at; (status = 'discharged') = (discharged_at is not null). |
| admission_requests     | AdmissionManagement     | Unique (stay_id) when stay_id IS NOT NULL; (status = 'admitted') = (stay_id is not null).                                                                                                 |
| discharge_summaries    | DischargeManagement     | Unique (record_id); Unique (stay_id); (status = 'approved') = (approved_at is not null) and (approved_at is null) = (approved_by is null).                                                |
| patient_transfers      | TransferManagement      | Moves inside one hospital. Moves between hospitals use `medical_transfers`.                                                                                                               |
| queue_tickets          | QueueManagement         | Unique (department_id, service_date, ticket_number); Unique (appointment_id) when (appointment_id IS NOT NULL) AND (status <> ALL ((ARRAY['cancelled', 'skipped']))); ticket_number > 0.  |
| wards                  | WardManagement          | Unique (facility_id, code).                                                                                                                                                               |
| beds                   | BedManagement           | "Occupied" is not stored. It comes from an open bed assignment, so the two can never disagree.                                                                                            |
| bed_assignments        | BedManagement           | The database refuses two patients in one bed and one patient in two beds at the same time.                                                                                                |
| nursing_notes          | NursingManagement       | Unique (record_id).                                                                                                                                                                       |
| emergency_visits       | EmergencyManagement     | A person sets the triage level. Software and AI never do.                                                                                                                                 |
| critical_care_stays    | CriticalCare            | Unique (stay_id) when status = 'active'; ended_at >= started_at; (status = 'active') = (ended_at is null).                                                                                |
| operating_rooms        | OperatingRoomManagement | Unique (facility_id, code).                                                                                                                                                               |
| operation_bookings     | OperatingRoomManagement | No overlapping times (starts_at, ends_at) for the same lead_professional_id; No overlapping times (starts_at, ends_at) for the same room_id; ends_at > starts_at.                         |
| blood_units            | BloodServices           | The donor's identity is not stored in v1.0.                                                                                                                                               |
| workforce_shifts       | WorkforceManagement     | No overlapping times (starts_at, ends_at) for the same membership_id; ends_at > starts_at.                                                                                                |
| facility_maintenance   | FacilityManagement      | (status = 'done') = (completed_at is not null).                                                                                                                                           |
| equipment_assets       | EquipmentManagement     | Unique (facility_id, asset_code).                                                                                                                                                         |
| check_in_points        | QueueManagement         | The QR code at reception. It holds a random token only. Scanning it shares the patient's name and appointment after they confirm.                                                         |
| blood_requests         | BloodServices           | units_needed > 0.                                                                                                                                                                         |
| blood_crossmatches     | BloodServices           | One unit can be promised to one request only. An incompatible unit can never be issued.                                                                                                   |

### MedicalResponse

| Table                   | Module                | Schema constraint to enforce                                                                                                                             |
| ----------------------- | --------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------- |
| response_requests       | ResponseRequests      | The exact place is deleted after the approved period. "Submitted" is never shown as "help is coming".                                                    |
| dispatch_events         | Dispatch              | Append only: the database refuses changes and deletion.                                                                                                  |
| active_responses        | ActiveResponses       | Unique (request_id) when status <> ALL ((ARRAY['ended', 'cancelled'])); (status in ('ended','cancelled')) = (ended_at is not null).                      |
| responders              | Responders            | Unique (membership_id).                                                                                                                                  |
| response_assignments    | ResponseAssignments   | One responder can work on one emergency at a time.                                                                                                       |
| response_incidents      | ResponseIncidents     | Common rules only; see the database schema.                                                                                                              |
| prehospital_records     | PrehospitalCare       | Unique (record_id).                                                                                                                                      |
| medical_transfers       | MedicalTransfers      | origin_facility_id <> destination_facility_id; (accepted_at is null) = (accepted_by is null).                                                            |
| fleet_vehicles          | FleetManagement       | Unique (registration_number); Unique (workspace_id, vehicle_code).                                                                                       |
| medical_transport_trips | MedicalTransportation | The fare is shown before the trip starts, because unclear ambulance prices are a known problem.                                                          |
| medical_handovers       | MedicalHandovers      | num_nonnulls(transfer_id,response_id) >= 1 and (status = 'accepted') = (accepted_at is not null); status <> 'accepted' or receiving_user_id is not null. |
| coverage_areas          | Coverage              | Uses the shared list of upazilas. Map shapes can be added when a partner needs them.                                                                     |
| readiness_checks        | Readiness             | Common rules only; see the database schema.                                                                                                              |

### HealthcareAccess

| Table                 | Module             | Schema constraint to enforce                                                                                                                                                                                                                                                                                  |
| --------------------- | ------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| service_catalog       | ServiceCatalog     | unique code and slug.                                                                                                                                                                                                                                                                                         |
| service_offerings     | ServiceCatalog     | Unique (workspace_id, service_id, facility_id, professional_id, delivery), empty values count as equal; duration_minutes > 0.                                                                                                                                                                                 |
| healthcare_packages   | HealthcarePackages | Its price columns move to `service_prices` and are then retired.                                                                                                                                                                                                                                              |
| package_items         | HealthcarePackages | exactly one service/test; quantity >0.                                                                                                                                                                                                                                                                        |
| listings              | Listings           | Unique (slug); num_nonnulls(service_offering_id,test_offering_id,package_id) = 1.                                                                                                                                                                                                                             |
| offering_availability | Availability       | No overlapping times (starts_at, ends_at) for the same service_offering_id; ends_at > starts_at and capacity > 0 and booked_count between 0 and capacity.                                                                                                                                                     |
| bookings              | Bookings           | Unique (appointment_id) when appointment_id IS NOT NULL; Unique (order_item_id) when (order_item_id IS NOT NULL) AND (status <> 'cancelled'); (status = 'cancelled') = (cancelled_at is not null).                                                                                                            |
| reservations          | Reservations       | Holds a place for a few minutes while the patient pays.                                                                                                                                                                                                                                                       |
| access_orders         | Orders             | Unique (id, currency); Unique (order_number); status in ('draft','cancelled') or ordered_at is not null.                                                                                                                                                                                                      |
| access_order_items    | Orders             | The price is copied at the time of the order.                                                                                                                                                                                                                                                                 |
| fulfillment_events    | Fulfillment        | Append only: the database refuses changes and deletion.                                                                                                                                                                                                                                                       |
| promotions            | Promotions         | Unique (workspace_id, code); ends_at > starts_at and used_count >= 0; used_count <= usage_limit; (discount_kind = 'percent') = (percent_off is not null) and (discount_kind = 'amount') = (amount_minor is not null) and (amount_minor is null) = (currency is null); percent_off > 0 and percent_off <= 100. |
| reviews               | Reviews            | Only after a completed visit or booking.                                                                                                                                                                                                                                                                      |
| review_reports        | Reviews            | Unique (review_id, reported_by); (status = 'open') = (decided_at is null).                                                                                                                                                                                                                                    |

### Finance

| Table                     | Module                  | Schema constraint to enforce                                                                                                                                                                                                                                                                                |
| ------------------------- | ----------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| service_prices            | ServicePricing          | The only place for prices. A new price closes the old one, so old invoices can always be explained. `healthcare_packages.price_minor` is copied here and then retired.                                                                                                                                      |
| estimates                 | Estimates               | Unique (workspace_id, estimate_number).                                                                                                                                                                                                                                                                     |
| estimate_items            | Estimates               | quantity > 0.                                                                                                                                                                                                                                                                                               |
| charges                   | Charges                 | One test, order line or dispense can be charged once only.                                                                                                                                                                                                                                                  |
| billing_accounts          | Billing                 | Unique (id, currency); Unique (id, patient_id, workspace_id, currency); Unique (patient_id, workspace_id, currency).                                                                                                                                                                                        |
| invoices                  | Invoicing               | Lines and amounts cannot change after issue. Corrections use a credit note.                                                                                                                                                                                                                                 |
| invoice_items             | Invoicing               | Unique (invoice_id, "position"); Unique (charge_id) when charge_id IS NOT NULL; position > 0 and quantity > 0; Lines change only while the parent is a draft.                                                                                                                                               |
| payments                  | Payments                | Only the checked answer from the payment company can mark an online payment as succeeded. Card numbers are never stored.                                                                                                                                                                                    |
| refunds                   | Refunds                 | The person who asks cannot approve. All refunds together may not pass the payment (checked with the payment row locked).                                                                                                                                                                                    |
| insurers                  | Insurance               | Unique (insurer_code); Unique (organization_id).                                                                                                                                                                                                                                                            |
| insurance_coverages       | Coverage                | Unique (insurer_id, member_reference_digest, patient_id); valid_until >= valid_from.                                                                                                                                                                                                                        |
| claims                    | Claims                  | Unique (claim_number); Unique (id, currency); Unique (coverage_id, invoice_id) when status <> 'rejected'; Must match together: (invoice_id, currency) → invoices (id, currency); approved_minor <= claimed_minor; status = 'draft' or submitted_at is not null.                                             |
| claim_items               | Claims                  | Unique (claim_id, invoice_item_id); approved_minor <= claimed_minor.                                                                                                                                                                                                                                        |
| reimbursements            | Reimbursements          | Must match together: (claim_id, currency) → claims (id, currency); amount_minor > 0; (status = 'received') = (received_at is not null).                                                                                                                                                                     |
| payables                  | Payables                | Unique (workspace_id, counterparty_id, bill_reference); paid_minor <= amount_minor and (status <> 'paid' or paid_minor = amount_minor).                                                                                                                                                                     |
| compensation_entries      | Compensation            | period_end >= period_start; status not in ('approved','paid') or approved_by is not null.                                                                                                                                                                                                                   |
| commissions               | Commissions             | The platform's own fee. Paying a doctor to send patients is not supported.                                                                                                                                                                                                                                  |
| settlements               | Settlements             | Unique (gateway, gateway_ref); Unique (id, currency); net_minor = gross_minor - fee_minor and period_end >= period_start.                                                                                                                                                                                   |
| ledger_accounts           | Accounting              | Unique (id, workspace_id, currency); Unique (workspace_id, code).                                                                                                                                                                                                                                           |
| journal_entries           | Ledgers                 | Posting is refused unless debit equals credit. A posted entry and its lines cannot change; a mistake is fixed with a reversing entry.                                                                                                                                                                       |
| journal_lines             | Ledgers                 | Must match together: (account_id, workspace_id, currency) → ledger_accounts (id, workspace_id, currency); Must match together: (journal_id, workspace_id, currency) → journal_entries (id, workspace_id, currency); (debit_minor = 0) <> (credit_minor = 0); Lines change only while the parent is a draft. |
| financial_reconciliations | FinancialReconciliation | period_end >= period_start and reviewed_by <> prepared_by.                                                                                                                                                                                                                                                  |
| financial_report_runs     | FinancialReporting      | period_end >= period_start.                                                                                                                                                                                                                                                                                 |
| tax_rates                 | Invoicing               | An accountant must confirm the rates and which health services are exempt.                                                                                                                                                                                                                                  |
| payment_provider_events   | Payments                | Unique (gateway, event_ref); Append only: the database refuses changes and deletion.                                                                                                                                                                                                                        |
| settlement_items          | Settlements             | Unique (payment_id) when payment_id IS NOT NULL; Unique (refund_id) when refund_id IS NOT NULL; Must match together: (settlement_id, currency) → settlements (id, currency); num_nonnulls(payment_id,refund_id) = 1 and (payment_id is null) = (signed_minor < 0) and signed_minor <> 0.                    |

### SupplyChain

| Table                | Module         | Schema constraint to enforce                                                                                                                  |
| -------------------- | -------------- | --------------------------------------------------------------------------------------------------------------------------------------------- |
| products             | ProductCatalog | An empty workspace means the shared catalogue.                                                                                                |
| warehouses           | Warehouses     | Unique (workspace_id, code).                                                                                                                  |
| product_batches      | Batches        | Unique (product_id, lot_number, manufacturer), empty values count as equal; expires_on > manufactured_on.                                     |
| stock_movements      | Inventory      | The true history of stock. A mistake is corrected with a new movement.                                                                        |
| suppliers            | Suppliers      | Unique (workspace_id, supplier_code).                                                                                                         |
| procurement_cases    | Procurement    | Unique (workspace_id, case_number).                                                                                                           |
| requisitions         | Requisitions   | Unique (workspace_id, requisition_number); approved_by <> requested_by and (status not in ('approved','ordered') or approved_by is not null). |
| requisition_items    | Requisitions   | Unique (requisition_id, product_id); quantity > 0.                                                                                            |
| purchase_orders      | PurchaseOrders | Unique (workspace_id, order_number); approved_by <> ordered_by and (status in ('draft','cancelled') or approved_by is not null).              |
| purchase_order_items | PurchaseOrders | Unique (purchase_order_id, product_id); quantity > 0 and received_quantity >= 0.                                                              |
| receipts             | Receiving      | Unique (warehouse_id, receipt_number).                                                                                                        |
| receipt_items        | Receiving      | Unique (receipt_id, purchase_order_item_id, batch_id); quantity >= 0 and rejected_quantity >= 0 and quantity + rejected_quantity > 0.         |
| stock_transfers      | StockTransfers | Unique (from_warehouse_id, transfer_number); from_warehouse_id <> to_warehouse_id.                                                            |
| stock_transfer_items | StockTransfers | Unique (transfer_id, batch_id); quantity > 0; received_quantity between 0 and quantity.                                                       |
| distribution_orders  | Distribution   | Unique (warehouse_id, order_number).                                                                                                          |
| distribution_items   | Distribution   | Unique (distribution_id, batch_id); quantity > 0.                                                                                             |
| stock_returns        | Returns        | Medicine returned by a patient never goes back into sellable stock.                                                                           |
| product_recalls      | Recalls        | A recall blocks the batch at once. Patients who received it are found through `medication_dispenses.batch_id`.                                |
| stock_balances       | Inventory      | Kept by the database from `stock_movements`; the application never writes it. It stops two sales taking the last item.                        |
| stock_counts         | Inventory      | approved_by <> counted_by and (status <> 'approved' or approved_by is not null).                                                              |
| stock_count_items    | Inventory      | Unique (count_id, batch_id); counted_quantity >= 0.                                                                                           |

### Interoperability

| Table                      | Module                | Schema constraint to enforce                                                                                        |
| -------------------------- | --------------------- | ------------------------------------------------------------------------------------------------------------------- |
| external_systems           | ExternalSystems       | unique workspace_id,system_key; vetted adapter only.                                                                |
| system_connections         | ConnectionManagement  | Only a digest of the access key is stored.                                                                          |
| external_patient_mappings  | DataExchange          | unique external_system_id,external_patient_key; verified mapping only.                                              |
| exchange_transactions      | DataExchange          | unique connection_id,direction,idempotency_key; same key different digest conflict.                                 |
| source_records             | DataExchange          | unique external_system_id,resource_type,external_id,external_version; no silent overwrite.                          |
| transformation_outcomes    | DataTransformation    | index exchange_id; sanitized errors only.                                                                           |
| sync_runs                  | Synchronization       | cursor advances only after committed success; no PHI cursor.                                                        |
| integration_ingress_events | IntegrationGateway    | Append only: the database refuses changes and deletion.                                                             |
| external_organizations     | ExternalOrganizations | Unique (external_system_id, external_key).                                                                          |
| patient_match_reviews      | PatientMatching       | Also used for two profiles of one person inside SwasthoLink. A person always decides; nothing merges automatically. |
| exchange_reconciliations   | Reconciliation        | (status = 'resolved') = (resolved_at is not null).                                                                  |

### Intelligence

| Table              | Module            | Schema constraint to enforce                                                                                                 |
| ------------------ | ----------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| ai_requests        | Assistance        | mode synthetic/live; no raw prompt by default; reauthorize before result read.                                               |
| ai_request_sources | Assistance        | unique pair; source authorization checked.                                                                                   |
| ai_outputs         | Assistance        | one output per request under the current contract; protected derived PHI; expiry policy.                                     |
| ai_conversations   | Conversations     | Common rules only; see the database schema.                                                                                  |
| ai_messages        | Conversations     | Unique (conversation_id, "position").                                                                                        |
| ai_tasks           | AssistedTasks     | Common rules only; see the database schema.                                                                                  |
| ai_workflows       | AssistedWorkflows | Unique (workspace_id, workflow_key, release), empty values count as equal; status <> 'approved' or approved_by is not null.  |
| knowledge_sources  | KnowledgeAccess   | The AI service keeps its search index in its own schema, `intelligence.document_embeddings`, and only from approved sources. |
| ai_settings        | AISettings        | The database refuses to switch on a task without a governance approval.                                                      |
| ai_usage_events    | AIUsage           | input_tokens >= 0 and output_tokens >= 0; Append only: the database refuses changes and deletion.                            |
| ai_feedback        | AIFeedback        | Unique (output_id, user_id).                                                                                                 |
| ai_reviews         | AIReview          | Common rules only; see the database schema.                                                                                  |

### Privacy

| Table                 | Module              | Schema constraint to enforce                                                                                                                                                 |
| --------------------- | ------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| consent_grants        | ConsentManagement   | exactly one recipient; validity ordered; revoked terminal; index patient_id,status.                                                                                          |
| consent_scopes        | ConsentManagement   | at least one explicit scope; verify record belongs to consent patient; no wildcard default.                                                                                  |
| consent_events        | ConsentManagement   | append only; transactional with grant state.                                                                                                                                 |
| share_links           | RecordSharing       | unique token_hash; enforce consent on every use; no raw token.                                                                                                               |
| share_link_records    | RecordSharing       | unique pair; subset of consent scope.                                                                                                                                        |
| privacy_preferences   | PrivacyPreferences  | Everything starts switched off.                                                                                                                                              |
| data_subject_requests | DataSubjectRequests | An erasure request deletes nothing by itself; a person decides. The time limit needs legal approval.                                                                         |
| retention_rules       | DataRetention       | Unique (record_kind, jurisdiction) when status = 'active'; retention_days > 0; status <> 'active' or approved_by is not null; action = 'keep' or retention_days is not null. |
| legal_holds           | DataRetention       | A hold always wins over a retention rule.                                                                                                                                    |
| consent_versions      | ConsentManagement   | The exact text a person agreed to. It can never change after it is published.                                                                                                |
| consent_directives    | ConsentManagement   | A standing "do not share this" from the patient. It wins over every consent.                                                                                                 |

### Governance

| Table                  | Module             | Schema constraint to enforce                                                                                                                               |
| ---------------------- | ------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------- |
| governance_policies    | Policies           | Unique (workspace_id, policy_key, release), empty values count as equal; status <> 'approved' or (approved_by is not null and effective_from is not null). |
| compliance_assessments | Compliance         | (status = 'completed') = (result is not null).                                                                                                             |
| assurance_reviews      | Assurance          | Common rules only; see the database schema.                                                                                                                |
| quality_events         | QualityManagement  | Common rules only; see the database schema.                                                                                                                |
| risk_register          | RiskManagement     | likelihood between 1 and 5 and impact between 1 and 5.                                                                                                     |
| clinical_safety_cases  | ClinicalSafety     | (approved_at is null) = (approved_by is null).                                                                                                             |
| incidents              | IncidentManagement | The notice times support the breach duties of the 2026 data protection law.                                                                                |
| ai_governance_reviews  | AIGovernance       | Common rules only; see the database schema.                                                                                                                |
| complaints             | Complaints         | Unique (complaint_number).                                                                                                                                 |
| disputes               | Disputes           | num_nonnulls(complaint_id,invoice_id,payment_id) >= 1.                                                                                                     |
| corrective_actions     | QualityManagement  | num_nonnulls(incident_id,quality_event_id,risk_id,assessment_id) = 1 and verified_by <> owner_id.                                                          |

### Analytics

| Table                 | Module    | Schema constraint to enforce                                                                                                  |
| --------------------- | --------- | ----------------------------------------------------------------------------------------------------------------------------- |
| analytics_report_runs | Reporting | A group with fewer people than `smallest_group` is hidden, so nobody can be recognised. The number 10 needs privacy approval. |

### ContentManagement

| Table            | Module          | Schema constraint to enforce                                                                                                                                                                  |
| ---------------- | --------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| content_pages    | Pages           | Unique (page_type, slug, language); publication_status <> 'published' or published_at is not null.                                                                                            |
| articles         | Articles        | A health article needs a named medical reviewer before it is published.                                                                                                                       |
| announcements    | Announcements   | ends_at > starts_at; (audience = 'workspace') = (workspace_id is not null).                                                                                                                   |
| banners          | Banners         | ends_at > starts_at; destination_path like '/%' and destination_path not like '//%'.                                                                                                          |
| featured_content | FeaturedContent | `sponsored` must be shown to the visitor.                                                                                                                                                     |
| media_assets     | Media           | Unique (document_id).                                                                                                                                                                         |
| seo_metadata     | SEO             | Unique (article_id) when article_id IS NOT NULL; Unique (page_id) when page_id IS NOT NULL; Unique (route_path) when route_path IS NOT NULL; num_nonnulls(page_id,article_id,route_path) = 1. |
| job_openings     | Pages           | Unique (slug).                                                                                                                                                                                |

### SharedServices

| Table                     | Module             | Schema constraint to enforce                                                                                |
| ------------------------- | ------------------ | ----------------------------------------------------------------------------------------------------------- |
| documents                 | DocumentManagement | unique storage_key; size >0; private storage; owner context required.                                       |
| document_records          | DocumentManagement | unique pair; patient scope checked.                                                                         |
| communication_preferences | Communication      | Security messages cannot be turned off.                                                                     |
| notifications             | Notifications      | The text is built from the template when shown, so no health detail is stored here.                         |
| message_threads           | Messaging          | Common rules only; see the database schema.                                                                 |
| message_participants      | Messaging          | Unique (thread_id, user_id).                                                                                |
| messages                  | Messaging          | Not for emergencies. The page must say so.                                                                  |
| workflow_instances        | Workflow           | Unique (workflow_key, subject_type, subject_id) when status = 'running'.                                    |
| workflow_steps            | Workflow           | Unique (instance_id, step_key).                                                                             |
| webhook_subscriptions     | Webhooks           | Unique (connection_id, event_type, target_url) when status <> 'disabled'; target_url like 'https://%'.      |
| webhook_deliveries        | Webhooks           | Unique (subscription_id, outbox_event_id).                                                                  |
| support_tickets           | Support            | Unique (ticket_number).                                                                                     |
| support_messages          | Support            | Common rules only; see the database schema.                                                                 |
| notification_deliveries   | Notifications      | Unique (notification_id, channel).                                                                          |
| outbox_events             | Notifications      | Saved in the same transaction as the change, then sent by the worker. Holds IDs only, never health details. |
| message_attachments       | Messaging          | Unique (message_id, document_id).                                                                           |
| private_object_writes     | DocumentManagement | Tracks each file upload so an unfinished one can be found and removed.                                      |
| contact_messages          | Support            | From the public contact and partner pages. Deleted after the approved period.                               |
